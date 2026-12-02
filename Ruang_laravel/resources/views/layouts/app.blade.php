<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pengaduan Sekolah') - Ruang Lapor</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="32" height="32" rx="8" fill="#2563EB"/>
                        <path d="M10 9.5H17.2C19.96 9.5 21.8 11.1 21.8 13.45C21.8 15.18 20.8 16.5 19.15 17.05L22.3 22.5H19.55L16.75 17.55H12.4V22.5H10V9.5ZM12.4 11.55V15.55H16.95C18.45 15.55 19.35 14.8 19.35 13.55C19.35 12.3 18.45 11.55 16.95 11.55H12.4Z" fill="white"/>
                    </svg>
                </span>
                <span class="brand-text">Ruang<span>Lapor</span></span>
            </a>
            <nav class="nav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Dashboard</a>
                    <a href="{{ route('pengaduan.index') }}" class="{{ request()->routeIs('pengaduan.*') ? 'is-active' : '' }}">Pengaduan</a>
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.*') ? 'is-active' : '' }}">Kategori</a>
                        <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'is-active' : '' }}">Pengguna</a>
                    @endif
                    <span class="nav-user">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                    <form method="POST" action="{{ route('logout') }}" class="nav-form">
                        @csrf
                        <button type="submit" class="nav-link">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'is-active' : '' }}">Masuk</a>
                    <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'is-active' : '' }}">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container" id="main-content" tabindex="-1">
        @if (session('success'))
            <div class="flash flash-success" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="flash flash-error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-brand">
                <p class="footer-title">Ruang Lapor</p>
                <p class="footer-desc">Layanan pengaduan sekolah untuk siswa dan admin.</p>
            </div>
            <nav class="footer-nav" aria-label="Navigasi footer">
                <a href="{{ route('home') }}">Beranda</a>
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('pengaduan.index') }}">Pengaduan</a>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}">Daftar</a>
                @endauth
            </nav>
        </div>
    </footer>
</body>
</html>
