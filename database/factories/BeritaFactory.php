<?php

namespace Database\Factories;

use App\Models\Berita;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Berita>
 */
class BeritaFactory extends Factory
{
    protected $model = Berita::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = fake()->sentence(4);

        return [
            'judul' => $judul,
            'slug' => Str::slug($judul).'-'.fake()->unique()->numberBetween(1000, 9999),
            'ringkasan' => fake()->sentence(14),
            'isi' => fake()->paragraphs(3, true),
            'gambar_path' => null,
            'tanggal_terbit' => today(),
            'is_published' => true,
        ];
    }

    /**
     * State berita yang masih berupa draf.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => false,
        ]);
    }

    /**
     * State berita dengan tanggal terbit di masa depan.
     */
    public function terjadwal(): static
    {
        return $this->state(fn (array $attributes): array => [
            'tanggal_terbit' => today()->addWeek(),
        ]);
    }
}
