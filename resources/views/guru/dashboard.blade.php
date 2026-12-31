<x-app-layout>
    <x-slot name="title">Dashboard Guru</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Dashboard Guru</h1>
            <p class="page-subtitle">Selamat datang, {{ $profile?->nama_gelar ?? auth()->user()->name }}. Informasi tugas mengajar dan kelas Anda.</p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 fade-in">
        <div class="stat-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">NIP / Status</p>
                    <p style="font-size:1.25rem; font-weight:700; color:var(--text-strong); margin-top:0.25rem;">{{ $profile?->nip ?? 'Non-PNS' }}</p>
                </div>
                <div class="stat-card-icon" style="background:var(--info-bg);">
                    <span style="font-size:1.25rem;">👨‍🏫</span>
                </div>
            </div>
            <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.75rem;">Status: {{ strtoupper($profile?->status_kepegawaian ?? 'Aktif') }}</p>
        </div>

        <div class="stat-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Jabatan / Tugas</p>
                    <p style="font-size:1.25rem; font-weight:700; color:var(--text-strong); margin-top:0.25rem;">{{ $profile?->jabatan ?? 'Guru' }}</p>
                </div>
                <div class="stat-card-icon" style="background:var(--success-bg);">
                    <span style="font-size:1.25rem;">📋</span>
                </div>
            </div>
            <p style="font-size:0.75rem; color:var(--success-fg); margin-top:0.75rem;">Tenaga Pendidik Aktif</p>
        </div>

        <div class="stat-card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Kelas Yang Diampu</p>
                    <p style="font-size:1.5rem; font-weight:700; color:var(--text-strong); margin-top:0.25rem;">{{ $kelasWali->count() }} Kelas</p>
                </div>
                <div class="stat-card-icon" style="background:var(--warning-bg);">
                    <span style="font-size:1.25rem;">🏫</span>
                </div>
            </div>
            <p style="font-size:0.75rem; color:var(--warning-fg); margin-top:0.75rem;">Sebagai Wali Kelas</p>
        </div>
    </div>

    {{-- Daftar Rombel Yang Diampu --}}
    <div class="card mt-5 fade-in">
        <div class="card-header">
            <h2 style="font-size:1rem; font-weight:700; color:var(--text-body);">🏫 Rombongan Belajar (Wali Kelas)</h2>
        </div>
        <div class="card-body">
            @if($kelasWali->isNotEmpty())
                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:1rem;">
                    @foreach($kelasWali as $kelas)
                        <div style="border:1px solid var(--border-default); border-radius:0.75rem; padding:1.25rem; background:var(--surface-card);">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.75rem;">
                                <span class="badge" style="background:var(--success-bg); color:var(--success-fg); font-weight:700; font-size:0.875rem;">Kelas {{ $kelas->nama }}</span>
                                <span style="font-size:0.75rem; color:var(--text-muted);">Tingkat {{ $kelas->tingkat }}</span>
                            </div>
                            <p style="font-size:0.875rem; color:var(--text-secondary); margin-bottom:0.25rem;">Jumlah Siswa: <strong>{{ $kelas->students_count }} Siswa</strong> / Kapasitas {{ $kelas->kapasitas }}</p>
                            <p style="font-size:0.75rem; color:var(--text-muted);">Tahun Ajaran: {{ $kelas->academicYear?->nama ?? '-' }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="display:flex; flex-direction:column; align-items:center; justify-content:center; padding:3rem; gap:0.75rem; text-align:center;">
                    <div style="width:4rem;height:4rem;background:var(--info-bg);border-radius:1rem;display:flex;align-items:center;justify-content:center;font-size:1.75rem;">📖</div>
                    <p style="font-size:1rem; font-weight:600; color:var(--text-secondary);">Belum Ada Penugasan Wali Kelas</p>
                    <p style="font-size:0.875rem; color:var(--text-muted); max-width:32rem;">Anda belum ditugaskan sebagai wali kelas untuk tahun ajaran aktif.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
