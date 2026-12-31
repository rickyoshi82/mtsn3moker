@php
    $isEdit = isset($employee) && $employee !== null;
    $statusKepegawaian = $statusKepegawaian ?? [
        'pns'   => 'PNS',
        'pppk'  => 'PPPK',
        'gtt'   => 'GTT',
        'ptt'   => 'PTT',
        'honor' => 'Honor',
    ];
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.employees.update', $employee) : route('admin.employees.store') }}">
    @csrf
    @if($isEdit)
        @method('patch')
    @endif

    <div style="display:flex; flex-direction:column; gap:1rem;">

        {{-- Akun Login --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Akun Login Pegawai</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Role akun mengikuti jenis pegawai (guru/tendik).</p>
                </div>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="form-label">Alamat Email <span style="color:red;">*</span></label>
                        <input id="email" name="email" type="email" class="form-input" value="{{ old('email', $employee?->user?->email) }}" required autocomplete="off">
                        @error('email')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password" class="form-label">Kata Sandi {{ $isEdit ? '(Opsional)' : '' }}</label>
                        <input id="password" name="password" type="password" class="form-input" autocomplete="new-password" placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Default: password' }}">
                        <p style="font-size:0.7rem; color:var(--text-muted); margin-top:0.25rem;">
                            {{ $isEdit ? 'Isi hanya jika ingin mengganti kata sandi.' : 'Minimal 8 karakter. Kosongkan untuk memakai kata sandi default "password".' }}
                        </p>
                        @error('password')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Identitas --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Identitas Pegawai</h2>
                </div>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="nip" class="form-label">NIP</label>
                        <input id="nip" name="nip" type="text" class="form-input" value="{{ old('nip', $employee?->nip) }}">
                        @error('nip')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="nik" class="form-label">NIK</label>
                        <input id="nik" name="nik" type="text" class="form-input" value="{{ old('nik', $employee?->nik) }}">
                        @error('nik')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="gelar_depan" class="form-label">Gelar Depan</label>
                        <input id="gelar_depan" name="gelar_depan" type="text" class="form-input" value="{{ old('gelar_depan', $employee?->gelar_depan) }}" placeholder="Contoh: Drs. H.">
                        @error('gelar_depan')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="gelar_belakang" class="form-label">Gelar Belakang</label>
                        <input id="gelar_belakang" name="gelar_belakang" type="text" class="form-input" value="{{ old('gelar_belakang', $employee?->gelar_belakang) }}" placeholder="Contoh: S.Pd.">
                        @error('gelar_belakang')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap (tanpa gelar) <span style="color:red;">*</span></label>
                        <input id="nama_lengkap" name="nama_lengkap" type="text" class="form-input" value="{{ old('nama_lengkap', $employee?->nama_lengkap) }}" required>
                        @error('nama_lengkap')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span style="color:red;">*</span></label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="form-input" required>
                            <option value="">— Pilih —</option>
                            <option value="L" @selected(old('jenis_kelamin', $employee?->jenis_kelamin) === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('jenis_kelamin', $employee?->jenis_kelamin) === 'P')>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                        <input id="tempat_lahir" name="tempat_lahir" type="text" class="form-input" value="{{ old('tempat_lahir', $employee?->tempat_lahir) }}">
                        @error('tempat_lahir')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input id="tanggal_lahir" name="tanggal_lahir" type="date" class="form-input" value="{{ old('tanggal_lahir', $employee?->tanggal_lahir?->format('Y-m-d')) }}">
                        @error('tanggal_lahir')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Kepegawaian --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Data Kepegawaian</h2>
                </div>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="jenis_pegawai" class="form-label">Jenis Pegawai <span style="color:red;">*</span></label>
                        <select id="jenis_pegawai" name="jenis_pegawai" class="form-input" required>
                            <option value="guru" @selected(old('jenis_pegawai', $employee?->jenis_pegawai ?? 'guru') === 'guru')>Guru</option>
                            <option value="tendik" @selected(old('jenis_pegawai', $employee?->jenis_pegawai) === 'tendik')>Tendik</option>
                        </select>
                        @error('jenis_pegawai')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="status_kepegawaian" class="form-label">Status Kepegawaian <span style="color:red;">*</span></label>
                        <select id="status_kepegawaian" name="status_kepegawaian" class="form-input" required>
                            @foreach($statusKepegawaian as $value => $label)
                                <option value="{{ $value }}" @selected(old('status_kepegawaian', $employee?->status_kepegawaian ?? 'pns') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status_kepegawaian')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="jabatan" class="form-label">Jabatan</label>
                        <input id="jabatan" name="jabatan" type="text" class="form-input" value="{{ old('jabatan', $employee?->jabatan) }}" placeholder="Contoh: Guru Matematika / Staf Tata Usaha">
                        @error('jabatan')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="no_hp" class="form-label">Nomor HP / WhatsApp</label>
                        <input id="no_hp" name="no_hp" type="text" class="form-input" value="{{ old('no_hp', $employee?->no_hp) }}">
                        @error('no_hp')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="2" class="form-input">{{ old('alamat', $employee?->alamat) }}</textarea>
                        @error('alamat')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <input type="hidden" name="is_active" value="0">
                        <label style="display:flex; align-items:center; gap:0.5rem; font-size:0.875rem; font-weight:600; color:var(--text-secondary);">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $employee?->is_active ?? true)) style="width:1rem; height:1rem;">
                            Pegawai aktif (dapat login ke sistem)
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:0.75rem;">
            <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pegawai' }}
            </button>
        </div>
    </div>
</form>
