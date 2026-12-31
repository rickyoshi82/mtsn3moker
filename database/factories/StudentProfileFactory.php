<?php

namespace Database\Factories;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentProfile>
 */
class StudentProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $gender = fake()->randomElement(['L', 'P']);

        return [
            'user_id' => User::factory()->siswa(),
            'nis' => fake()->unique()->numerify('24####'),
            'nisn' => fake()->unique()->numerify('00########'),
            'nik' => fake()->numerify('3516############'),
            'nama_lengkap' => fake()->name($gender === 'L' ? 'male' : 'female'),
            'jenis_kelamin' => $gender,
            'tempat_lahir' => 'Mojokerto',
            'tanggal_lahir' => fake()->date('Y-m-d', '2012-01-01'),
            'agama' => 'Islam',
            'alamat' => fake()->address(),
            'no_hp' => fake()->phoneNumber(),
            'nama_ayah' => fake()->name('male'),
            'pekerjaan_ayah' => 'Wiraswasta',
            'nama_ibu' => fake()->name('female'),
            'pekerjaan_ibu' => 'Ibu Rumah Tangga',
            'no_hp_ortu' => fake()->phoneNumber(),
            'status' => 'aktif',
            'tanggal_masuk' => '2024-07-15',
        ];
    }
}
