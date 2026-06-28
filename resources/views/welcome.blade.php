<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Real-Time Productivity Apps') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    {{-- Navbar Guest --}}
    <nav class="gdocs-navbar">
        <div class="d-flex align-items-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 48 48">
                <path fill="#2196F3" d="M37 45H11c-1.7 0-3-1.3-3-3V6c0-1.7 1.3-3 3-3h19l10 10v29c0 1.7-1.3 3-3 3z"/>
                <path fill="#BBDEFB" d="M40 13H30V3z"/>
                <path fill="#E3F2FD" d="M15 23h18v2H15zm0 4h18v2H15zm0 4h12v2H15z"/>
            </svg>
            <span class="navbar-brand-text ms-2">
                <span>Real-Time Productivity Apps</span>
            </span>
        </div>

        <div class="ms-auto d-flex align-items-center gap-2">
            <a href="{{ route('login') }}" class="btn btn-google-secondary">
                Masuk
            </a>
            <a href="{{ route('register') }}" class="btn btn-google-primary">
                Daftar Gratis
            </a>
        </div>
    </nav>

    {{-- Hero --}}
    <div class="welcome-hero">
        <div class="text-center px-3">
            <div class="mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="72" height="72" viewBox="0 0 48 48">
                    <path fill="#2196F3" d="M37 45H11c-1.7 0-3-1.3-3-3V6c0-1.7 1.3-3 3-3h19l10 10v29c0 1.7-1.3 3-3 3z"/>
                    <path fill="#BBDEFB" d="M40 13H30V3z"/>
                    <path fill="#E3F2FD" d="M15 23h18v2H15zm0 4h18v2H15zm0 4h12v2H15z"/>
                </svg>
            </div>

            <h1>Kolaborasi Dokumen<br>Secara Real-Time</h1>

            <p>
                Edit dokumen bersama tim Anda secara bersamaan.<br>
                Perubahan langsung terlihat tanpa perlu refresh halaman.
            </p>

            <div class="d-flex gap-3 justify-content-center flex-wrap">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-google-primary btn-lg px-5">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-google-primary btn-lg px-5">
                        Mulai Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-google-secondary btn-lg px-5">
                        Masuk
                    </a>
                @endauth
            </div>

            <div class="mt-5 d-flex gap-5 justify-content-center flex-wrap">
                <div class="text-center">
                    <div style="font-size:28px; color:#1a73e8">⚡</div>
                    <div style="font-weight:600; color:#202124; font-size:14px; margin-top:6px">Real-Time</div>
                    <div style="font-size:13px; color:#5f6368">Perubahan langsung terlihat</div>
                </div>
                <div class="text-center">
                    <div style="font-size:28px; color:#1a73e8">👥</div>
                    <div style="font-weight:600; color:#202124; font-size:14px; margin-top:6px">Kolaboratif</div>
                    <div style="font-size:13px; color:#5f6368">Edit bersama tim</div>
                </div>
                <div class="text-center">
                    <div style="font-size:28px; color:#1a73e8">💾</div>
                    <div style="font-weight:600; color:#202124; font-size:14px; margin-top:6px">Auto Save</div>
                    <div style="font-size:13px; color:#5f6368">Tersimpan otomatis</div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
