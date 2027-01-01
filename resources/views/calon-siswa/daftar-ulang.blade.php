<x-app-layout>
    <x-slot name="title">Daftar Ulang PPDB</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Daftar Ulang PPDB</h1>
            <p class="page-subtitle">Lengkapi dan perbarui data Anda sebagai syarat akhir penerimaan peserta didik baru.</p>
        </div>
    </x-slot>

    @php
        $formRow = 'display:flex; align-items:flex-start; gap:0.5rem; flex-wrap:wrap;';
        $formLabel = 'flex:0 0 10.5rem; margin:0; font-size:0.8125rem; font-weight:500; color:var(--text-body);';
        $formInput = 'flex:1 1 12rem; min-width:0; border-radius:0; border:1px solid var(--border-strong); padding:0.35rem 0.5rem; font-size:0.8125rem;';
        $formError = 'width:100%; font-size:0.75rem; color:var(--danger-fg);';
        $sectionTitle = 'font-size:0.8125rem; font-weight:700; color:var(--text-strong); text-transform:uppercase; letter-spacing:0.03em; margin:0 0 0.75rem; padding-bottom:0.35rem; border-bottom:1px solid var(--border-strong);';
    @endphp

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1.25rem; max-width:56rem;">

        <a href="{{ route('calon-siswa.dashboard') }}" style="font-size:0.8125rem; font-weight:600; color:var(--color-primary-700); text-decoration:none;">&larr; Kembali ke dashboard</a>

        @if(request()->boolean('upload_error'))
            {{-- Alert: Total ukuran unggahan melebihi batas server --}}
            <div class="flex items-start gap-2.5 rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5">
                <svg class="mt-0.5 size-4 shrink-0 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.374L2.697 17.376A2.25 2.25 0 004.64 21h14.72a2.25 2.25 0 001.944-3.624l-2.697-4.624A2.25 2.25 0 0016.697 12H7.303a2.25 2.25 0 00-1.944 1.376L2.697 17.376zM12 15.75h.007v.008H12v-.008z"/></svg>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-red-800">Upload Gagal</p>
                    <p class="mt-0.5 text-xs leading-relaxed text-red-700">
                        Ukuran total file yang diunggah terlalu besar. Pastikan foto maksimal 2 MB dan setiap dokumen pendukung maksimal 3 MB, lalu kirim ulang formulir.
                    </p>
                </div>
            </div>
        @endif

        @if($registration->kelulusanSudahDiverifikasi())
            {{-- Alert: Kelulusan terverifikasi --}}
            <div class="flex items-start gap-2.5 rounded-lg border border-green-200 bg-green-50 px-3.5 py-2.5">
                <svg class="mt-0.5 size-4 shrink-0 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-green-800">Kelulusan Anda Sudah Terverifikasi</p>
                    <p class="mt-0.5 text-xs leading-relaxed text-green-700">
                        Selamat! Anda resmi diterima sebagai peserta didik baru. Daftar ulang diverifikasi
                        <span class="font-semibold">{{ $registration->kelulusan_diverifikasi_at?->translatedFormat('d F Y, H:i') }} WIB</span>.
                        Informasi selanjutnya akan disampaikan panitia.
                    </p>
                </div>
            </div>
        @elseif($registration->kelulusanSudahDitolak())
            {{-- Alert: Data daftar ulang ditolak, perlu perbaikan --}}
            <div class="flex items-start gap-2.5 rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5">
                <svg class="mt-0.5 size-4 shrink-0 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.374L2.697 17.376A2.25 2.25 0 004.64 21h14.72a2.25 2.25 0 001.944-3.624l-2.697-4.624A2.25 2.25 0 0016.697 12H7.303a2.25 2.25 0 00-1.944 1.376L2.697 17.376zM12 15.75h.007v.008H12v-.008z"/></svg>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-red-800">Data Daftar Ulang Ditolak / Perlu Perbaikan</p>
                    <p class="mt-0.5 text-xs leading-relaxed text-red-700">
                        Verifikasi kelulusan Anda ditolak pada <span class="font-semibold">{{ $registration->kelulusan_ditolak_at?->translatedFormat('d F Y, H:i') }} WIB</span>
                        dengan alasan: <span class="font-semibold">{{ $registration->alasan_penolakan_kelulusan }}</span>
                        Silakan perbaiki data yang kurang pada formulir di bawah ini, lalu kirim kembali untuk diverifikasi ulang.
                        @if(! $landing->daftarUlangDibuka())
                            <span class="font-semibold">Catatan: periode perbaikan data saat ini belum dibuka atau sudah ditutup, hubungi panitia PPDB.</span>
                        @endif
                    </p>
                </div>
            </div>
        @elseif($registration->sudahDaftarUlang())
            {{-- Alert: Daftar ulang terkirim, menunggu verifikasi --}}
            <div class="flex items-start gap-2.5 rounded-lg border border-amber-200 bg-amber-50 px-3.5 py-2.5">
                <svg class="mt-0.5 size-4 shrink-0 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-amber-800">Daftar Ulang Terkirim</p>
                    <p class="mt-0.5 text-xs leading-relaxed text-amber-700">
                        Daftar ulang Anda dikirim pada <span class="font-semibold">{{ $registration->daftar_ulang_at?->translatedFormat('d F Y, H:i') }} WIB</span>.
                        Panitia sedang memverifikasi data Anda. Halaman ini akan diperbarui setelah verifikasi selesai.
                    </p>
                </div>
            </div>
        @elseif(! $landing->daftarUlangDibuka())
            {{-- Alert: Periode daftar ulang belum dibuka / sudah ditutup --}}
            @php
                $daftarUlangBelumDibuka = $landing->ppdb_daftar_ulang_mulai !== null && now()->startOfDay()->lessThan($landing->ppdb_daftar_ulang_mulai);
            @endphp
            <div class="flex items-start gap-2.5 rounded-lg border px-3.5 py-2.5 {{ $daftarUlangBelumDibuka ? 'border-sky-200 bg-sky-50' : 'border-red-200 bg-red-50' }}">
                @if($daftarUlangBelumDibuka)
                    <svg class="mt-0.5 size-4 shrink-0 text-sky-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                @else
                    <svg class="mt-0.5 size-4 shrink-0 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                @endif
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold {{ $daftarUlangBelumDibuka ? 'text-sky-800' : 'text-red-800' }}">
                        Periode Daftar Ulang {{ $daftarUlangBelumDibuka ? 'Belum Dibuka' : 'Sudah Ditutup' }}
                    </p>
                    <p class="mt-0.5 text-xs leading-relaxed {{ $daftarUlangBelumDibuka ? 'text-sky-700' : 'text-red-700' }}">
                        @if($daftarUlangBelumDibuka)
                            Daftar ulang dibuka mulai <span class="font-semibold">{{ $landing->ppdb_daftar_ulang_mulai->translatedFormat('d F Y') }}</span>.
                        @elseif($landing->ppdb_daftar_ulang_selesai !== null)
                            Periode daftar ulang berakhir pada <span class="font-semibold">{{ $landing->ppdb_daftar_ulang_selesai->translatedFormat('d F Y') }}</span>. Hubungi panitia PPDB untuk informasi lebih lanjut.
                        @endif
                    </p>
                </div>
            </div>
        @endif

        @if(! $registration->kelulusanSudahDiverifikasi() && $landing->daftarUlangDibuka() && (! $registration->sudahDaftarUlang() || $registration->kelulusanSudahDitolak()))
            <div style="background:var(--surface-card); border:1px solid var(--border-strong); padding:2rem 2.25rem; display:flex; flex-direction:column; gap:1.25rem;">

                {{-- Kop formulir --}}
                <div style="display:flex; align-items:center; gap:1rem; border-bottom:3px double var(--border-strong); padding-bottom:0.75rem;">
                    <img src="{{ asset('images/logo-mtsn-3.png') }}" alt="Logo MTsN 3 Mojokerto" style="width:5.75rem; height:5.75rem; object-fit:contain; flex-shrink:0;">
                    <div style="flex:1; min-width:0; text-align:center;">
                        <p style="font-size:1rem; font-weight:700; letter-spacing:0.03em; text-transform:uppercase; color:var(--text-strong);">
                            MTs Negeri 3 Mojokerto
                        </p>
                        <p style="font-size:0.75rem; color:var(--text-secondary); margin-top:0.15rem;">
                            Jl. Pendidikan No.2 Sumbertebu, Kec. Bangsal, Kab. Mojokerto 621381
                        </p>
                        <p style="font-size:0.75rem; color:var(--text-secondary); margin-top:0.1rem;">
                            NPSN : 20582223
                            &middot; Telp. (0321) 321890
                        </p>
                    </div>
                    <img src="{{ asset('images/logo-kemenag.png') }}" alt="Logo Kementerian Agama RI" style="width:5.75rem; height:5.75rem; object-fit:contain; flex-shrink:0;">
                </div>

                <div style="text-align:center;">
                    <h2 style="font-size:0.9375rem; font-weight:700; text-transform:uppercase; letter-spacing:0.02em; color:var(--text-strong);">Formulir Daftar Ulang Penerimaan Peserta Didik Baru (PPDB)</h2>
                </div>

                <table style="font-size:0.8125rem; color:var(--text-body); border-collapse:collapse;">
                    <tr>
                        <td style="padding:0.1rem 0.5rem 0.1rem 0;">Nomor Pendaftaran</td>
                        <td style="padding:0.1rem 0.5rem 0.1rem 0;">:</td>
                        <td style="padding:0.1rem 0; font-weight:600;">{{ $registration->nomor_pendaftaran }}</td>
                    </tr>
                    <tr>
                        <td style="padding:0.1rem 0.5rem 0.1rem 0;">Nama Calon Siswa</td>
                        <td style="padding:0.1rem 0.5rem 0.1rem 0;">:</td>
                        <td style="padding:0.1rem 0; font-weight:600;">{{ $registration->nama_lengkap }}</td>
                    </tr>
                </table>

                @if($landing->ppdb_daftar_ulang_info || $landing->ppdb_daftar_ulang_mulai || $landing->ppdb_daftar_ulang_selesai)
                    {{-- Alert: Informasi daftar ulang dari panitia --}}
                    <div class="flex items-start gap-2.5 rounded-lg border border-sky-200 bg-sky-50 px-3.5 py-2.5">
                        <svg class="mt-0.5 size-4 shrink-0 text-sky-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                        <div class="min-w-0 flex-1 text-xs leading-relaxed text-sky-800">
                            <p class="text-sm font-semibold">Informasi Daftar Ulang</p>
                            @if($landing->ppdb_daftar_ulang_mulai || $landing->ppdb_daftar_ulang_selesai)
                                <p class="mt-0.5">
                                    <span class="font-semibold">Periode:</span>
                                    {{ $landing->ppdb_daftar_ulang_mulai?->translatedFormat('d F Y') ?? '—' }}
                                    s.d. {{ $landing->ppdb_daftar_ulang_selesai?->translatedFormat('d F Y') ?? '—' }}
                                </p>
                            @endif
                            @if($landing->ppdb_daftar_ulang_info)
                                <p class="mt-0.5 whitespace-pre-line">{{ $landing->ppdb_daftar_ulang_info }}</p>
                            @endif
                        </div>
                    </div>
                @endif

                <form id="form-daftar-ulang" method="POST" action="{{ route('calon-siswa.daftar-ulang.store') }}" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:1.25rem;">
                    @csrf

                    <div style="display:flex; gap:1.5rem; align-items:flex-start; flex-wrap:wrap;">
                        <div style="flex:1 1 22rem; display:flex; flex-direction:column; gap:0.6rem;">
                            <h3 style="{{ $sectionTitle }}">A. Keterangan Calon Siswa</h3>

                            <div style="{{ $formRow }}">
                                <label for="nama_lengkap" class="form-label" style="{{ $formLabel }}">Nama Lengkap <span style="color:red;">*</span> :</label>
                                <input id="nama_lengkap" name="nama_lengkap" type="text" class="form-input" style="{{ $formInput }}" value="{{ old('nama_lengkap', $registration->nama_lengkap) }}" required>
                                @error('nama_lengkap')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                            </div>
                            <div style="{{ $formRow }}">
                                <label for="nisn" class="form-label" style="{{ $formLabel }}">NISN :</label>
                                <input id="nisn" name="nisn" type="text" class="form-input" style="{{ $formInput }}" value="{{ old('nisn', $registration->nisn) }}">
                                @error('nisn')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                            </div>
                            <div style="{{ $formRow }}">
                                <label for="nik" class="form-label" style="{{ $formLabel }}">NIK :</label>
                                <input id="nik" name="nik" type="text" class="form-input" style="{{ $formInput }}" value="{{ old('nik', $registration->nik) }}">
                                @error('nik')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                            </div>
                            <div style="{{ $formRow }}">
                                <label for="jenis_kelamin" class="form-label" style="{{ $formLabel }}">Jenis Kelamin <span style="color:red;">*</span> :</label>
                                <select id="jenis_kelamin" name="jenis_kelamin" class="form-input" style="{{ $formInput }}" required>
                                    <option value="L" @selected(old('jenis_kelamin', $registration->jenis_kelamin) === 'L')>Laki-laki</option>
                                    <option value="P" @selected(old('jenis_kelamin', $registration->jenis_kelamin) === 'P')>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                            </div>
                            <div style="{{ $formRow }}">
                                <label for="tempat_lahir" class="form-label" style="{{ $formLabel }}">Tempat Lahir :</label>
                                <input id="tempat_lahir" name="tempat_lahir" type="text" class="form-input" style="{{ $formInput }}" value="{{ old('tempat_lahir', $registration->tempat_lahir) }}">
                                @error('tempat_lahir')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                            </div>
                            <div style="{{ $formRow }}">
                                <label for="tanggal_lahir" class="form-label" style="{{ $formLabel }}">Tanggal Lahir :</label>
                                <input id="tanggal_lahir" name="tanggal_lahir" type="date" class="form-input" style="{{ $formInput }}" value="{{ old('tanggal_lahir', $registration->tanggal_lahir?->format('Y-m-d')) }}">
                                @error('tanggal_lahir')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                            </div>
                            <div style="{{ $formRow }}">
                                <label for="usia" class="form-label" style="{{ $formLabel }}">Usia :</label>
                                <input id="usia" name="usia" type="text" class="form-input" style="{{ $formInput }} background:var(--surface-muted); cursor:not-allowed;" value="{{ $registration->usia !== null ? $registration->usia.' tahun' : '' }}" placeholder="Otomatis dari tanggal lahir" disabled>
                            </div>
                            <div style="{{ $formRow }}">
                                <label for="agama" class="form-label" style="{{ $formLabel }}">Agama <span style="color:red;">*</span> :</label>
                                <input id="agama" name="agama" type="text" class="form-input" style="{{ $formInput }}" value="{{ old('agama', $registration->agama) }}" required>
                                @error('agama')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                            </div>
                            <div style="{{ $formRow }}">
                                <label for="asal_sekolah" class="form-label" style="{{ $formLabel }}">Asal Sekolah <span style="color:red;">*</span> :</label>
                                <input id="asal_sekolah" name="asal_sekolah" type="text" class="form-input" style="{{ $formInput }}" value="{{ old('asal_sekolah', $registration->asal_sekolah) }}" required>
                                @error('asal_sekolah')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                            </div>
                            <div style="{{ $formRow }}">
                                <label for="no_hp" class="form-label" style="{{ $formLabel }}">Nomor HP <span style="color:red;">*</span> :</label>
                                <input id="no_hp" name="no_hp" type="text" class="form-input" style="{{ $formInput }}" value="{{ old('no_hp', $registration->no_hp) }}" required>
                                @error('no_hp')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                            </div>
                            <div style="{{ $formRow }}">
                                <label for="alamat" class="form-label" style="{{ $formLabel }}">Alamat Lengkap <span style="color:red;">*</span> :</label>
                                <textarea id="alamat" name="alamat" rows="2" class="form-input" style="{{ $formInput }}; resize:vertical;" required>{{ old('alamat', $registration->alamat) }}</textarea>
                                @error('alamat')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div x-data="{ fotoPreview: @js($registration->foto_url) }" style="display:flex; flex-direction:column; gap:0.35rem; width:9rem;">
                            <span style="font-size:0.8125rem; font-weight:500; color:var(--text-body);">Foto 4x6 <span style="color:red;">*</span></span>
                            <div style="width:7.5rem; height:11.25rem; border:1px dashed var(--border-strong); overflow:hidden; background:var(--surface-card); display:flex; align-items:center; justify-content:center;">
                                <template x-if="fotoPreview">
                                    <img :src="fotoPreview" alt="Pratinjau foto 4x6" style="width:100%; height:100%; object-fit:cover;">
                                </template>
                                <span x-show="!fotoPreview" style="font-size:0.6875rem; color:var(--text-muted); text-align:center; padding:0 0.5rem;">Belum ada foto</span>
                            </div>
                            <input id="foto" name="foto" type="file" class="form-input" accept="image/jpeg,image/png,image/webp" {{ $registration->foto_path ? '' : 'required' }}
                                   style="border-radius:0; font-size:0.6875rem; padding:0.25rem 0.35rem;"
                                   x-on:change="const file = $event.target.files[0]; fotoPreview = file ? URL.createObjectURL(file) : @js($registration->foto_url);">
                             <p style="font-size:0.6875rem; color:var(--text-muted);">JPG/PNG, maks. 2 MB.</p>
                             <div class="flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 px-2.5 py-2">
                                  <svg class="mt-0.5 size-3.5 shrink-0 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                                  <p class="text-[0.6875rem] font-medium leading-relaxed text-red-700">Foto bebas formal mengenakan baju berkerah. Foto tidak pecah saat di-download &amp; dapat dicetak ukuran 4x6.</p>
                              </div>
                            @error('foto')<p style="font-size:0.75rem; color:var(--danger-fg);">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div style="display:flex; flex-direction:column; gap:0.6rem;">
                        <h3 style="{{ $sectionTitle }}">B. Keterangan Orang Tua / Wali</h3>
                        <div style="{{ $formRow }}">
                            <label for="nama_ayah" class="form-label" style="{{ $formLabel }}">Nama Ayah <span style="color:red;">*</span> :</label>
                            <input id="nama_ayah" name="nama_ayah" type="text" class="form-input" style="{{ $formInput }}" value="{{ old('nama_ayah', $registration->nama_ayah) }}" required>
                            @error('nama_ayah')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                        </div>
                        <div style="{{ $formRow }}">
                            <label for="pekerjaan_ayah" class="form-label" style="{{ $formLabel }}">Pekerjaan Ayah :</label>
                            <input id="pekerjaan_ayah" name="pekerjaan_ayah" type="text" class="form-input" style="{{ $formInput }}" value="{{ old('pekerjaan_ayah', $registration->pekerjaan_ayah) }}">
                            @error('pekerjaan_ayah')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                        </div>
                        <div style="{{ $formRow }}">
                            <label for="nama_ibu" class="form-label" style="{{ $formLabel }}">Nama Ibu <span style="color:red;">*</span> :</label>
                            <input id="nama_ibu" name="nama_ibu" type="text" class="form-input" style="{{ $formInput }}" value="{{ old('nama_ibu', $registration->nama_ibu) }}" required>
                            @error('nama_ibu')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                        </div>
                        <div style="{{ $formRow }}">
                            <label for="pekerjaan_ibu" class="form-label" style="{{ $formLabel }}">Pekerjaan Ibu :</label>
                            <input id="pekerjaan_ibu" name="pekerjaan_ibu" type="text" class="form-input" style="{{ $formInput }}" value="{{ old('pekerjaan_ibu', $registration->pekerjaan_ibu) }}">
                            @error('pekerjaan_ibu')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                        </div>
                        <div style="{{ $formRow }}">
                            <label for="no_hp_ortu" class="form-label" style="{{ $formLabel }}">Nomor HP Orang Tua <span style="color:red;">*</span> :</label>
                            <input id="no_hp_ortu" name="no_hp_ortu" type="text" class="form-input" style="{{ $formInput }}" value="{{ old('no_hp_ortu', $registration->no_hp_ortu) }}" required>
                            @error('no_hp_ortu')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div style="display:flex; flex-direction:column; gap:0.6rem;">
                        <h3 style="{{ $sectionTitle }}">C. Dokumen Pendukung</h3>
                        <p style="font-size:0.8125rem; color:var(--text-muted); margin-bottom:0.5rem;">Upload dokumen pendukung (opsional). Format: PDF, JPG, PNG. Maksimal 3 MB per file.</p>
                        
                        <div style="{{ $formRow }}">
                            <label for="kk" class="form-label" style="{{ $formLabel }}">Kartu Keluarga (KK) :</label>
                            <div style="flex:1 1 12rem; min-width:0;">
                                <input id="kk" name="kk" type="file" class="form-input" style="{{ $formInput }}" accept=".pdf,.jpg,.jpeg,.png">
                                @if($registration->kk_path)
                                    <p style="font-size:0.75rem; color:var(--success-fg); margin-top:0.25rem;">
                                        ✓ File sudah diunggah: <a href="{{ asset('storage/' . $registration->kk_path) }}" target="_blank" style="color:var(--color-primary-700); text-decoration:underline;">Lihat file</a>
                                    </p>
                                @endif
                                @error('kk')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div style="{{ $formRow }}">
                            <label for="akta_lahir" class="form-label" style="{{ $formLabel }}">Akta Kelahiran :</label>
                            <div style="flex:1 1 12rem; min-width:0;">
                                <input id="akta_lahir" name="akta_lahir" type="file" class="form-input" style="{{ $formInput }}" accept=".pdf,.jpg,.jpeg,.png">
                                @if($registration->akta_lahir_path)
                                    <p style="font-size:0.75rem; color:var(--success-fg); margin-top:0.25rem;">
                                        ✓ File sudah diunggah: <a href="{{ asset('storage/' . $registration->akta_lahir_path) }}" target="_blank" style="color:var(--color-primary-700); text-decoration:underline;">Lihat file</a>
                                    </p>
                                @endif
                                @error('akta_lahir')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div style="{{ $formRow }}">
                            <label for="ktp_ortu" class="form-label" style="{{ $formLabel }}">KTP Kedua Orang Tua :</label>
                            <div style="flex:1 1 12rem; min-width:0;">
                                <input id="ktp_ortu" name="ktp_ortu" type="file" class="form-input" style="{{ $formInput }}" accept=".pdf,.jpg,.jpeg,.png">
                                <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">* KTP kedua orangtua dijadikan 1 file</p>
                                @if($registration->ktp_ortu_path)
                                    <p style="font-size:0.75rem; color:var(--success-fg); margin-top:0.25rem;">
                                        ✓ File sudah diunggah: <a href="{{ asset('storage/' . $registration->ktp_ortu_path) }}" target="_blank" style="color:var(--color-primary-700); text-decoration:underline;">Lihat file</a>
                                    </p>
                                @endif
                                @error('ktp_ortu')<p style="{{ $formError }}">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div style="display:flex; flex-direction:column; gap:0.6rem;">
                        <h3 style="{{ $sectionTitle }}">D. Pernyataan</h3>
                        <p style="font-size:0.8125rem; line-height:1.6; color:var(--text-body);">
                            Yang bertanda tangan di bawah ini menyatakan bahwa data yang diisikan pada formulir daftar ulang ini
                            adalah benar dan dapat dipertanggungjawabkan. Saya bersedia mematuhi ketentuan yang berlaku di madrasah.
                        </p>
                        <table style="width:100%; max-width:32rem; font-size:0.8125rem; color:var(--text-body); border-collapse:collapse; margin-top:0.25rem;">
                            <tr>
                                <td style="width:50%; padding:0.15rem 0;">Orang Tua / Wali</td>
                                <td style="width:50%; padding:0.15rem 0;">Kepala Madrasah</td>
                            </tr>
                            <tr>
                                <td style="padding-top:3.5rem;">{{ $registration->nama_ayah ?: '..............................' }}</td>
                                <td style="padding-top:3.5rem;">{{ $kepalaMadrasah->nama_gelar ?? '( .............................. )' }}</td>
                            </tr>
                        </table>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap; border-top:1px solid var(--border-strong); padding-top:0.85rem;">
                        <p style="font-size:0.75rem; color:var(--text-muted); max-width:34rem;">
                            @if($registration->kelulusanSudahDitolak())
                                Perbaiki data yang kurang sesuai alasan penolakan di atas, lalu kirim kembali. Foto dan dokumen yang sudah diunggah dapat dibiarkan apa adanya bila tidak perlu diganti.
                            @else
                                Pastikan seluruh data sudah benar. Setelah dikirim, data tidak dapat diubah lagi dan akan diverifikasi panitia.
                            @endif
                        </p>
                        <button type="submit" class="btn btn-primary" style="border-radius:0.25rem;" id="btn-kirim-daftar-ulang">{{ $registration->kelulusanSudahDitolak() ? 'Kirim Perbaikan Data' : 'Kirim Daftar Ulang' }}</button>
                    </div>
                </form>
            </div>

            @push('scripts')
            <script>
                const daftarUlangFileLimits = [
                    { id: 'foto', label: 'Foto 4x6', maxMb: 2 },
                    { id: 'kk', label: 'Kartu Keluarga (KK)', maxMb: 3 },
                    { id: 'akta_lahir', label: 'Akta Kelahiran', maxMb: 3 },
                    { id: 'ktp_ortu', label: 'KTP Kedua Orang Tua', maxMb: 3 },
                ];

                function cekUkuranFileDaftarUlang() {
                    for (const { id, label, maxMb } of daftarUlangFileLimits) {
                        const input = document.getElementById(id);
                        const file = input?.files?.[0];

                        if (file && file.size > maxMb * 1024 * 1024) {
                            const ukuranMb = (file.size / (1024 * 1024)).toFixed(2);

                            Swal.fire({
                                title: 'Ukuran File Terlalu Besar',
                                text: `Ukuran ${label} (${ukuranMb} MB) melebihi batas maksimal ${maxMb} MB.`,
                                icon: 'error',
                                confirmButtonText: 'Mengerti',
                                confirmButtonColor: 'oklch(0.55 0.02 240)',
                            });

                            input.value = '';
                            input.dispatchEvent(new Event('change'));
                            return false;
                        }
                    }

                    return true;
                }

                daftarUlangFileLimits.forEach(({ id }) => {
                    document.getElementById(id)?.addEventListener('change', cekUkuranFileDaftarUlang);
                });

                document.getElementById('btn-kirim-daftar-ulang').addEventListener('click', function (event) {
                    event.preventDefault();

                    if (! cekUkuranFileDaftarUlang()) {
                        return;
                    }

                    const form = this.closest('form');

                    Swal.fire({
                        title: @js($registration->kelulusanSudahDitolak() ? 'Kirim Perbaikan Data?' : 'Kirim Daftar Ulang?'),
                        text: 'Pastikan seluruh data sudah benar. Data tidak dapat diubah setelah dikirim.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Kirim Sekarang',
                        cancelButtonText: 'Periksa Lagi',
                        reverseButtons: true,
                        confirmButtonColor: 'oklch(0.50 0.18 160)',
                        cancelButtonColor: 'oklch(0.55 0.02 240)',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'rounded-lg px-5 py-2.5 text-sm font-semibold',
                            cancelButton: 'rounded-lg px-5 py-2.5 text-sm font-semibold',
                        },
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            </script>
            @endpush
        @endif
    </div>

    @push('scripts')
    <script>
        const tanggalLahirInput = document.getElementById('tanggal_lahir');
        const usiaInput = document.getElementById('usia');

        function hitungUsia(tanggalLahir) {
            if (! tanggalLahir) {
                return '';
            }

            const lahir = new Date(`${tanggalLahir}T00:00:00`);
            if (Number.isNaN(lahir.getTime())) {
                return '';
            }

            const hariIni = new Date();
            let usia = hariIni.getFullYear() - lahir.getFullYear();
            const belumUlangTahun = hariIni.getMonth() < lahir.getMonth()
                || (hariIni.getMonth() === lahir.getMonth() && hariIni.getDate() < lahir.getDate());

            if (belumUlangTahun) {
                usia--;
            }

            return usia >= 0 ? `${usia} tahun` : '';
        }

        function perbaruiUsia() {
            usiaInput.value = hitungUsia(tanggalLahirInput.value);
        }

        tanggalLahirInput?.addEventListener('input', perbaruiUsia);
        tanggalLahirInput?.addEventListener('change', perbaruiUsia);
        perbaruiUsia();
    </script>
    @endpush
</x-app-layout>
