<?php

use App\Models\User;

test('halaman beranda menampilkan tombol switch mode gelap dan skrip inisialisasi tema', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertSee('data-theme-toggle', false);
    $response->assertSee('role="switch"', false);
    $response->assertSee('theme-switch-sun', false);
    $response->assertSee('theme-switch-moon', false);
    $response->assertSee("localStorage.getItem('theme')", false);
});

test('halaman login menampilkan tombol switch mode gelap', function () {
    $response = $this->get(route('login'));

    $response->assertOk();
    $response->assertSee('data-theme-toggle', false);
    $response->assertSee('theme-switch', false);
});

test('halaman ppdb menampilkan tombol switch mode gelap', function () {
    $response = $this->get(route('ppdb.landing'));

    $response->assertOk();
    $response->assertSee('data-theme-toggle', false);
});

test('navbar aplikasi menampilkan tombol switch mode gelap untuk pengguna yang login', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertOk();
    $response->assertSee('data-theme-toggle', false);
    $response->assertSee('aria-label="Mode gelap"', false);
});
