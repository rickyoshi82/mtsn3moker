<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'PPDB' }} — {{ config('app.name', 'CoreSys Matsanega') }}</title>
    <meta name="description" content="Pendaftaran Peserta Didik Baru MTs Negeri 3 Mojokerto">

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-mtsn-3-180.png') }}">

    @include('layouts.partials.theme-init')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased" style="background:var(--surface-page); min-height:100vh; display:flex; flex-direction:column;">

    <header style="background:var(--surface-card); border-bottom:1px solid var(--border-subtle); position:sticky; top:0; z-index:20;">
        <div style="max-width:72rem; margin:0 auto; padding:0.75rem 1.5rem; display:flex; align-items:center; justify-content:space-between; gap:1rem;">
            <a href="{{ route('ppdb.landing') }}" style="display:flex; align-items:center; gap:0.75rem; text-decoration:none; min-width:0;">
                <img src="{{ asset('images/logo-mtsn-3.png') }}" alt="Logo MTsN 3 Mojokerto" style="width:2.75rem; height:2.75rem; object-fit:contain;">
                <span style="min-width:0;">
                    <span style="display:block; font-size:0.9375rem; font-weight:700; color:var(--text-strong); line-height:1.2;">PPDB {{ config('app.name', 'CoreSys Matsanega') }}</span>
                    <span style="display:block; font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Penerimaan Peserta Didik Baru</span>
                </span>
            </a>

            <nav style="display:flex; align-items:center; gap:0.75rem; flex-wrap:wrap; justify-content:flex-end;">
                <x-theme-toggle />
                <a href="{{ route('ppdb.landing') }}" class="btn btn-secondary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Beranda</a>
                <a href="{{ route('ppdb.landing') }}#live-score" class="btn btn-secondary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Live Score</a>
                @auth
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="btn btn-primary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Masuk</a>
                    <a href="{{ route('ppdb.register') }}" class="btn btn-primary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Daftar Sekarang</a>
                @endauth
            </nav>
        </div>
    </header>

    <main style="flex:1; width:100%;">
        {{ $slot }}
    </main>

    <footer style="background:var(--surface-card); border-top:1px solid var(--border-subtle); margin-top:2rem;">
        <div style="max-width:72rem; margin:0 auto; padding:1.25rem 1.5rem; font-size:0.75rem; color:var(--text-muted); display:flex; flex-wrap:wrap; gap:0.5rem; justify-content:space-between;">
            <span>&copy; {{ now()->year }} {{ config('app.name', 'CoreSys Matsanega') }}. Seluruh hak cipta dilindungi.</span>
            <span>Panitia PPDB MTs Negeri 3 Mojokerto</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
