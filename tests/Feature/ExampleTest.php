<?php

it('shows the public landing page on root', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Beranda');
});

it('returns a successful response for login page', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});
