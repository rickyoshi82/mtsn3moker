@php
    $isEdit = isset($student) && $student !== null;
    $statusLabels = [
        'aktif'         => 'Aktif',
        'lulus'         => 'Lulus',
        'mutasi_keluar' => 'Mutasi Keluar',
        'drop_out'      => 'Drop Out',
        'nonaktif'      => 'Nonaktif',
    ];
    $agamaOptions = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
    $classrooms = $classrooms ?? collect();
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.students.update', $student) : route('admin.students.store') }}">
    @csrf
    @if($isEdit)
        @method('patch')
    @endif

    <div style="display:flex; flex-direction:column; gap:1rem;">

        {{-- Akun Login --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Akun Login Siswa</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Akun digunakan siswa untuk masuk ke portal.</p>
                </div>
                <span class="badge badge-role-siswa">Siswa</span>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="form-label">Alamat Email <span style="color:red;">*</span></label>
                        <input id="email" name="email" type="email" class="form-input" value="{{ old('email', $student?->user?->email) }}" required autocomplete="off">
                        @error('email')
                            <p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password" class="form-label">Kata Sandi {{ $isEdit ? '(Opsional)' : '' }}</label>
                        <input id="password" name="password" type="password" class="form-input" autocomplete="new-password" placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Default: password' }}">
                        <p style="font-size:0.7rem; color:var(--text-muted); margin-top:0.25rem;">
                            {{ $isEdit ? 'Isi hanya jika ingin mengganti kata sandi.' : 'Minimal 8 karakter. Kosongkan untuk memakai kata sandi default "password".' }}
                        </p>
                        @error('password')
                            <p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Identitas Siswa --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Identitas Siswa</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Data pokok kependudukan dan akademik.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="nis" class="form-label">NIS <span style="color:red;">*</span></label>
                        <input id="nis" name="nis" type="text" class="form-input" value="{{ old('nis', $student?->nis) }}" required>
                        @error('nis')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="nisn" class="form-label">NISN</label>
                        <input id="nisn" name="nisn" type="text" class="form-input" value="{{ old('nisn', $student?->nisn) }}">
                        @error('nisn')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="nik" class="form-label">NIK</label>
                        <input id="nik" name="nik" type="text" class="form-input" value="{{ old('nik', $student?->nik) }}">
                        @error('nik')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="nama_lengkap" class="form-label">Nama Lengkap <span style="color:red;">*</span></label>
                        <input id="nama_lengkap" name="nama_lengkap" type="text" class="form-input" value="{{ old('nama_lengkap', $student?->nama_lengkap) }}" required>
                        @error('nama_lengkap')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span style="color:red;">*</span></label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="form-input" required>
                            <option value="">— Pilih —</option>
                            <option value="L" @selected(old('jenis_kelamin', $student?->jenis_kelamin) === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('jenis_kelamin', $student?->jenis_kelamin) === 'P')>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="agama" class="form-label">Agama <span style="color:red;">*</span></label>
                        <select id="agama" name="agama" class="form-input" required>
                            @foreach($agamaOptions as $agama)
                                <option value="{{ $agama }}" @selected(old('agama', $student?->agama ?? 'Islam') === $agama)>{{ $agama }}</option>
                            @endforeach
                        </select>
                        @error('agama')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                        <input id="tempat_lahir" name="tempat_lahir" type="text" class="form-input" value="{{ old('tempat_lahir', $student?->tempat_lahir) }}">
                        @error('tempat_lahir')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input id="tanggal_lahir" name="tanggal_lahir" type="date" class="form-input" value="{{ old('tanggal_lahir', $student?->tanggal_lahir?->format('Y-m-d')) }}">
                        @error('tanggal_lahir')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="status" class="form-label">Status Siswa <span style="color:red;">*</span></label>
                        <select id="status" name="status" class="form-input" required>
                            @foreach($statusLabels as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $student?->status ?? 'aktif') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                        <input id="tanggal_masuk" name="tanggal_masuk" type="date" class="form-input" value="{{ old('tanggal_masuk', $student?->tanggal_masuk?->format('Y-m-d')) }}">
                        @error('tanggal_masuk')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Kontak --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Kontak &amp; Alamat</h2>
                </div>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="no_hp" class="form-label">Nomor HP / WhatsApp</label>
                        <input id="no_hp" name="no_hp" type="text" class="form-input" value="{{ old('no_hp', $student?->no_hp) }}">
                        @error('no_hp')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="no_hp_ortu" class="form-label">Nomor HP Orang Tua / Wali</label>
                        <input id="no_hp_ortu" name="no_hp_ortu" type="text" class="form-input" value="{{ old('no_hp_ortu', $student?->no_hp_ortu) }}">
                        @error('no_hp_ortu')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="alamat" class="form-label">Alamat Tempat Tinggal</label>
                        <textarea id="alamat" name="alamat" rows="2" class="form-input">{{ old('alamat', $student?->alamat) }}</textarea>
                        @error('alamat')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Data Orang Tua --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Data Orang Tua / Wali</h2>
                </div>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="nama_ayah" class="form-label">Nama Ayah</label>
                        <input id="nama_ayah" name="nama_ayah" type="text" class="form-input" value="{{ old('nama_ayah', $student?->nama_ayah) }}">
                        @error('nama_ayah')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="pekerjaan_ayah" class="form-label">Pekerjaan Ayah</label>
                        <input id="pekerjaan_ayah" name="pekerjaan_ayah" type="text" class="form-input" value="{{ old('pekerjaan_ayah', $student?->pekerjaan_ayah) }}">
                        @error('pekerjaan_ayah')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="nama_ibu" class="form-label">Nama Ibu</label>
                        <input id="nama_ibu" name="nama_ibu" type="text" class="form-input" value="{{ old('nama_ibu', $student?->nama_ibu) }}">
                        @error('nama_ibu')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="pekerjaan_ibu" class="form-label">Pekerjaan Ibu</label>
                        <input id="pekerjaan_ibu" name="pekerjaan_ibu" type="text" class="form-input" value="{{ old('pekerjaan_ibu', $student?->pekerjaan_ibu) }}">
                        @error('pekerjaan_ibu')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Penempatan Awal (hanya saat tambah) --}}
        @unless($isEdit)
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Penempatan Kelas (Opsional)</h2>
                        <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Pilih kelas jika siswa langsung ditempatkan pada tahun ajaran berjalan.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="classroom_id" class="form-label">Kelas</label>
                            <select id="classroom_id" name="classroom_id" class="form-input">
                                <option value="">Belum ditempatkan</option>
                                @foreach($classrooms as $classroom)
                                    <option value="{{ $classroom->id }}" @selected((string) old('classroom_id') === (string) $classroom->id)>
                                        {{ $classroom->academicYear?->nama }} — {{ $classroom->nama }} ({{ $classroom->kapasitas }} kursi)
                                    </option>
                                @endforeach
                            </select>
                            @error('classroom_id')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            @if($classrooms->isEmpty())
                                <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">Belum ada kelas aktif. Tambahkan kelas terlebih dahulu di menu Kelas &amp; Rombel.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endunless

        <div style="display:flex; justify-content:flex-end; gap:0.75rem;">
            <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Siswa' }}
            </button>
        </div>
    </div>
</form>
