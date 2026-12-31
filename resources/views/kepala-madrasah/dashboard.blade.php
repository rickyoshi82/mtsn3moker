<x-app-layout>
    <x-slot name="title">Dashboard Kepala Madrasah</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Dashboard Pimpinan</h1>
            <p class="page-subtitle">Selamat datang, {{ auth()->user()->name }}.</p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 fade-in">
        <div class="stat-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Total Siswa</p>
                    <p style="font-size:2rem; font-weight:700; color:var(--text-strong); margin-top:0.25rem; line-height:1;">{{ number_format($stats['total_siswa']) }}</p>
                </div>
                <div class="stat-card-icon" style="background:var(--success-bg);">
                    <span style="font-size:1.25rem;">🎓</span>
                </div>
            </div>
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
        </div>
    </div>

</x-app-layout>
