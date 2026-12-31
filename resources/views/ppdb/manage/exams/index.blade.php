<x-app-layout>
    <x-slot name="title">Paket Tes Akademik</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Paket Tes Akademik</h1>
            <p class="page-subtitle">Susun soal pilihan ganda untuk tes akademik calon siswa PPDB.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        @include('ppdb.manage._nav')

        <div class="card">
            <div class="card-body" style="display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap;">
                <div style="font-size:0.8125rem; color:var(--text-muted);">
                    Paket tes harus berstatus <strong>Terbit</strong> dan memiliki soal sebelum dapat dijadwalkan ke calon siswa.
                </div>
                <a href="{{ route('ppdb.manage.exams.create') }}" class="btn btn-primary">
                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Buat Paket Tes
                </a>
            </div>
        </div>

        <div class="card">
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Tes</th>
                            <th>Mata Pelajaran</th>
                            <th>Soal</th>
                            <th>Durasi</th>
                            <th>Nilai Minimal</th>
                            <th>Jadwal</th>
                            <th>Status</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($exams as $exam)
                            <tr>
                                <td>
                                    <span style="font-weight:700; color:var(--text-strong);">{{ $exam->nama }}</span>
                                    <span style="display:block; font-size:0.75rem; color:var(--text-muted);">Dibuat {{ $exam->creator?->name ?? '-' }}</span>
                                </td>
                                <td>{{ $exam->mata_pelajaran ?: '-' }}</td>
                                <td>{{ $exam->questions_count }}</td>
                                <td>{{ $exam->durasi_menit }} menit</td>
                                <td>{{ $exam->nilai_minimal }}</td>
                                <td>{{ $exam->assignments_count }}</td>
                                <td>
                                    @php
                                        $badge = match($exam->status) {
                                            'terbit' => 'background:var(--success-bg); color:var(--success-fg);',
                                            'ditutup' => 'background:var(--danger-bg); color:var(--danger-fg);',
                                            default => 'background:var(--surface-muted); color:var(--text-muted);',
                                        };
                                    @endphp
                                    <span class="badge" style="{{ $badge }}">{{ $exam->status_label }}</span>
                                </td>
                                <td style="text-align:right; white-space:nowrap;">
                                    <a href="{{ route('ppdb.manage.exams.edit', $exam) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Kelola Soal</a>
                                    <form method="POST" action="{{ route('ppdb.manage.exams.destroy', $exam) }}" style="display:inline; margin-left:0.375rem;" onsubmit="return confirm('Hapus paket tes {{ addslashes($exam->nama) }}?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-danger" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="padding:2.5rem; text-align:center; color:var(--text-muted);">Belum ada paket tes. Klik <strong>Buat Paket Tes</strong> untuk memulai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($exams->hasPages())
                <div style="padding:1rem 1.5rem; border-top:1px solid var(--border-subtle);">
                    {{ $exams->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
