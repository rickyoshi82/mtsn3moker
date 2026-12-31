<?php

use App\Models\EmployeeProfile;
use App\Models\User;

test('admin dapat melihat daftar pegawai yang diarsipkan', function () {
    $admin = User::factory()->admin()->create();
    $employee = EmployeeProfile::factory()->guru()->create(['nama_lengkap' => 'Guru Diarsipkan']);
    $employee->delete();

    $this->actingAs($admin)
        ->get(route('admin.employees.archived'))
        ->assertOk()
        ->assertSee('Guru Diarsipkan');
});

test('daftar arsip hanya menampilkan pegawai yang sudah dihapus', function () {
    $admin = User::factory()->admin()->create();
    $aktif = EmployeeProfile::factory()->guru()->create(['nama_lengkap' => 'Guru Aktif']);
    $diarsipkan = EmployeeProfile::factory()->tendik()->create(['nama_lengkap' => 'Tendik Diarsipkan']);
    $diarsipkan->delete();

    $this->actingAs($admin)
        ->get(route('admin.employees.archived'))
        ->assertOk()
        ->assertSee('Tendik Diarsipkan')
        ->assertDontSee('Guru Aktif');
});

test('admin dapat memulihkan pegawai dari arsip', function () {
    $admin = User::factory()->admin()->create();
    $employee = EmployeeProfile::factory()->guru()->create();
    $userId = $employee->user_id;
    $employee->user->update(['is_active' => false]);
    $employee->delete();

    $this->actingAs($admin)
        ->post(route('admin.employees.restore', $employee->id))
        ->assertRedirect(route('admin.employees.archived'))
        ->assertSessionHas('success');

    expect(EmployeeProfile::find($employee->id))->not->toBeNull();
    expect(EmployeeProfile::onlyTrashed()->find($employee->id))->toBeNull();
    expect(User::find($userId)->is_active)->toBeTrue();
});

test('non-admin tidak dapat mengakses halaman arsip pegawai', function () {
    $guru = User::factory()->guru()->create();

    $this->actingAs($guru)
        ->get(route('admin.employees.archived'))
        ->assertForbidden();
});

test('non-admin tidak dapat memulihkan pegawai', function () {
    $tendik = User::factory()->tendik()->create();
    $employee = EmployeeProfile::factory()->guru()->create();
    $employee->delete();

    $this->actingAs($tendik)
        ->post(route('admin.employees.restore', $employee->id))
        ->assertForbidden();
});

test('pencarian di halaman arsip mencari nama dan nip', function () {
    $admin = User::factory()->admin()->create();
    $guru1 = EmployeeProfile::factory()->guru()->create(['nama_lengkap' => 'Ahmad Fauzi', 'nip' => '198501012010011001']);
    $guru2 = EmployeeProfile::factory()->guru()->create(['nama_lengkap' => 'Budi Santoso', 'nip' => '198602022011012002']);
    $guru1->delete();
    $guru2->delete();

    $this->actingAs($admin)
        ->get(route('admin.employees.archived', ['q' => 'Ahmad']))
        ->assertOk()
        ->assertSee('Ahmad Fauzi')
        ->assertDontSee('Budi Santoso');

    $this->actingAs($admin)
        ->get(route('admin.employees.archived', ['q' => '19860202']))
        ->assertOk()
        ->assertSee('Budi Santoso')
        ->assertDontSee('Ahmad Fauzi');
});

test('filter jenis pegawai di halaman arsip berfungsi', function () {
    $admin = User::factory()->admin()->create();
    $guru = EmployeeProfile::factory()->guru()->create(['nama_lengkap' => 'Guru Arsip']);
    $tendik = EmployeeProfile::factory()->tendik()->create(['nama_lengkap' => 'Tendik Arsip']);
    $guru->delete();
    $tendik->delete();

    $this->actingAs($admin)
        ->get(route('admin.employees.archived', ['jenis' => 'guru']))
        ->assertOk()
        ->assertSee('Guru Arsip')
        ->assertDontSee('Tendik Arsip');
});
