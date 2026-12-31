@php
    $isEdit = isset($user) && $user !== null;
    $isSelf = $isEdit && auth()->id() === $user->id;
    $hasLinkedProfile = $isEdit && ($user->employeeProfile !== null || $user->studentProfile !== null);
    $isRoleLocked = $isSelf || $hasLinkedProfile;
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}">
    @csrf
    @if($isEdit)
        @method('patch')
    @endif

    <div style="display:flex; flex-direction:column; gap:1rem;">

        {{-- Identitas Akun --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Identitas Akun</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Nama dan email digunakan untuk login ke sistem.</p>
                </div>
                @if($isEdit)
                    <span class="badge badge-role-{{ $user->role }}">{{ $user->role_label }}</span>
                @endif
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label for="name" class="form-label">Nama Lengkap <span style="color:red;">*</span></label>
                        <input id="name" name="name" type="text" class="form-input" value="{{ old('name', $user?->name) }}" required>
                        @error('name')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="form-label">Alamat Email <span style="color:red;">*</span></label>
                        <input id="email" name="email" type="email" class="form-input" value="{{ old('email', $user?->email) }}" required autocomplete="off">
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

        {{-- Hak Akses --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Hak Akses</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Role menentukan dashboard dan fitur yang dapat diakses pengguna.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="role" class="form-label">Role <span style="color:red;">*</span></label>
                        <select id="role" name="role" class="form-input" required @disabled($isRoleLocked)>
                            @foreach($roles as $value => $label)
                                <option value="{{ $value }}" @selected(old('role', $user?->role ?? 'siswa') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @if($isRoleLocked)
                            <input type="hidden" name="role" value="{{ $user->role }}">
                        @endif
                        @if($isSelf)
                            <p style="font-size:0.7rem; color:var(--text-muted); margin-top:0.25rem;">Role akun sendiri tidak dapat diubah agar akses admin tetap aman.</p>
                        @elseif($hasLinkedProfile)
                            <p style="font-size:0.7rem; color:var(--text-muted); margin-top:0.25rem;">Role mengikuti data {{ $user->employeeProfile ? 'pegawai' : 'siswa' }}. Ubah melalui menu {{ $user->employeeProfile ? 'Guru & Tendik' : 'Data Siswa' }}.</p>
                        @else
                            <p style="font-size:0.7rem; color:var(--text-muted); margin-top:0.25rem;">Untuk role Guru, Tendik, atau Siswa, sebaiknya tambahkan melalui menu Guru &amp; Tendik atau Data Siswa agar profil dan akun login tergenerate otomatis.</p>
                        @endif
                        @error('role')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <input type="hidden" name="is_active" value="0">
                        <label style="display:flex; align-items:center; gap:0.5rem; font-size:0.875rem; font-weight:600; color:var(--text-secondary);">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user?->is_active ?? true)) @disabled($isSelf) style="width:1rem; height:1rem;">
                            Akun aktif (dapat login ke sistem)
                        </label>
                        @if($isSelf)
                            <input type="hidden" name="is_active" value="1">
                            <p style="font-size:0.7rem; color:var(--text-muted); margin-top:0.25rem;">Akun sendiri selalu aktif.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:0.75rem;">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}
            </button>
        </div>
    </div>
</form>
