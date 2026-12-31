<x-app-layout>
    <x-slot name="title">Verifikasi Kelulusan PPDB</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Verifikasi Kelulusan PPDB</h1>
            <p class="page-subtitle">Verifikasi daftar ulang calon siswa yang dinyatakan lolos perangkingan PPDB.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        @include('ppdb.manage._nav')

        <div class="grid grid-cols-1 md:grid-cols-5 gap-5">
            <div class="stat-card">
                <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Total Lolos</p>
                <p style="font-size:1.5rem; font-weight:800; color:var(--text-strong); margin-top:0.35rem;">{{ number_format($summary['lolos'], 0, ',', '.') }}</p>
            </div>
            <div class="stat-card">
                <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Belum Daftar Ulang</p>
                <p style="font-size:1.5rem; font-weight:800; color:var(--warning-fg); margin-top:0.35rem;">{{ number_format($summary['belum_daftar_ulang'], 0, ',', '.') }}</p>
            </div>
            <div class="stat-card">
                <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Menunggu Verifikasi</p>
                <p style="font-size:1.5rem; font-weight:800; color:var(--info-fg); margin-top:0.35rem;">{{ number_format($summary['menunggu_verifikasi'], 0, ',', '.') }}</p>
            </div>
            <div class="stat-card">
                <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Ditolak / Perbaikan Data</p>
                <p style="font-size:1.5rem; font-weight:800; color:var(--danger-fg); margin-top:0.35rem;">{{ number_format($summary['ditolak'], 0, ',', '.') }}</p>
            </div>
            <div class="stat-card">
                <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Terverifikasi</p>
                <p style="font-size:1.5rem; font-weight:800; color:var(--success-fg); margin-top:0.35rem;">{{ number_format($summary['terverifikasi'], 0, ',', '.') }}</p>
            </div>
        </div>

        @if($kelulusan['ditetapkan_at'] === null)
            <div class="alert alert-warning">
                <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                <span>Kelulusan belum ditetapkan. Tetapkan kelulusan terlebih dahulu melalui menu <a href="{{ route('ppdb.manage.results.index') }}" style="font-weight:700; text-decoration:underline;">Hasil Tes</a>.</span>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('ppdb.manage.graduation-verifications.index') }}" style="display:flex; align-items:flex-end; gap:0.75rem; flex-wrap:wrap;">
                    <div>
                        <label for="q" class="form-label">Cari Calon Siswa</label>
                        <input id="q" name="q" type="search" class="form-input" style="min-width:16rem;" value="{{ request('q') }}" placeholder="Nama, nomor pendaftaran, atau NISN">
                    </div>
                    <div>
                        <label for="status" class="form-label">Status Daftar Ulang</label>
                        <select id="status" name="status" class="form-input" style="min-width:14rem;">
                            <option value="">Semua Status</option>
                            <option value="belum_daftar_ulang" @selected(request('status') === 'belum_daftar_ulang')>Belum Daftar Ulang</option>
                            <option value="menunggu_verifikasi" @selected(request('status') === 'menunggu_verifikasi')>Menunggu Verifikasi</option>
                            <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak / Perbaikan Data</option>
                            <option value="terverifikasi" @selected(request('status') === 'terverifikasi')>Terverifikasi</option>
                        </select>
                    </div>
                    <div style="display:flex; gap:0.5rem;">
                        <button type="submit" class="btn btn-secondary">Terapkan</button>
                        @if(request()->filled('q') || request()->filled('status'))
                            <a href="{{ route('ppdb.manage.graduation-verifications.index') }}" class="btn btn-secondary">Reset</a>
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
                            <th style="width:5rem;">Peringkat</th>
                            <th>Calon Siswa</th>
                            <th>Asal Sekolah</th>
                            <th>Nilai Akumulasi</th>
                            <th>Waktu Daftar Ulang</th>
                            <th>Status</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $registration)
                            <tr>
                                <td style="font-weight:800; color:var(--info-fg);">#{{ $registration->peringkat_kelulusan ?? '-' }}</td>
                                <td>
                                    <span style="font-weight:600; color:var(--text-strong);">{{ $registration->nama_lengkap }}</span>
                                    <span style="display:block; font-size:0.75rem; color:var(--text-muted);">{{ $registration->nomor_pendaftaran }} • {{ $registration->user?->email }}</span>
                                </td>
                                <td style="font-size:0.8125rem;">{{ $registration->asal_sekolah }}</td>
                                <td style="font-weight:700;">{{ $registration->nilai_akumulasi !== null ? number_format($registration->nilai_akumulasi, 2, ',', '.') : '—' }}</td>
                                <td style="font-size:0.8125rem;">{{ $registration->daftar_ulang_at !== null ? $registration->daftar_ulang_at->translatedFormat('d M Y, H:i').' WIB' : '—' }}</td>
                                <td>
                                    @if($registration->kelulusanSudahDitolak())
                                        <span class="badge" style="background:var(--danger-bg); color:var(--danger-fg);">Ditolak / Perbaikan Data</span>
                                    @elseif($registration->kelulusanSudahDiverifikasi())
                                        <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">Terverifikasi</span>
                                    @elseif($registration->sudahDaftarUlang())
                                        <span class="badge" style="background:var(--warning-bg); color:var(--warning-fg);">Menunggu Verifikasi</span>
                                    @else
                                        <span class="badge" style="background:var(--surface-muted); color:var(--text-muted);">Belum Daftar Ulang</span>
                                    @endif
                                </td>
                                <td style="text-align:right; white-space:nowrap;">
                                    <a href="{{ route('ppdb.manage.graduation-verifications.show', $registration) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding:2.5rem; text-align:center; color:var(--text-muted);">Belum ada calon siswa yang berstatus lolos.</td>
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
