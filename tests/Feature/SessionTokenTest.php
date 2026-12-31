<?php

use App\Models\PpdbCommittee;
use App\Models\PpdbExam;
use App\Models\PpdbExamAssignment;
use App\Models\PpdbRegistration;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Bangun URL absolut agar tidak terpengaruh token request sebelumnya di proses test.
 */
function tokenUrl(?string $token, string $path = '/'): string
{
    $base = rtrim((string) config('app.url'), '/');
    $prefix = $token ? '/'.$token : '';

    return $base.$prefix.'/'.ltrim($path, '/');
}

/**
 * Kembalikan konfigurasi generator URL ke kondisi request tanpa token.
 */
function resetTokenUrlState(): void
{
    config([
        'session-token.current' => null,
        'session.cookie' => config('session-token.base_cookie'),
    ]);
}

test('sesi baru menghasilkan URL login dengan token UUID', function () {
    $response = $this->get(tokenUrl(null, 'sesi-baru'));

    $response->assertRedirect();

    $location = $response->headers->get('Location');
    $base = rtrim((string) config('app.url'), '/');

    expect($location)->toStartWith($base.'/')
        ->and($location)->toEndWith('/login');

    $token = Str::between($location, $base.'/', '/login');

    expect(Str::isUuid($token))->toBeTrue();
});

test('halaman login sesi bertoken memakai cookie sesi khusus token', function () {
    $token = Str::uuid()->toString();

    $response = $this->get(tokenUrl($token, 'login'));

    $response->assertOk()
        ->assertSee('action="'.tokenUrl($token, 'login').'"', false);

    $cookieNames = collect($response->headers->getCookies())->map->getName();
    $baseCookie = config('session-token.base_cookie');

    expect($cookieNames)->toContain($baseCookie.'-'.$token)
        ->and($cookieNames)->not->toContain($baseCookie);

    resetTokenUrlState();
});

test('halaman login default tetap memakai cookie sesi utama', function () {
    $response = $this->get(tokenUrl(null, 'login'));

    $response->assertOk()
        ->assertDontSee('Sesi aktif:');

    $cookieNames = collect($response->headers->getCookies())->map->getName();
    $baseCookie = config('session-token.base_cookie');

    expect($cookieNames)->toContain($baseCookie)
        ->and($cookieNames->filter(fn (string $name) => str_starts_with($name, $baseCookie.'-'))->isEmpty())->toBeTrue();
});

test('login pada sesi bertoken tetap berada di URL bertoken', function () {
    $admin = User::factory()->admin()->create();
    $token = Str::uuid()->toString();

    $this->post(tokenUrl($token, 'login'), [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertRedirectContains("/{$token}/admin/dashboard");

    resetTokenUrlState();

    $this->get(tokenUrl($token, 'admin/dashboard'))->assertOk();
});

test('generator URL menyisipkan token ke halaman tetapi tidak ke aset', function () {
    $token = Str::uuid()->toString();

    config(['session-token.current' => $token]);

    expect(route('login'))->toContain("/{$token}/login")
        ->and(route('login', absolute: false))->toBe("/{$token}/login")
        ->and(url('/dashboard'))->toContain("/{$token}/dashboard")
        ->and(asset('favicon.png'))->not->toContain($token)
        ->and(url('https://example.com/halaman'))->toBe('https://example.com/halaman');

    resetTokenUrlState();
});

test('tautan pagination tetap membawa token sesi', function () {
    $admin = User::factory()->admin()->create();
    StudentProfile::factory()->count(16)->create();

    $token = Str::uuid()->toString();

    $this->post(tokenUrl($token, 'login'), [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertRedirectContains("/{$token}/admin/dashboard");

    $this->get(tokenUrl($token, 'admin/students'))
        ->assertOk()
        ->assertSee("/{$token}/admin/students?page=2", false);

    resetTokenUrlState();
});

test('redirect kembali setelah validasi gagal tetap pada sesi bertoken', function () {
    $admin = User::factory()->admin()->create();
    $token = Str::uuid()->toString();

    $this->post(tokenUrl($token, 'login'), [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertRedirectContains("/{$token}/admin/dashboard");

    $this->get(tokenUrl($token, 'profile'))->assertOk();

    $this->patch(tokenUrl($token, 'profile'), [
        'name' => '',
        'email' => '',
    ])->assertRedirect(tokenUrl($token, 'profile'));

    resetTokenUrlState();
});

test('nama route di sesi bertoken tetap dikenali oleh routeIs', function () {
    $admin = User::factory()->admin()->create();
    $token = Str::uuid()->toString();

    $this->post(tokenUrl($token, 'login'), [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertRedirectContains("/{$token}/admin/dashboard");

    $this->get(tokenUrl($token, 'admin/users'))
        ->assertOk()
        ->assertSee('<a href="'.tokenUrl($token, 'admin/users').'" class="sidebar-nav-link active"', false);

    resetTokenUrlState();
});

test('detail PPDB dengan route model binding dapat dibuka panitia pada sesi bertoken', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    $registration = PpdbRegistration::factory()->terverifikasi()->create();
    $exam = PpdbExam::factory()->terbit()->create();
    $assignment = PpdbExamAssignment::factory()->selesai()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
    ]);

    $token = Str::uuid()->toString();

    $this->post(tokenUrl($token, 'login'), [
        'email' => $panitia->email,
        'password' => 'password',
    ])->assertRedirectContains("/{$token}/guru/dashboard");

    // Tanpa pembersihan parameter "sessionToken", UUID pada URL dikirim sebagai
    // argumen pertama dan route model binding gagal (TypeError 500).
    $this->get(tokenUrl($token, 'ppdb-panitia/pendaftar/'.$registration->id))
        ->assertOk()
        ->assertSee($registration->nomor_pendaftaran);

    $this->get(tokenUrl($token, 'ppdb-panitia/hasil/'.$assignment->id))
        ->assertOk();

    resetTokenUrlState();
});

test('dua token sesi memakai cookie yang terpisah', function () {
    $tokenA = Str::uuid()->toString();
    $tokenB = Str::uuid()->toString();

    $responseA = $this->get(tokenUrl($tokenA, 'login'));
    $cookiesA = collect($responseA->headers->getCookies())->map->getName();

    // Driver sesi di-cache per aplikasi pada proses test; lepas agar request
    // berikutnya memakai nama cookie sesuai token di URL.
    $this->app['session']->forgetDrivers();

    $responseB = $this->get(tokenUrl($tokenB, 'login'));
    $cookiesB = collect($responseB->headers->getCookies())->map->getName();

    $baseCookie = config('session-token.base_cookie');

    expect($cookiesA)
        ->toContain($baseCookie.'-'.$tokenA)
        ->not->toContain($baseCookie.'-'.$tokenB)
        ->and($cookiesB)
        ->toContain($baseCookie.'-'.$tokenB)
        ->not->toContain($baseCookie.'-'.$tokenA);

    resetTokenUrlState();
});

test('fitur sesi bertoken dapat dinonaktifkan', function () {
    config(['session-token.enabled' => false]);

    $token = Str::uuid()->toString();

    $this->get(tokenUrl($token, 'login'))->assertNotFound();
});
