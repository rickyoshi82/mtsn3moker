<?php

namespace Database\Factories;

use App\Models\EmployeeProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmployeeProfile>
 */
class EmployeeProfileFactory extends Factory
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
            'user_id' => User::factory()->guru(),
            'nip' => fake()->unique()->numerify('198#########00#'),
            'nik' => fake()->numerify('3516############'),
            'nama_lengkap' => fake()->name($gender === 'L' ? 'male' : 'female'),
            'gelar_belakang' => 'S.Pd.',
            'jenis_kelamin' => $gender,
            'tempat_lahir' => 'Mojokerto',
            'tanggal_lahir' => fake()->date('Y-m-d', '1995-01-01'),
            'jenis_pegawai' => 'guru',
            'status_kepegawaian' => 'pns',
            'jabatan' => 'Guru Mata Pelajaran',
            'no_hp' => fake()->phoneNumber(),
            'alamat' => fake()->address(),
            'is_active' => true,
        ];
    }

    /**
     * Pegawai berjenis Guru.
     */
    public function guru(): static
    {
        return $this->state(fn () => [
            'jenis_pegawai' => 'guru',
            'user_id' => User::factory()->guru(),
        ]);
    }

    /**
     * Pegawai berjenis Tendik.
     */
    public function tendik(): static
    {
        return $this->state(fn () => [
            'jenis_pegawai' => 'tendik',
            'gelar_belakang' => 'S.E.',
            'jabatan' => 'Staf Tata Usaha',
            'user_id' => User::factory()->tendik(),
        ]);
    }
}
