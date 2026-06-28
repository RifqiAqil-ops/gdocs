<x-guest-layout>
    <div class="auth-card">
        <div class="auth-logo">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 48 48">
                <path fill="#2196F3" d="M37 45H11c-1.7 0-3-1.3-3-3V6c0-1.7 1.3-3 3-3h19l10 10v29c0 1.7-1.3 3-3 3z"/>
                <path fill="#BBDEFB" d="M40 13H30V3z"/>
                <path fill="#E3F2FD" d="M15 23h18v2H15zm0 4h18v2H15zm0 4h12v2H15z"/>
            </svg>
        </div>
        <h1 class="auth-title">Konfirmasi Password</h1>
        <p class="auth-subtitle">
            Ini adalah area aman. Konfirmasi password Anda sebelum melanjutkan.
        </p>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required
                    autocomplete="current-password"
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-google-primary w-100">
                Konfirmasi
            </button>
        </form>
    </div>
</x-guest-layout>
