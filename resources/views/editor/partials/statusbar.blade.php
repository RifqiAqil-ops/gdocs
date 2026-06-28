<div class="editor-statusbar" id="editorStatusbar" role="status" aria-live="polite">

    {{-- Connection status --}}
    <div class="status-item" title="Status koneksi WebSocket">
        <span class="status-dot" id="statusDot"
              style="background-color:#fbbc04; transition: background-color .3s"></span>
        <span id="statusLabel" style="font-size:12px">Menghubungkan...</span>
    </div>

    <div class="toolbar-divider" style="height:14px; margin:0 6px"></div>

    {{-- Word count --}}
    <div class="status-item">
        <i class="bi bi-fonts" style="font-size:13px; color:#5f6368"></i>
        <span style="font-size:12px">Kata: <strong id="wordCount">0</strong></span>
    </div>

    {{-- Char count --}}
    <div class="status-item">
        <i class="bi bi-text-paragraph" style="font-size:13px; color:#5f6368"></i>
        <span style="font-size:12px">Karakter: <strong id="charCount">0</strong></span>
    </div>

    {{-- Debug info (sementara) --}}
    <div class="ms-auto status-item" id="wsDebug" style="font-size:11px; color:#5f6368; max-width:300px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap">
        WS: <span id="wsDebugText">connecting...</span>
    </div>

</div>

<script>
// Tampilkan info WS dari JS (nilai sudah di-bake saat npm run build)
document.addEventListener('DOMContentLoaded', function() {
    if (window.Echo && window.Echo.connector && window.Echo.connector.pusher) {
        var opts = window.Echo.connector.options;
        var host = opts.wsHost || '?';
        var port = opts.wsPort || '?';
        document.getElementById('wsDebugText').textContent = host + ':' + port;
    }
});

// Tangkap error WebSocket
window.addEventListener('error', function(e) {
    var el = document.getElementById('wsDebugText');
    if (el) { el.textContent = 'ERR: ' + e.message; el.style.color = '#d93025'; }
});

// Override console.error
const _origError = console.error.bind(console);
console.error = function(...args) {
    _origError(...args);
    const msg = args.map(a => typeof a === 'object' ? JSON.stringify(a) : String(a)).join(' ');
    if (msg.toLowerCase().includes('pusher') || msg.toLowerCase().includes('websocket') || msg.toLowerCase().includes('echo')) {
        var el = document.getElementById('wsDebugText');
        if (el) { el.textContent = msg.substring(0, 80); el.style.color = '#d93025'; }
    }
};
</script>
