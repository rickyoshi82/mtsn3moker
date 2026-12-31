<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Beranda' }} — {{ $brand ?? config('app.name', 'CoreSys Matsanega') }}</title>
    <meta name="description" content="{{ $description ?? 'Informasi madrasah dan penerimaan peserta didik baru.' }}">

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-mtsn-3-180.png') }}">

    @include('layouts.partials.theme-init')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="landing-body antialiased">

    <header class="landing-nav" x-data="{ open: false }">
        <div class="landing-container landing-nav-inner">
            <a href="{{ route('home') }}" class="landing-brand">
                <span class="landing-brand-mark">
                    <img src="{{ asset('images/logo-mtsn-3.png') }}" alt="Logo {{ $brand ?? config('app.name') }}">
                </span>
                <span class="landing-brand-text">
                    <strong>{{ $brand ?? config('app.name', 'CoreSys Matsanega') }}</strong>
                    <small>Madrasah Islami &amp; Berprestasi</small>
                </span>
            </a>

            <nav class="landing-nav-links" aria-label="Navigasi beranda">
                <a href="{{ route('home') }}#beranda" class="landing-nav-link">Beranda</a>
                <a href="{{ route('home') }}#tentang" class="landing-nav-link">Tentang</a>
                <a href="{{ route('home') }}#berita" class="landing-nav-link">Berita</a>
                <a href="{{ route('home') }}#ppdb" class="landing-nav-link">PPDB</a>
                <a href="{{ route('home') }}#kontak" class="landing-nav-link">Kontak</a>
            </nav>

            <div class="landing-nav-actions">
                <x-theme-toggle />

                @auth
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="landing-btn landing-btn-primary landing-btn-sm">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="landing-btn landing-btn-outline landing-btn-sm">Masuk</a>
                    <a href="{{ route('ppdb.register') }}" class="landing-btn landing-btn-primary landing-btn-sm">Daftar PPDB</a>
                @endauth

                <button type="button" class="landing-menu-toggle" @click="open = !open" :aria-expanded="open ? 'true' : 'false'" aria-label="Buka menu navigasi">
                    <svg style="width:1.25rem;height:1.25rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="landing-mobile-menu" x-show="open" x-cloak>
            <a href="{{ route('home') }}#beranda" class="landing-nav-link" @click="open = false">Beranda</a>
            <a href="{{ route('home') }}#tentang" class="landing-nav-link" @click="open = false">Tentang</a>
            <a href="{{ route('home') }}#berita" class="landing-nav-link" @click="open = false">Berita</a>
            <a href="{{ route('home') }}#ppdb" class="landing-nav-link" @click="open = false">PPDB</a>
            <a href="{{ route('home') }}#kontak" class="landing-nav-link" @click="open = false">Kontak</a>

            <div class="landing-mobile-actions">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="landing-btn landing-btn-primary landing-btn-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="landing-btn landing-btn-outline landing-btn-sm">Masuk</a>
                    <a href="{{ route('ppdb.register') }}" class="landing-btn landing-btn-primary landing-btn-sm">Daftar PPDB</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="landing-footer">
        <div class="landing-container">
            <div class="landing-footer-grid">
                <div>
                    <a href="{{ route('home') }}" class="landing-footer-brand">
                        <img src="{{ asset('images/logo-mtsn-3.png') }}" alt="Logo {{ $brand ?? config('app.name') }}">
                        <span>
                            <strong>{{ $brand ?? config('app.name', 'CoreSys Matsanega') }}</strong>
                            <small>Madrasah Islami &amp; Berprestasi</small>
                        </span>
                    </a>
                    <p class="landing-footer-text">
                        {{ $tagline ?? 'Membangun generasi Qurani yang cerdas, berakhlak mulia, dan siap berkarya.' }}
                    </p>
                </div>

                <div>
                    <h3>Jelajahi</h3>
                    <nav class="landing-footer-links" aria-label="Navigasi footer">
                        <a href="{{ route('home') }}#tentang">Tentang Madrasah</a>
                        <a href="{{ route('berita.index') }}">Portal Berita</a>
                        <a href="{{ route('home') }}#kontak">Kontak &amp; Lokasi</a>
                    </nav>
                </div>

                <div>
                    <h3>Portal</h3>
                    <nav class="landing-footer-links" aria-label="Tautan portal">
                        <a href="{{ route('ppdb.landing') }}">Informasi PPDB</a>
                        <a href="{{ route('ppdb.register') }}">Pendaftaran Online</a>
                        @auth
                            <a href="{{ route(auth()->user()->dashboardRoute()) }}">Dashboard Saya</a>
                        @else
                            <a href="{{ route('login') }}">Masuk ke Sistem</a>
                        @endauth
                    </nav>
                </div>
            </div>

            <div class="landing-footer-bottom">
                <span>&copy; {{ now()->year }} {{ $brand ?? config('app.name', 'CoreSys Matsanega') }}. Seluruh hak cipta dilindungi.</span>
                <span>Beranda resmi madrasah</span>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
