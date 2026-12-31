<x-app-layout>
    <x-slot name="title">Konten Halaman Beranda</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Konten Halaman Beranda</h1>
            <p class="page-subtitle">Ubah informasi madrasah, berita, dan pengumuman PPDB yang tampil di halaman publik.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="max-width:64rem; display:flex; flex-direction:column; gap:1rem;">
        @if($errors->any())
            <div class="alert alert-error">
                <div>
                    <strong style="display:block; font-weight:700; margin-bottom:0.25rem;">Periksa kembali isian berikut:</strong>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <div style="display:flex; align-items:center; justify-content:space-between; gap:0.75rem; flex-wrap:wrap;">
            <div class="alert alert-info" style="flex:1; min-width:16rem; margin:0;">
                <span>Konten ini tampil sebagai halaman pertama saat pengunjung membuka alamat aplikasi. Kosongkan sebuah bagian untuk memakai teks bawaan.</span>
            </div>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-secondary" style="white-space:nowrap;">
                <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Lihat Halaman
            </a>
        </div>

        <form method="POST" action="{{ route('admin.landing-page.update') }}" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:1rem;">
            @csrf
            @method('put')

            {{-- Hero --}}
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Bagian Hero</h2>
                        <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Bagian pembuka yang pertama kali dilihat pengunjung di halaman beranda.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="hero_badge" class="form-label">Label Kecil (badge)</label>
                            <input id="hero_badge" name="hero_badge" type="text" class="form-input" value="{{ old('hero_badge', $landing->hero_badge) }}" placeholder="Contoh: Madrasah Negeri Unggulan di Mojokerto">
                            <x-form-error name="hero_badge" />
                        </div>
                        <div>
                            <label for="hero_judul" class="form-label">Judul Utama <span style="color:var(--danger-fg);">*</span></label>
                            <input id="hero_judul" name="hero_judul" type="text" class="form-input" value="{{ old('hero_judul', $landing->hero_judul) }}" required>
                            <p class="form-help">Dua kata terakhir akan diberi aksen warna hijau.</p>
                            <x-form-error name="hero_judul" />
                        </div>
                        <div class="md:col-span-2">
                            <label for="hero_deskripsi" class="form-label">Deskripsi Singkat</label>
                            <textarea id="hero_deskripsi" name="hero_deskripsi" rows="3" class="form-input">{{ old('hero_deskripsi', $landing->hero_deskripsi) }}</textarea>
                            <x-form-error name="hero_deskripsi" />
                        </div>
                        <div>
                            <label for="hero_cta_label" class="form-label">Label Tombol Utama</label>
                            <input id="hero_cta_label" name="hero_cta_label" type="text" class="form-input" value="{{ old('hero_cta_label', $landing->hero_cta_label) }}" placeholder="Daftar PPDB Online">
                            <x-form-error name="hero_cta_label" />
                        </div>
                        <div>
                            <label for="hero_cta_url" class="form-label">Tautan Tombol Utama</label>
                            <input id="hero_cta_url" name="hero_cta_url" type="text" class="form-input" value="{{ old('hero_cta_url', $landing->hero_cta_url) }}" placeholder="Kosongkan untuk langsung ke pendaftaran PPDB">
                            <x-form-error name="hero_cta_url" />
                        </div>
                        <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4" style="align-items:start;">
                            <div>
                                <label for="hero_image" class="form-label">Gambar Hero</label>
                                <input id="hero_image" name="hero_image" type="file" class="form-input" accept="image/png,image/jpeg,image/webp">
                                <p class="form-help">PNG/JPG/WEBP, maks. 4 MB. Kosongkan untuk memakai ilustrasi cartoon bawaan.</p>
                                <x-form-error name="hero_image" />
                                @if($landing->hero_image_path)
                                    <input type="hidden" name="hapus_hero_image" value="0">
                                    <label style="display:flex; align-items:center; gap:0.5rem; font-size:0.8125rem; color:var(--text-secondary); margin-top:0.625rem; cursor:pointer;">
                                        <input type="checkbox" name="hapus_hero_image" value="1" style="width:1rem; height:1rem; accent-color:var(--color-primary-600);">
                                        Hapus gambar hero saat ini
                                    </label>
                                @endif
                            </div>
                            <div>
                                <span class="form-label">Pratinjau Gambar</span>
                                <div style="display:flex; align-items:center; justify-content:center; min-height:9rem; padding:0.75rem; border:1px solid var(--border-default); border-radius:0.75rem; background:var(--surface-muted);">
                                    <img src="{{ $landing->hero_image_url }}" alt="Pratinjau hero" style="max-width:100%; max-height:11rem; object-fit:contain; border-radius:0.5rem;">
                                </div>
                                <p class="form-help">{{ $landing->hero_image_path ? 'Gambar unggahan saat ini.' : 'Ilustrasi bawaan (belum ada gambar unggahan).' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tentang --}}
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Tentang Madrasah</h2>
                        <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Profil singkat, visi, dan misi madrasah.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label for="tentang_judul" class="form-label">Judul Bagian Tentang</label>
                            <input id="tentang_judul" name="tentang_judul" type="text" class="form-input" value="{{ old('tentang_judul', $landing->tentang_judul) }}">
                            <x-form-error name="tentang_judul" />
                        </div>
                        <div class="md:col-span-2">
                            <label for="tentang_deskripsi" class="form-label">Deskripsi Madrasah</label>
                            <textarea id="tentang_deskripsi" name="tentang_deskripsi" rows="4" class="form-input">{{ old('tentang_deskripsi', $landing->tentang_deskripsi) }}</textarea>
                            <x-form-error name="tentang_deskripsi" />
                        </div>
                        <div>
                            <label for="visi" class="form-label">Visi</label>
                            <textarea id="visi" name="visi" rows="5" class="form-input">{{ old('visi', $landing->visi) }}</textarea>
                            <x-form-error name="visi" />
                        </div>
                        <div>
                            <label for="misi" class="form-label">Misi</label>
                            <textarea id="misi" name="misi" rows="5" class="form-input" placeholder="Satu baris untuk satu poin misi.">{{ old('misi', $landing->misi) }}</textarea>
                            <p class="form-help">Tulis satu poin per baris.</p>
                            <x-form-error name="misi" />
                        </div>
                        <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4" style="align-items:start;">
                            <div>
                                <label for="tentang_image" class="form-label">Gambar Bagian Tentang</label>
                                <input id="tentang_image" name="tentang_image" type="file" class="form-input" accept="image/png,image/jpeg,image/webp">
                                <p class="form-help">PNG/JPG/WEBP, maks. 4 MB. Kosongkan untuk memakai ilustrasi kelas bawaan.</p>
                                <x-form-error name="tentang_image" />
                                @if($landing->tentang_image_path)
                                    <input type="hidden" name="hapus_tentang_image" value="0">
                                    <label style="display:flex; align-items:center; gap:0.5rem; font-size:0.8125rem; color:var(--text-secondary); margin-top:0.625rem; cursor:pointer;">
                                        <input type="checkbox" name="hapus_tentang_image" value="1" style="width:1rem; height:1rem; accent-color:var(--color-primary-600);">
                                        Hapus gambar tentang saat ini
                                    </label>
                                @endif
                            </div>
                            <div>
                                <span class="form-label">Pratinjau Gambar</span>
                                <div style="display:flex; align-items:center; justify-content:center; min-height:9rem; padding:0.75rem; border:1px solid var(--border-default); border-radius:0.75rem; background:var(--surface-muted);">
                                    <img src="{{ $landing->tentang_image_url }}" alt="Pratinjau tentang madrasah" style="max-width:100%; max-height:11rem; object-fit:contain; border-radius:0.5rem;">
                                </div>
                                <p class="form-help">{{ $landing->tentang_image_path ? 'Gambar unggahan saat ini.' : 'Ilustrasi bawaan (belum ada gambar unggahan).' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PPDB --}}
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Informasi PPDB</h2>
                        <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Pengumuman penerimaan peserta didik baru yang tampil di beranda.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label for="ppdb_judul" class="form-label">Judul Bagian PPDB</label>
                            <input id="ppdb_judul" name="ppdb_judul" type="text" class="form-input" value="{{ old('ppdb_judul', $landing->ppdb_judul) }}">
                            <x-form-error name="ppdb_judul" />
                        </div>
                        <div class="md:col-span-2">
                            <label for="ppdb_deskripsi" class="form-label">Deskripsi PPDB</label>
                            <textarea id="ppdb_deskripsi" name="ppdb_deskripsi" rows="3" class="form-input">{{ old('ppdb_deskripsi', $landing->ppdb_deskripsi) }}</textarea>
                            <x-form-error name="ppdb_deskripsi" />
                        </div>
                        <div>
                            <label for="ppdb_tahun_ajaran" class="form-label">Tahun Ajaran</label>
                            <input id="ppdb_tahun_ajaran" name="ppdb_tahun_ajaran" type="text" class="form-input" value="{{ old('ppdb_tahun_ajaran', $landing->ppdb_tahun_ajaran) }}" placeholder="Contoh: 2027/2028">
                            <x-form-error name="ppdb_tahun_ajaran" />
                        </div>
                        <div>
                            <label for="ppdb_status" class="form-label">Status Pendaftaran <span style="color:var(--danger-fg);">*</span></label>
                            <select id="ppdb_status" name="ppdb_status" class="form-input" required>
                                <option value="buka" @selected(old('ppdb_status', $landing->ppdb_status) === 'buka')>Dibuka</option>
                                <option value="tutup" @selected(old('ppdb_status', $landing->ppdb_status) === 'tutup')>Ditutup</option>
                            </select>
                            <x-form-error name="ppdb_status" />
                        </div>
                        <div>
                            <label for="ppdb_tanggal_buka" class="form-label">Tanggal Buka</label>
                            <input id="ppdb_tanggal_buka" name="ppdb_tanggal_buka" type="date" class="form-input" value="{{ old('ppdb_tanggal_buka', $landing->ppdb_tanggal_buka?->format('Y-m-d')) }}">
                            <x-form-error name="ppdb_tanggal_buka" />
                        </div>
                        <div>
                            <label for="ppdb_tanggal_tutup" class="form-label">Tanggal Tutup</label>
                            <input id="ppdb_tanggal_tutup" name="ppdb_tanggal_tutup" type="date" class="form-input" value="{{ old('ppdb_tanggal_tutup', $landing->ppdb_tanggal_tutup?->format('Y-m-d')) }}">
                            <x-form-error name="ppdb_tanggal_tutup" />
                        </div>
                        <div class="md:col-span-2">
                            <label for="ppdb_syarat" class="form-label">Syarat Pendaftaran</label>
                            <textarea id="ppdb_syarat" name="ppdb_syarat" rows="5" class="form-input" placeholder="Satu baris untuk satu syarat.">{{ old('ppdb_syarat', $landing->ppdb_syarat) }}</textarea>
                            <p class="form-help">Tulis satu syarat per baris.</p>
                            <x-form-error name="ppdb_syarat" />
                        </div>
                        <div>
                            <label for="ppdb_cta_label" class="form-label">Label Tombol PPDB</label>
                            <input id="ppdb_cta_label" name="ppdb_cta_label" type="text" class="form-input" value="{{ old('ppdb_cta_label', $landing->ppdb_cta_label) }}" placeholder="Daftar Sekarang">
                            <x-form-error name="ppdb_cta_label" />
                        </div>
                        <div class="md:col-span-2" style="padding:1rem 1.125rem; border:1px solid var(--border-subtle); border-radius:0.75rem; background:var(--surface-muted);">
                            <h3 style="font-size:0.875rem; font-weight:700; color:var(--text-strong);">Daftar Ulang Calon Siswa Lolos</h3>
                            <p class="form-help" style="margin-top:0.25rem;">Informasi ini ditampilkan kepada calon siswa yang lolos pada halaman daftar ulang. Kosongkan tanggal agar daftar ulang selalu dibuka.</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4" style="margin-top:0.875rem;">
                                <div>
                                    <label for="ppdb_daftar_ulang_mulai" class="form-label">Tanggal Mulai Daftar Ulang</label>
                                    <input id="ppdb_daftar_ulang_mulai" name="ppdb_daftar_ulang_mulai" type="date" class="form-input" value="{{ old('ppdb_daftar_ulang_mulai', $landing->ppdb_daftar_ulang_mulai?->format('Y-m-d')) }}">
                                    <x-form-error name="ppdb_daftar_ulang_mulai" />
                                </div>
                                <div>
                                    <label for="ppdb_daftar_ulang_selesai" class="form-label">Tanggal Selesai Daftar Ulang</label>
                                    <input id="ppdb_daftar_ulang_selesai" name="ppdb_daftar_ulang_selesai" type="date" class="form-input" value="{{ old('ppdb_daftar_ulang_selesai', $landing->ppdb_daftar_ulang_selesai?->format('Y-m-d')) }}">
                                    <x-form-error name="ppdb_daftar_ulang_selesai" />
                                </div>
                                <div class="md:col-span-2">
                                    <label for="ppdb_daftar_ulang_info" class="form-label">Informasi Daftar Ulang</label>
                                    <textarea id="ppdb_daftar_ulang_info" name="ppdb_daftar_ulang_info" rows="3" class="form-input" placeholder="Contoh: Bawa berkas asli (ijazah, kartu keluarga) ke madrasah untuk diverifikasi.">{{ old('ppdb_daftar_ulang_info', $landing->ppdb_daftar_ulang_info) }}</textarea>
                                    <x-form-error name="ppdb_daftar_ulang_info" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Statistik --}}
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Statistik Ringkas</h2>
                        <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Angka ringkas madrasah yang ditampilkan di bawah bagian hero.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <label for="stat_siswa" class="form-label">Jumlah Siswa</label>
                            <input id="stat_siswa" name="stat_siswa" type="number" min="0" class="form-input" value="{{ old('stat_siswa', $landing->stat_siswa) }}">
                            <x-form-error name="stat_siswa" />
                        </div>
                        <div>
                            <label for="stat_guru" class="form-label">Guru &amp; Tendik</label>
                            <input id="stat_guru" name="stat_guru" type="number" min="0" class="form-input" value="{{ old('stat_guru', $landing->stat_guru) }}">
                            <x-form-error name="stat_guru" />
                        </div>
                        <div>
                            <label for="stat_kelas" class="form-label">Rombongan Belajar</label>
                            <input id="stat_kelas" name="stat_kelas" type="number" min="0" class="form-input" value="{{ old('stat_kelas', $landing->stat_kelas) }}">
                            <x-form-error name="stat_kelas" />
                        </div>
                        <div>
                            <label for="stat_prestasi" class="form-label">Jumlah Prestasi</label>
                            <input id="stat_prestasi" name="stat_prestasi" type="number" min="0" class="form-input" value="{{ old('stat_prestasi', $landing->stat_prestasi) }}">
                            <x-form-error name="stat_prestasi" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sosial & footer --}}
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Media Sosial &amp; Footer</h2>
                        <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Tautan media sosial, peta lokasi, dan teks footer halaman beranda.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="facebook_url" class="form-label">URL Facebook</label>
                            <input id="facebook_url" name="facebook_url" type="url" class="form-input" value="{{ old('facebook_url', $landing->facebook_url) }}" placeholder="https://facebook.com/...">
                            <x-form-error name="facebook_url" />
                        </div>
                        <div>
                            <label for="instagram_url" class="form-label">URL Instagram</label>
                            <input id="instagram_url" name="instagram_url" type="url" class="form-input" value="{{ old('instagram_url', $landing->instagram_url) }}" placeholder="https://instagram.com/...">
                            <x-form-error name="instagram_url" />
                        </div>
                        <div>
                            <label for="youtube_url" class="form-label">URL YouTube</label>
                            <input id="youtube_url" name="youtube_url" type="url" class="form-input" value="{{ old('youtube_url', $landing->youtube_url) }}" placeholder="https://youtube.com/...">
                            <x-form-error name="youtube_url" />
                        </div>
                        <div>
                            <label for="maps_url" class="form-label">URL Peta Lokasi</label>
                            <input id="maps_url" name="maps_url" type="url" class="form-input" value="{{ old('maps_url', $landing->maps_url) }}" placeholder="https://maps.google.com/...">
                            <x-form-error name="maps_url" />
                        </div>
                        <div class="md:col-span-2">
                            <label for="footer_text" class="form-label">Teks Footer</label>
                            <textarea id="footer_text" name="footer_text" rows="2" class="form-input">{{ old('footer_text', $landing->footer_text) }}</textarea>
                            <x-form-error name="footer_text" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" style="padding:0.875rem 1.25rem; display:flex; align-items:center; justify-content:space-between; gap:0.75rem; flex-wrap:wrap; box-shadow:0 8px 24px var(--shadow-color);">
                <p style="font-size:0.8125rem; color:var(--text-muted); margin:0;">Perubahan langsung tampil di halaman beranda publik setelah disimpan.</p>
                <div style="display:flex; gap:0.625rem; flex-wrap:wrap; margin-left:auto;">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Konten Beranda</button>
                </div>
            </div>
        </form>

        <div class="card">
            <div class="card-body" style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Berita Halaman Beranda</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">Kelola berita terbaru yang tampil di beranda dan portal berita.</p>
                </div>
                <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">Kelola Berita</a>
            </div>
        </div>
    </div>
</x-app-layout>
