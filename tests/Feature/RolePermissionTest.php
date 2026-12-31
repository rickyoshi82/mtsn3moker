<?php

use App\Models\PpdbCommittee;
use App\Models\RolePermission;
use App\Models\User;

test('admin dapat membuka halaman manajemen hak akses dari sidebar', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Hak Akses')
        ->assertSee(route('admin.role-permissions.index'), false);

    $this->actingAs($admin)
        ->get(route('admin.role-permissions.index'))
        ->assertOk()
        ->assertSee('Manajemen Hak Akses')
        ->assertSee('Pilih Role Pengguna')
        ->assertSee('Data Siswa')
        ->assertSee('Halaman Beranda')
        ->assertDontSee('Tagihan SPP')
        ->assertDontSee('Profil Madrasah');
});

test('admin dapat melihat checklist hak akses role tertentu', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.role-permissions.index', ['role' => 'guru']))
        ->assertOk()
        ->assertSee('Checklist Hak Akses')
        ->assertSee('Kelola PPDB')
        ->assertSee('ppdb.manage');
});

test('non-admin tidak dapat mengakses manajemen hak akses', function () {
    $guru = User::factory()->guru()->create();

    $this->actingAs($guru)
        ->get(route('admin.role-permissions.index'))
        ->assertForbidden();

    $this->actingAs($guru)
        ->put(route('admin.role-permissions.update', 'guru'), [
            'permissions' => ['students.manage'],
        ])
        ->assertForbidden();

    $this->actingAs($guru)
        ->get(route('guru.dashboard'))
        ->assertOk()
        ->assertDontSee('Hak Akses');
});

test('role memakai hak akses default dari konfigurasi bila belum diatur', function () {
    $guru = User::factory()->guru()->create();
    $tendik = User::factory()->tendik()->create();

    expect($guru->hasPermission('ppdb.manage'))->toBeTrue()
        ->and($guru->hasPermission('students.manage'))->toBeFalse()
        ->and($tendik->hasPermission('students.manage'))->toBeFalse();

    $this->actingAs($guru)->get(route('admin.students.index'))->assertForbidden();
    $this->actingAs($tendik)->get(route('admin.students.index'))->assertForbidden();
});

test('admin dapat mencabut hak akses fitur dari sebuah role', function () {
    $admin = User::factory()->admin()->create();
    $tendik = User::factory()->tendik()->create();

    $this->actingAs($admin)
        ->put(route('admin.role-permissions.update', 'tendik'), [
            'permissions' => ['students.manage'],
        ])
        ->assertRedirect(route('admin.role-permissions.index', ['role' => 'tendik']))
        ->assertSessionHas('success');

    expect(RolePermission::find('tendik'))->not->toBeNull();
    expect($tendik->fresh()->hasPermission('students.manage'))->toBeTrue();
    $this->actingAs($tendik)->get(route('admin.students.index'))->assertOk();

    $response = $this->actingAs($admin)
        ->put(route('admin.role-permissions.update', 'tendik'), [
            'permissions' => [],
        ]);

    $response->assertRedirect(route('admin.role-permissions.index', ['role' => 'tendik']));
    $response->assertSessionHas('success');

    expect($tendik->fresh()->hasPermission('students.manage'))->toBeFalse();

    $this->actingAs($tendik)->get(route('admin.students.index'))->assertForbidden();

    $this->actingAs($tendik)
        ->get(route('tendik.dashboard'))
        ->assertOk()
        ->assertDontSee('Halaman Beranda');
});

test('admin dapat memberikan hak akses fitur kepada role lain', function () {
    $admin = User::factory()->admin()->create();
    $guru = User::factory()->guru()->create();

    expect($guru->hasPermission('students.manage'))->toBeFalse();
    $this->actingAs($guru)->get(route('admin.students.index'))->assertForbidden();

    $response = $this->actingAs($admin)
        ->put(route('admin.role-permissions.update', 'guru'), [
            'permissions' => ['ppdb.manage', 'students.manage'],
        ]);

    $response->assertRedirect(route('admin.role-permissions.index', ['role' => 'guru']));
    $response->assertSessionHas('success');

    $guru->refresh();

    expect($guru->hasPermission('students.manage'))->toBeTrue()
        ->and($guru->hasPermission('ppdb.manage'))->toBeTrue();

    $this->actingAs($guru)->get(route('admin.students.index'))->assertOk();
    $this->actingAs($guru)->get(route('admin.students.create'))->assertOk();

    $this->actingAs($guru)->post(route('admin.students.store'), [
        'nis' => '240777',
        'nama_lengkap' => 'Siswa Dari Guru Berizin',
        'jenis_kelamin' => 'P',
        'agama' => 'Islam',
        'status' => 'aktif',
        'email' => 'siswa.izin.guru@example.test',
    ])->assertRedirect(route('admin.students.index'));

    $this->assertDatabaseHas('student_profiles', [
        'nis' => '240777',
        'nama_lengkap' => 'Siswa Dari Guru Berizin',
    ]);

    $this->actingAs($guru)
        ->get(route('guru.dashboard'))
        ->assertOk()
        ->assertSee('Data Siswa');
});

test('sidebar guru hanya menampilkan menu fitur sesuai hak akses dari admin', function () {
    $admin = User::factory()->admin()->create();
    $guru = User::factory()->guru()->create();

    $this->actingAs($guru)
        ->get(route('guru.dashboard'))
        ->assertOk()
        ->assertSee('Beranda')
        ->assertDontSee('Kelas Saya')
        ->assertDontSee('Daftar Siswa')
        ->assertDontSee('Data Siswa')
        ->assertDontSee('Tagihan SPP')
        ->assertDontSee('Kelola PPDB');

    $this->actingAs($admin)
        ->put(route('admin.role-permissions.update', 'guru'), [
            'permissions' => ['students.manage'],
        ])
        ->assertRedirect(route('admin.role-permissions.index', ['role' => 'guru']));

    $this->actingAs($guru)
        ->get(route('guru.dashboard'))
        ->assertOk()
        ->assertSee('Data Siswa')
        ->assertSee(route('admin.students.index'), false)
        ->assertDontSee('Tagihan SPP')
        ->assertDontSee('Kelola PPDB');
});

test('menu ppdb di sidebar guru mengikuti permission dan penunjukan panitia', function () {
    $admin = User::factory()->admin()->create();
    $guru = User::factory()->guru()->create();

    $this->actingAs($guru)
        ->get(route('guru.dashboard'))
        ->assertOk()
        ->assertDontSee('Kelola PPDB');

    PpdbCommittee::factory()->create(['user_id' => $guru->id, 'is_active' => true]);

    $this->actingAs($guru)
        ->get(route('guru.dashboard'))
        ->assertOk()
        ->assertSee('Kelola PPDB')
        ->assertSee(route('ppdb.manage.registrations.index'), false);

    $this->actingAs($admin)
        ->put(route('admin.role-permissions.update', 'guru'), [
            'permissions' => [],
        ]);

    $this->actingAs($guru)
        ->get(route('guru.dashboard'))
        ->assertOk()
        ->assertDontSee('Kelola PPDB');
});

test('permission yang tidak berlaku untuk role tidak dapat diberikan', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put(route('admin.role-permissions.update', 'tendik'), [
            'permissions' => ['ppdb.manage', 'access.manage', 'students.manage'],
        ])
        ->assertRedirect(route('admin.role-permissions.index', ['role' => 'tendik']));

    expect(RolePermission::find('tendik')->permissions)->toBe(['students.manage']);
});

test('role admin tidak dapat dibatasi hak aksesnya', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put(route('admin.role-permissions.update', 'admin'), [
            'permissions' => [],
        ])
        ->assertRedirect(route('admin.role-permissions.index', ['role' => 'admin']))
        ->assertSessionHas('error');

    expect(RolePermission::find('admin'))->toBeNull();
    expect($admin->hasPermission('students.manage'))->toBeTrue();
    $this->actingAs($admin)->get(route('admin.students.index'))->assertOk();
});

test('permission yang sudah dihapus dari registry diabaikan pada data tersimpan', function () {
    $guru = User::factory()->guru()->create();

    RolePermission::saveForRole('guru', ['invoices.manage', 'students.manage']);

    expect($guru->fresh()->hasPermission('invoices.manage'))->toBeFalse()
        ->and($guru->fresh()->hasPermission('students.manage'))->toBeTrue();
});

test('perubahan hak akses dicatat pada audit log', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put(route('admin.role-permissions.update', 'guru'), [
            'permissions' => ['ppdb.manage'],
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('audit_logs', [
        'user_id' => $admin->id,
        'action' => 'update_role_permissions',
    ]);
});
