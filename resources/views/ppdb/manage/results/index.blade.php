<x-app-layout>
    <x-slot name="title">Hasil Tes & Kelulusan PPDB</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Hasil Tes PPDB</h1>
            <p class="page-subtitle">Perangkingan akumulasi nilai dan penetapan kelulusan calon siswa.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        @include('ppdb.manage._nav')

        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
            <div class="stat-card">
                <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Kuota PPDB</p>
                <p style="font-size:1.5rem; font-weight:800; color:var(--text-strong); margin-top:0.35rem;">
                    {{ $kelulusan['kuota'] !== null ? number_format($kelulusan['kuota'], 0, ',', '.') : 'Belum diatur' }}
                </p>
            </div>
            <div class="stat-card">
                <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Lolos</p>
                <p style="font-size:1.5rem; font-weight:800; color:var(--success-fg); margin-top:0.35rem;">{{ number_format($kelulusan['lolos'], 0, ',', '.') }}</p>
            </div>
            <div class="stat-card">
                <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Tidak Lolos</p>
                <p style="font-size:1.5rem; font-weight:800; color:var(--danger-fg); margin-top:0.35rem;">{{ number_format($kelulusan['tidak_lolos'], 0, ',', '.') }}</p>
            </div>
            <div class="stat-card">
                <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Peserta Berperingkat</p>
                <p style="font-size:1.5rem; font-weight:800; color:var(--text-strong); margin-top:0.35rem;">{{ number_format($pesertaBerperingkat, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Manajemen Kelulusan</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Atur kuota, lalu tetapkan kelulusan berdasarkan peringkat akumulasi nilai.</p>
                </div>
                @if($kelulusan['ditetapkan_at'])
                    <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">
                        Ditetapkan {{ $kelulusan['ditetapkan_at']->translatedFormat('d M Y, H:i') }} WIB
                    </span>
                @else
                    <span class="badge" style="background:var(--warning-bg); color:var(--warning-fg);">Menunggu penetapan</span>
                @endif
            </div>
            <div class="card-body" style="display:flex; flex-direction:column; gap:1rem;">
                <div style="display:flex; align-items:flex-end; gap:0.75rem; flex-wrap:wrap;">
                    <form method="POST" action="{{ route('ppdb.manage.results.kuota') }}" style="display:flex; align-items:flex-end; gap:0.75rem; flex-wrap:wrap;">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="kuota" class="form-label">Kuota PPDB</label>
                            <input id="kuota" name="kuota" type="number" min="1" max="100000" class="form-input" style="min-width:12rem;" value="{{ old('kuota', $kelulusan['kuota']) }}" required placeholder="Contoh: 300">
                            @error('kuota')
                                <p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-secondary">Simpan Kuota</button>
                    </form>

                    @unless($kelulusan['ditetapkan_at'])
                        <form method="POST" action="{{ route('ppdb.manage.results.kelulusan') }}" style="margin-left:auto;" onsubmit="return confirm('Tetapkan kelulusan sekarang? Peringkat di atas kuota akan berstatus Tidak Lolos dan pendaftaran PPDB akan ditutup.');">
                            @csrf
                            <button type="submit" class="btn btn-primary" @disabled($kelulusan['kuota'] === null)>
                                Tetapkan Kelulusan
                            </button>
                        </form>
                    @endunless
                </div>

                <form method="POST" action="{{ route('ppdb.manage.results.pengumuman') }}" style="display:flex; align-items:flex-end; gap:0.75rem; flex-wrap:wrap; padding-top:1rem; border-top:1px solid var(--border-subtle);">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="pengumuman_at" class="form-label">Tanggal &amp; Jam Pengumuman Kelulusan</label>
                        <input id="pengumuman_at" name="pengumuman_at" type="datetime-local" class="form-input" style="min-width:16rem;" value="{{ old('pengumuman_at', $kelulusan['pengumuman_at']?->format('Y-m-d\TH:i')) }}" required>
                        @error('pengumuman_at')
                            <p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-warning">Simpan Jadwal Pengumuman</button>

                    @if($kelulusan['pengumuman_at'])
                        <span class="badge" style="background:var(--info-bg); color:var(--info-fg);">
                            {{ $kelulusan['sudah_diumumkan'] ? 'Diumumkan' : 'Dijadwalkan' }} {{ $kelulusan['pengumuman_at']->translatedFormat('d M Y, H:i') }} WIB
                        </span>
                    @endif
                </form>

                <p style="font-size:0.8125rem; color:var(--text-muted); line-height:1.6;">
                    @if($kelulusan['ditetapkan_at'])
                        Kelulusan sudah ditetapkan. Jika ada nilai baru yang masuk, status diperbarui otomatis saat halaman diakses.
                    @else
                        Penetapan otomatis dijalankan setelah seluruh jadwal tes yang belum selesai berakhir dan status PPDB ditutup, tanggal tutup PPDB berakhir, atau jadwal pengumuman kelulusan tiba.
                    @endif
                    @if($kelulusan['tanggal_tutup'])
                        <br>Tanggal tutup PPDB: <strong>{{ $kelulusan['tanggal_tutup']->translatedFormat('d F Y') }}</strong>.
                    @endif
                    @if($kelulusan['pengumuman_at'] && ! $kelulusan['sudah_diumumkan'])
                        <br>Status kelulusan disembunyikan dari calon siswa dan publik sampai jadwal pengumuman tiba.
                    @elseif($kelulusan['pengumuman_at'])
                        <br>Status kelulusan sudah diumumkan kepada calon siswa dan publik.
                    @endif
                    Peserta dengan peringkat di atas kuota akan berstatus <strong>Tidak Lolos</strong>.
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Perangkingan Akumulasi Nilai &amp; Kelulusan</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Peringkat dihitung dari total nilai seluruh tes yang sudah diselesaikan.</p>
                </div>
            </div>
            <div style="overflow-x:auto;">
                <table id="peringkat-table" class="data-table" data-url="{{ route('ppdb.manage.results.datatable') }}">
                    <thead>
                        <tr>
                            <th style="width:4rem;">Peringkat</th>
                            <th>Calon Siswa</th>
                            <th>Asal Sekolah</th>
                            <th>Tes Selesai</th>
                            <th>Nilai Akumulasi</th>
                            <th>Status Kelulusan</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Rincian Hasil per Calon Siswa</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Pilih calon siswa untuk melihat detail tes yang diikuti dan nilai masing-masing tes.</p>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('ppdb.manage.results.index') }}" style="display:flex; align-items:flex-end; gap:0.75rem; flex-wrap:wrap;">
                    <div>
                        <label for="q" class="form-label">Cari Calon Siswa</label>
                        <input id="q" name="q" type="search" class="form-input" style="min-width:18rem;" value="{{ request('q') }}" placeholder="Nama atau nomor pendaftaran">
                    </div>
                    <div style="display:flex; gap:0.5rem;">
                        <button type="submit" class="btn btn-secondary">Cari</button>
                        @if(request()->filled('q'))
                            <a href="{{ route('ppdb.manage.results.index') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Calon Siswa</th>
                            <th>Asal Sekolah</th>
                            <th>Tes Selesai</th>
                            <th>Total Nilai</th>
                            <th>Terakhir Dikumpulkan</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td>
                                    <p style="font-weight:700; color:var(--text-strong);">{{ $student->nama_lengkap }}</p>
                                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">{{ $student->nomor_pendaftaran }}</p>
                                </td>
                                <td style="font-size:0.8125rem;">{{ $student->asal_sekolah ?: '-' }}</td>
                                <td style="font-size:0.8125rem;">{{ $student->tes_selesai_count }} tes</td>
                                <td style="font-weight:800;">{{ number_format($student->total_nilai ?? 0, 2, ',', '.') }}</td>
                                <td style="font-size:0.8125rem;">{{ $student->examAssignments->last()?->finished_at?->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                                <td style="text-align:right;">
                                    <a href="{{ route('ppdb.manage.results.student', $student) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Rincian</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding:2.5rem; text-align:center; color:var(--text-muted);">Belum ada hasil tes.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($students->hasPages())
                <div style="padding:1rem 1.5rem; border-top:1px solid var(--border-subtle);">
                    {{ $students->links() }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        @vite('resources/js/peringkat-table.js')
    @endpush
</x-app-layout>
