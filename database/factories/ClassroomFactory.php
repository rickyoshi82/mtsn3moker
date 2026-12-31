<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\EmployeeProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Classroom>
 */
class ClassroomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tingkat = fake()->randomElement([7, 8, 9]);
        $huruf = fake()->randomElement(['A', 'B', 'C', 'D']);

        return [
            'academic_year_id' => AcademicYear::factory(),
            'nama' => "{$tingkat}-{$huruf}",
            'tingkat' => $tingkat,
            'wali_kelas_id' => EmployeeProfile::factory()->guru(),
            'kapasitas' => 32,
            'is_active' => true,
        ];
    }
}
