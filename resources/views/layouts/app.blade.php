<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Real-Time Productivity Apps'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>

    {{-- ======================================================
         Navbar: Google Docs Home style
         Digunakan di Dashboard, Profile, dan halaman umum.
         Editor punya navbar sendiri (layouts/editor.blade.php)
         ====================================================== --}}
    <nav class="gdocs-navbar">

        {{-- Logo --}}
        <a href="{{ route('dashboard') }}" class="brand-wrap">
            <x-app-logo width="30" height="30" />
            <span class="brand-name d-none d-sm-inline">Docs</span>
        </a>

        {{-- Search --}}
        <div class="navbar-search d-none d-md-block">
            <div class="search-wrap">
                <span class="search-icon"><i class="bi bi-search"></i></span>
                <input
                    type="text"
                    class="search-input"
                    placeholder="Cari dokumen..."
                    aria-label="Cari dokumen"
                >
            </div>
        </div>

        {{-- Right actions --}}
        <div class="ms-auto d-flex align-items-center gap-1">

            {{-- Notification icon --}}
            <button class="navbar-icon-btn" title="Notifikasi" aria-label="Notifikasi" disabled>
                <i class="bi bi-bell"></i>
            </button>

            {{-- Apps grid icon --}}
            <button class="navbar-icon-btn d-none d-sm-inline-flex" title="Aplikasi Google" aria-label="Aplikasi" disabled>
                <i class="bi bi-grid-3x3-gap"></i>
            </button>

            {{-- User avatar dropdown --}}
            <div class="user-dropdown dropdown ms-1">
                <button
                    class="user-avatar"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-label="Menu akun"
                >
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
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person me-2"></i> Profil Saya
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

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="container-fluid px-4 mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
    @if (session('error'))
        <div class="container-fluid px-4 mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <main>{{ $slot }}</main>

    @stack('scripts')
</body>
</html>
