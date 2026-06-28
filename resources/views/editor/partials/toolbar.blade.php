<div class="editor-toolbar" id="editorToolbar" role="toolbar" aria-label="Toolbar Editor">

    {{-- Undo / Redo / Print --}}
    <button class="toolbar-btn" id="btnUndo" title="Undo (Ctrl+Z)" aria-label="Undo">
        <i class="bi bi-arrow-counterclockwise"></i>
    </button>
    <button class="toolbar-btn" id="btnRedo" title="Redo (Ctrl+Y)" aria-label="Redo">
        <i class="bi bi-arrow-clockwise"></i>
    </button>
    <button class="toolbar-btn" id="btnPrint" title="Cetak (Ctrl+P)" aria-label="Cetak">
        <i class="bi bi-printer"></i>
    </button>

    <div class="toolbar-divider"></div>

    {{-- Font Family --}}
    <select class="toolbar-select" id="fontFamily" aria-label="Font" style="width:126px">
        <option value="Arial"           selected>Arial</option>
        <option value="Times New Roman">Times New Roman</option>
        <option value="Courier New">    Courier New</option>
        <option value="Georgia">        Georgia</option>
        <option value="Verdana">        Verdana</option>
        <option value="Trebuchet MS">   Trebuchet MS</option>
    </select>

    {{-- Font Size --}}
    <input type="number" class="toolbar-font-size" id="fontSize"
           value="11" min="6" max="96" aria-label="Ukuran font">

    <div class="toolbar-divider"></div>

    {{-- Bold / Italic / Underline / Strikethrough --}}
    <button class="toolbar-btn" id="btnBold"      title="Tebal (Ctrl+B)"        aria-label="Tebal">
        <i class="bi bi-type-bold"></i>
    </button>
    <button class="toolbar-btn" id="btnItalic"    title="Miring (Ctrl+I)"       aria-label="Miring">
        <i class="bi bi-type-italic"></i>
    </button>
    <button class="toolbar-btn" id="btnUnderline" title="Garis bawah (Ctrl+U)"  aria-label="Garis bawah">
        <i class="bi bi-type-underline"></i>
    </button>
    <button class="toolbar-btn" id="btnStrike"    title="Coret"                 aria-label="Coret">
        <i class="bi bi-type-strikethrough"></i>
    </button>

    <div class="toolbar-divider"></div>

    {{-- Text Color --}}
    <button class="toolbar-color-btn" id="btnTextColor" title="Warna teks" aria-label="Warna teks">
        <span class="color-letter" style="color:#000; font-size:13px; font-weight:700; line-height:1">A</span>
        <span class="color-bar" id="textColorBar" style="background-color:#000"></span>
    </button>
    <input type="color" id="textColorPicker" value="#000000" style="display:none" aria-label="Pilih warna teks">

    {{-- Highlight --}}
    <button class="toolbar-color-btn" id="btnHighlight" title="Sorot teks" aria-label="Sorot teks">
        <i class="bi bi-highlighter" style="font-size:13px; color:#f9a825"></i>
        <span class="color-bar" id="highlightBar" style="background-color:#ffff00"></span>
    </button>
    <input type="color" id="highlightPicker" value="#ffff00" style="display:none" aria-label="Pilih warna sorot">

    <div class="toolbar-divider"></div>

    {{-- Alignment --}}
    <button class="toolbar-btn active" id="btnAlignLeft"    title="Rata kiri"        aria-label="Rata kiri">
        <i class="bi bi-text-left"></i>
    </button>
    <button class="toolbar-btn"        id="btnAlignCenter"  title="Rata tengah"      aria-label="Rata tengah">
        <i class="bi bi-text-center"></i>
    </button>
    <button class="toolbar-btn"        id="btnAlignRight"   title="Rata kanan"       aria-label="Rata kanan">
        <i class="bi bi-text-right"></i>
    </button>
    <button class="toolbar-btn"        id="btnAlignJustify" title="Rata kiri-kanan"  aria-label="Rata kiri-kanan">
        <i class="bi bi-justify"></i>
    </button>

    <div class="toolbar-divider"></div>

    {{-- Lists --}}
    <button class="toolbar-btn" id="btnBulletList" title="Daftar butir"  aria-label="Daftar butir">
        <i class="bi bi-list-ul"></i>
    </button>
    <button class="toolbar-btn" id="btnNumberList" title="Daftar angka"  aria-label="Daftar angka">
        <i class="bi bi-list-ol"></i>
    </button>

    <div class="toolbar-divider"></div>

    {{-- Link / Image --}}
    <button class="toolbar-btn" id="btnInsertLink"  title="Sisipkan tautan (Ctrl+K)" aria-label="Tautan">
        <i class="bi bi-link-45deg"></i>
    </button>
    <button class="toolbar-btn" id="btnInsertImage" title="Sisipkan gambar (belum tersedia)" aria-label="Gambar" disabled>
        <i class="bi bi-image"></i>
    </button>

    {{-- Spacer --}}
    <div class="ms-auto d-flex align-items-center gap-1">
        <div class="toolbar-divider"></div>
        {{-- Delete / Trash --}}
        @isset($document)
        <button class="toolbar-btn text-danger" id="btnTrashDoc"
                data-bs-toggle="modal" data-bs-target="#deleteDocModal"
                title="Pindahkan ke sampah" aria-label="Hapus dokumen">
            <i class="bi bi-trash"></i>
        </button>
        @endisset
    </div>

</div>
