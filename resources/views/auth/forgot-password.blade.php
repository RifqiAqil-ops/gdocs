<x-guest-layout>
    <div class="auth-card">
        <div class="auth-logo">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 48 48">
                <path fill="#2196F3" d="M37 45H11c-1.7 0-3-1.3-3-3V6c0-1.7 1.3-3 3-3h19l10 10v29c0 1.7-1.3 3-3 3z"/>
                <path fill="#BBDEFB" d="M40 13H30V3z"/>
                <path fill="#E3F2FD" d="M15 23h18v2H15zm0 4h18v2H15zm0 4h12v2H15z"/>
            </svg>
        </div>
        <h1 class="auth-title">Reset Password</h1>
        <p class="auth-subtitle" style="margin-bottom:20px">
            Masukkan email Anda dan kami akan mengirimkan link reset password.
        </p>

        @if (session('status'))
            <div class="alert alert-success mb-3" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-4">
                <label for="email" class="form-label">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    required
                    autofocus
                    placeholder="Masukkan email Anda"
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-google-primary w-100">
                Kirim Link Reset Password
            </button>
        </form>

        <hr class="auth-divider">

        <p class="text-center mb-0" style="font-size:13px; color:#5f6368">
            <a href="{{ route('login') }}" class="text-google-blue text-decoration-none">
                ← Kembali ke Login
            </a>
        </p>
    </div>
</x-guest-layout>
