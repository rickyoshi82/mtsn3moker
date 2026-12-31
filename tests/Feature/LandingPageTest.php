<?php

use App\Models\Berita;
use App\Models\LandingPage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

test('halaman beranda publik tampil sebagai halaman pertama dengan konten dinamis', function () {
    LandingPage::factory()->create([
        'hero_judul' => 'Belajar Nyaman di Madrasah Impian',
        'ppdb_status' => 'buka',
    ]);

    Berita::factory()->create([
        'judul' => 'Tahfiz Setiap Hari',
        'is_published' => true,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Belajar Nyaman di');
    $response->assertSee('Madrasah Impian');
    $response->assertSee('MTs Negeri 3 Mojokerto');
    $response->assertSee('Penerimaan Peserta Didik Baru');
    $response->assertSee('Tahfiz Setiap Hari');
    $response->assertSee('Pendaftaran Dibuka');
});

test('halaman beranda tetap tampil memakai konten bawaan saat belum diatur admin', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Tumbuh Cerdas');
    $response->assertSee('Berita Terbaru Madrasah');
    $response->assertSee('Belum ada berita terbaru');
    $response->assertSee('Penerimaan Peserta Didik Baru');
});

test('halaman beranda dapat dibuka oleh pengguna yang sudah login', function () {
    $user = User::factory()->admin()->create();

    $this->actingAs($user)
        ->get(route('home'))
        ->assertOk()
        ->assertSee('Dashboard');
});

test('admin dapat memperbarui konten halaman beranda', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->put(route('admin.landing-page.update'), [
        'hero_judul' => 'Judul Baru Halaman Beranda',
        'hero_badge' => 'Madrasah Pilihan',
        'hero_deskripsi' => 'Deskripsi baru untuk pengunjung.',
        'ppdb_status' => 'tutup',
        'ppdb_tahun_ajaran' => '2028/2029',
        'stat_siswa' => 800,
        'stat_guru' => 50,
        'stat_kelas' => 26,
        'stat_prestasi' => 40,
    ]);

    $response->assertRedirect(route('admin.landing-page.edit'));
    $response->assertSessionHas('success');

    $landing = LandingPage::query()->firstOrFail();
    expect($landing->hero_judul)->toBe('Judul Baru Halaman Beranda')
        ->and($landing->ppdb_status)->toBe('tutup')
        ->and($landing->stat_siswa)->toBe(800);

    $this->get('/')
        ->assertOk()
        ->assertSee('Judul Baru')
        ->assertSee('Halaman Beranda')
        ->assertSee('Pendaftaran Ditutup');
});

test('admin dapat mengunggah gambar hero halaman beranda', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->put(route('admin.landing-page.update'), [
        'hero_judul' => 'Judul dengan Gambar',
        'ppdb_status' => 'buka',
        'hero_image' => UploadedFile::fake()->image('hero.jpg', 1200, 800),
    ])->assertRedirect(route('admin.landing-page.edit'));

    $landing = LandingPage::query()->firstOrFail();

    expect($landing->hero_image_path)->not->toBeNull();
    Storage::disk('public')->assertExists($landing->hero_image_path);
});

test('pengguna selain admin tidak dapat mengelola halaman beranda', function () {
    $guru = User::factory()->guru()->create();

    $this->actingAs($guru)
        ->get(route('admin.landing-page.edit'))
        ->assertForbidden();

    $this->actingAs($guru)
        ->put(route('admin.landing-page.update'), ['hero_judul' => 'Tidak boleh', 'ppdb_status' => 'buka'])
        ->assertForbidden();
});

test('halaman beranda hanya menampilkan berita terbit tanpa galeri', function () {
    Berita::factory()->create(['judul' => 'Berita Tampil', 'is_published' => true]);
    Berita::factory()->draft()->create(['judul' => 'Berita Draf']);
    Berita::factory()->terjadwal()->create(['judul' => 'Berita Terjadwal']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Berita Tampil')
        ->assertDontSee('Berita Draf')
        ->assertDontSee('Berita Terjadwal')
        ->assertDontSee('Galeri')
        ->assertDontSee('#galeri');

    expect(Route::has('admin.landing-galleries.index'))->toBeFalse();
});

test('halaman beranda menampilkan maksimal enam berita terbaru dengan kartu ringkas', function () {
    for ($i = 7; $i >= 1; $i--) {
        Berita::factory()->create([
            'judul' => 'Berita Ke-'.$i,
            'tanggal_terbit' => today()->subDays($i - 1),
        ]);
    }

    $this->get('/')
        ->assertOk()
        ->assertSee('landing-news-mini-grid')
        ->assertSee('Lihat Semua Berita')
        ->assertSee('Berita Ke-1')
        ->assertSee('Berita Ke-6')
        ->assertDontSee('Berita Ke-7');
});

test('seluruh halaman pengelolaan beranda dapat dibuka admin', function () {
    $admin = User::factory()->admin()->create();
    $berita = Berita::factory()->create();

    $routes = [
        'admin.landing-page.edit',
        'admin.berita.index',
        'admin.berita.create',
    ];

    foreach ($routes as $route) {
        $this->actingAs($admin)
            ->get(route($route))
            ->assertOk()
            ->assertSee('Kelola Beranda');
    }

    $this->actingAs($admin)
        ->get(route('admin.berita.edit', $berita))
        ->assertOk();
});

test('halaman kelola konten beranda menampilkan seluruh bagian formulir', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.landing-page.edit'))
        ->assertOk()
        ->assertSee('Konten Halaman Beranda')
        ->assertSee('Lihat Halaman')
        ->assertSee('Bagian Hero')
        ->assertSee('Tentang Madrasah')
        ->assertSee('Informasi PPDB')
        ->assertSee('Statistik Ringkas')
        ->assertSee('Media Sosial &amp; Footer', false)
        ->assertSee('Simpan Konten Beranda')
        ->assertSee('Kelola Berita');
});
