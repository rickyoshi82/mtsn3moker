<?php

use App\Models\EmployeeProfile;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('admin dapat membuka halaman manajemen pengguna', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->guru()->create();

    $this->actingAs($admin)->get(route('admin.users.index'))->assertOk()->assertSee('Manajemen Pengguna');
    $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();
    $this->actingAs($admin)->get(route('admin.users.edit', $user))->assertOk()->assertSee($user->email);
});

test('non-admin tidak dapat mengakses manajemen pengguna', function (string $route) {
    $siswa = User::factory()->siswa()->create();

    $this->actingAs($siswa)->get(route($route))->assertForbidden();
})->with([
    'daftar pengguna' => ['admin.users.index'],
    'tambah pengguna' => ['admin.users.create'],
]);

test('admin dapat menambah pengguna baru dengan role tertentu', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.users.store'), [
        'name' => 'Operator Baru',
        'email' => 'operator@example.test',
        'role' => 'tendik',
        'is_active' => '1',
    ]);

    $response->assertRedirect(route('admin.users.index'));
    $response->assertSessionHas('success');

    $user = User::where('email', 'operator@example.test')->firstOrFail();

    expect($user->name)->toBe('Operator Baru');
    expect($user->role)->toBe('tendik');
    expect($user->is_active)->toBeTrue();
    expect(Hash::check('password', $user->password))->toBeTrue();
});

test('admin dapat memperbarui pengguna dan mengganti role serta kata sandi', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->siswa()->create();

    $response = $this->actingAs($admin)->patch(route('admin.users.update', $user), [
        'name' => 'Nama Diperbarui',
        'email' => $user->email,
        'role' => 'guru',
        'password' => 'rahasia123',
        'is_active' => '0',
    ]);

    $response->assertRedirect(route('admin.users.index'));
    $response->assertSessionHas('success');

    $user->refresh();

    expect($user->name)->toBe('Nama Diperbarui');
    expect($user->role)->toBe('guru');
    expect($user->is_active)->toBeFalse();
    expect(Hash::check('rahasia123', $user->password))->toBeTrue();
});

test('admin tidak dapat menonaktifkan atau menurunkan role akunnya sendiri', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->patch(route('admin.users.update', $admin), [
        'name' => $admin->name,
        'email' => $admin->email,
        'role' => 'siswa',
        'is_active' => '0',
    ])->assertRedirect(route('admin.users.index'));

    $admin->refresh();

    expect($admin->role)->toBe('admin');
    expect($admin->is_active)->toBeTrue();
});

test('admin tidak dapat menghapus akunnya sendiri', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $admin))
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('error');

    expect(User::find($admin->id))->not->toBeNull();
});

test('admin dapat menghapus akun pengguna lain', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->siswa()->create();

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $user))
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('success');

    expect(User::find($user->id))->toBeNull();
});

test('daftar pengguna dapat difilter berdasarkan role dan status', function () {
    $admin = User::factory()->admin()->create();
    User::factory()->guru()->create(['name' => 'Guru Terdaftar']);
    User::factory()->siswa()->inactive()->create(['name' => 'Siswa Nonaktif']);

    $guru = $this->actingAs($admin)
        ->getJson(route('admin.users.datatable', ['role' => 'guru']))
        ->assertOk();

    expect($guru->json('recordsFiltered'))->toBe(1)
        ->and($guru->json('data.0.name'))->toContain('Guru Terdaftar');

    $nonaktif = $this->actingAs($admin)
        ->getJson(route('admin.users.datatable', ['status' => 'nonaktif']))
        ->assertOk();

    expect($nonaktif->json('recordsFiltered'))->toBe(1)
        ->and($nonaktif->json('data.0.name'))->toContain('Siswa Nonaktif');
});

test('datatable pengguna mendukung pencarian nama dan email secara server-side', function () {
    $admin = User::factory()->admin()->create();
    User::factory()->guru()->create(['name' => 'Guru Pencarian', 'email' => 'guru.cari@example.test']);
    User::factory()->siswa()->create(['name' => 'Siswa Lain', 'email' => 'siswa.lain@example.test']);

    $response = $this->actingAs($admin)
        ->getJson(route('admin.users.datatable', [
            'columns' => [
                ['data' => 'name', 'name' => 'name', 'searchable' => 'true', 'orderable' => 'true', 'search' => ['value' => '', 'regex' => 'false']],
            ],
            'search' => ['value' => 'guru.cari@example.test', 'regex' => 'false'],
        ]))
        ->assertOk();

    expect($response->json('recordsFiltered'))->toBe(1)
        ->and($response->json('data.0.name'))->toContain('Guru Pencarian');
});

test('non-admin tidak dapat mengakses datatable pengguna', function () {
    $siswa = User::factory()->siswa()->create();

    $this->actingAs($siswa)
        ->getJson(route('admin.users.datatable'))
        ->assertForbidden();
});

test('akun pegawai baru dari menu guru & tendik otomatis tampil di manajemen pengguna', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.employees.store'), [
        'nip' => '198501012010011099',
        'nama_lengkap' => 'Pegawai Terintegrasi',
        'jenis_kelamin' => 'L',
        'jenis_pegawai' => 'guru',
        'status_kepegawaian' => 'pns',
        'email' => 'pegawai.terintegrasi@example.test',
        'is_active' => '1',
    ])->assertRedirect(route('admin.employees.index'));

    $user = User::where('email', 'pegawai.terintegrasi@example.test')->firstOrFail();

    expect($user->role)->toBe('guru');
    expect($user->employeeProfile)->not->toBeNull();

    $response = $this->actingAs($admin)
        ->getJson(route('admin.users.datatable'))
        ->assertOk();

    expect(collect($response->json('data'))->pluck('name')->implode(' '))
        ->toContain('pegawai.terintegrasi@example.test')
        ->toContain('198501012010011099')
        ->toContain(route('admin.employees.edit', $user->employeeProfile));
});

test('akun siswa baru dari menu data siswa otomatis tampil di manajemen pengguna', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.students.store'), [
        'nis' => '240999',
        'nama_lengkap' => 'Siswa Terintegrasi',
        'jenis_kelamin' => 'P',
        'agama' => 'Islam',
        'status' => 'aktif',
        'email' => 'siswa.terintegrasi@example.test',
    ])->assertRedirect(route('admin.students.index'));

    $user = User::where('email', 'siswa.terintegrasi@example.test')->firstOrFail();

    expect($user->role)->toBe('siswa');
    expect($user->studentProfile)->not->toBeNull();

    $response = $this->actingAs($admin)
        ->getJson(route('admin.users.datatable'))
        ->assertOk();

    expect(collect($response->json('data'))->pluck('name')->implode(' '))
        ->toContain('siswa.terintegrasi@example.test')
        ->toContain('240999')
        ->toContain(route('admin.students.edit', $user->studentProfile));
});

test('akun yang terhubung dengan data pegawai tidak dapat dihapus dari manajemen pengguna', function () {
    $admin = User::factory()->admin()->create();
    $employee = EmployeeProfile::factory()->guru()->create();

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $employee->user))
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('error');

    expect(User::find($employee->user_id))->not->toBeNull();
});

test('role akun yang terhubung dengan data pegawai tidak dapat diubah dari manajemen pengguna', function () {
    $admin = User::factory()->admin()->create();
    $employee = EmployeeProfile::factory()->tendik()->create();
    $user = $employee->user;

    $this->actingAs($admin)->patch(route('admin.users.update', $user), [
        'name' => $user->name,
        'email' => $user->email,
        'role' => 'guru',
        'is_active' => '1',
    ])->assertRedirect(route('admin.users.index'));

    expect($user->fresh()->role)->toBe('tendik');
});
