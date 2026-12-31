<x-app-layout>
    <x-slot name="title">Tes Akademik PPDB</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Tes Akademik PPDB</h1>
            <p class="page-subtitle">Daftar jadwal tes akademik yang ditetapkan panitia untuk Anda.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">
        @if($registration->status !== 'terverifikasi')
            <div class="alert alert-warning">
                <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                <span>Pendaftaran Anda belum terverifikasi. Anda belum dapat mengikuti tes akademik.</span>
            </div>
        @endif

        <div class="card">
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Paket Tes</th>
                            <th>Jadwal</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th>Nilai</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $assignment)
                            <tr>
                                <td>
                                    <span style="font-weight:600; color:var(--text-strong);">{{ $assignment->exam?->nama ?? 'Tes dihapus' }}</span>
                                    <span style="display:block; font-size:0.75rem; color:var(--text-muted);">{{ $assignment->exam?->mata_pelajaran ?: 'Tes Akademik' }}</span>
                                </td>
                                <td style="font-size:0.8125rem;">
                                    {{ $assignment->dijadwalkan_mulai?->translatedFormat('d M Y, H:i') }}
                                    <span style="display:block; font-size:0.75rem; color:var(--text-muted);">s.d. {{ $assignment->dijadwalkan_selesai?->translatedFormat('d M Y, H:i') }} WIB</span>
                                </td>
                                <td>{{ $assignment->exam?->durasi_menit ?? 0 }} menit</td>
                                <td>
                                    @php
                                        $siapDikerjakan = $assignment->status === 'terjadwal'
                                            && $assignment->alasan_tidak_bisa_mengerjakan === null;
                                        $badge = match(true) {
                                            $assignment->status === 'selesai' => 'background:var(--info-bg); color:var(--info-fg);',
                                            $assignment->status === 'berlangsung', $siapDikerjakan => 'background:var(--warning-bg); color:var(--warning-fg);',
                                            default => 'background:var(--surface-muted); color:var(--text-muted);',
                                        };
                                    @endphp
                                    <span class="badge" style="{{ $badge }}">{{ $siapDikerjakan ? 'Siap Dikerjakan' : $assignment->status_label }}</span>
                                </td>
                                <td style="font-weight:700;">
                                    {{ $assignment->status === 'selesai' ? number_format($assignment->nilai, 2, ',', '.') : '—' }}
                                </td>
                                <td style="text-align:right; white-space:nowrap;">
                                    @if($assignment->status === 'berlangsung')
                                        <a href="{{ route('calon-siswa.exams.work', $assignment) }}" class="btn btn-primary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Lanjutkan</a>
                                    @elseif($siapDikerjakan)
                                        <form method="POST" action="{{ route('calon-siswa.exams.start', $assignment) }}" style="display:inline;" onsubmit="return confirm('Mulai mengerjakan tes sekarang? Waktu akan berjalan setelah tombol ditekan.');">
                                            @csrf
                                            <button type="submit" class="btn btn-primary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Mulai</button>
                                        </form>
                                    @else
                                        <a href="{{ route('calon-siswa.exams.show', $assignment) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">
                                            {{ $assignment->status === 'selesai' ? 'Hasil' : 'Detail' }}
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding:2.5rem; text-align:center; color:var(--text-muted);">
                                    Belum ada jadwal tes. Jadwal akan muncul setelah panitia menetapkannya.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
