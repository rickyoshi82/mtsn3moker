<?php

use App\Models\Berita;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('admin dapat menambah memperbarui dan menghapus berita', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.berita.store'), [
        'judul' => 'Peringatan Hari Santri',
        'ringkasan' => 'Kegiatan peringatan Hari Santri di madrasah.',
        'isi' => "Rangkaian kegiatan berlangsung khidmat.\nSeluruh siswa mengikuti upacara.",
        'tanggal_terbit' => '2026-12-20',
        'is_published' => '1',
    ])->assertRedirect(route('admin.berita.index'));

    $berita = Berita::query()->where('judul', 'Peringatan Hari Santri')->firstOrFail();

    expect($berita->slug)->toBe('peringatan-hari-santri')
        ->and($berita->is_published)->toBeTrue()
        ->and($berita->tanggal_terbit?->toDateString())->toBe('2026-12-20');

    $this->actingAs($admin)->patch(route('admin.berita.update', $berita), [
        'judul' => 'Peringatan Hari Santri Nasional',
        'ringkasan' => 'Ringkasan diperbarui.',
        'isi' => 'Isi berita yang sudah diperbarui.',
        'tanggal_terbit' => '2026-12-21',
        'is_published' => '0',
    ])->assertRedirect(route('admin.berita.index'));

    $berita->refresh();

    expect($berita->judul)->toBe('Peringatan Hari Santri Nasional')
        ->and($berita->slug)->toBe('peringatan-hari-santri-nasional')
        ->and($berita->is_published)->toBeFalse();

    $this->actingAs($admin)
        ->delete(route('admin.berita.destroy', $berita))
        ->assertRedirect(route('admin.berita.index'));

    $this->assertModelMissing($berita);
});

test('admin dapat mengunggah dan mengganti gambar berita', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.berita.store'), [
        'judul' => 'Berita Bergambar',
        'isi' => 'Isi berita bergambar.',
        'tanggal_terbit' => today()->toDateString(),
        'is_published' => '1',
        'gambar' => UploadedFile::fake()->image('berita.jpg', 1200, 800),
    ])->assertRedirect(route('admin.berita.index'));

    $berita = Berita::query()->where('judul', 'Berita Bergambar')->firstOrFail();
    $pathLama = $berita->gambar_path;

    expect($pathLama)->not->toBeNull();
    Storage::disk('public')->assertExists($pathLama);

    $this->actingAs($admin)->patch(route('admin.berita.update', $berita), [
        'judul' => 'Berita Bergambar',
        'isi' => 'Isi berita bergambar diperbarui.',
        'tanggal_terbit' => today()->toDateString(),
        'is_published' => '1',
        'gambar' => UploadedFile::fake()->image('berita-baru.jpg', 1200, 800),
    ])->assertRedirect(route('admin.berita.index'));

    $berita->refresh();

    expect($berita->gambar_path)->not->toBe($pathLama);
    Storage::disk('public')->assertMissing($pathLama);
    Storage::disk('public')->assertExists($berita->gambar_path);

    $pathBaru = $berita->gambar_path;

    $this->actingAs($admin)
        ->delete(route('admin.berita.destroy', $berita))
        ->assertRedirect(route('admin.berita.index'));

    Storage::disk('public')->assertMissing($pathBaru);
    $this->assertModelMissing($berita);
});

test('admin dapat membuat slug unik untuk judul berita yang sama', function () {
    $admin = User::factory()->admin()->create();

    Berita::factory()->create(['judul' => 'Kegiatan Pramuka', 'slug' => 'kegiatan-pramuka']);

    $this->actingAs($admin)->post(route('admin.berita.store'), [
        'judul' => 'Kegiatan Pramuka',
        'isi' => 'Isi berita pramuka lainnya.',
        'is_published' => '1',
    ])->assertRedirect(route('admin.berita.index'));

    expect(Berita::query()->where('judul', 'Kegiatan Pramuka')->pluck('slug')->all())
        ->toContain('kegiatan-pramuka', 'kegiatan-pramuka-2');
});

test('pengguna tanpa izin tidak dapat mengelola berita', function () {
    $guru = User::factory()->guru()->create();

    $this->actingAs($guru)
        ->get(route('admin.berita.index'))
        ->assertForbidden();

    $this->actingAs($guru)
        ->post(route('admin.berita.store'), [
            'judul' => 'Berita Tidak Boleh',
            'isi' => 'Isi berita.',
        ])
        ->assertForbidden();
});

test('portal berita publik menampilkan berita terbit dan menyembunyikan draf', function () {
    Berita::factory()->create(['judul' => 'Berita Terbit Portal', 'tanggal_terbit' => today()]);
    Berita::factory()->draft()->create(['judul' => 'Berita Draf Portal']);
    Berita::factory()->terjadwal()->create(['judul' => 'Berita Terjadwal Portal']);

    $this->get(route('berita.index'))
        ->assertOk()
        ->assertSee('Portal Berita')
        ->assertSee('Berita Terbit Portal')
        ->assertDontSee('Berita Draf Portal')
        ->assertDontSee('Berita Terjadwal Portal');
});

test('detail berita hanya dapat dibuka untuk berita yang sudah terbit', function () {
    $terbit = Berita::factory()->create([
        'judul' => 'Kegiatan Class Meeting',
        'slug' => 'kegiatan-class-meeting',
        'isi' => "Hari pertama diisi pertandingan futsal.\nHari kedua diisi lomba kebersihan kelas.",
        'tanggal_terbit' => today(),
    ]);

    $draf = Berita::factory()->draft()->create(['slug' => 'berita-draf']);
    $terjadwal = Berita::factory()->terjadwal()->create(['slug' => 'berita-terjadwal']);

    $this->get(route('berita.show', $terbit))
        ->assertOk()
        ->assertSee('Kegiatan Class Meeting')
        ->assertSee('Hari pertama diisi pertandingan futsal.')
        ->assertSee('Kembali ke Portal Berita')
        ->assertSee(route('berita.index'));

    $this->get(route('berita.show', $draf))->assertNotFound();
    $this->get(route('berita.show', $terjadwal))->assertNotFound();
});

test('halaman berita admin menampilkan tombol tambah di area konten', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.berita.index'))
        ->assertOk()
        ->assertSee('Tambah Berita')
        ->assertSee('Belum ada berita.');
});
