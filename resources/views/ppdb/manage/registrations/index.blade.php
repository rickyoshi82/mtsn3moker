<x-app-layout>
    <x-slot name="title">Pendaftar PPDB</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Pendaftar PPDB</h1>
            <p class="page-subtitle">Verifikasi pendaftaran calon siswa dan tetapkan jadwal tes akademik.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        @include('ppdb.manage._nav')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="stat-card">
                <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Total Pendaftar</p>
                <p style="font-size:1.5rem; font-weight:800; color:var(--text-strong); margin-top:0.35rem;">{{ $summary['total'] }}</p>
            </div>
            <div class="stat-card">
                <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Menunggu Verifikasi</p>
                <p style="font-size:1.5rem; font-weight:800; color:var(--warning-fg); margin-top:0.35rem;">{{ $summary['menunggu'] }}</p>
            </div>
            <div class="stat-card">
                <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Terverifikasi</p>
                <p style="font-size:1.5rem; font-weight:800; color:var(--success-fg); margin-top:0.35rem;">{{ $summary['terverifikasi'] }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('ppdb.manage.registrations.index') }}" style="display:flex; align-items:flex-end; gap:0.75rem; flex-wrap:wrap;">
                    <div>
                        <label for="q" class="form-label">Cari Pendaftar</label>
                        <input id="q" name="q" type="search" class="form-input" style="min-width:16rem;" value="{{ request('q') }}" placeholder="Nama, nomor pendaftaran, atau NISN">
                    </div>
                    <div>
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-input" style="min-width:12rem;">
                            <option value="">Semua Status</option>
                            @foreach($statuses as $value => $label)
                                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display:flex; gap:0.5rem;">
                        <button type="submit" class="btn btn-secondary">Terapkan</button>
                        @if(request()->filled('q') || request()->filled('status'))
                            <a href="{{ route('ppdb.manage.registrations.index') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nomor / NISN</th>
                            <th>Nama Calon Siswa</th>
                            <th>Asal Sekolah</th>
                            <th>Kontak</th>
                            <th>Jadwal Tes</th>
                            <th>Status</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $registration)
                            <tr>
                                <td style="white-space:nowrap;">
                                    <span style="font-weight:700;">{{ $registration->nomor_pendaftaran }}</span>
                                    <span style="display:block; font-size:0.75rem; color:var(--text-muted);">NISN: {{ $registration->nisn ?: '-' }}</span>
                                </td>
                                <td>
                                    <span style="font-weight:600; color:var(--text-strong);">{{ $registration->nama_lengkap }}</span>
                                    <span style="display:block; font-size:0.75rem; color:var(--text-muted);">{{ $registration->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} • {{ $registration->user?->email }}</span>
                                </td>
                                <td>{{ $registration->asal_sekolah }}</td>
                                <td style="font-size:0.8125rem;">{{ $registration->no_hp }}</td>
                                <td>{{ $registration->exam_assignments_count }} tes</td>
                                <td>
                                    @php
                                        $badge = match($registration->status) {
                                            'terverifikasi' => 'background:var(--success-bg); color:var(--success-fg);',
                                            'daftar_ulang' => 'background:var(--info-bg); color:var(--info-fg);',
                                            'ditolak' => 'background:var(--danger-bg); color:var(--danger-fg);',
                                            default => 'background:var(--warning-bg); color:var(--warning-fg);',
                                        };
                                    @endphp
                                    <span class="badge" style="{{ $badge }}">{{ $registration->status_label }}</span>
                                </td>
                                <td style="text-align:right; white-space:nowrap;">
                                    <a href="{{ route('ppdb.manage.registrations.show', $registration) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding:2.5rem; text-align:center; color:var(--text-muted);">Belum ada pendaftar PPDB.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($registrations->hasPages())
                <div style="padding:1rem 1.5rem; border-top:1px solid var(--border-subtle);">
                    {{ $registrations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
