<x-app-layout>
    <x-slot name="title">Rincian Hasil per Calon Siswa</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Rincian Hasil per Calon Siswa</h1>
            <p class="page-subtitle">{{ $registration->nama_lengkap }} — {{ $registration->nomor_pendaftaran }}</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:0.75rem; flex-wrap:wrap;">
            <a href="{{ route('ppdb.manage.results.index') }}" style="font-size:0.8125rem; font-weight:600; color:var(--color-primary-700); text-decoration:none;">&larr; Kembali ke hasil tes</a>
            <a href="{{ route('ppdb.manage.registrations.show', $registration) }}" class="btn btn-secondary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Detail Pendaftar</a>
        </div>

        @php
            $assignments = $registration->examAssignments;
            $totalNilai = $assignments->sum('nilai');
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="card">
                <div class="card-body">
                    <p style="font-size:0.75rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Jumlah Tes Diikuti</p>
                    <p style="font-size:1.5rem; font-weight:800; color:var(--text-strong); margin-top:0.35rem;">{{ $assignments->count() }} tes</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <p style="font-size:0.75rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Total Nilai</p>
                    <p style="font-size:1.5rem; font-weight:800; color:var(--text-strong); margin-top:0.35rem;">{{ number_format($totalNilai, 2, ',', '.') }}</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <p style="font-size:0.75rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Asal Sekolah</p>
                    <p style="font-size:1.125rem; font-weight:700; color:var(--text-strong); margin-top:0.5rem;">{{ $registration->asal_sekolah ?: '-' }}</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Detail Tes yang Diikuti</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Daftar paket tes yang telah dikerjakan beserta nilai masing-masing.</p>
                </div>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:3rem;">No</th>
                            <th>Paket Tes</th>
                            <th>Jawaban Benar</th>
                            <th>Nilai</th>
                            <th>Status</th>
                            <th>Dikumpulkan</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $index => $assignment)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td style="font-weight:700;">{{ $assignment->exam?->nama ?? 'Tes dihapus' }}</td>
                                <td style="font-size:0.8125rem;">{{ $assignment->jumlah_benar }} benar</td>
                                <td style="font-weight:800;">{{ number_format($assignment->nilai ?? 0, 2, ',', '.') }}</td>
                                <td>
                                    @if($assignment->lulus())
                                        <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">Memenuhi</span>
                                    @else
                                        <span class="badge" style="background:var(--danger-bg); color:var(--danger-fg);">Belum Memenuhi</span>
                                    @endif
                                </td>
                                <td style="font-size:0.8125rem;">{{ $assignment->finished_at?->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                                <td style="text-align:right;">
                                    <a href="{{ route('ppdb.manage.results.show', $assignment) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Lihat Jawaban</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding:2.5rem; text-align:center; color:var(--text-muted);">Calon siswa ini belum menyelesaikan tes apa pun.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
