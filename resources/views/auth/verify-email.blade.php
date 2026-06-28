<x-guest-layout>
    <div class="auth-card">
        <div class="auth-logo">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 48 48">
                <path fill="#2196F3" d="M37 45H11c-1.7 0-3-1.3-3-3V6c0-1.7 1.3-3 3-3h19l10 10v29c0 1.7-1.3 3-3 3z"/>
                <path fill="#BBDEFB" d="M40 13H30V3z"/>
                <path fill="#E3F2FD" d="M15 23h18v2H15zm0 4h18v2H15zm0 4h12v2H15z"/>
            </svg>
        </div>
        <h1 class="auth-title">Verifikasi Email</h1>
        <p class="auth-subtitle">
            Terima kasih sudah mendaftar! Silakan verifikasi email Anda dengan mengklik link yang kami kirim.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success mb-3" role="alert">
                Link verifikasi baru telah dikirim ke email Anda.
            </div>
        @endif

        <div class="d-flex flex-column gap-2">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-google-primary w-100">
                    Kirim Ulang Email Verifikasi
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-google-secondary w-100">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
