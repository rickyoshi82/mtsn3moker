<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Semester;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Semester>
 */
class SemesterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'academic_year_id' => AcademicYear::factory(),
            'nama' => fake()->randomElement(['Ganjil', 'Genap']),
            'semester_ke' => 1,
            'tanggal_mulai' => '2026-07-15',
            'tanggal_akhir' => '2026-12-20',
            'is_active' => false,
        ];
    }

    /**
     * Set semester sebagai aktif.
     */
    public function active(): static
    {
        return $this->state(fn () => [
            'is_active' => true,
        ]);
    }
}
