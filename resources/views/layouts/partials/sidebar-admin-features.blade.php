{{-- Menu fitur administrasi berbasis hak akses (RBAC). --}}
@php
    $featureUser = auth()->user();
    $featurePermissions = $featureUser->permissionKeys();
    $canFeature = fn (string $permission): bool => $featureUser->isAdmin() || in_array($permission, $featurePermissions, true);
    $canManagePpdbFeature = $canFeature('ppdb.manage') && $featureUser->canManagePpdb();
@endphp

@if($canFeature('users.manage') || $featureUser->isAdmin())
    <div class="sidebar-section-title">Pengguna</div>
    @if($canFeature('users.manage'))
        <a href="{{ route('admin.users.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            Manajemen Pengguna
        </a>
    @endif
    @if($featureUser->isAdmin())
        <a href="{{ route('admin.role-permissions.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.role-permissions*') ? 'active' : '' }}">
            <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            Hak Akses
        </a>
    @endif
@endif

@if($canFeature('students.manage') || $canFeature('employees.manage') || $canFeature('academic.manage') || $canFeature('classrooms.manage') || $canFeature('enrollments.manage'))
    <div class="sidebar-section-title">Administrasi</div>
    @if($canFeature('students.manage'))
        <a href="{{ route('admin.students.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.students*') ? 'active' : '' }}">
            <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Data Siswa
        </a>
    @endif
    @if($canFeature('employees.manage'))
        <a href="{{ route('admin.employees.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.employees*') ? 'active' : '' }}">
            <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Guru &amp; Tendik
        </a>
    @endif
    @if($canFeature('academic.manage'))
        <a href="{{ route('admin.academic-years.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.academic-years*') || request()->routeIs('admin.semesters*') ? 'active' : '' }}">
            <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Tahun Ajaran &amp; Semester
        </a>
    @endif
    @if($canFeature('classrooms.manage'))
        <a href="{{ route('admin.classrooms.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.classrooms*') ? 'active' : '' }}">
            <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            Kelas &amp; Rombel
        </a>
    @endif
    @if($canFeature('enrollments.manage'))
        <a href="{{ route('admin.enrollments.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.enrollments*') ? 'active' : '' }}">
            <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            Penempatan Siswa
        </a>
    @endif
@endif

@if($canManagePpdbFeature || $canFeature('ppdb.committees.manage'))
    <div class="sidebar-section-title">PPDB</div>
    @if($canManagePpdbFeature)
        <a href="{{ route('ppdb.manage.registrations.index') }}" class="sidebar-nav-link {{ request()->routeIs('ppdb.manage.*') ? 'active' : '' }}">
            <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Kelola PPDB
        </a>
    @endif
    @if($canFeature('ppdb.committees.manage'))
        <a href="{{ route('admin.ppdb-committees.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.ppdb-committees*') ? 'active' : '' }}">
            <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Panitia PPDB
        </a>
    @endif
@endif

@if($canFeature('landing.manage'))
    <div class="sidebar-section-title">Pengaturan</div>
    <a href="{{ route('admin.landing-page.edit') }}" class="sidebar-nav-link {{ request()->routeIs('admin.landing-page*') || request()->routeIs('admin.berita*') ? 'active' : '' }}">
        <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a2 2 0 012-2h12a2 2 0 012 2v9H4V5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2 19h20M9 19v-2.5a1 1 0 011-1h4a1 1 0 011 1V19"/></svg>
        Kelola Beranda
    </a>
@endif
