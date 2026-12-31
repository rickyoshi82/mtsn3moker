<x-app-layout>
    <x-slot name="title">Hasil Tes Akademik</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Hasil Tes Akademik</h1>
            <p class="page-subtitle">{{ $assignment->exam?->nama ?? 'Tes Akademik' }} — {{ $assignment->registration->nama_lengkap }}</p>
        </div>
    </x-slot>

    <div class="fade-in" style="max-width:56rem; margin:0 auto; display:flex; flex-direction:column; gap:1rem;">
        <div>
            <a href="{{ route('calon-siswa.exams.index') }}" style="font-size:0.8125rem; font-weight:600; color:var(--color-primary-700); text-decoration:none;">&larr; Kembali ke daftar tes</a>
        </div>

        @php
            $nilai = (float) ($assignment->nilai ?? 0);
        @endphp

        <div class="card">
            <div class="card-body" style="display:flex; align-items:center; justify-content:space-between; gap:1.5rem; flex-wrap:wrap;">
                <div>
                    <p style="font-size:0.8125rem; font-weight:700; letter-spacing:0.04em; text-transform:uppercase; color:var(--text-muted);">Nilai Akhir</p>
                    <p style="font-size:3rem; font-weight:800; line-height:1; margin-top:0.35rem; color:var(--text-strong);">{{ number_format($nilai, 2, ',', '.') }}</p>
                    <p style="font-size:0.8125rem; color:var(--text-muted); margin-top:0.5rem;">
                        Dikumpulkan {{ $assignment->finished_at?->translatedFormat('d F Y, H:i') }} WIB
                    </p>
                </div>
                <div style="text-align:right;">
                    <p style="font-size:0.875rem; font-weight:700; color:var(--text-strong);">
                        {{ $assignment->jumlah_benar }} jawaban benar
                    </p>
                </div>
            </div>
        </div>

        <p style="font-size:0.8125rem; color:var(--text-muted); text-align:center;">
            @if(! $pengumumanSudahDiumumkan && $assignment->registration?->status_kelulusan !== null)
                Hasil kelulusan akan diumumkan pada <strong>{{ $pengumumanAt?->translatedFormat('d F Y, H:i') ?? '-' }} WIB</strong>.
            @elseif($pengumumanSudahDiumumkan && $assignment->registration?->status_kelulusan === 'lolos')
                Selamat, Anda dinyatakan <strong style="color:var(--success-fg);">LOLOS</strong> PPDB berdasarkan peringkat akumulasi nilai.
            @elseif($pengumumanSudahDiumumkan && $assignment->registration?->status_kelulusan === 'tidak_lolos')
                Anda dinyatakan <strong style="color:var(--danger-fg);">TIDAK LOLOS</strong> PPDB. Silakan hubungi panitia untuk informasi lebih lanjut.
            @else
                Keputusan kelulusan akan diumumkan secara serentak setelah seluruh rangkaian tes selesai.
            @endif
        </p>

        <div class="card">
            <div class="card-header">
                <h2 style="font-size:1rem; font-weight:700; color:var(--text-body);">Rincian Jawaban</h2>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:3rem;">No</th>
                            <th>Pertanyaan</th>
                            <th>Jawaban Anda</th>
                            <th>Kunci</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($answers as $index => $answer)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td style="max-width:32rem; white-space:pre-line;">
                                    {{ $answer->question?->pertanyaan ?? 'Soal dihapus' }}
                                    @if($answer->question?->gambar_url)
                                        <img src="{{ $answer->question->gambar_url }}" alt="Gambar soal" style="max-width:100%; max-height:14rem; object-fit:contain; border-radius:0.375rem; border:1px solid var(--border-default); margin-top:0.5rem; display:block;">
                                    @endif
                                </td>
                                <td style="font-weight:700;">{{ $answer->jawaban ?: '—' }}</td>
                                <td style="font-weight:700;">{{ $kunciTampilan[$answer->id] ?? '—' }}</td>
                                <td>
                                    @if($answer->is_benar)
                                        <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">Benar</span>
                                    @else
                                        <span class="badge" style="background:var(--danger-bg); color:var(--danger-fg);">Salah</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding:2rem; text-align:center; color:var(--text-muted);">Tidak ada jawaban tersimpan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
