@php
    $exam = $exam ?? null;
    $isEdit = $exam !== null;
@endphp

<form method="POST" action="{{ $isEdit ? route('ppdb.manage.exams.update', $exam) : route('ppdb.manage.exams.store') }}">
    @csrf
    @if($isEdit)
        @method('patch')
    @endif

    <div class="card">
        <div class="card-header">
            <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Informasi Paket Tes</h2>
        </div>
        <div class="card-body">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="nama" class="form-label">Nama Tes <span style="color:red;">*</span></label>
                    <input id="nama" name="nama" type="text" class="form-input" value="{{ old('nama', $exam?->nama) }}" required placeholder="Contoh: Tes Akademik Gelombang 1">
                    @error('nama')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="mata_pelajaran" class="form-label">Mata Pelajaran</label>
                    <input id="mata_pelajaran" name="mata_pelajaran" type="text" class="form-input" value="{{ old('mata_pelajaran', $exam?->mata_pelajaran) }}" placeholder="Contoh: Matematika">
                    @error('mata_pelajaran')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="durasi_menit" class="form-label">Durasi (menit) <span style="color:red;">*</span></label>
                    <input id="durasi_menit" name="durasi_menit" type="number" min="5" max="240" class="form-input" value="{{ old('durasi_menit', $exam?->durasi_menit ?? 60) }}" required>
                    @error('durasi_menit')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="nilai_minimal" class="form-label">Nilai Minimal Kelulusan <span style="color:red;">*</span></label>
                    <input id="nilai_minimal" name="nilai_minimal" type="number" min="0" max="100" class="form-input" value="{{ old('nilai_minimal', $exam?->nilai_minimal ?? 70) }}" required>
                    @error('nilai_minimal')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <input type="hidden" name="acak_soal" value="0">
                    <label for="acak_soal" style="display:flex; align-items:flex-start; gap:0.625rem; cursor:pointer; border:1px solid var(--border-default); border-radius:0.625rem; padding:0.75rem 0.875rem; background:var(--surface-card);">
                        <input id="acak_soal" name="acak_soal" type="checkbox" value="1" @checked(old('acak_soal', $exam?->acak_soal ?? true)) style="margin-top:0.2rem;">
                        <span>
                            <span style="display:block; font-size:0.8125rem; font-weight:700; color:var(--text-body);">Acak urutan nomor soal dan pilihan jawaban untuk setiap calon siswa</span>
                            <span style="display:block; font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Setiap peserta mendapat token yang berbeda untuk mengacak urutan nomor soal serta urutan pilihan jawaban pada tiap soal, sehingga urutan antar peserta tidak sama.</span>
                        </span>
                    </label>
                    @error('acak_soal')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="2" class="form-input" placeholder="Ringkasan tes yang akan dilihat calon siswa.">{{ old('deskripsi', $exam?->deskripsi) }}</textarea>
                    @error('deskripsi')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="instruksi" class="form-label">Instruksi Pengerjaan</label>
                    <textarea id="instruksi" name="instruksi" rows="3" class="form-input" placeholder="Contoh: Kerjakan seluruh soal dengan teliti. Dilarang membuka tab lain.">{{ old('instruksi', $exam?->instruksi) }}</textarea>
                    @error('instruksi')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex; justify-content:flex-end; gap:0.75rem; margin-top:1rem;">
        <a href="{{ route('ppdb.manage.exams.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">
            <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Buat Paket Tes' }}
        </button>
    </div>
</form>
