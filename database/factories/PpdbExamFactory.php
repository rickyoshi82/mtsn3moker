<?php

namespace Database\Factories;

use App\Models\PpdbExam;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PpdbExam>
 */
class PpdbExamFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => 'Tes Akademik '.fake()->randomElement(['Matematika', 'Bahasa Indonesia', 'IPA']),
            'mata_pelajaran' => fake()->randomElement(['Matematika', 'Bahasa Indonesia', 'IPA']),
            'deskripsi' => 'Tes akademik calon peserta didik baru.',
            'instruksi' => 'Kerjakan seluruh soal dengan teliti. Waktu pengerjaan terbatas.',
            'durasi_menit' => 60,
            'nilai_minimal' => 70,
            'status' => 'draft',
            'created_by' => User::factory()->guru(),
        ];
    }

    /**
     * Paket tes yang sudah diterbitkan.
     */
    public function terbit(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'terbit',
        ]);
    }

    /**
     * Paket tes yang sudah ditutup.
     */
    public function ditutup(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'ditutup',
        ]);
    }
}
