<x-editor-layout>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        // ================================================================
        // DOM Elements
        // ================================================================
        const editor       = document.getElementById('editorContent');
        const titleInput   = document.getElementById('docTitle');
        const wordCountEl  = document.getElementById('wordCount');
        const charCountEl  = document.getElementById('charCount');
        const saveStatusEl = document.getElementById('saveStatus');
        const saveStatusTx = document.getElementById('saveStatusText');
        const saveSpinner  = document.getElementById('saveSpinner');
        const saveIcon     = document.getElementById('saveIcon');
        const btnSave      = document.getElementById('btnSave');
        const statusDot    = document.getElementById('statusDot');
        const statusLabel  = document.getElementById('statusLabel');

        // Guard: cegah trigger save saat menerima update dari remote
        let isRemoteUpdate = false;
        // Auto-save debounce timer
        let dirtyTimer     = null;

        // ================================================================
        // Focus editor & pindahkan cursor ke akhir
        // ================================================================
        if (editor.innerHTML.trim() !== '') {
            const r = document.createRange();
            const s = window.getSelection();
            r.selectNodeContents(editor);
            r.collapse(false);
            s.removeAllRanges();
            s.addRange(r);
        }
        editor.focus();

        // ================================================================
        // Word & Character Count
        // ================================================================
        function updateCounts() {
            const text  = editor.innerText || '';
            const words = text.trim() === '' ? 0 : text.trim().split(/\s+/).filter(Boolean).length;
            wordCountEl.textContent = words.toLocaleString('id-ID');
            charCountEl.textContent = text.length.toLocaleString('id-ID');
        }
        editor.addEventListener('input', updateCounts);
        updateCounts();

        // ================================================================
        // Save Status UI
        // ================================================================
        const STATUS = {
            saved:   { cls: 'saved',   icon: 'bi-cloud-check',     text: 'Tersimpan' },
            saving:  { cls: 'saving',  icon: 'bi-cloud-arrow-up',  text: 'Menyimpan...' },
            unsaved: { cls: 'unsaved', icon: 'bi-cloud',           text: 'Belum tersimpan' },
        };

        function setSaveStatus(state) {
            const s = STATUS[state] || STATUS.unsaved;
            saveStatusEl.classList.remove('saved', 'saving', 'unsaved');
            saveStatusEl.classList.add(s.cls);
            saveStatusEl.querySelector('i').className = 'bi ' + s.icon;
            saveStatusTx.textContent = s.text;
        }

        function setSaveBtnLoading(on) {
            if (!btnSave) return;
            btnSave.disabled = on;
            saveSpinner.classList.toggle('d-none', !on);
            saveIcon.classList.toggle('d-none', on);
        }

        // ================================================================
        // WebSocket Connection Status
        // ================================================================
        const CONN = {
            connecting:   { color: '#fbbc04', text: 'Menghubungkan...' },
            connected:    { color: '#34a853', text: 'Terhubung' },
            disconnected: { color: '#ea4335', text: 'Terputus' },
        };

        function setConnStatus(state) {
            const s = CONN[state] || CONN.disconnected;
            if (statusDot)   { statusDot.style.backgroundColor = s.color; statusDot.title = s.text; }
            if (statusLabel) statusLabel.textContent = s.text;
        }

        setConnStatus('connecting');

        // ================================================================
        // Toast
        // ================================================================
        function showToast(msg, type = 'success') {
            const el   = document.getElementById('editorToast');
            const body = document.getElementById('editorToastBody');
            if (!el) return;
            el.className = `toast align-items-center text-white border-0 bg-${type === 'success' ? 'success' : 'danger'}`;
            body.textContent = msg;
            new bootstrap.Toast(el, { delay: 3000 }).show();
        }

        // ================================================================
        // AJAX Save → broadcast dipicu dari server
        // ================================================================
        async function saveDocument(showFeedback = false) {
            if (!window.SAVE_URL) return;

            setSaveStatus('saving');
            if (showFeedback) setSaveBtnLoading(true);

            const payload = {
                title:   titleInput.value.trim() || 'Untitled Document',
                content: editor.innerHTML,
            };

            try {
                const res  = await fetch(window.SAVE_URL, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept':       'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(payload),
                });

                const data = await res.json();
                if (!res.ok) throw new Error(data.message || `HTTP ${res.status}`);

                setSaveStatus('saved');

                // Sync title jika dinormalisasi server
                if (data.title && titleInput.value !== data.title) {
                    titleInput.value = data.title;
                }
                document.getElementById('pageTitle').textContent =
                    titleInput.value + ' — {{ config("app.name") }}';

                if (showFeedback) showToast('Dokumen berhasil disimpan.');

            } catch (err) {
                setSaveStatus('unsaved');
                if (showFeedback) showToast('Gagal menyimpan: ' + err.message, 'danger');
                console.error('[Save Error]', err);
            } finally {
                if (showFeedback) setSaveBtnLoading(false);
            }
        }

        // ================================================================
        // Auto-save — 2 detik setelah berhenti mengetik
        // ================================================================
        editor.addEventListener('input', function () {
            if (isRemoteUpdate) return;          // Jangan save kalau update dari remote
            clearTimeout(dirtyTimer);
            setSaveStatus('unsaved');
            dirtyTimer = setTimeout(() => saveDocument(false), 2000);
        });

        // ================================================================
        // Rename: blur → auto-save
        // ================================================================
        titleInput.addEventListener('blur', function () {
            if (!this.value.trim()) this.value = 'Untitled Document';
            clearTimeout(dirtyTimer);
            saveDocument(false);
        });

        titleInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); editor.focus(); }
        });

        // ================================================================
        // Tombol Save & Ctrl+S
        // ================================================================
        if (btnSave) btnSave.addEventListener('click', () => saveDocument(true));

        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
                e.preventDefault();
                saveDocument(true);
            }
        });

        // ================================================================
        // Toolbar — execCommand
        // ================================================================
        function cmd(command, value = null) {
            editor.focus();
            document.execCommand(command, false, value);
            syncToolbarState();
        }

        function syncToolbarState() {
            const map = {
                btnBold:         'bold',
                btnItalic:       'italic',
                btnUnderline:    'underline',
                btnStrike:       'strikethrough',
                btnAlignLeft:    'justifyLeft',
                btnAlignCenter:  'justifyCenter',
                btnAlignRight:   'justifyRight',
                btnAlignJustify: 'justifyFull',
            };
            Object.entries(map).forEach(([id, c]) => {
                document.getElementById(id)?.classList.toggle('active', document.queryCommandState(c));
            });
        }

        editor.addEventListener('keyup',   syncToolbarState);
        editor.addEventListener('mouseup', syncToolbarState);

        // Tombol sederhana
        [
            ['btnUndo',        () => cmd('undo')],
            ['btnRedo',        () => cmd('redo')],
            ['btnPrint',       () => window.print()],
            ['btnBold',        () => cmd('bold')],
            ['btnItalic',      () => cmd('italic')],
            ['btnUnderline',   () => cmd('underline')],
            ['btnStrike',      () => cmd('strikethrough')],
            ['btnAlignLeft',   () => cmd('justifyLeft')],
            ['btnAlignCenter', () => cmd('justifyCenter')],
            ['btnAlignRight',  () => cmd('justifyRight')],
            ['btnAlignJustify',() => cmd('justifyFull')],
            ['btnBulletList',  () => cmd('insertUnorderedList')],
            ['btnNumberList',  () => cmd('insertOrderedList')],
        ].forEach(([id, fn]) => document.getElementById(id)?.addEventListener('click', fn));

        // Font family
        document.getElementById('fontFamily')?.addEventListener('change', function () {
            cmd('fontName', this.value);
        });

        // Font size
        document.getElementById('fontSize')?.addEventListener('change', function () {
            const pt  = parseInt(this.value, 10);
            const map = [[8,1],[10,2],[12,3],[14,4],[18,5],[24,6],[36,7]];
            let sz = 1, diff = 999;
            map.forEach(([p, s]) => { if (Math.abs(p-pt) < diff) { diff=Math.abs(p-pt); sz=s; } });
            cmd('fontSize', sz);
        });

        // Text color
        const tcPicker = document.getElementById('textColorPicker');
        document.getElementById('btnTextColor')?.addEventListener('click', () => tcPicker?.click());
        tcPicker?.addEventListener('input', function () {
            document.getElementById('textColorBar').style.backgroundColor = this.value;
            cmd('foreColor', this.value);
        });

        // Highlight
        const hlPicker = document.getElementById('highlightPicker');
        document.getElementById('btnHighlight')?.addEventListener('click', () => hlPicker?.click());
        hlPicker?.addEventListener('input', function () {
            document.getElementById('highlightBar').style.backgroundColor = this.value;
            cmd('hiliteColor', this.value);
        });

        // Insert link
        document.getElementById('btnInsertLink')?.addEventListener('click', function () {
            const sel = window.getSelection();
            if (!sel?.toString().trim()) {
                showToast('Pilih teks terlebih dahulu.', 'danger');
                return;
            }
            const url = prompt('Masukkan URL tautan:', 'https://');
            if (url?.trim()) cmd('createLink', url.trim());
        });

        // Keyboard shortcuts dalam editor
        editor.addEventListener('keydown', function (e) {
            if (!(e.ctrlKey || e.metaKey)) return;
            switch (e.key.toLowerCase()) {
                case 'b': e.preventDefault(); cmd('bold');       break;
                case 'i': e.preventDefault(); cmd('italic');     break;
                case 'u': e.preventDefault(); cmd('underline');  break;
                case 'k':
                    e.preventDefault();
                    if (window.getSelection()?.toString().trim()) {
                        const u = prompt('Masukkan URL:', 'https://');
                        if (u) cmd('createLink', u);
                    } else {
                        showToast('Pilih teks terlebih dahulu.', 'danger');
                    }
                    break;
            }
        });

        // Menu bar hover
        document.querySelectorAll('.editor-menu-item').forEach(el => {
            el.addEventListener('mouseenter', () => el.style.backgroundColor = '#f1f3f4');
            el.addEventListener('mouseleave', () => el.style.backgroundColor = '');
        });

        // ================================================================
        // Delete dokumen
        // ================================================================
        const confirmDelBtn = document.getElementById('confirmEditorDelete');
        const delSpinner    = document.getElementById('editorDeleteSpinner');

        confirmDelBtn?.addEventListener('click', async function () {
            delSpinner.classList.remove('d-none');
            this.disabled = true;
            try {
                const res  = await fetch(window.DELETE_URL, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept':       'application/json',
                    },
                });
                const data = await res.json();
                if (data.success) window.location.href = window.DASHBOARD_URL;
                else showToast('Gagal menghapus dokumen.', 'danger');
            } catch {
                showToast('Terjadi kesalahan.', 'danger');
            } finally {
                delSpinner.classList.add('d-none');
                this.disabled = false;
            }
        });

        // ================================================================
        // REALTIME — Laravel Echo + Reverb
        // ================================================================
        if (!window.Echo || !window.DOCUMENT_UUID) {
            console.warn('[Realtime] Echo atau DOCUMENT_UUID tidak tersedia.');
            setConnStatus('disconnected');
            return;
        }

        // -- Bind Pusher connection state --
        const pusher = window.Echo.connector.pusher;

        pusher.connection.bind('connecting',   () => setConnStatus('connecting'));
        pusher.connection.bind('connected',    () => setConnStatus('connected'));
        pusher.connection.bind('unavailable',  () => setConnStatus('disconnected'));
        pusher.connection.bind('failed',       () => setConnStatus('disconnected'));
        pusher.connection.bind('disconnected', () => setConnStatus('disconnected'));

        // Jika sudah connected sebelum binding
        if (pusher.connection.state === 'connected') setConnStatus('connected');

        // -- Subscribe ke private channel dokumen --
        const channel = window.Echo.private('documents.' + window.DOCUMENT_UUID);

        channel.listen('.document.updated', function (data) {

            // Abaikan event dari diri sendiri
            // (toOthers() sudah filter di server, ini lapisan kedua)
            if (data.updated_by === window.AUTH_USER_ID) return;

            console.log('[Realtime] Received update from user', data.updated_by);

            // Set flag agar input event tidak memicu auto-save
            isRemoteUpdate = true;

            // -- Update konten editor --
            if (typeof data.content === 'string') {
                // Simpan posisi scroll
                const scrollTop = editor.parentElement.scrollTop;

                // Update innerHTML
                editor.innerHTML = data.content;

                // Restore scroll
                editor.parentElement.scrollTop = scrollTop;

                updateCounts();
            }

            // -- Update judul --
            if (data.title && titleInput.value !== data.title) {
                titleInput.value = data.title;
                document.getElementById('pageTitle').textContent =
                    data.title + ' — {{ config("app.name") }}';
            }

            // Status: tersimpan (update dari remote = sudah tersimpan di DB)
            setSaveStatus('saved');

            // Reset flag setelah browser selesai memproses
            setTimeout(() => { isRemoteUpdate = false; }, 50);

        });

        // Error saat subscribe channel
        channel.error(function (err) {
            console.error('[Realtime] Channel error:', err);
            setConnStatus('disconnected');
        });

    });
    </script>
    @endpush

</x-editor-layout>
