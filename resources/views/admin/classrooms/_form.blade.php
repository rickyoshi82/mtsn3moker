@php
    $isEdit = isset($classroom) && $classroom !== null;
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.classrooms.update', $classroom) : route('admin.classrooms.store') }}">
    @csrf
    @if($isEdit)
        @method('patch')
    @endif

    <div class="card">
        <div class="card-header">
            <div>
                <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Informasi Kelas</h2>
            </div>
        </div>
        <div class="card-body">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="academic_year_id" class="form-label">Tahun Ajaran <span style="color:red;">*</span></label>
                    <select id="academic_year_id" name="academic_year_id" class="form-input" required>
                        <option value="">— Pilih Tahun Ajaran —</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}" @selected((string) old('academic_year_id', $classroom?->academic_year_id) === (string) $year->id)>
                                {{ $year->nama }}{{ $year->is_active ? ' (Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('academic_year_id')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="nama" class="form-label">Nama Kelas <span style="color:red;">*</span></label>
                    <input id="nama" name="nama" type="text" class="form-input" value="{{ old('nama', $classroom?->nama) }}" placeholder="Contoh: 7-A" required>
                    @error('nama')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="tingkat" class="form-label">Tingkat <span style="color:red;">*</span></label>
                    <select id="tingkat" name="tingkat" class="form-input" required>
                        <option value="">— Pilih —</option>
                        <option value="7" @selected((string) old('tingkat', $classroom?->tingkat) === '7')>7</option>
                        <option value="8" @selected((string) old('tingkat', $classroom?->tingkat) === '8')>8</option>
                        <option value="9" @selected((string) old('tingkat', $classroom?->tingkat) === '9')>9</option>
                    </select>
                    @error('tingkat')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="wali_kelas_id" class="form-label">Wali Kelas</label>
                    <select id="wali_kelas_id" name="wali_kelas_id" class="form-input">
                        <option value="">— Belum ditentukan —</option>
                        @foreach($gurus as $guru)
                            <option value="{{ $guru->id }}" @selected((string) old('wali_kelas_id', $classroom?->wali_kelas_id) === (string) $guru->id)>
                                {{ $guru->nama_gelar }}
                            </option>
                        @endforeach
                    </select>
                    @error('wali_kelas_id')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                    @if($gurus->isEmpty())
                        <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">Belum ada guru aktif. Tambahkan guru terlebih dahulu.</p>
                    @endif
                </div>
                <div>
                    <label for="kapasitas" class="form-label">Kapasitas <span style="color:red;">*</span></label>
                    <input id="kapasitas" name="kapasitas" type="number" min="1" max="100" class="form-input" value="{{ old('kapasitas', $classroom?->kapasitas ?? 32) }}" required>
                    @error('kapasitas')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <input type="hidden" name="is_active" value="0">
                    <label style="display:flex; align-items:center; gap:0.5rem; font-size:0.875rem; font-weight:600; color:var(--text-secondary);">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $classroom?->is_active ?? true)) style="width:1rem; height:1rem;">
                        Kelas aktif
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex; justify-content:flex-end; gap:0.75rem; margin-top:1rem;">
        <a href="{{ route('admin.classrooms.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">
            <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kelas' }}
        </button>
    </div>
</form>
