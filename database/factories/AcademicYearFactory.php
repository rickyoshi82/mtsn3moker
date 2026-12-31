<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AcademicYear>
 */
class AcademicYearFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $year = fake()->unique()->numberBetween(2000, 2099);

        return [
            'nama' => "{$year}/".($year + 1),
            'tanggal_mulai' => "{$year}-07-15",
            'tanggal_akhir' => ($year + 1).'-06-20',
            'is_active' => false,
        ];
    }

    /**
     * Set tahun ajaran sebagai aktif.
     */
    public function active(): static
    {
        return $this->state(fn () => [
            'is_active' => true,
        ]);
    }
}
