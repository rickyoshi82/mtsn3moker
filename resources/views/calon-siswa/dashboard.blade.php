<x-app-layout>
    <x-slot name="title">Portal Calon Siswa</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Portal Calon Siswa PPDB</h1>
            <p class="page-subtitle">Selamat datang, {{ $registration?->nama_lengkap ?? auth()->user()->name }}. Pantau status pendaftaran dan jadwal tes akademik Anda.</p>
        </div>
    </x-slot>

    @php
        $calonPermissions = auth()->user()->permissionKeys();
        $canEditRegistration = in_array('calon-siswa.registration', $calonPermissions, true);
        $canTakeExams = in_array('calon-siswa.exams', $calonPermissions, true);
        $canDaftarUlang = in_array('calon-siswa.daftar-ulang', $calonPermissions, true);
    @endphp

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1.25rem;">

        @if(! $registration)
            <div class="card">
                <div class="card-body" style="text-align:center; padding:3rem;">
                    <p style="font-size:1rem; font-weight:700; color:var(--text-body);">Data pendaftaran tidak ditemukan</p>
                    <p style="font-size:0.875rem; color:var(--text-muted); margin-top:0.35rem;">Silakan hubungi panitia PPDB untuk bantuan.</p>
                </div>
            </div>
        @else
            @php
                $statusStyle = match($registration->status) {
                    'terverifikasi' => 'background:var(--success-bg); color:var(--success-fg);',
                    'daftar_ulang' => 'background:var(--info-bg); color:var(--info-fg);',
                    'ditolak' => 'background:var(--danger-bg); color:var(--danger-fg);',
                    default => 'background:var(--warning-bg); color:var(--warning-fg);',
                };
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="stat-card">
                    <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Nomor Pendaftaran</p>
                    <p style="font-size:1.25rem; font-weight:700; color:var(--text-strong); margin-top:0.35rem;">{{ $registration->nomor_pendaftaran }}</p>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.5rem;">{{ $registration->asal_sekolah }}</p>
                </div>

                <div class="stat-card">
                    <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Status Pendaftaran</p>
                    <p style="margin-top:0.5rem;"><span class="badge" style="{{ $statusStyle }} font-size:0.8125rem;">{{ $registration->status_label }}</span></p>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.5rem;">
                        @if($registration->verified_at)
                            Diproses {{ $registration->verified_at->translatedFormat('d F Y, H:i') }} WIB
                        @else
                            Menunggu pemeriksaan panitia
                        @endif
                    </p>
                </div>

                <div class="stat-card">
                    <p style="font-size:0.8125rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Jadwal Tes</p>
                    <p style="font-size:1.5rem; font-weight:700; color:var(--text-strong); margin-top:0.35rem;">{{ $assignments->count() }} Tes</p>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.5rem;">{{ $assignments->where('status', 'selesai')->count() }} sudah selesai dikerjakan</p>
                </div>
            </div>

            @if($registration->status === 'ditolak')
                <div class="alert alert-error" data-persistent>
                    <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    <div>
                        <p style="font-weight:700;">Pendaftaran ditolak</p>
                        <p style="margin-top:0.125rem;">{{ $registration->catatan_verifikasi ?: 'Hubungi panitia PPDB untuk informasi lebih lanjut.' }}</p>
                        @if($canEditRegistration)
                            <div style="margin-top:0.75rem;">
                                <a href="{{ route('calon-siswa.registration.edit') }}" class="btn btn-warning" style="padding:0.5rem 1rem; font-size:0.8125rem;">Perbaiki Data Pendaftaran</a>
                            </div>
                        @endif
                    </div>
                </div>
            @elseif($registration->status === 'menunggu_verifikasi')
                <div class="alert alert-warning" data-persistent>
                    <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <span>Pendaftaran Anda sedang menunggu verifikasi panitia. Jadwal tes akan muncul setelah terverifikasi.</span>
                </div>
            @endif

            @if($sudahMengerjakanTes)
                @if($registration->status_kelulusan === 'lolos' && $registration->kelulusanSudahDitolak() && $pengumumanSudahDiumumkan)
                    <div class="alert alert-error" data-persistent>
                        <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293-1.293a1 1 0 001.414-1.414l-4-4z" clip-rule="evenodd"/></svg>
                        <div>
                            <p style="font-weight:700;">Data Daftar Ulang Ditolak / Perlu Perbaikan</p>
                            <p style="margin-top:0.125rem;">
                                Anda tetap dinyatakan <strong>LOLOS PPDB</strong> di peringkat <strong>#{{ $registration->peringkat_kelulusan ?? '-' }}</strong>, namun data daftar ulang Anda ditolak dengan alasan:
                                <strong>{{ $registration->alasan_penolakan_kelulusan }}</strong>
                                Silakan perbaiki data yang kurang, lalu kirim kembali untuk diverifikasi ulang panitia.
                            </p>
                            @if($canDaftarUlang)
                                <div style="margin-top:0.75rem;">
                                    <a href="{{ route('calon-siswa.daftar-ulang.create') }}" class="btn btn-warning" style="padding:0.5rem 1rem; font-size:0.8125rem;">Perbaiki Data Daftar Ulang</a>
                                </div>
                            @endif
                        </div>
                    </div>
                @elseif(! $pengumumanSudahDiumumkan && in_array($registration->status_kelulusan, ['lolos', 'tidak_lolos'], true))
                    <div class="alert alert-warning" data-persistent>
                        <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        <div>
                            <p style="font-weight:700;">Hasil kelulusan belum diumumkan</p>
                            <p style="margin-top:0.125rem;">
                                Hasil kelulusan akan diumumkan pada
                                <strong>{{ $pengumumanAt?->translatedFormat('d F Y, H:i') ?? '-' }} WIB</strong>.
                            </p>
                        </div>
                    </div>
                @elseif($registration->status_kelulusan === 'lolos')
                    <div class="alert alert-success" data-persistent>
                        <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <div>
                            <p style="font-weight:700;">Selamat, Anda dinyatakan LOLOS PPDB</p>
                            <p style="margin-top:0.125rem;">
                                Berdasarkan peringkat akumulasi nilai, Anda berada di peringkat
                                <strong>{{ $registration->peringkat_kelulusan ?? '-' }}</strong> dan memenuhi kuota PPDB.
                            </p>
                            <div style="margin-top:0.75rem;">
                                @if($registration->kelulusanSudahDiverifikasi())
                                    <p style="font-size:0.8125rem; font-weight:600;">Daftar ulang Anda sudah diverifikasi panitia. Selamat bergabung!</p>
                                @elseif($registration->sudahDaftarUlang())
                                    <p style="font-size:0.8125rem; font-weight:600;">Daftar ulang terkirim {{ $registration->daftar_ulang_at?->translatedFormat('d M Y, H:i') }} WIB. Menunggu verifikasi panitia.</p>
                                    @if($canDaftarUlang)
                                        <a href="{{ route('calon-siswa.daftar-ulang.create') }}" class="btn btn-secondary" style="margin-top:0.5rem; padding:0.4rem 0.85rem; font-size:0.8125rem;">Lihat Status Daftar Ulang</a>
                                    @endif
                                @else
                                    @if($canDaftarUlang)
                                        <a href="{{ route('calon-siswa.daftar-ulang.create') }}" class="btn btn-primary" style="padding:0.5rem 1rem; font-size:0.8125rem;">Daftar Ulang Sekarang</a>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @elseif($registration->status_kelulusan === 'tidak_lolos')
                    <div class="alert alert-error" data-persistent>
                        <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        <div>
                            <p style="font-weight:700;">Anda dinyatakan belum lolos PPDB</p>
                            <p style="margin-top:0.125rem;">
                                @if($registration->alasan_penolakan_kelulusan)
                                    {{ $registration->alasan_penolakan_kelulusan }}
                                @else
                                    Peringkat akumulasi nilai Anda berada di luar kuota PPDB.
                                    Silakan hubungi panitia PPDB untuk informasi lebih lanjut.
                                @endif
                            </p>
                        </div>
                    </div>
                @endif
            @endif

            <div class="card">
                <div class="card-header">
                    <div>
                        <h2 style="font-size:1rem; font-weight:700; color:var(--text-body);">Jadwal Tes Akademik</h2>
                        <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Tes hanya dapat diakses sesuai jadwal yang ditetapkan panitia.</p>
                    </div>
                    @if($canTakeExams)
                        <a href="{{ route('calon-siswa.exams.index') }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Semua Tes</a>
                    @endif
                </div>
                <div class="card-body">
                    @if($assignments->isEmpty())
                        <div style="display:flex; flex-direction:column; align-items:center; justify-content:center; padding:2.5rem; gap:0.75rem; text-align:center;">
                            <div style="width:4rem;height:4rem;background:var(--info-bg);border-radius:1rem;display:flex;align-items:center;justify-content:center;font-size:1.75rem;">📝</div>
                            <p style="font-size:1rem; font-weight:600; color:var(--text-secondary);">Belum Ada Jadwal Tes</p>
                            <p style="font-size:0.875rem; color:var(--text-muted); max-width:32rem;">
                                @if($registration->status === 'terverifikasi')
                                    Pendaftaran Anda sudah terverifikasi. Panitia akan segera menetapkan jadwal tes akademik.
                                @else
                                    Jadwal tes akan tersedia setelah pendaftaran diverifikasi panitia.
                                @endif
                            </p>
                        </div>
                    @else
                        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:1rem;">
                            @foreach($assignments as $assignment)
                                @php
                                    $siapDikerjakan = $assignment->status === 'terjadwal'
                                        && $assignment->alasan_tidak_bisa_mengerjakan === null;
                                    $badge = match(true) {
                                        $assignment->status === 'selesai' => 'background:var(--info-bg); color:var(--info-fg);',
                                        $assignment->status === 'berlangsung', $siapDikerjakan => 'background:var(--warning-bg); color:var(--warning-fg);',
                                        default => 'background:var(--surface-muted); color:var(--text-muted);',
                                    };
                                @endphp
                                <div style="border:1px solid var(--border-default); border-radius:0.75rem; padding:1.25rem; background:var(--surface-card); display:flex; flex-direction:column; gap:0.65rem;">
                                    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:0.5rem;">
                                        <div>
                                            <p style="font-weight:700; color:var(--text-strong);">{{ $assignment->exam?->nama ?? 'Tes dihapus' }}</p>
                                            <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">{{ $assignment->exam?->mata_pelajaran ?: 'Tes Akademik' }} • {{ $assignment->exam?->durasi_menit ?? 0 }} menit</p>
                                        </div>
                                        <span class="badge" style="{{ $badge }}">{{ $siapDikerjakan ? 'Siap Dikerjakan' : $assignment->status_label }}</span>
                                    </div>
                                    <div style="font-size:0.8125rem; color:var(--text-secondary);">
                                        <p><strong>Jadwal:</strong> {{ $assignment->dijadwalkan_mulai?->translatedFormat('d M Y, H:i') }} — {{ $assignment->dijadwalkan_selesai?->translatedFormat('d M Y, H:i') }} WIB</p>
                                        @if($assignment->status === 'selesai')
                                            <p style="margin-top:0.25rem;"><strong>Nilai:</strong> {{ number_format($assignment->nilai, 2, ',', '.') }} — {{ $pengumumanSudahDiumumkan ? ($registration->status_kelulusan_label ?? 'Menunggu pengumuman') : 'Menunggu pengumuman' }}</p>
                                        @elseif($siapDikerjakan)
                                            <p style="margin-top:0.25rem; color:var(--warning-fg); font-weight:600;">Jadwal tes sudah dimulai. Silakan mulai mengerjakan sekarang.</p>
                                        @endif
                                    </div>
                                    @if($canTakeExams)
                                        <div style="margin-top:auto;">
                                            @if($assignment->status === 'selesai')
                                                <a href="{{ route('calon-siswa.exams.result', $assignment) }}" class="btn btn-secondary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Lihat Hasil</a>
                                            @elseif($assignment->status === 'berlangsung')
                                                <a href="{{ route('calon-siswa.exams.work', $assignment) }}" class="btn btn-primary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Lanjutkan Tes</a>
                                            @elseif($siapDikerjakan)
                                                <form method="POST" action="{{ route('calon-siswa.exams.start', $assignment) }}" onsubmit="return confirm('Mulai mengerjakan tes sekarang? Waktu akan berjalan setelah tombol ditekan.');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Mulai Mengerjakan</button>
                                                </form>
                                            @else
                                                <a href="{{ route('calon-siswa.exams.show', $assignment) }}" class="btn btn-secondary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Lihat Detail</a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-body);">Data Pendaftaran</h2>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach([
                            'Nama Lengkap' => $registration->nama_lengkap,
                            'NISN' => $registration->nisn ?: '-',
                            'NIK' => $registration->nik ?: '-',
                            'Jenis Kelamin' => $registration->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                            'Tempat, Tanggal Lahir' => trim(($registration->tempat_lahir ?: '-').', '.($registration->tanggal_lahir?->translatedFormat('d F Y') ?: '-')),
                            'Usia' => $registration->usia !== null ? $registration->usia.' tahun' : '-',
                            'Agama' => $registration->agama,
                            'Asal Sekolah' => $registration->asal_sekolah,
                            'Nomor HP' => $registration->no_hp,
                            'Nama Ayah' => $registration->nama_ayah ?: '-',
                            'Nama Ibu' => $registration->nama_ibu ?: '-',
                            'Alamat' => $registration->alamat ?: '-',
                        ] as $label => $value)
                            <div style="display:flex; flex-direction:column; gap:0.25rem;">
                                <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600;">{{ $label }}</span>
                                <span style="font-size:0.875rem; color:var(--text-body); font-weight:500;">{{ $value }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
