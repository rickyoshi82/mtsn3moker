<?php

use App\Models\User;

test('admin can access admin dashboard', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertStatus(200);
    $response->assertSee('Dashboard Admin');
});

test('non-admin user cannot access admin dashboard', function () {
    $siswa = User::factory()->siswa()->create();

    $response = $this->actingAs($siswa)->get(route('admin.dashboard'));

    $response->assertStatus(403);
});

test('siswa cannot access guru dashboard', function () {
    $siswa = User::factory()->siswa()->create();

    $response = $this->actingAs($siswa)->get(route('guru.dashboard'));

    $response->assertStatus(403);
});

test('siswa can access siswa dashboard', function () {
    $siswa = User::factory()->siswa()->create();

    $response = $this->actingAs($siswa)->get(route('siswa.dashboard'));

    $response->assertStatus(200);
    $response->assertSee('Portal Siswa');
});

test('inactive user is blocked and redirected to login', function () {
    $user = User::factory()->inactive()->create();

    $response = $this->actingAs($user)->get(route('siswa.dashboard'));

    $this->assertGuest();
    $response->assertRedirect('/login');
    $response->assertSessionHasErrors(['email' => 'Akun Anda telah dinonaktifkan. Hubungi administrator.']);
});

test('dashboard redirector sends each role to correct dashboard', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('admin.dashboard'));

    $kepala = User::factory()->kepalaMadrasah()->create();
    $this->actingAs($kepala)->get('/dashboard')->assertRedirect(route('kepala-madrasah.dashboard'));

    $guru = User::factory()->guru()->create();
    $this->actingAs($guru)->get('/dashboard')->assertRedirect(route('guru.dashboard'));

    $tendik = User::factory()->tendik()->create();
    $this->actingAs($tendik)->get('/dashboard')->assertRedirect(route('tendik.dashboard'));

    $siswa = User::factory()->siswa()->create();
    $this->actingAs($siswa)->get('/dashboard')->assertRedirect(route('siswa.dashboard'));
});

test('setiap halaman utama memiliki tombol logout berbentuk form POST', function (string $role, string $routeName) {
    $user = User::factory()->create(['role' => $role]);

    $response = $this->actingAs($user)->get(route($routeName));

    $response->assertOk();
    $response->assertSee('method="POST" action="'.route('logout').'"', false);
})->with([
    'admin dashboard' => ['admin', 'admin.dashboard'],
    'kepala madrasah dashboard' => ['kepala_madrasah', 'kepala-madrasah.dashboard'],
    'guru dashboard' => ['guru', 'guru.dashboard'],
    'tendik dashboard' => ['tendik', 'tendik.dashboard'],
    'siswa dashboard' => ['siswa', 'siswa.dashboard'],
    'halaman profil' => ['siswa', 'profile.edit'],
]);

test('login and logout are recorded in audit logs', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertDatabaseHas('audit_logs', [
        'user_id' => $user->id,
        'action' => 'login',
    ]);

    $this->actingAs($user)->post('/logout');

    $this->assertDatabaseHas('audit_logs', [
        'user_id' => $user->id,
        'action' => 'logout',
    ]);
});
