@php
    $namaMadrasah = 'MTs Negeri 3 Mojokerto';
    $heroCtaUrl = $landing->hero_cta_url ? url($landing->hero_cta_url) : route('ppdb.register');
    $heroCtaLabel = $landing->hero_cta_label ?: 'Daftar PPDB Online';

    $kataJudul = preg_split('/\s+/', trim((string) $landing->hero_judul)) ?: [];
    $judulAkhir = count($kataJudul) > 2 ? implode(' ', array_splice($kataJudul, -2)) : '';
    $judulAwal = implode(' ', $kataJudul);

    $alamatLengkap = 'Jl. Raya Lengkong No. 10, Lengkong, Mojoanyar, Kabupaten Mojokerto, Jawa Timur, 61364';
    $telepon = '(0321) 321890';
    $email = 'mtsn3mojokerto@kemenag.go.id';
    $website = 'https://mtsn3mojokerto.sch.id';
    $nomorTelepon = preg_replace('/[^0-9+]/', '', $telepon);
    $tautanPeta = $landing->maps_url
        ?: 'https://www.google.com/maps/search/?api=1&query='.urlencode($alamatLengkap);
@endphp

<x-landing-layout>
    <x-slot name="title">Beranda</x-slot>
    <x-slot name="description">{{ \Illuminate\Support\Str::limit($landing->hero_deskripsi, 155) }}</x-slot>
    <x-slot name="brand">{{ $namaMadrasah }}</x-slot>
    <x-slot name="tagline">{{ $landing->footer_text }}</x-slot>

    {{-- Hero --}}
    <section class="landing-hero" id="beranda">
        <div class="landing-container">
            <div class="landing-hero-grid">
                <div class="landing-reveal">
                    @if($landing->hero_badge)
                        <span class="landing-eyebrow">
                            <x-landing.icon name="star" style="width:0.9rem;height:0.9rem;" />
                            {{ $landing->hero_badge }}
                        </span>
                    @endif

                    <h1 class="landing-title">
                        {{ $judulAwal }}
                        @if($judulAkhir !== '')
                            <span class="landing-title-accent">{{ $judulAkhir }}</span>
                        @endif
                    </h1>

                    @if($landing->hero_deskripsi)
                        <p class="landing-lead">{{ $landing->hero_deskripsi }}</p>
                    @endif

                    <div class="landing-hero-actions">
                        <a href="{{ $heroCtaUrl }}" class="landing-btn landing-btn-primary">
                            <x-landing.icon name="pencil" style="width:1.05rem;height:1.05rem;" />
                            {{ $heroCtaLabel }}
                        </a>
                        <a href="{{ route('ppdb.landing') }}" class="landing-btn landing-btn-outline">
                            Informasi PPDB
                            <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                <div class="landing-hero-art landing-reveal landing-reveal-delay">
                    <img src="{{ $landing->hero_image_url }}" alt="Ilustrasi suasana madrasah">
                    <div class="landing-hero-note">
                        <span class="landing-note-icon">
                            <x-landing.icon name="heart" style="width:1.15rem;height:1.15rem;" />
                        </span>
                        <span>
                            Lingkungan belajar ramah anak
                            <span>Nyaman, aman, dan penuh keteladanan.</span>
                        </span>
                    </div>
                </div>
            </div>

            {{-- Statistik ringkas --}}
            <div class="landing-stats landing-reveal">
                <div class="landing-stat">
                    <span class="landing-stat-icon"><x-landing.icon name="users" style="width:1.4rem;height:1.4rem;" /></span>
                    <div>
                        <p class="landing-stat-value">{{ number_format($landing->stat_siswa, 0, ',', '.') }}</p>
                        <p class="landing-stat-label">Siswa Aktif</p>
                    </div>
                </div>
                <div class="landing-stat">
                    <span class="landing-stat-icon"><x-landing.icon name="book" style="width:1.4rem;height:1.4rem;" /></span>
                    <div>
                        <p class="landing-stat-value">{{ number_format($landing->stat_guru, 0, ',', '.') }}</p>
                        <p class="landing-stat-label">Guru &amp; Tenaga Pendidik</p>
                    </div>
                </div>
                <div class="landing-stat">
                    <span class="landing-stat-icon"><x-landing.icon name="mosque" style="width:1.4rem;height:1.4rem;" /></span>
                    <div>
                        <p class="landing-stat-value">{{ number_format($landing->stat_kelas, 0, ',', '.') }}</p>
                        <p class="landing-stat-label">Rombongan Belajar</p>
                    </div>
                </div>
                <div class="landing-stat">
                    <span class="landing-stat-icon"><x-landing.icon name="trophy" style="width:1.4rem;height:1.4rem;" /></span>
                    <div>
                        <p class="landing-stat-value">{{ number_format($landing->stat_prestasi, 0, ',', '.') }}</p>
                        <p class="landing-stat-label">Prestasi Diraih</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Tentang Madrasah --}}
    <section class="landing-section" id="tentang">
        <div class="landing-container">
            <div class="landing-about-grid">
                <div class="landing-about-art">
                    <img src="{{ $landing->tentang_image_url }}" alt="Ilustrasi kegiatan belajar di kelas">
                    <div class="landing-about-badge">
                        <strong>{{ number_format($landing->stat_prestasi, 0, ',', '.') }}+</strong>
                        <span>Prestasi &amp; karya siswa</span>
                    </div>
                </div>

                <div class="landing-about-copy">
                    <span class="landing-kicker">Tentang Madrasah</span>
                    <h2 class="landing-heading">{{ $landing->tentang_judul ?: 'Madrasah yang Menumbuhkan Potensi Setiap Anak' }}</h2>
                    <p style="margin-top:0.85rem;">{{ $landing->tentang_deskripsi }}</p>

                    @if($landing->visi)
                        <div class="landing-vision">
                            <h3>Visi</h3>
                            <p>{{ $landing->visi }}</p>
                        </div>
                    @endif

                    @if(count($landing->daftarMisi()) > 0)
                        <ul class="landing-mission">
                            @foreach($landing->daftarMisi() as $misi)
                                <li>
                                    <span class="landing-check">
                                        <svg style="width:0.8rem;height:0.8rem;" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span>{{ $misi }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Portal Berita --}}
    <section class="landing-section landing-section-soft" id="berita">
        <div class="landing-container">
            <div class="landing-news-header-row">
                <div class="landing-section-head">
                    <span class="landing-kicker">Portal Berita</span>
                    <h2 class="landing-heading">Berita Terbaru Madrasah</h2>
                    <p class="landing-subheading">
                        Ikuti kabar terbaru seputar kegiatan, prestasi, dan agenda madrasah.
                    </p>
                </div>
                <a href="{{ route('berita.index') }}" class="landing-news-all-link">
                    Lihat Semua Berita
                    <svg style="width:0.95rem;height:0.95rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            @if($berita->isNotEmpty())
                <div class="landing-news-mini-grid">
                    @foreach($berita as $item)
                        @include('landing.partials.berita-card-kecil', ['item' => $item])
                    @endforeach
                </div>
            @else
                <div class="landing-news-empty">
                    Belum ada berita terbaru. Kabar kegiatan madrasah akan tampil di sini setelah diterbitkan.
                </div>
            @endif
        </div>
    </section>

    {{-- PPDB --}}
    <section class="landing-section" id="ppdb">
        <div class="landing-container">
            <div class="landing-ppdb">
                <div class="landing-ppdb-grid">
                    <div>
                        <span class="landing-ppdb-badge {{ $landing->ppdbDibuka() ? 'is-open' : 'is-closed' }}">
                            <svg style="width:0.85rem;height:0.85rem;" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            {{ $landing->ppdbDibuka() ? 'Pendaftaran Dibuka' : 'Pendaftaran Ditutup' }}
                        </span>

                        <h2>{{ $landing->ppdb_judul ?: 'Penerimaan Peserta Didik Baru' }}</h2>
                        <p class="landing-ppdb-lead">{{ $landing->ppdb_deskripsi }}</p>

                        <div class="landing-ppdb-meta">
                            @if($landing->ppdb_tahun_ajaran)
                                <span class="landing-ppdb-chip">
                                    <x-landing.icon name="book" style="width:0.85rem;height:0.85rem;" />
                                    Tahun Ajaran {{ $landing->ppdb_tahun_ajaran }}
                                </span>
                            @endif
                            <span class="landing-ppdb-chip">
                                <x-landing.icon name="users" style="width:0.85rem;height:0.85rem;" />
                                {{ number_format($jumlahPendaftar, 0, ',', '.') }} pendaftar
                            </span>
                            <span class="landing-ppdb-chip">
                                <x-landing.icon name="trophy" style="width:0.85rem;height:0.85rem;" />
                                {{ number_format($jumlahTerverifikasi, 0, ',', '.') }} terverifikasi
                            </span>
                            @if($landing->ppdb_tanggal_buka || $landing->ppdb_tanggal_tutup)
                                <span class="landing-ppdb-chip">
                                    <svg style="width:0.85rem;height:0.85rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $landing->ppdb_tanggal_buka?->translatedFormat('d M Y') ?? '—' }}
                                    s.d. {{ $landing->ppdb_tanggal_tutup?->translatedFormat('d M Y') ?? '—' }}
                                </span>
                            @endif
                        </div>

                        @if(count($landing->daftarSyarat()) > 0)
                            <ul class="landing-ppdb-list">
                                @foreach($landing->daftarSyarat() as $syarat)
                                    <li>
                                        <span class="landing-check">
                                            <svg style="width:0.75rem;height:0.75rem;" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        </span>
                                        <span>{{ $syarat }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="landing-ppdb-actions">
                            @if($landing->ppdbDibuka())
                                <a href="{{ route('ppdb.register') }}" class="landing-btn landing-btn-amber">
                                    {{ $landing->ppdb_cta_label ?: 'Daftar Sekarang' }}
                                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </a>
                            @endif
                            <a href="{{ route('ppdb.landing') }}" class="landing-btn landing-btn-light">Lihat Halaman PPDB</a>
                        </div>
                    </div>

                    <div class="landing-ppdb-art">
                        <img src="{{ asset('images/landing/students.svg') }}" alt="Ilustrasi calon siswa baru">
                        <div class="landing-ppdb-counter">
                            <span style="display:grid;place-items:center;width:2.5rem;height:2.5rem;border-radius:0.8rem;background:oklch(0.81 0.145 76);color:oklch(0.28 0.06 70);">
                                <x-landing.icon name="star" style="width:1.2rem;height:1.2rem;" />
                            </span>
                            <div>
                                <strong>{{ number_format($jumlahTerverifikasi, 0, ',', '.') }}</strong>
                                <span>calon siswa sudah terverifikasi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kontak --}}
    <section class="landing-section" id="kontak">
        <div class="landing-container">
            <div class="landing-section-head">
                <span class="landing-kicker">Kontak</span>
                <h2 class="landing-heading">Mari Terhubung dengan Kami</h2>
                <p class="landing-subheading">Hubungi madrasah untuk informasi pendaftaran, kunjungan, atau kerja sama.</p>
            </div>

            <div class="landing-contact-grid">
                <div class="landing-info-grid">
                    <div class="landing-info-card">
                        <h3><x-landing.icon name="mosque" style="width:1rem;height:1rem;" /> Alamat</h3>
                        <p>{{ $alamatLengkap ?: 'Informasi alamat belum diisi.' }}</p>
                    </div>
                    <div class="landing-info-card">
                        <h3><x-landing.icon name="heart" style="width:1rem;height:1rem;" /> Telepon</h3>
                        <p>
                            <a href="tel:{{ $nomorTelepon }}" style="color:inherit;text-decoration:none;">{{ $telepon }}</a>
                        </p>
                    </div>
                    <div class="landing-info-card">
                        <h3><x-landing.icon name="laptop" style="width:1rem;height:1rem;" /> Email</h3>
                        <p>
                            <a href="mailto:{{ $email }}" style="color:inherit;text-decoration:none;">{{ $email }}</a>
                        </p>
                    </div>
                    <div class="landing-info-card">
                        <h3><x-landing.icon name="book" style="width:1rem;height:1rem;" /> Website</h3>
                        <p>
                            <a href="{{ $website }}" target="_blank" rel="noopener" style="color:inherit;text-decoration:none;">{{ $website }}</a>
                        </p>
                    </div>
                </div>

                <div class="landing-contact-cta">
                    <h2>Kunjungi Madrasah Kami</h2>
                    <p>
                        Kami membuka pintu untuk orang tua dan calon siswa yang ingin mengetahui lebih dekat
                        tentang program belajar, fasilitas, dan suasana madrasah.
                    </p>
                    <div style="display:flex;flex-wrap:wrap;gap:0.6rem;margin-top:0.35rem;">
                        <a href="{{ $tautanPeta }}" target="_blank" rel="noopener" class="landing-btn landing-btn-primary">
                            <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.4 7-11a7 7 0 10-14 0c0 5.6 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                            Lihat Lokasi
                        </a>
                        <a href="{{ route('ppdb.landing') }}" class="landing-btn landing-btn-outline">Tanya PPDB</a>
                    </div>

                    @if($landing->facebook_url || $landing->instagram_url || $landing->youtube_url)
                        <div class="landing-socials">
                            @if($landing->instagram_url)
                                <a href="{{ $landing->instagram_url }}" target="_blank" rel="noopener" class="landing-social-link">Instagram</a>
                            @endif
                            @if($landing->facebook_url)
                                <a href="{{ $landing->facebook_url }}" target="_blank" rel="noopener" class="landing-social-link">Facebook</a>
                            @endif
                            @if($landing->youtube_url)
                                <a href="{{ $landing->youtube_url }}" target="_blank" rel="noopener" class="landing-social-link">YouTube</a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- CTA penutup --}}
    <section style="padding-bottom:1rem;">
        <div class="landing-container">
            <div class="landing-cta">
                <div>
                    <h2>Siap Menjadi Bagian dari Keluarga Besar {{ $namaMadrasah }}?</h2>
                    <p>
                        Bergabunglah bersama siswa-siswi yang tumbuh cerdas, berakhlak mulia, dan siap berkarya.
                        Pendaftaran PPDB dapat dilakukan secara online kapan saja.
                    </p>
                </div>
                <div class="landing-cta-actions">
                    <a href="{{ route('ppdb.register') }}" class="landing-btn landing-btn-primary">Daftar PPDB</a>
                    <a href="{{ route('ppdb.landing') }}" class="landing-btn landing-btn-outline">Pelajari Alur</a>
                </div>
            </div>
        </div>
    </section>
</x-landing-layout>
