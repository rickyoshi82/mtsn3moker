{{-- Sidebar Calon Siswa --}}
@php
    $calonSiswaPermissions = auth()->user()->permissionKeys();
    $canCalonSiswaExams = in_array('calon-siswa.exams', $calonSiswaPermissions, true);
@endphp

<a href="{{ route('calon-siswa.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('calon-siswa.dashboard') ? 'active' : '' }}">
    <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
    Beranda
</a>

@if($canCalonSiswaExams)
    <div class="sidebar-section-title">PPDB</div>
    <a href="{{ route('calon-siswa.exams.index') }}" class="sidebar-nav-link {{ request()->routeIs('calon-siswa.exams*') ? 'active' : '' }}">
        <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
        Tes Akademik
    </a>
@endif

@include('layouts.partials.sidebar-admin-features')
