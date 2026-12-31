<?php

namespace Database\Factories;

use App\Models\PpdbRegistration;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PpdbRegistration>
 */
class PpdbRegistrationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->calonSiswa(),
            'nomor_pendaftaran' => 'PPDB-'.fake()->unique()->numerify('######'),
            'nama_lengkap' => fake()->name(),
            'nisn' => fake()->unique()->numerify('##########'),
            'nik' => fake()->numerify('################'),
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->dateTimeBetween('-16 years', '-11 years'),
            'agama' => 'Islam',
            'alamat' => fake()->address(),
            'no_hp' => fake()->numerify('08##########'),
            'asal_sekolah' => 'SD Negeri '.fake()->numberBetween(1, 20),
            'nama_ayah' => fake()->name('male'),
            'pekerjaan_ayah' => fake()->jobTitle(),
            'nama_ibu' => fake()->name('female'),
            'pekerjaan_ibu' => fake()->jobTitle(),
            'no_hp_ortu' => fake()->numerify('08##########'),
            'status' => 'menunggu_verifikasi',
        ];
    }

    /**
     * Pendaftaran yang sudah diverifikasi panitia.
     */
    public function terverifikasi(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'terverifikasi',
            'verified_by' => User::factory()->admin(),
            'verified_at' => now(),
        ]);
    }

    /**
     * Pendaftaran yang ditolak.
     */
    public function ditolak(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'ditolak',
            'catatan_verifikasi' => 'Berkas tidak lengkap.',
            'verified_by' => User::factory()->admin(),
            'verified_at' => now(),
        ]);
    }

    /**
     * Calon siswa yang dinyatakan lolos PPDB.
     */
    public function lolos(int $peringkat = 1): static
    {
        return $this->terverifikasi()->state(fn (array $attributes) => [
            'status_kelulusan' => 'lolos',
            'peringkat_kelulusan' => $peringkat,
            'nilai_akumulasi' => 90.0,
            'kelulusan_ditetapkan_at' => now(),
        ]);
    }

    /**
     * Calon siswa lolos yang sudah mengirim daftar ulang.
     */
    public function daftarUlang(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'daftar_ulang',
            'daftar_ulang_at' => now(),
        ]);
    }
}
