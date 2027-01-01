<x-app-layout>
    <x-slot name="title">Detail Pendaftar PPDB</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Detail Pendaftar PPDB</h1>
            <p class="page-subtitle">{{ $registration->nomor_pendaftaran }} — {{ $registration->nama_lengkap }}</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:0.75rem; flex-wrap:wrap;">
            <a href="{{ route('ppdb.manage.registrations.index') }}" style="font-size:0.8125rem; font-weight:600; color:var(--color-primary-700); text-decoration:none;">&larr; Kembali ke daftar pendaftar</a>
            <div style="display:flex; gap:0.5rem;">
                <a href="{{ route('ppdb.manage.assignments.index') }}" class="btn btn-secondary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Semua Jadwal</a>
                <a href="{{ route('ppdb.manage.results.index') }}" class="btn btn-secondary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Hasil Tes</a>
            </div>
        </div>

        @php
            $statusStyle = match($registration->status) {
                'terverifikasi' => 'background:var(--success-bg); color:var(--success-fg);',
                'daftar_ulang' => 'background:var(--info-bg); color:var(--info-fg);',
                'ditolak' => 'background:var(--danger-bg); color:var(--danger-fg);',
                default => 'background:var(--warning-bg); color:var(--warning-fg);',
            };
        @endphp

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Status Pendaftaran</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">
                        {{ $registration->verified_at ? 'Diproses '.$registration->verified_at->translatedFormat('d F Y, H:i').' WIB oleh '.($registration->verifier?->name ?? '-') : 'Belum diproses panitia' }}
                    </p>
                </div>
                <span class="badge" style="{{ $statusStyle }} font-size:0.8125rem;">{{ $registration->status_label }}</span>
            </div>
            <div class="card-body" style="display:flex; flex-direction:column; gap:1rem;">
                @if($registration->status === 'menunggu_verifikasi')
                    <div class="alert alert-warning">
                        <span>Periksa kelengkapan data pendaftar sebelum memverifikasi. Calon siswa hanya dapat mengikuti tes setelah terverifikasi.</span>
                    </div>
                    <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                        <form method="POST" action="{{ route('ppdb.manage.registrations.verify', $registration) }}" id="form-verifikasi-pendaftaran">
                            @csrf
                            <button type="button" id="btn-verifikasi-pendaftaran" class="btn btn-primary">Verifikasi Pendaftaran</button>
                        </form>
                    </div>
                @endif

                @if($registration->status === 'ditolak' && $registration->catatan_verifikasi)
                    <div class="alert alert-error"><span><strong>Catatan penolakan:</strong> {{ $registration->catatan_verifikasi }}</span></div>
                @endif

                @if($registration->status !== 'ditolak')
                    @if($registration->examAssignments->isNotEmpty())
                        <div class="alert alert-info">
                            <span>Pendaftaran tidak dapat ditolak karena calon siswa sudah dijadwalkan tes.</span>
                        </div>
                        <div>
                            <button type="button" class="btn btn-danger" style="padding:0.4rem 0.85rem; font-size:0.8125rem; opacity:0.5; cursor:not-allowed;" disabled>Tolak Pendaftaran</button>
                        </div>
                    @else
                        <details style="border:1px solid var(--border-default); border-radius:0.625rem; padding:0.875rem 1rem;">
                            <summary style="cursor:pointer; font-size:0.875rem; font-weight:700; color:var(--text-secondary);">Tolak Pendaftaran</summary>
                            <form method="POST" action="{{ route('ppdb.manage.registrations.reject', $registration) }}" style="margin-top:0.75rem; display:flex; flex-direction:column; gap:0.5rem;">
                                @csrf
                                <label for="catatan_verifikasi" class="form-label">Catatan Penolakan <span style="color:red;">*</span></label>
                                <textarea id="catatan_verifikasi" name="catatan_verifikasi" rows="2" class="form-input" required placeholder="Contoh: Berkas tidak lengkap.">{{ old('catatan_verifikasi') }}</textarea>
                                @error('catatan_verifikasi')<p style="font-size:0.75rem; color:var(--danger-fg);">{{ $message }}</p>@enderror
                                <div><button type="submit" class="btn btn-danger" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Tolak Pendaftaran</button></div>
                            </form>
                        </details>
                    @endif
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Biodata Calon Siswa</h2>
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
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Jadwal Tes Akademik</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Tes hanya dapat diakses calon siswa pada rentang jadwal berikut.</p>
                </div>
            </div>
            <div class="card-body" style="display:flex; flex-direction:column; gap:1rem;">
                @if($registration->status === 'terverifikasi')
                    <div>
                        @include('ppdb.manage.assignments._kuota-harian', [
                            'rutePilih' => 'ppdb.manage.registrations.show',
                            'parameterPilih' => ['registration' => $registration],
                        ])
                    </div>

                    @if($exams->isEmpty())
                        <div class="alert alert-warning"><span>Belum ada paket tes yang diterbitkan. Buat dan terbitkan paket tes terlebih dahulu.</span></div>
                    @else
                        @php
                            $mulaiDefault = $tanggalTerpilih->isToday()
                                ? now()
                                : $tanggalTerpilih->copy()->setTime(9, 0);
                            $selesaiDefault = $mulaiDefault->copy()->addHour();
                        @endphp

                        <form method="POST" action="{{ route('ppdb.manage.assignments.store') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:0.75rem; align-items:end;">
                            @csrf
                            <input type="hidden" name="ppdb_registration_id" value="{{ $registration->id }}">
                            <div style="grid-column:1 / -1;">
                                <p style="font-size:0.75rem; color:var(--text-muted);">Tanggal tes dapat dipilih bebas. Jika tanggal tujuan sudah penuh, pilih tanggal lain yang masih memiliki sisa kuota. Paket tes yang sudah dijadwalkan untuk calon siswa ini tidak dapat dipilih lagi.</p>
                            </div>
                            <div>
                                <label for="ppdb_exam_id" class="form-label">Paket Tes</label>
                                <select id="ppdb_exam_id" name="ppdb_exam_id" class="form-input" required>
                                    <option value="">— Pilih Paket —</option>
                                    @foreach($exams as $exam)
                                        @php
                                            $examSudahDijadwalkan = $registration->examAssignments->contains('ppdb_exam_id', $exam->id);
                                        @endphp
                                        <option value="{{ $exam->id }}" @selected((string) old('ppdb_exam_id') === (string) $exam->id) @disabled($examSudahDijadwalkan)>
                                            {{ $exam->nama }} ({{ $exam->questions_count }} soal, {{ $exam->durasi_menit }} menit){{ $examSudahDijadwalkan ? ' — Sudah dijadwalkan' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ppdb_exam_id')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="dijadwalkan_mulai" class="form-label">Tanggal &amp; Jam Mulai</label>
                                <input id="dijadwalkan_mulai" name="dijadwalkan_mulai" type="datetime-local" class="form-input" value="{{ old('dijadwalkan_mulai', $mulaiDefault->format('Y-m-d\TH:i')) }}" required>
                                @error('dijadwalkan_mulai')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="dijadwalkan_selesai" class="form-label">Tanggal &amp; Jam Selesai</label>
                                <input id="dijadwalkan_selesai" name="dijadwalkan_selesai" type="datetime-local" class="form-input" value="{{ old('dijadwalkan_selesai', $selesaiDefault->format('Y-m-d\TH:i')) }}" required>
                                @error('dijadwalkan_selesai')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary">Tambah Jadwal</button>
                            </div>
                        </form>
                    @endif
                @else
                    <div class="alert alert-warning"><span>Verifikasi pendaftaran terlebih dahulu sebelum menjadwalkan tes.</span></div>
                @endif

                @if($registration->examAssignments->isNotEmpty())
                    <div style="overflow-x:auto;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Paket Tes</th>
                                    <th>Jadwal</th>
                                    <th>Status</th>
                                    <th>Nilai</th>
                                    <th style="text-align:right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($registration->examAssignments as $assignment)
                                    <tr>
                                        <td style="font-weight:600;">{{ $assignment->exam?->nama ?? 'Tes dihapus' }}</td>
                                        <td style="font-size:0.8125rem;">
                                            {{ $assignment->dijadwalkan_mulai?->translatedFormat('d M Y, H:i') }} — {{ $assignment->dijadwalkan_selesai?->translatedFormat('d M Y, H:i') }}
                                        </td>
                                        <td>{{ $assignment->status_label }}</td>
                                        <td style="font-weight:700;">{{ $assignment->nilai !== null ? number_format($assignment->nilai, 2, ',', '.') : '—' }}</td>
                                        <td style="text-align:right; white-space:nowrap;">
                                            @if($assignment->status === 'selesai')
                                                <a href="{{ route('ppdb.manage.results.show', $assignment) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Hasil</a>
                                            @elseif($assignment->status === 'terjadwal')
                                                <form method="POST" action="{{ route('ppdb.manage.assignments.destroy', $assignment) }}" style="display:inline;" onsubmit="return confirm('Hapus jadwal tes ini?');">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="btn btn-danger" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Hapus</button>
                                                </form>
                                            @endif
                                        </td>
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
        document.getElementById('btn-verifikasi-pendaftaran')?.addEventListener('click', function () {
            const form = document.getElementById('form-verifikasi-pendaftaran');

            Swal.fire({
                title: 'Verifikasi Pendaftaran?',
                text: 'Calon siswa akan dapat mengikuti tes setelah diverifikasi.',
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
                if (result.isConfirmed && form) {
                    form.submit();
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
