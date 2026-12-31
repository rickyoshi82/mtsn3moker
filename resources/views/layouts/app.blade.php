<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name') }} — CoreSys Matsanega</title>
    <meta name="description" content="{{ $description ?? 'Sistem Manajemen Madrasah' }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-mtsn-3-180.png') }}">

    @include('layouts.partials.theme-init')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">

    {{-- Sidebar Overlay (mobile) --}}
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        {{-- Logo & Nama Madrasah --}}
        <div class="sidebar-brand" style="padding: 1.5rem 1.25rem; border-bottom: 1px solid oklch(0.22 0.03 240);">
            <div style="display:flex; align-items:center; gap:0.75rem;">
                <div style="width:2.75rem; height:2.75rem; background:var(--surface-card); border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0; padding:0.1875rem; box-shadow:0 1px 3px rgba(0,0,0,0.25);">
                    <img src="{{ asset('images/logo-mtsn-3.png') }}" alt="Logo MTsN 3 Mojokerto" style="width:100%; height:100%; object-fit:contain;">
                </div>
                <div style="min-width:0;">
                    <div style="font-size:0.8125rem; font-weight:700; color:white; line-height:1.2; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                        {{ config('app.name', 'CoreSys Matsanega') }}
                    </div>
                    <div style="font-size:0.7rem; color:var(--text-muted); margin-top:0.125rem;">
                        {{ auth()->user()->role_label }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Navigasi --}}
        <nav class="sidebar-nav">
            @auth
                @if(auth()->user()->isAdmin())
                    @include('layouts.partials.sidebar-admin')
                @elseif(auth()->user()->isKepalaMadrasah())
                    @include('layouts.partials.sidebar-kepala-madrasah')
                @elseif(auth()->user()->isGuru())
                    @include('layouts.partials.sidebar-guru')
                @elseif(auth()->user()->isTendik())
                    @include('layouts.partials.sidebar-tendik')
                @elseif(auth()->user()->isSiswa())
                    @include('layouts.partials.sidebar-siswa')
                @elseif(auth()->user()->isCalonSiswa())
                    @include('layouts.partials.sidebar-calon-siswa')
                @endif
            @endauth
        </nav>
    </aside>

    {{-- Main Content --}}
    <div class="main-content">
        {{-- Topbar --}}
        <header class="topbar">
            {{-- Hamburger (mobile) --}}
            <button onclick="openSidebar()" style="display:none; background:none; border:none; cursor:pointer; padding:0.375rem; border-radius:0.5rem; color:var(--text-muted);" id="hamburgerBtn">
                <svg style="width:1.25rem;height:1.25rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            {{-- Page Breadcrumb --}}
            <div style="flex:1; min-width:0;">
                @isset($header)
                    {{ $header }}
                @endisset
            </div>

            {{-- Right actions --}}
            <div style="display:flex; align-items:center; gap:1rem; flex-shrink:0;">
                {{-- Waktu & Tanggal --}}
                <div style="font-size:0.8125rem; color:var(--text-muted); display:none;" id="clockDisplay">
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>

                {{-- Pengalih mode gelap --}}
                <x-theme-toggle />

                {{-- Profile & Logout Interactive Dropdown --}}
                <div x-data="{ open: false }" @click.outside="open = false" style="position:relative;">
                    <button @click="open = !open" type="button" class="account-trigger" :class="{ 'is-open': open }" aria-haspopup="true" :aria-expanded="open ? 'true' : 'false'" title="{{ auth()->user()->name }} — {{ auth()->user()->role_label }}">
                        <span class="account-avatar" aria-hidden="true">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="account-meta">
                            <span class="account-trigger-name">{{ auth()->user()->name }}</span>
                            <span class="account-role">{{ auth()->user()->role_label }}</span>
                        </span>
                        <span class="account-chevron" :class="{ 'is-open': open }" aria-hidden="true">
                            <svg style="width:0.875rem; height:0.875rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </button>

                    {{-- Dropdown Menu --}}
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="scale-95 -translate-y-1"
                         x-transition:enter-end="scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="scale-100 translate-y-0"
                         x-transition:leave-end="scale-95 -translate-y-1"
                         class="account-dropdown"
                         style="display:none;">

                        {{-- User Header inside Dropdown --}}
                        <div style="padding:1rem; border-bottom:1px solid var(--border-subtle); background:var(--surface-muted);">
                            <p style="font-size:0.875rem; font-weight:700; color:var(--text-strong); line-height:1.2;">{{ auth()->user()->name }}</p>
                            <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">{{ auth()->user()->email }}</p>
                            <div style="margin-top:0.5rem;">
                                <span class="badge" style="background:var(--success-bg); color:var(--success-fg); font-size:0.6875rem;">
                                    {{ auth()->user()->role_label }}
                                </span>
                            </div>
                        </div>

                        {{-- Menu Links --}}
                        <div style="padding:0.5rem 0;">
                            <a href="{{ route(auth()->user()->dashboardRoute()) }}" style="display:flex; align-items:center; gap:0.625rem; padding:0.625rem 1rem; font-size:0.8125rem; font-weight:500; color:var(--text-body); text-decoration:none; transition:background 0.15s;" onmouseover="this.style.background='var(--surface-hover)'" onmouseout="this.style.background='transparent'">
                                <svg style="width:1rem;height:1rem;color:var(--text-muted);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                <span>Dashboard</span>
                            </a>

                            <a href="{{ route('profile.edit') }}" style="display:flex; align-items:center; gap:0.625rem; padding:0.625rem 1rem; font-size:0.8125rem; font-weight:500; color:var(--text-body); text-decoration:none; transition:background 0.15s;" onmouseover="this.style.background='var(--surface-hover)'" onmouseout="this.style.background='transparent'">
                                <svg style="width:1rem;height:1rem;color:var(--text-muted);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Pengaturan Profil</span>
                            </a>
                        </div>

                        {{-- Sesi login berjalan di URL bertoken --}}
                        @if(app(\App\Services\SessionTokenService::class)->isEnabled())
                            <div style="border-top:1px solid var(--border-subtle); padding:0.75rem 1rem;">
                                <p style="font-size:0.75rem; font-weight:700; color:var(--text-body);">Sesi Login</p>
                                <p style="font-size:0.6875rem; line-height:1.5; color:var(--text-muted); margin-top:0.125rem;">
                                    Buka sesi baru di tab lain untuk login sebagai pengguna berbeda.
                                </p>
                                <a href="{{ route('session.new') }}" target="_blank" rel="noopener" style="display:inline-flex; align-items:center; gap:0.375rem; margin-top:0.5rem; padding:0.25rem 0.5rem; border-radius:9999px; font-size:0.6875rem; font-weight:600; color:var(--text-secondary); background:var(--surface-card); border:1px solid var(--border-strong); text-decoration:none;">
                                    <svg style="width:0.75rem;height:0.75rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    Buka sesi login baru
                                </a>
                            </div>
                        @endif

                        {{-- Logout in Dropdown --}}
                        <div style="border-top:1px solid var(--border-subtle); padding:0.5rem 0;">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" style="width:100%; display:flex; align-items:center; gap:0.625rem; padding:0.625rem 1rem; font-size:0.8125rem; font-weight:600; color:var(--danger-fg); background:none; border:none; text-align:left; cursor:pointer; transition:background 0.15s;" onmouseover="this.style.background='var(--danger-bg)'" onmouseout="this.style.background='transparent'">
                                    <svg style="width:1rem;height:1rem;color:var(--danger-fg);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    <span>Keluar (Logout)</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div style="padding: 0 1.5rem; margin-top:1rem;">
                <div class="alert alert-success fade-in">
                    <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div style="padding: 0 1.5rem; margin-top:1rem;">
                <div class="alert alert-error fade-in">
                    <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        {{-- Page Content --}}
        <main style="padding: 1.5rem; padding-top: 1.25rem;">
            {{ $slot }}
        </main>
    </div>

    <script>
        function openSidebar() {
            document.getElementById('sidebar').classList.add('open');
            document.getElementById('sidebarOverlay').classList.add('open');
        }

        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('open');
        }

        // Tampilkan tombol hamburger di mobile
        function checkViewport() {
            const btn = document.getElementById('hamburgerBtn');
            const clock = document.getElementById('clockDisplay');
            if (window.innerWidth <= 1024) {
                btn.style.display = 'flex';
            } else {
                btn.style.display = 'none';
                clock.style.display = 'block';
                closeSidebar();
            }
        }

        window.addEventListener('resize', checkViewport);
        checkViewport();
    </script>

    @stack('scripts')
</body>
</html>
