<x-app-layout>
    <x-slot name="title">Perbaiki Data Pendaftaran</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Perbaiki Data Pendaftaran</h1>
            <p class="page-subtitle">Silakan perbaiki data Anda berdasarkan catatan panitia di bawah ini.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1.25rem; max-width:56rem; margin:0 auto;">

        <div class="alert alert-error" data-persistent>
            <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            <div>
                <p style="font-weight:700;">Catatan Penolakan Panitia:</p>
                <p style="margin-top:0.125rem;">{{ $registration->catatan_verifikasi ?: 'Data belum lengkap atau tidak sesuai ketentuan.' }}</p>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-error">
                <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                <span>Mohon perbaiki {{ $errors->count() }} kesalahan pengisian data.</span>
            </div>
        @endif

        <form method="POST" action="{{ route('calon-siswa.registration.update') }}">
            @csrf
            @method('PUT')

            <div style="display:flex; flex-direction:column; gap:1rem;">

                {{-- Akun Portal --}}
                <div class="card">
                    <div class="card-header">
                        <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Informasi Akun</h2>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="email" class="form-label">Alamat Email <span style="color:red;">*</span></label>
                                <input id="email" name="email" type="email" class="form-input" value="{{ old('email', auth()->user()->email) }}" required>
                                @error('email')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="no_hp" class="form-label">Nomor HP / WhatsApp <span style="color:red;">*</span></label>
                                <input id="no_hp" name="no_hp" type="text" class="form-input" value="{{ old('no_hp', $registration->no_hp) }}" required>
                                @error('no_hp')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                            <div class="md:col-span-2">
                                <p style="font-size:0.75rem; color:var(--text-muted); background:var(--surface-muted); padding:0.75rem; border-radius:0.5rem; border:1px dashed var(--border-default);">
                                    <strong>Tips:</strong> Kata sandi tidak dapat diubah di sini. Jika perlu ubah kata sandi, silakan gunakan menu Profile.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Identitas --}}
                <div class="card">
                    <div class="card-header">
                        <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Identitas Calon Siswa</h2>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap <span style="color:red;">*</span></label>
                                <input id="nama_lengkap" name="nama_lengkap" type="text" class="form-input" value="{{ old('nama_lengkap', $registration->nama_lengkap) }}" required>
                                @error('nama_lengkap')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="nisn" class="form-label">NISN</label>
                                <input id="nisn" name="nisn" type="text" class="form-input" value="{{ old('nisn', $registration->nisn) }}">
                                @error('nisn')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="nik" class="form-label">NIK</label>
                                <input id="nik" name="nik" type="text" class="form-input" value="{{ old('nik', $registration->nik) }}">
                                @error('nik')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span style="color:red;">*</span></label>
                                <select id="jenis_kelamin" name="jenis_kelamin" class="form-input" required>
                                    <option value="">— Pilih —</option>
                                    <option value="L" @selected(old('jenis_kelamin', $registration->jenis_kelamin) === 'L')>Laki-laki</option>
                                    <option value="P" @selected(old('jenis_kelamin', $registration->jenis_kelamin) === 'P')>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="agama" class="form-label">Agama <span style="color:red;">*</span></label>
                                <select id="agama" name="agama" class="form-input" required>
                                    @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                                        <option value="{{ $agama }}" @selected(old('agama', $registration->agama) === $agama)>{{ $agama }}</option>
                                    @endforeach
                                </select>
                                @error('agama')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                            <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                    <input id="tempat_lahir" name="tempat_lahir" type="text" class="form-input" value="{{ old('tempat_lahir', $registration->tempat_lahir) }}">
                                    @error('tempat_lahir')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                    <input id="tanggal_lahir" name="tanggal_lahir" type="date" class="form-input" value="{{ old('tanggal_lahir', $registration->tanggal_lahir?->format('Y-m-d')) }}">
                                    @error('tanggal_lahir')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="usia" class="form-label">Usia</label>
                                    <input id="usia" name="usia" type="text" class="form-input" value="{{ $registration->usia !== null ? $registration->usia.' tahun' : '' }}" placeholder="Otomatis dari tanggal lahir" disabled style="background:var(--surface-muted); cursor:not-allowed;">
                                </div>
                            </div>
                            <div class="md:col-span-2">
                                <label for="asal_sekolah" class="form-label">Asal Sekolah <span style="color:red;">*</span></label>
                                <input id="asal_sekolah" name="asal_sekolah" type="text" class="form-input" value="{{ old('asal_sekolah', $registration->asal_sekolah) }}" required>
                                @error('asal_sekolah')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                            <div class="md:col-span-2">
                                <label for="alamat" class="form-label">Alamat Tempat Tinggal</label>
                                <textarea id="alamat" name="alamat" rows="2" class="form-input">{{ old('alamat', $registration->alamat) }}</textarea>
                                @error('alamat')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Orang Tua --}}
                <div class="card">
                    <div class="card-header">
                        <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Data Orang Tua / Wali</h2>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="nama_ayah" class="form-label">Nama Ayah</label>
                                <input id="nama_ayah" name="nama_ayah" type="text" class="form-input" value="{{ old('nama_ayah', $registration->nama_ayah) }}">
                                @error('nama_ayah')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="pekerjaan_ayah" class="form-label">Pekerjaan Ayah</label>
                                <input id="pekerjaan_ayah" name="pekerjaan_ayah" type="text" class="form-input" value="{{ old('pekerjaan_ayah', $registration->pekerjaan_ayah) }}">
                                @error('pekerjaan_ayah')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="nama_ibu" class="form-label">Nama Ibu</label>
                                <input id="nama_ibu" name="nama_ibu" type="text" class="form-input" value="{{ old('nama_ibu', $registration->nama_ibu) }}">
                                @error('nama_ibu')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="pekerjaan_ibu" class="form-label">Pekerjaan Ibu</label>
                                <input id="pekerjaan_ibu" name="pekerjaan_ibu" type="text" class="form-input" value="{{ old('pekerjaan_ibu', $registration->pekerjaan_ibu) }}">
                                @error('pekerjaan_ibu')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                            <div class="md:col-span-2">
                                <label for="no_hp_ortu" class="form-label">Nomor HP Orang Tua / Wali</label>
                                <input id="no_hp_ortu" name="no_hp_ortu" type="text" class="form-input" value="{{ old('no_hp_ortu', $registration->no_hp_ortu) }}">
                                @error('no_hp_ortu')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display:flex; justify-content:flex-end; align-items:center; gap:0.75rem; margin-bottom:2rem;">
                    <a href="{{ route('calon-siswa.dashboard') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Simpan dan Kirim Ulang
                    </button>
                </div>
            </div>
        </form>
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

        tanggalLahirInput.addEventListener('input', perbaruiUsia);
        tanggalLahirInput.addEventListener('change', perbaruiUsia);
        perbaruiUsia();
    </script>
    @endpush
</x-app-layout>
