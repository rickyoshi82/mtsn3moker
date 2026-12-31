{{-- Sidebar Guru: menu fitur mengikuti hak akses role yang diatur admin. --}}
<div class="sidebar-section-title">Dashboard</div>
<a href="{{ route('guru.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
    <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
    Beranda
</a>

@include('layouts.partials.sidebar-admin-features')
