<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title id="pageTitle">{{ isset($document) ? $document->title : 'Untitled Document' }} — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="editor-page">

    {{-- ======================================================
         Editor Navbar
         ====================================================== --}}
    <nav class="editor-navbar">

        {{-- Logo --}}
        <a href="{{ route('dashboard') }}" class="brand-wrap" title="Kembali ke Dashboard">
            <x-app-logo width="26" height="26" />
        </a>

        {{-- Doc title + menu bar --}}
        <div class="d-flex flex-column ms-1" style="min-width:0">
            <div class="editor-doc-title-wrap">
                <input
                    id="docTitle"
                    class="editor-doc-title"
                    type="text"
                    value="{{ isset($document) ? $document->title : 'Untitled Document' }}"
                    placeholder="Untitled Document"
                    aria-label="Judul dokumen"
                    maxlength="255"
                    autocomplete="off"
                    spellcheck="false"
                >
            </div>
            {{-- Menu bar --}}
            <div class="d-none d-md-flex align-items-center" style="padding-left:6px; margin-top:1px; gap:1px">
                @foreach(['File','Edit','View','Insert','Format','Tools','Extensions','Help'] as $menu)
                    <span class="editor-menu-item"
                          style="font-size:12px; color:#5f6368; cursor:default; padding:2px 6px; border-radius:3px; white-space:nowrap; user-select:none">
                        {{ $menu }}
                    </span>
                @endforeach
            </div>
        </div>

        {{-- Save status --}}
        <div class="save-status saved ms-3 d-none d-md-flex" id="saveStatus">
            <i class="bi bi-cloud-check"></i>
            <span id="saveStatusText">Tersimpan</span>
        </div>

        <div class="ms-auto d-flex align-items-center gap-2">

            {{-- Tombol Save manual --}}
            <button class="btn-google-secondary d-none d-sm-inline-flex" id="btnSave"
                    style="padding:7px 16px; font-size:13px" title="Simpan dokumen (Ctrl+S)">
                <span class="spinner-border spinner-border-sm d-none me-1" id="saveSpinner"></span>
                <i class="bi bi-floppy" id="saveIcon"></i>
                <span class="ms-1">Simpan</span>
            </button>

            {{-- Online users placeholder (Tahap 5) --}}
            <div class="d-none d-lg-flex align-items-center gap-1" id="onlineUsers"></div>

            {{-- Share (disabled) --}}
            <button class="btn-share" disabled title="Fitur berbagi tersedia di tahap berikutnya">
                <i class="bi bi-person-plus"></i>
                <span class="d-none d-sm-inline">Bagikan</span>
            </button>

            {{-- Avatar dropdown --}}
            <div class="user-dropdown dropdown ms-1">
                <button class="user-avatar" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <div class="user-info">
                            <div class="user-name">{{ Auth::user()->name }}</div>
                            <div class="user-email">{{ Auth::user()->email }}</div>
                        </div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('dashboard') }}">
                            <i class="bi bi-house me-2"></i> Dashboard
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Toolbar --}}
    @include('editor.partials.toolbar')

    {{-- Status Bar --}}
    @include('editor.partials.statusbar')

    {{-- Canvas — Background abu-abu dengan kertas A4 di tengah --}}
    <div class="editor-canvas">
        <div class="editor-paper-container">
            <div class="editor-paper">
                <div
                    id="editorContent"
                    class="editor-content"
                    contenteditable="true"
                    spellcheck="true"
                    data-placeholder="Mulai mengetik di sini..."
                    aria-label="Area editor dokumen"
                    role="textbox"
                    aria-multiline="true"
                >{!! isset($document) ? $document->content : '' !!}</div>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    @if(isset($document))
    <div class="modal fade" id="deleteDocModal" tabindex="-1" aria-labelledby="deleteDocModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:8px; border-color:#dadce0">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title" id="deleteDocModalLabel" style="font-size:18px; color:#202124">
                        Pindahkan ke Sampah?
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p style="font-size:14px; color:#5f6368">
                        Dokumen ini akan dipindahkan ke sampah. Anda dapat memulihkannya dari dashboard.
                    </p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn-google-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="confirmEditorDelete" class="btn btn-danger" style="border-radius:4px; font-size:14px">
                        <span class="spinner-border spinner-border-sm d-none me-1" id="editorDeleteSpinner"></span>
                        Pindahkan ke Sampah
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Toast --}}
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index:1100">
        <div id="editorToast" class="toast align-items-center text-white border-0" role="alert" aria-live="assertive">
            <div class="d-flex">
                <div class="toast-body" id="editorToastBody">Berhasil</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    {{-- Data untuk JS --}}
    @if(isset($document))
    <script>
        window.DOCUMENT_UUID  = "{{ $document->uuid }}";
        window.DOCUMENT_TITLE = @json($document->title);
        window.SAVE_URL       = "{{ route('documents.update', $document->uuid) }}";
        window.DELETE_URL     = "{{ route('documents.destroy', $document->uuid) }}";
        window.DASHBOARD_URL  = "{{ route('dashboard') }}";
        window.CSRF_TOKEN     = "{{ csrf_token() }}";
        window.AUTH_USER_ID   = {{ Auth::id() }};
    </script>
    @endif

    {{ $slot }}

    @stack('scripts')
</body>
</html>
