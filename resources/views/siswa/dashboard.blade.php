<x-app-layout>
    <x-slot name="title">Dashboard Siswa</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Portal Siswa</h1>
            <p class="page-subtitle">Selamat datang, {{ $student?->nama_lengkap ?? auth()->user()->name }}. Informasi akademik Anda.</p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 fade-in">
        <div class="stat-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Kelas Aktif</p>
                    <p style="font-size:1.5rem; font-weight:700; color:var(--text-strong); margin-top:0.25rem;">{{ $enrollment?->classroom?->nama ?? 'Belum Ditentukan' }}</p>
                </div>
                <div class="stat-card-icon" style="background:var(--success-bg);">
                    <span style="font-size:1.25rem;">🎓</span>
                </div>
            </div>
            <p style="font-size:0.75rem; color:var(--success-fg); margin-top:0.75rem;">Wali Kelas: {{ $enrollment?->classroom?->waliKelas?->nama_gelar ?? '-' }}</p>
        </div>

        <div class="stat-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">NIS / NISN</p>
                    <p style="font-size:1.25rem; font-weight:700; color:var(--text-strong); margin-top:0.25rem;">{{ $student?->nis ?? '-' }} / {{ $student?->nisn ?? '-' }}</p>
                </div>
                <div class="stat-card-icon" style="background:var(--info-bg);">
                    <span style="font-size:1.25rem;">🆔</span>
                </div>
            </div>
            <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.75rem;">Status: {{ strtoupper($student?->status ?? 'Aktif') }}</p>
        </div>

    </div>

    {{-- Detail Siswa --}}
    <div class="card mt-5 fade-in">
        <div class="card-header">
            <h2 style="font-size:1rem; font-weight:700; color:var(--text-body);">📋 Informasi Biodata Siswa</h2>
        </div>
        <div class="card-body">
            @if($student)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div style="display:flex; flex-direction:column; gap:0.25rem;">
                        <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600;">Nama Lengkap</span>
                        <span style="font-size:0.9375rem; color:var(--text-body); font-weight:600;">{{ $student->nama_lengkap }}</span>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:0.25rem;">
                        <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600;">Jenis Kelamin</span>
                        <span style="font-size:0.9375rem; color:var(--text-body);">{{ $student->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:0.25rem;">
                        <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600;">Tempat, Tanggal Lahir</span>
                        <span style="font-size:0.9375rem; color:var(--text-body);">{{ $student->tempat_lahir ?? '-' }}, {{ $student->tanggal_lahir?->translatedFormat('d F Y') ?? '-' }}</span>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:0.25rem;">
                        <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600;">Tahun Ajaran / Semester</span>
                        <span style="font-size:0.9375rem; color:var(--text-body);">{{ $enrollment?->academicYear?->nama ?? '-' }}</span>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:0.25rem;">
                        <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600;">Nama Orang Tua / Wali</span>
                        <span style="font-size:0.9375rem; color:var(--text-body);">{{ $student->nama_ayah ?? $student->nama_ibu ?? '-' }}</span>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:0.25rem;">
                        <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600;">Alamat</span>
                        <span style="font-size:0.9375rem; color:var(--text-body);">{{ $student->alamat ?? '-' }}</span>
                    </div>
                </div>
            @else
                <div style="padding:2rem; text-align:center; color:var(--text-muted);">
                    Profil siswa belum terhubung dengan akun ini. Silakan hubungi bagian tata usaha madrasah.
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
