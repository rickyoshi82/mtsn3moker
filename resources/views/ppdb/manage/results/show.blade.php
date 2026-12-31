<x-app-layout>
    <x-slot name="title">Rincian Hasil Tes</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Rincian Hasil Tes</h1>
            <p class="page-subtitle">{{ $assignment->registration?->nama_lengkap }} — {{ $assignment->exam?->nama ?? 'Tes dihapus' }}</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:0.75rem; flex-wrap:wrap;">
            <a href="{{ route('ppdb.manage.results.index') }}" style="font-size:0.8125rem; font-weight:600; color:var(--color-primary-700); text-decoration:none;">&larr; Kembali ke hasil tes</a>
            @if($assignment->registration)
                <a href="{{ route('ppdb.manage.registrations.show', $assignment->registration) }}" class="btn btn-secondary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Detail Pendaftar</a>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="card">
                <div class="card-body">
                    <p style="font-size:0.75rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Nilai</p>
                    <p style="font-size:2rem; font-weight:800; color:var(--text-strong); margin-top:0.35rem;">{{ number_format($assignment->nilai ?? 0, 2, ',', '.') }}</p>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">Dikumpulkan {{ $assignment->finished_at?->translatedFormat('d F Y, H:i') ?? '-' }} WIB</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <p style="font-size:0.75rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Jawaban Benar</p>
                    <p style="font-size:1.125rem; font-weight:700; color:var(--text-strong); margin-top:0.5rem;">{{ $assignment->jumlah_benar }} benar</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Rincian Jawaban</h2>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:3rem;">No</th>
                            <th>Pertanyaan</th>
                            <th>Jawaban</th>
                            <th>Kunci</th>
                            <th>Status</th>
                            <th>Skor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($answers as $index => $answer)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td style="max-width:34rem; white-space:pre-line;">{{ $answer->question?->pertanyaan ?? 'Soal dihapus' }}</td>
                                <td style="font-weight:700;">{{ $answer->jawaban ?: '—' }}</td>
                                <td style="font-weight:700;">{{ $kunciTampilan[$answer->id] ?? '—' }}</td>
                                <td>
                                    @if($answer->is_benar)
                                        <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">Benar</span>
                                    @else
                                        <span class="badge" style="background:var(--danger-bg); color:var(--danger-fg);">Salah</span>
                                    @endif
                                </td>
                                <td>{{ $answer->skor_didapat }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding:2rem; text-align:center; color:var(--text-muted);">Tidak ada jawaban tersimpan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
