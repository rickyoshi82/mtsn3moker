<x-app-layout>
    <x-slot name="title">Pengaturan Profil & Akun</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Pengaturan Profil &amp; Akun</h1>
            <p class="page-subtitle">Kelola informasi data diri, kredensial login, dan keamanan akun Anda.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1.5rem;">

        {{-- Banner Ringkasan Profil --}}
        <div class="card" style="background: linear-gradient(135deg, var(--surface-muted), var(--surface-card)); border-color:var(--border-default);">
            <div class="card-body" style="padding:1.5rem;">
                <div style="display:flex; align-items:center; gap:1.25rem; flex-wrap:wrap;">
                    <div style="width:4rem; height:4rem; background: linear-gradient(135deg, oklch(0.60 0.20 160), oklch(0.50 0.18 160)); border-radius:1rem; display:flex; align-items:center; justify-content:center; flex-shrink:0; box-shadow:0 6px 16px oklch(0.60 0.20 160 / 0.25);">
                        <span style="font-size:1.5rem; font-weight:800; color:white;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                    </div>

                    <div style="flex:1; min-width:14rem;">
                        <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                            <h2 style="font-size:1.25rem; font-weight:700; color:var(--text-strong); line-height:1.2;">
                                {{ $user->name }}
                            </h2>
                            <span class="badge badge-role-{{ $user->role }}">
                                {{ $user->role_label }}
                            </span>
                            @if($user->is_active)
                                <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">
                                    ✓ Akun Aktif
                                </span>
                            @else
                                <span class="badge" style="background:var(--danger-bg); color:var(--danger-fg);">
                                    ✕ Non-aktif
                                </span>
                            @endif
                        </div>

                        <p style="font-size:0.875rem; color:var(--text-muted); margin-top:0.25rem;">
                            {{ $user->email }}
                            @if($user->employeeProfile?->nip)
                                &bull; NIP: {{ $user->employeeProfile->nip }}
                            @elseif($user->studentProfile?->nis)
                                &bull; NIS: {{ $user->studentProfile->nis }} (NISN: {{ $user->studentProfile->nisn ?? '-' }})
                            @endif
                        </p>
                    </div>

                    <div style="display:flex; align-items:center; gap:0.75rem;">
                        <div style="text-align:right;">
                            <p style="font-size:0.75rem; color:var(--text-muted);">Bergabung Sejak</p>
                            <p style="font-size:0.875rem; font-weight:600; color:var(--text-body);">
                                {{ $user->created_at?->translatedFormat('d F Y') ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Grid Form: Data Profil & Biodata --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            {{-- 1. Pengaturan Data Akun & Profil --}}
            <div class="card">
                <div class="card-header">
                    <div style="display:flex; align-items:center; gap:0.5rem;">
                        <span style="font-size:1.125rem;">👤</span>
                        <div>
                            <h3 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Informasi Akun dan Kontak</h3>
                            <p style="font-size:0.75rem; color:var(--text-muted);">Perbarui nama, email, dan nomor kontak aktif Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <div style="display:flex; flex-direction:column; gap:1rem;">
                            {{-- Nama Akun --}}
                            <div>
                                <label for="name" class="form-label">Nama Pengguna (Display Name) <span style="color:red;">*</span></label>
                                <input id="name" name="name" type="text" class="form-input" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Alamat Email --}}
                            <div>
                                <label for="email" class="form-label">Alamat Email <span style="color:red;">*</span></label>
                                <input id="email" name="email" type="email" class="form-input" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Role & Hak Akses (Read-only) --}}
                            <div>
                                <label class="form-label">Peran & Hak Akses Sistem</label>
                                <div style="display:flex; align-items:center; gap:0.5rem; padding:0.5rem 0.75rem; background:var(--surface-muted); border:1px solid var(--border-default); border-radius:0.5rem;">
                                    <span class="badge badge-role-{{ $user->role }}">{{ $user->role_label }}</span>
                                    <span style="font-size:0.75rem; color:var(--text-muted);">Ditetapkan oleh administrator madrasah</span>
                                </div>
                            </div>

                            {{-- Field Tambahan untuk Pegawai (Guru / Tendik) --}}
                            @if($user->employeeProfile)
                                <div>
                                    <label for="no_hp" class="form-label">Nomor WhatsApp / Telepon Pegawai</label>
                                    <input id="no_hp" name="no_hp" type="text" class="form-input" value="{{ old('no_hp', $user->employeeProfile->no_hp) }}" placeholder="Contoh: 081234567890">
                                    @error('no_hp')
                                        <p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="alamat" class="form-label">Alamat Domisili</label>
                                    <textarea id="alamat" name="alamat" rows="2" class="form-input" placeholder="Alamat tempat tinggal saat ini">{{ old('alamat', $user->employeeProfile->alamat) }}</textarea>
                                    @error('alamat')
                                        <p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endif

                            {{-- Field Tambahan untuk Siswa --}}
                            @if($user->studentProfile)
                                <div>
                                    <label for="no_hp" class="form-label">Nomor WhatsApp Siswa</label>
                                    <input id="no_hp" name="no_hp" type="text" class="form-input" value="{{ old('no_hp', $user->studentProfile->no_hp) }}" placeholder="Contoh: 082134567890">
                                    @error('no_hp')
                                        <p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="no_hp_ortu" class="form-label">Nomor WhatsApp Orang Tua / Wali</label>
                                    <input id="no_hp_ortu" name="no_hp_ortu" type="text" class="form-input" value="{{ old('no_hp_ortu', $user->studentProfile->no_hp_ortu) }}" placeholder="Contoh: 081234567890">
                                    @error('no_hp_ortu')
                                        <p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="alamat" class="form-label">Alamat Tempat Tinggal</label>
                                    <textarea id="alamat" name="alamat" rows="2" class="form-input" placeholder="Alamat rumah siswa">{{ old('alamat', $user->studentProfile->alamat) }}</textarea>
                                    @error('alamat')
                                        <p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endif

                            <div style="display:flex; justify-content:flex-end; margin-top:0.5rem;">
                                <button type="submit" class="btn btn-primary">
                                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>Simpan Perubahan Profil</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- 2. Keamanan & Perbarui Kata Sandi --}}
            <div class="card">
                <div class="card-header">
                    <div style="display:flex; align-items:center; gap:0.5rem;">
                        <span style="font-size:1.125rem;">🔒</span>
                        <div>
                            <h3 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Keamanan dan Kata Sandi</h3>
                            <p style="font-size:0.75rem; color:var(--text-muted);">Pastikan akun Anda menggunakan kata sandi yang kuat dan aman.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div style="display:flex; flex-direction:column; gap:1rem;">
                            {{-- Kata Sandi Saat Ini --}}
                            <div>
                                <label for="update_password_current_password" class="form-label">Kata Sandi Saat Ini <span style="color:red;">*</span></label>
                                <input id="update_password_current_password" name="current_password" type="password" class="form-input" autocomplete="current-password" required>
                                @error('current_password', 'updatePassword')
                                    <p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Kata Sandi Baru --}}
                            <div>
                                <label for="update_password_password" class="form-label">Kata Sandi Baru <span style="color:red;">*</span></label>
                                <input id="update_password_password" name="password" type="password" class="form-input" autocomplete="new-password" required>
                                @error('password', 'updatePassword')
                                    <p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Konfirmasi Kata Sandi Baru --}}
                            <div>
                                <label for="update_password_password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru <span style="color:red;">*</span></label>
                                <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-input" autocomplete="new-password" required>
                                @error('password_confirmation', 'updatePassword')
                                    <p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div style="display:flex; justify-content:flex-end; margin-top:0.5rem;">
                                <button type="submit" class="btn btn-primary" style="background:oklch(0.35 0.12 240);">
                                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    <span>Perbarui Kata Sandi</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>

        {{-- Biodata Rinci Khusus Pegawai atau Siswa --}}
        @if($user->employeeProfile)
            <div class="card">
                <div class="card-header">
                    <div style="display:flex; align-items:center; gap:0.5rem;">
                        <span style="font-size:1.125rem;">📋</span>
                        <h3 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Biodata Resmi Kepegawaian (Data Master)</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4" style="font-size:0.875rem;">
                        <div>
                            <span style="font-size:0.75rem; color:var(--text-muted); display:block; font-weight:600;">NIP Pegawai</span>
                            <span style="font-weight:600; color:var(--text-strong);">{{ $user->employeeProfile->nip ?? '-' }}</span>
                        </div>
                        <div>
                            <span style="font-size:0.75rem; color:var(--text-muted); display:block; font-weight:600;">NIK</span>
                            <span style="font-weight:600; color:var(--text-strong);">{{ $user->employeeProfile->nik ?? '-' }}</span>
                        </div>
                        <div>
                            <span style="font-size:0.75rem; color:var(--text-muted); display:block; font-weight:600;">Jenis Kelamin</span>
                            <span style="font-weight:600; color:var(--text-strong);">{{ $user->employeeProfile->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                        </div>
                        <div>
                            <span style="font-size:0.75rem; color:var(--text-muted); display:block; font-weight:600;">Jabatan / Tugas</span>
                            <span style="font-weight:600; color:var(--text-strong);">{{ $user->employeeProfile->jabatan ?? '-' }}</span>
                        </div>
                        <div>
                            <span style="font-size:0.75rem; color:var(--text-muted); display:block; font-weight:600;">Status Kepegawaian</span>
                            <span style="font-weight:600; color:var(--text-strong); text-transform:uppercase;">{{ $user->employeeProfile->status_kepegawaian }}</span>
                        </div>
                        <div>
                            <span style="font-size:0.75rem; color:var(--text-muted); display:block; font-weight:600;">Tempat, Tanggal Lahir</span>
                            <span style="font-weight:600; color:var(--text-strong);">{{ $user->employeeProfile->tempat_lahir ?? '-' }}, {{ $user->employeeProfile->tanggal_lahir?->translatedFormat('d F Y') ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @elseif($user->studentProfile)
            <div class="card">
                <div class="card-header">
                    <div style="display:flex; align-items:center; gap:0.5rem;">
                        <span style="font-size:1.125rem;">🎓</span>
                        <h3 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Biodata Kesiswaan & Akademik</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4" style="font-size:0.875rem;">
                        <div>
                            <span style="font-size:0.75rem; color:var(--text-muted); display:block; font-weight:600;">Nomor Induk Siswa (NIS)</span>
                            <span style="font-weight:600; color:var(--text-strong);">{{ $user->studentProfile->nis }}</span>
                        </div>
                        <div>
                            <span style="font-size:0.75rem; color:var(--text-muted); display:block; font-weight:600;">NISN</span>
                            <span style="font-weight:600; color:var(--text-strong);">{{ $user->studentProfile->nisn ?? '-' }}</span>
                        </div>
                        <div>
                            <span style="font-size:0.75rem; color:var(--text-muted); display:block; font-weight:600;">Rombel / Kelas Aktif</span>
                            <span style="font-weight:600; color:var(--text-strong);">{{ $user->studentProfile->currentEnrollment?->classroom?->nama ?? 'Belum terdaftar' }}</span>
                        </div>
                        <div>
                            <span style="font-size:0.75rem; color:var(--text-muted); display:block; font-weight:600;">Wali Kelas</span>
                            <span style="font-weight:600; color:var(--text-strong);">{{ $user->studentProfile->currentEnrollment?->classroom?->waliKelas?->nama_gelar ?? '-' }}</span>
                        </div>
                        <div>
                            <span style="font-size:0.75rem; color:var(--text-muted); display:block; font-weight:600;">Nama Orang Tua (Ayah / Ibu)</span>
                            <span style="font-weight:600; color:var(--text-strong);">{{ $user->studentProfile->nama_ayah ?? '-' }} / {{ $user->studentProfile->nama_ibu ?? '-' }}</span>
                        </div>
                        <div>
                            <span style="font-size:0.75rem; color:var(--text-muted); display:block; font-weight:600;">Tempat, Tanggal Lahir</span>
                            <span style="font-weight:600; color:var(--text-strong);">{{ $user->studentProfile->tempat_lahir ?? '-' }}, {{ $user->studentProfile->tanggal_lahir?->translatedFormat('d F Y') ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
