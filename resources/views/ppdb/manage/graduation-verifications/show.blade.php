<x-app-layout>
    <x-slot name="title">Verifikasi Kelulusan — {{ $registration->nama_lengkap }}</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Verifikasi Kelulusan</h1>
            <p class="page-subtitle">{{ $registration->nomor_pendaftaran }} — {{ $registration->nama_lengkap }}</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:0.75rem; flex-wrap:wrap;">
            <a href="{{ route('ppdb.manage.graduation-verifications.index') }}" style="font-size:0.8125rem; font-weight:600; color:var(--color-primary-700); text-decoration:none;">&larr; Kembali ke verifikasi kelulusan</a>
            <a href="{{ route('ppdb.manage.results.student', $registration) }}" class="btn btn-secondary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Rincian Hasil Tes</a>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Status Kelulusan &amp; Daftar Ulang</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">
                        Peringkat <strong>#{{ $registration->peringkat_kelulusan ?? '-' }}</strong> dengan nilai akumulasi <strong>{{ $registration->nilai_akumulasi !== null ? number_format($registration->nilai_akumulasi, 2, ',', '.') : '—' }}</strong>.
                    </p>
                </div>
                @if($registration->kelulusanSudahDitolak())
                    <span class="badge" style="background:var(--danger-bg); color:var(--danger-fg); font-size:0.8125rem;">Ditolak / Perbaikan Data</span>
                @elseif($registration->kelulusanSudahDiverifikasi())
                    <span class="badge" style="background:var(--success-bg); color:var(--success-fg); font-size:0.8125rem;">Kelulusan Terverifikasi</span>
                @elseif($registration->sudahDaftarUlang())
                    <span class="badge" style="background:var(--warning-bg); color:var(--warning-fg); font-size:0.8125rem;">Menunggu Verifikasi</span>
                @else
                    <span class="badge" style="background:var(--surface-muted); color:var(--text-muted); font-size:0.8125rem;">Belum Daftar Ulang</span>
                @endif
            </div>
            <div class="card-body" style="display:flex; flex-direction:column; gap:1rem;">
                @if($registration->kelulusanSudahDiverifikasi())
                    <div class="alert alert-success" data-persistent>
                        <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span>Kelulusan diverifikasi {{ $registration->kelulusan_diverifikasi_at?->translatedFormat('d F Y, H:i') }} WIB oleh {{ $registration->kelulusanVerifier?->name ?? '-' }}. Calon siswa resmi diterima.</span>
                    </div>
                    <div>
                        <form method="POST" action="{{ route('ppdb.manage.graduation-verifications.reset', $registration) }}" onsubmit="return confirm('Batalkan verifikasi kelulusan ini? Data daftar ulang perlu diperiksa ulang.');">
                            @csrf
                            <button type="submit" class="btn btn-secondary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Batalkan Verifikasi</button>
                        </form>
                    </div>
                @elseif($registration->kelulusanSudahDitolak())
                    <div class="alert alert-error" data-persistent>
                        <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 001.414-1.414l-4-4z" clip-rule="evenodd"/></svg>
                        <span>Verifikasi kelulusan ditolak {{ $registration->kelulusan_ditolak_at?->translatedFormat('d F Y, H:i') }} WIB oleh {{ $registration->kelulusanRejector?->name ?? '-' }}. Alasan: <strong>{{ $registration->alasan_penolakan_kelulusan }}</strong> Calon siswa tetap dinyatakan lolos dan diminta memperbaiki data daftar ulang sebelum kelulusannya dapat diverifikasi kembali.</span>
                    </div>
                @elseif($registration->sudahDaftarUlang())
                    <div class="alert alert-warning" data-persistent>
                        <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        <span>Calon siswa telah daftar ulang pada {{ $registration->daftar_ulang_at?->translatedFormat('d F Y, H:i') }} WIB. Periksa data berikut sebelum memverifikasi kelulusan.</span>
                    </div>
                    <div style="display:flex; gap:0.75rem; flex-wrap:wrap; align-items:center;">
                        <form method="POST" action="{{ route('ppdb.manage.graduation-verifications.verify', $registration) }}">
                            @csrf
                            <button type="submit" id="btn-verifikasi-kelulusan" class="btn btn-primary">Verifikasi Kelulusan</button>
                        </form>
                        <form id="form-tolak-kelulusan" method="POST" action="{{ route('ppdb.manage.graduation-verifications.reject', $registration) }}">
                            @csrf
                            <input type="hidden" name="alasan_penolakan_kelulusan" id="alasan-penolakan-kelulusan-input" value="{{ old('alasan_penolakan_kelulusan') }}">
                            <button type="button" id="btn-tolak-kelulusan" class="btn btn-warning">Tolak/Perbaikan data</button>
                        </form>
                    </div>
                    @error('alasan_penolakan_kelulusan')
                        <p style="font-size:0.8125rem; color:var(--danger-fg);">{{ $message }}</p>
                    @enderror
                @else
                    <div class="alert alert-warning" data-persistent>
                        <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        <span>Calon siswa belum melakukan daftar ulang. Kelulusan baru dapat diverifikasi setelah calon siswa mengisi formulir daftar ulang.</span>
                    </div>
                    @if($daftarUlangInfo)
                        <div style="border:1px solid var(--border-default); border-radius:0.625rem; padding:0.875rem 1rem;">
                            <p style="font-size:0.75rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.04em;">Informasi Daftar Ulang</p>
                            <p style="font-size:0.875rem; color:var(--text-secondary); margin-top:0.35rem; white-space:pre-line;">{{ $daftarUlangInfo }}</p>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Data Calon Siswa</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">
                        @if($registration->sudahDaftarUlang())
                            Data berikut merupakan hasil pembaruan dari formulir daftar ulang.
                        @else
                            Data pendaftaran awal. Calon siswa belum memperbarui melalui daftar ulang.
                        @endif
                    </p>
                </div>
                <a href="{{ route('ppdb.manage.graduation-verifications.cetak', $registration) }}" target="_blank" rel="noopener" class="btn btn-primary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">
                    <x-pdf-icon />
                    Cetak PDF
                </a>
            </div>
            <div class="card-body">
                @if($registration->foto_url)
                    <div style="display:flex; gap:1rem; align-items:flex-start; margin-bottom:1rem;">
                        <a href="{{ $registration->foto_url }}" target="_blank" rel="noopener">
                            <img src="{{ $registration->foto_url }}" alt="Foto 4x6 {{ $registration->nama_lengkap }}" style="width:6rem; height:9rem; object-fit:cover; border-radius:0.5rem; border:1px solid var(--border-default);">
                        </a>
                        <div>
                            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600;">Foto 4x6</span>
                            <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">Klik foto untuk melihat ukuran penuh.</p>
                        </div>
                    </div>
                @endif
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach([
                        'Nama Lengkap' => $registration->nama_lengkap,
                        'NISN' => $registration->nisn ?: '-',
                        'NIK' => $registration->nik ?: '-',
                        'Jenis Kelamin' => $registration->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                        'Tempat, Tanggal Lahir' => trim(($registration->tempat_lahir ?: '-').', '.($registration->tanggal_lahir?->translatedFormat('d F Y') ?: '-')),
                        'Agama' => $registration->agama,
                        'Asal Sekolah' => $registration->asal_sekolah,
                        'Email Akun' => $registration->user?->email ?? '-',
                        'Nomor HP' => $registration->no_hp,
                        'Nama Ayah / Pekerjaan' => trim(($registration->nama_ayah ?: '-').' / '.($registration->pekerjaan_ayah ?: '-')),
                        'Nama Ibu / Pekerjaan' => trim(($registration->nama_ibu ?: '-').' / '.($registration->pekerjaan_ibu ?: '-')),
                        'Nomor HP Orang Tua' => $registration->no_hp_ortu ?: '-',
                        'Alamat' => $registration->alamat ?: '-',
                    ] as $label => $value)
                        <div style="display:flex; flex-direction:column; gap:0.25rem;">
                            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600;">{{ $label }}</span>
                            <span style="font-size:0.875rem; color:var(--text-body); font-weight:500;">{{ $value }}</span>
                        </div>
                    @endforeach
                </div>

                <div style="margin-top:1.5rem; display:flex; flex-direction:column; gap:0.75rem;">
                    <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600;">Dokumen Pendukung</span>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach([
                            ['label' => 'Kartu Keluarga (KK)', 'path' => $registration->kk_path, 'url' => $registration->kk_url],
                            ['label' => 'Akta Kelahiran', 'path' => $registration->akta_lahir_path, 'url' => $registration->akta_lahir_url],
                            ['label' => 'KTP Kedua Orang Tua', 'path' => $registration->ktp_ortu_path, 'url' => $registration->ktp_ortu_url],
                        ] as $dokumen)
                            @php $ekstensi = $dokumen['path'] ? strtolower(pathinfo($dokumen['path'], PATHINFO_EXTENSION)) : ''; @endphp
                            <div style="border:1px solid var(--border-default); border-radius:0.5rem; padding:0.75rem; display:flex; flex-direction:column; gap:0.5rem;">
                                <span style="font-size:0.8125rem; font-weight:600; color:var(--text-body);">{{ $dokumen['label'] }}</span>
                                @if($dokumen['url'])
                                    @if(in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp'], true))
                                        <a href="{{ $dokumen['url'] }}" target="_blank" rel="noopener">
                                            <img src="{{ $dokumen['url'] }}" alt="{{ $dokumen['label'] }} {{ $registration->nama_lengkap }}" style="width:100%; height:8rem; object-fit:cover; border-radius:0.375rem; border:1px solid var(--border-default);">
                                        </a>
                                    @else
                                        <div style="height:8rem; border-radius:0.375rem; border:1px dashed var(--border-strong); background:var(--surface-card); display:flex; flex-direction:column; align-items:center; justify-content:center; gap:0.25rem;">
                                            <span style="font-size:1.25rem; font-weight:800; color:var(--danger-fg); text-transform:uppercase;">{{ $ekstensi ?: 'File' }}</span>
                                            <span style="font-size:0.6875rem; color:var(--text-muted);">Klik Preview untuk melihat dokumen</span>
                                        </div>
                                    @endif
                                    <div style="display:flex; gap:0.5rem;">
                                        <a href="{{ $dokumen['url'] }}" target="_blank" rel="noopener" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.75rem;">Preview</a>
                                        <a href="{{ $dokumen['url'] }}" download class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.75rem;">Unduh</a>
                                    </div>
                                @else
                                    <div style="height:8rem; border-radius:0.375rem; border:1px dashed var(--border-strong); background:var(--surface-card); display:flex; align-items:center; justify-content:center;">
                                        <span style="font-size:0.75rem; color:var(--text-muted);">Belum diunggah</span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Riwayat Tes Akademik</h2>
            </div>
            <div class="card-body">
                @if($registration->examAssignments->isEmpty())
                    <p style="font-size:0.875rem; color:var(--text-muted);">Calon siswa tidak memiliki riwayat tes.</p>
                @else
                    <div style="overflow-x:auto;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Paket Tes</th>
                                    <th>Jadwal</th>
                                    <th>Status</th>
                                    <th>Nilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($registration->examAssignments as $assignment)
                                    <tr>
                                        <td style="font-weight:600;">{{ $assignment->exam?->nama ?? 'Tes dihapus' }}</td>
                                        <td style="font-size:0.8125rem;">{{ $assignment->dijadwalkan_mulai?->translatedFormat('d M Y, H:i') }} — {{ $assignment->dijadwalkan_selesai?->translatedFormat('d M Y, H:i') }}</td>
                                        <td>{{ $assignment->status_label }}</td>
                                        <td style="font-weight:700;">{{ $assignment->nilai !== null ? number_format($assignment->nilai, 2, ',', '.') : '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('btn-verifikasi-kelulusan')?.addEventListener('click', function (event) {
            event.preventDefault();
            const form = this.closest('form');

            Swal.fire({
                title: 'Verifikasi Kelulusan?',
                text: 'Calon siswa akan dinyatakan resmi diterima sebagai peserta didik baru.',
                icon: 'question',
                iconHtml: '<svg class="size-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/></svg>',
                width: '18rem',
                padding: '1.25rem',
                showCancelButton: true,
                confirmButtonText: 'Ya, Verifikasi',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                confirmButtonColor: 'oklch(0.50 0.18 160)',
                cancelButtonColor: 'oklch(0.55 0.02 240)',
                customClass: {
                    popup: 'rounded-xl',
                    title: 'text-sm font-semibold m-0!',
                    htmlContainer: 'text-xs leading-relaxed mt-1.5',
                    icon: 'size-5! border-0! bg-transparent! m-0! mb-2! text-[0.3125rem]!',
                    actions: 'flex justify-center gap-2 mt-4 w-auto!',
                    confirmButton: 'w-auto! flex-none rounded-md px-3 py-1.5 text-xs font-semibold m-0!',
                    cancelButton: 'w-auto! flex-none rounded-md px-3 py-1.5 text-xs font-semibold m-0!',
                },
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        document.getElementById('btn-tolak-kelulusan')?.addEventListener('click', function () {
            const inputAlasan = document.getElementById('alasan-penolakan-kelulusan-input');
            const formTolak = document.getElementById('form-tolak-kelulusan');

            Swal.fire({
                title: 'Tolak Kelulusan?',
                text: 'Calon siswa tetap dinyatakan lolos, namun verifikasinya ditolak dan diminta memperbaiki data daftar ulang. Masukkan alasan penolakan kelulusan.',
                icon: 'warning',
                iconHtml: '<svg class="size-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/></svg>',
                input: 'textarea',
                inputLabel: 'Alasan Penolakan Kelulusan',
                inputPlaceholder: 'Contoh: Berkas daftar ulang tidak lengkap.',
                inputValue: inputAlasan?.value ?? '',
                inputAttributes: {
                    maxlength: '1000',
                    rows: '3',
                },
                inputValidator: (value) => (!value || !value.trim()) ? 'Alasan penolakan wajib diisi.' : undefined,
                width: '28rem',
                padding: '1.25rem',
                showCancelButton: true,
                confirmButtonText: 'Ya, Tolak Kelulusan',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                confirmButtonColor: 'oklch(0.78 0.16 85)',
                cancelButtonColor: 'oklch(0.55 0.02 240)',
                customClass: {
                    popup: 'rounded-xl',
                    title: 'text-sm font-semibold m-0!',
                    htmlContainer: 'text-xs leading-relaxed mt-1.5',
                    icon: 'size-5! border-0! bg-transparent! m-0! mb-2! text-[0.3125rem]!',
                    input: 'form-input mt-3! mx-0! w-full! max-w-full! box-border! resize-y!',
                    inputLabel: 'text-xs font-semibold justify-start!',
                    actions: 'flex justify-center gap-2 mt-4 w-auto!',
                    confirmButton: 'w-auto! flex-none rounded-md px-3 py-1.5 text-xs font-semibold m-0!',
                    cancelButton: 'w-auto! flex-none rounded-md px-3 py-1.5 text-xs font-semibold m-0!',
                },
            }).then((result) => {
                if (result.isConfirmed && inputAlasan && formTolak) {
                    inputAlasan.value = String(result.value).trim();
                    formTolak.submit();
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
