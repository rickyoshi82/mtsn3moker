<?php

use App\Models\PpdbExam;
use App\Models\PpdbQuestion;
use Database\Seeders\PpdbPaketTesDummySeeder;
use Illuminate\Support\Facades\Storage;

test('seeder paket tes dummy membuat 110 soal dengan 10 soal bergambar', function () {
    Storage::fake('public');

    $this->seed(PpdbPaketTesDummySeeder::class);

    $exam = PpdbExam::query()
        ->where('nama', 'Tes Akademik PPDB Dummy (110 Soal)')
        ->firstOrFail();

    expect($exam->status)->toBe('terbit')
        ->and($exam->acak_soal)->toBeTrue()
        ->and($exam->questions()->count())->toBe(110)
        ->and($exam->questions()->whereNotNull('gambar_path')->count())->toBe(10)
        ->and($exam->questions()->pluck('urutan')->sort()->values()->all())->toBe(range(1, 110))
        ->and($exam->questions()->distinct()->pluck('jawaban_benar')->sort()->values()->all())->toBe(['A', 'B', 'C', 'D']);

    foreach ($exam->questions as $question) {
        expect(array_keys($question->pilihan))->toBe(['A', 'B', 'C', 'D'])
            ->and(array_unique($question->pilihan))->toHaveCount(4)
            ->and(PpdbQuestion::LABEL_PILIHAN)->toContain($question->jawaban_benar);
    }

    $soalBergambar = $exam->questions()->whereNotNull('gambar_path')->get();

    foreach ($soalBergambar as $question) {
        Storage::disk('public')->assertExists($question->gambar_path);
        expect($question->gambar_url)->not->toBeNull();
    }
});

test('seeder paket tes dummy tidak membuat data ganda saat dijalankan ulang', function () {
    Storage::fake('public');

    $this->seed(PpdbPaketTesDummySeeder::class);
    $this->seed(PpdbPaketTesDummySeeder::class);

    expect(PpdbExam::query()->where('nama', 'Tes Akademik PPDB Dummy (110 Soal)')->count())->toBe(1)
        ->and(PpdbQuestion::query()->count())->toBe(110);
});
