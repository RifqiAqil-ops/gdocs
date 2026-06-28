<x-guest-layout>
    <div class="auth-card">
        {{-- Logo --}}
        <div class="auth-logo">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 48 48">
                <path fill="#2196F3" d="M37 45H11c-1.7 0-3-1.3-3-3V6c0-1.7 1.3-3 3-3h19l10 10v29c0 1.7-1.3 3-3 3z"/>
                <path fill="#BBDEFB" d="M40 13H30V3z"/>
                <path fill="#E3F2FD" d="M15 23h18v2H15zm0 4h18v2H15zm0 4h12v2H15z"/>
            </svg>
        </div>
        <h1 class="auth-title">Masuk</h1>
        <p class="auth-subtitle">ke Real-Time Productivity Apps</p>

        {{-- Session Status --}}
        @if (session('status'))
            <div class="alert alert-success mb-3" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan email Anda"
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password Anda"
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Remember Me --}}
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                <label class="form-check-label text-google-grey" for="remember_me">
                    Ingat saya
                </label>
            </div>

            {{-- Actions --}}
            <div class="d-flex align-items-center justify-content-between mt-4">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-google-blue text-decoration-none" style="font-size:13px">
                        Lupa password?
                    </a>
                @endif
                <button type="submit" class="btn btn-google-primary ms-auto">
                    Masuk
                </button>
            </div>
        </form>

        <hr class="auth-divider">

        <p class="text-center mb-0" style="font-size:13px; color:#5f6368">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-google-blue text-decoration-none fw-500">Daftar sekarang</a>
        </p>
    </div>
</x-guest-layout>
