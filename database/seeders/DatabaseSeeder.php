<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassEnrollment;
use App\Models\Classroom;
use App\Models\EmployeeProfile;
use App\Models\PpdbCommittee;
use App\Models\Semester;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with initial roles, profiles & master data.
     */
    public function run(): void
    {
        // 1. Akun Admin
        User::firstOrCreate(
            ['email' => 'admin@mtsn3moker.sch.id'],
            [
                'name' => 'Administrator MTsN 3',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // 2. Akun & Profil Kepala Madrasah
        $userKepala = User::firstOrCreate(
            ['email' => 'kepala@mtsn3moker.sch.id'],
            [
                'name' => 'Drs. H. Syamsuddin, M.Pd.',
                'password' => Hash::make('password'),
                'role' => 'kepala_madrasah',
                'is_active' => true,
            ]
        );

        EmployeeProfile::firstOrCreate(
            ['user_id' => $userKepala->id],
            [
                'nip' => '196805121994031002',
                'nik' => '3516011205680001',
                'nama_lengkap' => 'Syamsuddin',
                'gelar_depan' => 'Drs. H.',
                'gelar_belakang' => 'M.Pd.',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Mojokerto',
                'tanggal_lahir' => '1968-05-12',
                'jenis_pegawai' => 'guru',
                'status_kepegawaian' => 'pns',
                'jabatan' => 'Kepala Madrasah',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Pahlawan No. 45, Mojokerto',
                'is_active' => true,
            ]
        );

        // 3. Akun & Profil Guru
        $userGuru = User::firstOrCreate(
            ['email' => 'guru@mtsn3moker.sch.id'],
            [
                'name' => 'Ahmad Fauzi, S.Pd.',
                'password' => Hash::make('password'),
                'role' => 'guru',
                'is_active' => true,
            ]
        );

        $guruProfile = EmployeeProfile::firstOrCreate(
            ['user_id' => $userGuru->id],
            [
                'nip' => '198203152009121004',
                'nik' => '3516021503820002',
                'nama_lengkap' => 'Ahmad Fauzi',
                'gelar_depan' => null,
                'gelar_belakang' => 'S.Pd.',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Jombang',
                'tanggal_lahir' => '1982-03-15',
                'jenis_pegawai' => 'guru',
                'status_kepegawaian' => 'pns',
                'jabatan' => 'Guru Matematika & Wali Kelas 7-A',
                'no_hp' => '081398765432',
                'alamat' => 'Ds. Lengkong RT 02 RW 01, Mojoanyar',
                'is_active' => true,
            ]
        );

        // 4. Penunjukan Guru sebagai Panitia PPDB
        PpdbCommittee::firstOrCreate(
            ['user_id' => $userGuru->id],
            [
                'jabatan' => 'Ketua Panitia',
                'is_active' => true,
            ]
        );

        // 5. Akun & Profil Tendik
        $userTendik = User::firstOrCreate(
            ['email' => 'tendik@mtsn3moker.sch.id'],
            [
                'name' => 'Siti Nurhaliza, S.E.',
                'password' => Hash::make('password'),
                'role' => 'tendik',
                'is_active' => true,
            ]
        );

        EmployeeProfile::firstOrCreate(
            ['user_id' => $userTendik->id],
            [
                'nip' => '199008202020122005',
                'nik' => '3516032008900003',
                'nama_lengkap' => 'Siti Nurhaliza',
                'gelar_depan' => null,
                'gelar_belakang' => 'S.E.',
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Mojokerto',
                'tanggal_lahir' => '1990-08-20',
                'jenis_pegawai' => 'tendik',
                'status_kepegawaian' => 'pppk',
                'jabatan' => 'Bendahara Madrasah & Tata Usaha',
                'no_hp' => '085712345678',
                'alamat' => 'Jl. Raya Gayaman No. 12, Mojoanyar',
                'is_active' => true,
            ]
        );

        // 6. Akun & Profil Siswa Demo
        $userSiswa = User::firstOrCreate(
            ['email' => 'siswa@mtsn3moker.sch.id'],
            [
                'name' => 'Muhammad Rizky Pratama',
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'is_active' => true,
            ]
        );

        $siswaProfile = StudentProfile::firstOrCreate(
            ['user_id' => $userSiswa->id],
            [
                'nis' => '240001',
                'nisn' => '0098765432',
                'nik' => '3516041105090001',
                'nama_lengkap' => 'Muhammad Rizky Pratama',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Mojokerto',
                'tanggal_lahir' => '2012-05-11',
                'agama' => 'Islam',
                'alamat' => 'Ds. Kepuhanyar RT 03 RW 02, Mojoanyar',
                'no_hp' => '082134567891',
                'nama_ayah' => 'Bambang Supriyanto',
                'pekerjaan_ayah' => 'Wiraswasta',
                'nama_ibu' => 'Endang Sulastri',
                'pekerjaan_ibu' => 'Ibu Rumah Tangga',
                'no_hp_ortu' => '081223344556',
                'status' => 'aktif',
                'tanggal_masuk' => '2024-07-15',
            ]
        );

        // 7. Tahun Ajaran & Semester
        $tahunAjaran = AcademicYear::firstOrCreate(
            ['nama' => '2026/2027'],
            [
                'tanggal_mulai' => '2026-07-15',
                'tanggal_akhir' => '2027-06-25',
                'is_active' => true,
            ]
        );

        Semester::firstOrCreate(
            ['academic_year_id' => $tahunAjaran->id, 'nama' => 'Ganjil'],
            [
                'semester_ke' => 1,
                'tanggal_mulai' => '2026-07-15',
                'tanggal_akhir' => '2026-12-20',
                'is_active' => true,
            ]
        );

        Semester::firstOrCreate(
            ['academic_year_id' => $tahunAjaran->id, 'nama' => 'Genap'],
            [
                'semester_ke' => 2,
                'tanggal_mulai' => '2027-01-05',
                'tanggal_akhir' => '2027-06-25',
                'is_active' => false,
            ]
        );

        // 8. Rombongan Belajar (Kelas)
        $kelas7A = Classroom::firstOrCreate(
            ['academic_year_id' => $tahunAjaran->id, 'nama' => '7-A'],
            [
                'tingkat' => 7,
                'wali_kelas_id' => $guruProfile->id,
                'kapasitas' => 32,
                'is_active' => true,
            ]
        );

        Classroom::firstOrCreate(
            ['academic_year_id' => $tahunAjaran->id, 'nama' => '7-B'],
            [
                'tingkat' => 7,
                'kapasitas' => 32,
                'is_active' => true,
            ]
        );

        Classroom::firstOrCreate(
            ['academic_year_id' => $tahunAjaran->id, 'nama' => '8-A'],
            [
                'tingkat' => 8,
                'kapasitas' => 32,
                'is_active' => true,
            ]
        );

        Classroom::firstOrCreate(
            ['academic_year_id' => $tahunAjaran->id, 'nama' => '9-A'],
            [
                'tingkat' => 9,
                'kapasitas' => 32,
                'is_active' => true,
            ]
        );

        // 9. Penempatan Siswa ke Rombel 7-A
        ClassEnrollment::firstOrCreate(
            [
                'student_id' => $siswaProfile->id,
                'academic_year_id' => $tahunAjaran->id,
            ],
            [
                'classroom_id' => $kelas7A->id,
                'status' => 'aktif',
            ]
        );

        // 10. Konten halaman beranda publik
        $this->call(LandingPageSeeder::class);
    }
}
