@php
    $isEdit = isset($academicYear) && $academicYear !== null;
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.academic-years.update', $academicYear) : route('admin.academic-years.store') }}">
    @csrf
    @if($isEdit)
        @method('patch')
    @endif

    <div class="card">
        <div class="card-header">
            <div>
                <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Informasi Tahun Ajaran</h2>
            </div>
        </div>
        <div class="card-body">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="nama" class="form-label">Nama Tahun Ajaran <span style="color:red;">*</span></label>
                    <input id="nama" name="nama" type="text" class="form-input" value="{{ old('nama', $academicYear?->nama) }}" placeholder="Contoh: 2026/2027" required>
                    @error('nama')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai <span style="color:red;">*</span></label>
                    <input id="tanggal_mulai" name="tanggal_mulai" type="date" class="form-input" value="{{ old('tanggal_mulai', $academicYear?->tanggal_mulai?->format('Y-m-d')) }}" required>
                    @error('tanggal_mulai')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="tanggal_akhir" class="form-label">Tanggal Akhir <span style="color:red;">*</span></label>
                    <input id="tanggal_akhir" name="tanggal_akhir" type="date" class="form-input" value="{{ old('tanggal_akhir', $academicYear?->tanggal_akhir?->format('Y-m-d')) }}" required>
                    @error('tanggal_akhir')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <input type="hidden" name="is_active" value="0">
                    <label style="display:flex; align-items:center; gap:0.5rem; font-size:0.875rem; font-weight:600; color:var(--text-secondary);">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $academicYear?->is_active ?? false)) style="width:1rem; height:1rem;">
                        Jadikan tahun ajaran aktif
                    </label>
                    <p style="font-size:0.7rem; color:var(--text-muted); margin-top:0.25rem;">Mengaktifkan tahun ajaran ini otomatis menonaktifkan tahun ajaran lain.</p>
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex; justify-content:flex-end; gap:0.75rem; margin-top:1rem;">
        <a href="{{ route('admin.academic-years.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">
            <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Tahun Ajaran' }}
        </button>
    </div>
</form>
