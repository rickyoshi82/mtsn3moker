<x-app-layout>
    <x-slot name="title">Dashboard Tendik</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Dashboard Tenaga Kependidikan</h1>
            <p class="page-subtitle">Selamat datang, {{ auth()->user()->name }}. Ruang kerja administrasi madrasah.</p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 fade-in">
        <div class="stat-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Status Tendik</p>
                    <p style="font-size:1.5rem; font-weight:700; color:var(--text-strong); margin-top:0.25rem;">Staff Aktif</p>
                </div>
                <div class="stat-card-icon" style="background:var(--warning-bg);">
                    <span style="font-size:1.25rem;">🏢</span>
                </div>
            </div>
            <p style="font-size:0.75rem; color:var(--warning-fg); margin-top:0.75rem;">Administrasi operasional</p>
        </div>

        <div class="stat-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Akses Modul</p>
                    <p style="font-size:1.5rem; font-weight:700; color:var(--text-strong); margin-top:0.25rem;">Sesuai Penugasan</p>
                </div>
                <div class="stat-card-icon" style="background:var(--success-bg);">
                    <span style="font-size:1.25rem;">📋</span>
                </div>
            </div>
            <p style="font-size:0.75rem; color:var(--success-fg); margin-top:0.75rem;">Hak akses diatur oleh Admin</p>
        </div>
    </div>

    <div class="card mt-5 fade-in">
        <div class="card-header">
            <h2 style="font-size:1rem; font-weight:700; color:var(--text-body);">📁 Layanan Administrasi</h2>
        </div>
        <div class="card-body" style="display:flex; flex-direction:column; align-items:center; justify-content:center; padding:3rem; gap:0.75rem; text-align:center;">
            <div style="width:4rem;height:4rem;background:var(--warning-bg);border-radius:1rem;display:flex;align-items:center;justify-content:center;font-size:1.75rem;">📂</div>
            <p style="font-size:1rem; font-weight:600; color:var(--text-secondary);">Administrasi Kependidikan</p>
            <p style="font-size:0.875rem; color:var(--text-muted); max-width:32rem;">Data siswa, kelas, dan tahun ajaran kini dikelola melalui panel Admin. Fitur operasional khusus tendik akan tersedia pada tahap berikutnya.</p>
        </div>
    </div>
</x-app-layout>
