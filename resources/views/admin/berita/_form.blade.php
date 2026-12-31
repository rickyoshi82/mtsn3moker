@php
    $berita = $berita ?? null;
    $isEdit = $berita !== null;
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.berita.update', $berita) : route('admin.berita.store') }}" enctype="multipart/form-data">
    @csrf
    @if($isEdit)
        @method('patch')
    @endif

    <div class="card">
        <div class="card-header">
            <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Detail Berita</h2>
        </div>
        <div class="card-body">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="judul" class="form-label">Judul Berita <span style="color:red;">*</span></label>
                    <input id="judul" name="judul" type="text" class="form-input" value="{{ old('judul', $berita?->judul) }}" required placeholder="Contoh: Peringatan Hari Santri di Madrasah">
                </div>
                <div>
                    <label for="tanggal_terbit" class="form-label">Tanggal Terbit</label>
                    <input id="tanggal_terbit" name="tanggal_terbit" type="date" class="form-input" value="{{ old('tanggal_terbit', $berita?->tanggal_terbit?->format('Y-m-d') ?? today()->format('Y-m-d')) }}">
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">Berita berstatus terjadwal akan tampil otomatis pada tanggal ini.</p>
                </div>
                <div>
                    <label for="gambar" class="form-label">Gambar Berita</label>
                    <input id="gambar" name="gambar" type="file" class="form-input" accept="image/png,image/jpeg,image/webp">
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">PNG/JPG/WEBP, maks. 4 MB. Opsional.</p>
                </div>
                <div class="md:col-span-2">
                    <label for="ringkasan" class="form-label">Ringkasan</label>
                    <textarea id="ringkasan" name="ringkasan" rows="3" class="form-input" placeholder="Ringkasan singkat yang tampil pada kartu berita.">{{ old('ringkasan', $berita?->ringkasan) }}</textarea>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">Kosongkan untuk memakai potongan otomatis dari isi berita.</p>
                </div>
                <div class="md:col-span-2">
                    <label for="isi" class="form-label">Isi Berita <span style="color:red;">*</span></label>
                    <textarea id="isi" name="isi" rows="10" class="form-input" required placeholder="Tuliskan isi berita madrasah...">{{ old('isi', $berita?->isi) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <input type="hidden" name="is_published" value="0">
                    <label style="display:flex; align-items:center; gap:0.5rem; font-size:0.875rem; color:var(--text-secondary);">
                        <input type="checkbox" name="is_published" value="1" style="width:1rem; height:1rem;" @checked(old('is_published', $berita?->is_published ?? true))>
                        Terbitkan berita di portal dan halaman beranda
                    </label>
                </div>

                @if($isEdit && $berita->gambar_url)
                    <div class="md:col-span-2">
                        <p class="form-label">Gambar Saat Ini</p>
                        <img src="{{ $berita->gambar_url }}" alt="{{ $berita->judul }}" style="width:100%; max-width:24rem; border-radius:1rem; border:1px solid var(--border-default);">
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div style="display:flex; justify-content:flex-end; gap:0.75rem; margin-top:1rem;">
        <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Berita' }}</button>
    </div>
</form>
