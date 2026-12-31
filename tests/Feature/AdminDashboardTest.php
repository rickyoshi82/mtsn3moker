<?php

use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\EmployeeProfile;
use App\Models\StudentProfile;
use App\Models\User;

test('admin dashboard menampilkan statistik, card fitur, dan roadmap', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertOk();
    $response->assertSee('Total Siswa Aktif');
    $response->assertSee('Total Guru');
    $response->assertSee('Total Tendik');
    $response->assertSee('Total Pengguna');
    $response->assertSee('Roadmap Pengembangan');
    $response->assertSee('PPDB');
    $response->assertDontSee('Tagihan SPP');
    $response->assertDontSee('Ringkasan Keuangan');
});

test('statistik dashboard admin menghitung data aktif dengan benar', function () {
    $admin = User::factory()->admin()->create();

    $year = AcademicYear::factory()->active()->create(['nama' => '2026/2027']);

    StudentProfile::factory()->count(2)->create();

    $guru = EmployeeProfile::factory()->create([
        'jenis_pegawai' => 'guru',
        'is_active' => true,
    ]);

    EmployeeProfile::factory()->create([
        'jenis_pegawai' => 'tendik',
        'is_active' => true,
    ]);

    foreach (['7-A', '7-B', '7-C'] as $namaKelas) {
        Classroom::factory()->create([
            'academic_year_id' => $year->id,
            'wali_kelas_id' => $guru->id,
            'nama' => $namaKelas,
            'is_active' => true,
        ]);
    }

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertOk();
    $response->assertViewHas('stats', function (array $stats) {
        return $stats['total_siswa'] === 2
            && $stats['total_guru'] === 1
            && $stats['total_tendik'] === 1
            && $stats['total_kelas'] === 3
            && $stats['total_users'] === 5
            && $stats['tahun_ajaran'] === '2026/2027';
    });
});

test('admin dashboard tetap menampilkan card roadmap pengembangan', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertOk();
    $response->assertSee('Roadmap Pengembangan');
    $response->assertSee('Fondasi');
    $response->assertSee('Administrasi');
    $response->assertSee('PPDB');
    $response->assertSee('Hardening');
    $response->assertDontSee('Tagihan & Pembayaran');
    $response->assertDontSee('Laporan Keuangan');
});
