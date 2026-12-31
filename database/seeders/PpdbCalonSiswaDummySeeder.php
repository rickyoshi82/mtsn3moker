<?php

namespace Database\Seeders;

use App\Models\PpdbRegistration;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PpdbCalonSiswaDummySeeder extends Seeder
{
    /**
     * Jumlah calon siswa dummy yang dibuat.
     */
    private const JUMLAH_CALON_SISWA = 100;

    /**
     * Prefix nomor pendaftaran data dummy agar mudah dikenali.
     */
    private const PREFIX_NOMOR = 'PPDB-2026-D';

    /**
     * Seed calon siswa dummy dengan status awal menunggu verifikasi.
     */
    public function run(): void
    {
        if (PpdbRegistration::query()->where('nomor_pendaftaran', 'like', self::PREFIX_NOMOR.'%')->exists()) {
            $this->command->warn('Data calon siswa dummy sudah ada, seeding dilewati.');

            return;
        }

        $asalSekolah = [
            'SD Negeri 1 Mojokerto',
            'SD Negeri 2 Mojokerto',
            'SD Negeri 3 Mojokerto',
            'SD Negeri Kaligoro',
            'SD Negeri Kepuhanyar',
            'SD Negeri Lengkong',
            'SD Negeri Gayaman',
            'SD Negeri Mojoanyar',
            'SD Islam Al Hidayah',
            'MI Miftahul Huda',
            'MI Al Falah',
            'SD Muhammadiyah 1',
        ];

        $faker = fake('id_ID');

        DB::transaction(function () use ($asalSekolah, $faker): void {
            for ($i = 1; $i <= self::JUMLAH_CALON_SISWA; $i++) {
                $jenisKelamin = $faker->randomElement(['L', 'P']);
                $namaDepan = $jenisKelamin === 'L' ? $faker->firstNameMale() : $faker->firstNameFemale();
                $nama = $namaDepan.' '.$faker->lastName();

                $user = User::factory()->calonSiswa()->create([
                    'name' => $nama,
                    'email' => $this->emailUnik($i),
                ]);

                $tanggalLahir = $faker->dateTimeBetween('-15 years', '-11 years');

                PpdbRegistration::factory()->create([
                    'user_id' => $user->id,
                    'nomor_pendaftaran' => self::PREFIX_NOMOR.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                    'nama_lengkap' => $nama,
                    'nisn' => $faker->unique()->numerify('##########'),
                    'nik' => $faker->numerify('################'),
                    'jenis_kelamin' => $jenisKelamin,
                    'tempat_lahir' => $faker->city(),
                    'tanggal_lahir' => $tanggalLahir->format('Y-m-d'),
                    'agama' => 'Islam',
                    'alamat' => $faker->address(),
                    'no_hp' => '08'.$faker->numerify('##########'),
                    'asal_sekolah' => $faker->randomElement($asalSekolah),
                    'nama_ayah' => $faker->name('male'),
                    'pekerjaan_ayah' => $faker->jobTitle(),
                    'nama_ibu' => $faker->name('female'),
                    'pekerjaan_ibu' => $faker->jobTitle(),
                    'no_hp_ortu' => '08'.$faker->numerify('##########'),
                    'status' => 'menunggu_verifikasi',
                ]);
            }
        });

        $this->command->info(self::JUMLAH_CALON_SISWA.' calon siswa dummy berstatus menunggu verifikasi berhasil dibuat.');
    }

    /**
     * Email dummy unik yang tidak bentrok dengan akun yang sudah ada.
     */
    private function emailUnik(int $nomor): string
    {
        $email = 'calon.siswa.'.$nomor.'@ppdb-dummy.test';

        while (User::query()->where('email', $email)->exists()) {
            $email = 'calon.siswa.'.$nomor.'.'.Str::lower(Str::random(6)).'@ppdb-dummy.test';
        }

        return $email;
    }
}
