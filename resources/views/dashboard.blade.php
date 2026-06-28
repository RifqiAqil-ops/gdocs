<x-app-layout>

    {{-- ======================================================
         Template Section: "Mulai dokumen baru"
         ====================================================== --}}
    <div class="template-section">
        <div class="container-fluid px-4" style="max-width:1200px; margin:0 auto">

            <div class="template-section-header">
                <span class="section-label">Mulai dokumen baru</span>
                <button class="view-btn" id="templateToggleBtn" title="Sembunyikan template" aria-label="Toggle template">
                    <i class="bi bi-chevron-up" id="templateToggleIcon"></i>
                </button>
            </div>

            <div id="templateCards" class="d-flex align-items-flex-start gap-4 flex-wrap">

                {{-- Blank Document — POST ke store, buat dokumen baru di DB --}}
                <form method="POST" action="{{ route('documents.store') }}" id="createDocForm">
                    @csrf
                    <button type="submit" class="template-card border-0 bg-transparent p-0"
                            title="Buat dokumen kosong baru">
                        <div class="template-thumb blank">
                            <div class="blank-lines">
                                <div class="blank-line"></div>
                                <div class="blank-line"></div>
                                <div class="blank-line short"></div>
                                <div class="blank-line"></div>
                                <div class="blank-line short"></div>
                                <div class="blank-line"></div>
                            </div>
                        </div>
                        <div class="template-label">Dokumen Kosong</div>
                    </button>
                </form>

                {{-- Meeting Notes (dummy template, belum aktif) --}}
                <div class="template-card" title="Segera hadir">
                    <div class="template-thumb meeting">
                        <div class="thumb-lines">
                            <div class="thumb-line w-90"></div>
                            <div class="thumb-line w-70"></div>
                            <div class="thumb-line w-90"></div>
                            <div class="thumb-line w-50"></div>
                        </div>
                    </div>
                    <div class="template-label text-google-muted">Catatan Rapat</div>
                </div>

                {{-- Project Proposal --}}
                <div class="template-card" title="Segera hadir">
                    <div class="template-thumb proposal">
                        <div class="thumb-lines">
                            <div class="thumb-line w-90"></div>
                            <div class="thumb-line w-50"></div>
                            <div class="thumb-line w-70"></div>
                            <div class="thumb-line w-90"></div>
                        </div>
                    </div>
                    <div class="template-label text-google-muted">Proposal Proyek</div>
                </div>

                {{-- Report --}}
                <div class="template-card" title="Segera hadir">
                    <div class="template-thumb report">
                        <div class="thumb-lines">
                            <div class="thumb-line w-70"></div>
                            <div class="thumb-line w-90"></div>
                            <div class="thumb-line w-70"></div>
                            <div class="thumb-line w-50"></div>
                        </div>
                    </div>
                    <div class="template-label text-google-muted">Laporan</div>
                </div>

            </div>
        </div>
    </div>

    {{-- ======================================================
         Recent Documents Section
         ====================================================== --}}
    <div class="recent-section">
        <div class="container-fluid px-4" style="max-width:1200px; margin:0 auto">

            {{-- Header --}}
            <div class="recent-header">
                <span class="section-label">Dokumen Terbaru</span>
                <div class="d-flex align-items-center gap-2">
                    <div class="d-none d-md-flex align-items-center gap-1" style="font-size:13px; color:#5f6368">
                        <i class="bi bi-funnel"></i>
                        <span>Dimiliki oleh saya</span>
                    </div>
                    <div class="d-flex gap-1 ms-2">
                        <button class="view-btn active" id="btnListView" title="Tampilan daftar" aria-label="List view">
                            <i class="bi bi-list-ul"></i>
                        </button>
                        <button class="view-btn" id="btnGridView" title="Tampilan grid" aria-label="Grid view">
                            <i class="bi bi-grid-3x3-gap"></i>
                        </button>
                    </div>
                </div>
            </div>

            <hr class="recent-divider">

            @if ($documents->isEmpty())

                {{-- ============ EMPTY STATE ============ --}}
                <div class="text-center py-5 my-3">
                    <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="mb-4">
                        <rect width="120" height="120" rx="60" fill="#E8F0FE"/>
                        <path d="M75 30H48C44.7 30 42 32.7 42 36V84C42 87.3 44.7 90 48 90H72C75.3 90 78 87.3 78 84V33L75 30Z" fill="#4285F4"/>
                        <path d="M75 30V36H78L75 30Z" fill="#BBDEFB"/>
                        <path d="M51 57H69V60H51V57ZM51 63H69V66H51V63ZM51 69H63V72H51V69Z" fill="white"/>
                    </svg>
                    <h5 style="font-size:18px; font-weight:500; color:#202124; margin-bottom:8px">
                        Belum ada dokumen
                    </h5>
                    <p style="font-size:14px; color:#5f6368; margin-bottom:24px">
                        Buat dokumen pertama Anda dengan mengklik <strong>Dokumen Kosong</strong> di atas.
                    </p>
                    <form method="POST" action="{{ route('documents.store') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-google-primary">
                            <i class="bi bi-plus-lg"></i> Buat Dokumen Baru
                        </button>
                    </form>
                </div>

            @else

                {{-- ============ TABLE HEADER (List view only) ============ --}}
                <div class="d-none d-md-flex align-items-center px-3 mb-2 doc-table-header" id="tableHeader"
                     style="font-size:12px; color:#5f6368; font-weight:600; letter-spacing:.3px">
                    <div style="width:40px; margin-right:14px; flex-shrink:0"></div>
                    <div style="flex:1">JUDUL</div>
                    <div style="min-width:160px">PEMILIK</div>
                    <div style="min-width:160px; text-align:right">TERAKHIR DIBUKA</div>
                    <div style="width:52px"></div>
                </div>

                {{-- ============ LIST VIEW ============ --}}
                <div id="docListView">
                    @foreach ($documents as $doc)
                        <div class="doc-list-item" data-uuid="{{ $doc->uuid }}" id="docItem-{{ $doc->uuid }}">
                            {{-- Link navigasi ke editor --}}
                            <a href="{{ route('documents.edit', $doc->uuid) }}"
                               class="d-flex align-items-center text-decoration-none flex-grow-1"
                               style="min-width:0">
                                <div class="doc-icon-wrap">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>
                                <div class="doc-info">
                                    <div class="doc-name">{{ $doc->title }}</div>
                                    <div class="doc-meta d-md-none">
                                        {{ $doc->last_opened_at
                                            ? $doc->last_opened_at->diffForHumans()
                                            : $doc->updated_at->diffForHumans() }}
                                    </div>
                                </div>
                            </a>

                            <div class="doc-owner d-none d-md-block">Saya</div>

                            <div class="doc-date d-none d-md-block">
                                {{ $doc->last_opened_at
                                    ? $doc->last_opened_at->diffForHumans()
                                    : $doc->updated_at->diffForHumans() }}
                            </div>

                            {{-- Aksi --}}
                            <div class="doc-actions">
                                <div class="dropdown">
                                    <button class="navbar-icon-btn" type="button"
                                            data-bs-toggle="dropdown"
                                            aria-label="Opsi dokumen"
                                            onclick="event.stopPropagation()">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm"
                                        style="font-size:13px; min-width:180px; border-radius:8px; border-color:#dadce0">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('documents.edit', $doc->uuid) }}">
                                                <i class="bi bi-pencil me-2"></i> Buka / Edit
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider my-1"></li>
                                        <li>
                                            <button class="dropdown-item text-danger btn-trash"
                                                    data-uuid="{{ $doc->uuid }}"
                                                    data-title="{{ $doc->title }}">
                                                <i class="bi bi-trash me-2"></i> Pindahkan ke Sampah
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- ============ GRID VIEW ============ --}}
                <div id="docGridView" style="display:none">
                    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3">
                        @foreach ($documents as $doc)
                            <div class="col" id="docCard-{{ $doc->uuid }}">
                                <div class="doc-grid-card">
                                    <a href="{{ route('documents.edit', $doc->uuid) }}" class="text-decoration-none">
                                        <div class="doc-grid-thumb">
                                            <i class="bi bi-file-earmark-text"></i>
                                        </div>
                                    </a>
                                    <div class="doc-grid-footer">
                                        <div class="d-flex align-items-start justify-content-between gap-1">
                                            <a href="{{ route('documents.edit', $doc->uuid) }}"
                                               class="doc-grid-name text-decoration-none">
                                                {{ $doc->title }}
                                            </a>
                                            <div class="dropdown">
                                                <button class="navbar-icon-btn" style="width:28px;height:28px;font-size:14px"
                                                        data-bs-toggle="dropdown" aria-label="Opsi">
                                                    <i class="bi bi-three-dots-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm"
                                                    style="font-size:13px; min-width:170px; border-radius:8px">
                                                    <li>
                                                        <button class="dropdown-item text-danger btn-trash"
                                                                data-uuid="{{ $doc->uuid }}"
                                                                data-title="{{ $doc->title }}">
                                                            <i class="bi bi-trash me-2"></i> Hapus
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="doc-grid-meta">
                                            {{ $doc->last_opened_at
                                                ? $doc->last_opened_at->diffForHumans()
                                                : $doc->updated_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            @endif
        </div>
    </div>

    {{-- ======================================================
         Modal Konfirmasi Delete
         ====================================================== --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:8px; border-color:#dadce0">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title" id="deleteModalLabel" style="font-size:18px; color:#202124">
                        Pindahkan ke Sampah?
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p style="font-size:14px; color:#5f6368">
                        Dokumen "<strong id="deleteDocTitle"></strong>" akan dipindahkan ke sampah.
                        Anda dapat memulihkannya nanti.
                    </p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn-google-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn" style="border-radius:4px; font-size:14px">
                        <span class="spinner-border spinner-border-sm d-none me-1" id="deleteSpinner"></span>
                        Pindahkan ke Sampah
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Toast Notification --}}
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index:1100">
        <div id="dashToast" class="toast align-items-center text-white border-0" role="alert" aria-live="assertive">
            <div class="d-flex">
                <div class="toast-body" id="dashToastBody">Berhasil</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        // ======================================================
        // Template toggle
        // ======================================================
        const templateCards = document.getElementById('templateCards');
        const templateIcon  = document.getElementById('templateToggleIcon');
        document.getElementById('templateToggleBtn').addEventListener('click', function () {
            const hidden = templateCards.style.display === 'none';
            templateCards.style.display = hidden ? '' : 'none';
            templateIcon.className = hidden ? 'bi bi-chevron-up' : 'bi bi-chevron-down';
            this.title = hidden ? 'Sembunyikan template' : 'Tampilkan template';
        });

        // ======================================================
        // View toggle (list / grid)
        // ======================================================
        const listView   = document.getElementById('docListView');
        const gridView   = document.getElementById('docGridView');
        const tableHeader= document.getElementById('tableHeader');
        const btnList    = document.getElementById('btnListView');
        const btnGrid    = document.getElementById('btnGridView');

        if (btnList && btnGrid) {
            btnList.addEventListener('click', function () {
                if (listView) listView.style.display = '';
                if (gridView) gridView.style.display = 'none';
                if (tableHeader) tableHeader.style.display = '';
                btnList.classList.add('active');
                btnGrid.classList.remove('active');
            });

            btnGrid.addEventListener('click', function () {
                if (listView) listView.style.display = 'none';
                if (gridView) gridView.style.display = '';
                if (tableHeader) tableHeader.style.display = 'none';
                btnGrid.classList.add('active');
                btnList.classList.remove('active');
            });
        }

        // ======================================================
        // Toast helper
        // ======================================================
        function showToast(message, type = 'success') {
            const toast    = document.getElementById('dashToast');
            const toastBody= document.getElementById('dashToastBody');
            toast.className = `toast align-items-center text-white border-0 bg-${type === 'success' ? 'success' : 'danger'}`;
            toastBody.textContent = message;
            const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
            bsToast.show();
        }

        // ======================================================
        // Delete (trash) — Modal + AJAX
        // ======================================================
        let currentDeleteUuid = null;
        const deleteModal     = new bootstrap.Modal(document.getElementById('deleteModal'));
        const confirmBtn      = document.getElementById('confirmDeleteBtn');
        const deleteSpinner   = document.getElementById('deleteSpinner');

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.btn-trash');
            if (!btn) return;
            currentDeleteUuid = btn.dataset.uuid;
            document.getElementById('deleteDocTitle').textContent = btn.dataset.title;
            deleteModal.show();
        });

        confirmBtn.addEventListener('click', function () {
            if (!currentDeleteUuid) return;

            deleteSpinner.classList.remove('d-none');
            confirmBtn.disabled = true;

            fetch(`/documents/${currentDeleteUuid}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
            })
            .then(r => r.json())
            .then(data => {
                deleteModal.hide();
                if (data.success) {
                    // Hapus dari list view
                    const listItem = document.getElementById(`docItem-${currentDeleteUuid}`);
                    if (listItem) listItem.remove();
                    // Hapus dari grid view
                    const gridItem = document.getElementById(`docCard-${currentDeleteUuid}`);
                    if (gridItem) gridItem.remove();
                    showToast(data.message, 'success');
                } else {
                    showToast('Gagal menghapus dokumen.', 'danger');
                }
            })
            .catch(() => showToast('Terjadi kesalahan.', 'danger'))
            .finally(() => {
                deleteSpinner.classList.add('d-none');
                confirmBtn.disabled = false;
                currentDeleteUuid = null;
            });
        });

    });
    </script>
    @endpush

</x-app-layout>
