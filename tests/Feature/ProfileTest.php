<?php

use App\Models\EmployeeProfile;
use App\Models\StudentProfile;
use App\Models\User;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});

test('teacher can update contact information on profile', function () {
    $user = User::factory()->guru()->create();
    $profile = EmployeeProfile::factory()->create([
        'user_id' => $user->id,
        'no_hp' => '0811111111',
        'alamat' => 'Alamat Lama',
    ]);

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Nama Baru Guru',
            'email' => $user->email,
            'no_hp' => '0899999999',
            'alamat' => 'Alamat Baru Guru',
        ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/profile');

    $profile->refresh();
    expect($profile->nama_lengkap)->toBe('Nama Baru Guru');
    expect($profile->no_hp)->toBe('0899999999');
    expect($profile->alamat)->toBe('Alamat Baru Guru');

    $this->assertDatabaseHas('audit_logs', [
        'user_id' => $user->id,
        'action' => 'update_profile',
    ]);
});

test('profile card displays the updated display name for users with employee profile', function () {
    $user = User::factory()->guru()->create(['name' => 'Nama Awal']);
    EmployeeProfile::factory()->create([
        'user_id' => $user->id,
        'nama_lengkap' => 'Nama Resmi Lama',
    ]);

    $this->actingAs($user)
        ->patch('/profile', [
            'name' => 'Nama Baru',
            'email' => $user->email,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $response = $this->actingAs($user->fresh())->get('/profile');

    expect($response->getContent())->toMatch('/<h2[^>]*>\s*Nama Baru\s*<\/h2>/');
});

test('student can update phone and parents phone on profile', function () {
    $user = User::factory()->siswa()->create();
    $profile = StudentProfile::factory()->create([
        'user_id' => $user->id,
        'no_hp' => '0812345678',
        'no_hp_ortu' => '0819876543',
        'alamat' => 'Alamat Siswa',
    ]);

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Muhammad Rizky Pratama',
            'email' => $user->email,
            'no_hp' => '0877777777',
            'no_hp_ortu' => '0888888888',
            'alamat' => 'Jalan Baru Siswa',
        ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/profile');

    $profile->refresh();
    expect($profile->nama_lengkap)->toBe('Muhammad Rizky Pratama');
    expect($profile->no_hp)->toBe('0877777777');
    expect($profile->no_hp_ortu)->toBe('0888888888');
    expect($profile->alamat)->toBe('Jalan Baru Siswa');
});

test('employee profile name is updated without duplicating existing titles', function () {
    $user = User::factory()->guru()->create(['name' => 'Drs. H. Syamsuddin, M.Pd.']);
    $profile = EmployeeProfile::factory()->create([
        'user_id' => $user->id,
        'nama_lengkap' => 'Syamsuddin',
        'gelar_depan' => 'Drs. H.',
        'gelar_belakang' => 'M.Pd.',
    ]);

    $this->actingAs($user)
        ->patch('/profile', [
            'name' => 'Drs. H. Syamsuddin, M.Pd.',
            'email' => $user->email,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    expect($profile->refresh()->nama_lengkap)->toBe('Syamsuddin');
});

test('profile page displays logout menu and user settings for all roles', function (string $role) {
    $user = User::factory()->create(['role' => $role]);

    $response = $this->actingAs($user)->get('/profile');

    $response->assertOk();
    $response->assertSee('Keluar (Logout)');
    $response->assertDontSee('Keluar Akun (Logout)');
    $response->assertSee('Informasi Akun dan Kontak');
    $response->assertSee('Keamanan dan Kata Sandi');
})->with(['admin', 'kepala_madrasah', 'guru', 'tendik', 'siswa']);
