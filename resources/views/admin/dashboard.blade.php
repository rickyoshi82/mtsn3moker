<x-app-layout>
    <x-slot name="title">Dashboard Admin</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Dashboard Admin</h1>
            <p class="page-subtitle">Selamat datang, {{ auth()->user()->name }}. Pantau kondisi madrasah di sini.</p>
        </div>
    </x-slot>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 fade-in">

        <div class="stat-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Total Siswa Aktif</p>
                    <p style="font-size:2rem; font-weight:700; color:var(--text-strong); margin-top:0.25rem; line-height:1;">{{ number_format($stats['total_siswa']) }}</p>
                </div>
                <div class="stat-card-icon" style="background:var(--success-bg);">
                    <span style="font-size:1.25rem;">🎓</span>
                </div>
            </div>
            <p style="font-size:0.75rem; color:var(--success-fg); margin-top:0.75rem;">Siswa terdaftar & aktif</p>
        </div>

        <div class="stat-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Total Guru</p>
                    <p style="font-size:2rem; font-weight:700; color:var(--text-strong); margin-top:0.25rem; line-height:1;">{{ number_format($stats['total_guru']) }}</p>
                </div>
                <div class="stat-card-icon" style="background:var(--info-bg);">
                    <span style="font-size:1.25rem;">👨‍🏫</span>
                </div>
            </div>
            <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.75rem;">Guru aktif</p>
        </div>

        <div class="stat-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Total Tendik</p>
                    <p style="font-size:2rem; font-weight:700; color:var(--text-strong); margin-top:0.25rem; line-height:1;">{{ number_format($stats['total_tendik']) }}</p>
                </div>
                <div class="stat-card-icon" style="background:var(--warning-bg);">
                    <span style="font-size:1.25rem;">🏢</span>
                </div>
            </div>
            <p style="font-size:0.75rem; color:var(--warning-fg); margin-top:0.75rem;">Tenaga kependidikan aktif</p>
        </div>

        <div class="stat-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Total Pengguna</p>
                    <p style="font-size:2rem; font-weight:700; color:var(--text-strong); margin-top:0.25rem; line-height:1;">{{ number_format($stats['total_users']) }}</p>
                </div>
                <div class="stat-card-icon" style="background:var(--info-bg);">
                    <span style="font-size:1.25rem;">👥</span>
                </div>
            </div>
            <p style="font-size:0.75rem; color:var(--info-fg); margin-top:0.75rem;">Semua pengguna aktif</p>
        </div>
    </div>

    {{-- Fase Pengembangan --}}
    <div class="card mt-5 fade-in">
        <div class="card-header">
            <h2 style="font-size:1rem; font-weight:700; color:var(--text-body);">🚀 Roadmap Pengembangan</h2>
        </div>
        <div class="card-body">
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:1rem;">
                @foreach([
                    ['fase' => '1', 'judul' => 'Fondasi', 'status' => 'selesai', 'isi' => 'Autentikasi, role/permission, layout, dashboard'],
                    ['fase' => '2', 'judul' => 'Administrasi', 'status' => 'selesai', 'isi' => 'Data siswa, guru, tendik, kelas, tahun ajaran'],
                    ['fase' => '3', 'judul' => 'PPDB', 'status' => 'selesai', 'isi' => 'Pendaftaran, tes akademik, kelulusan, dan daftar ulang'],
                    ['fase' => '4', 'judul' => 'Hardening', 'status' => 'akan datang', 'isi' => 'Audit, testing, deployment, backup'],
                ] as $item)
                <div style="padding:1rem; border-radius:0.75rem; border:1px solid {{ $item['status'] === 'selesai' ? 'var(--success-border)' : ($item['status'] === 'berikutnya' ? 'var(--info-border)' : 'var(--border-default)') }}; background:{{ $item['status'] === 'selesai' ? 'var(--success-bg)' : ($item['status'] === 'berikutnya' ? 'var(--info-bg)' : 'var(--surface-muted)') }};">
                    <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.5rem;">
                        <span style="font-size:0.7rem; font-weight:700; padding:0.2rem 0.5rem; border-radius:0.375rem; background:{{ $item['status'] === 'selesai' ? 'oklch(0.60 0.20 160)' : ($item['status'] === 'berikutnya' ? 'oklch(0.55 0.18 240)' : 'oklch(0.55 0.02 240)') }}; color:white;">Fase {{ $item['fase'] }}</span>
                        @if($item['status'] === 'selesai')
                            <span style="font-size:0.75rem; color:var(--success-fg);">✓ Selesai</span>
                        @elseif($item['status'] === 'berikutnya')
                            <span style="font-size:0.75rem; color:var(--info-fg);">→ Berikutnya</span>
                        @endif
                    </div>
                    <p style="font-size:0.875rem; font-weight:700; color:var(--text-body);">{{ $item['judul'] }}</p>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">{{ $item['isi'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
