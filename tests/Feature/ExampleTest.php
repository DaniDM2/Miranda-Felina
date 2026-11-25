<?php

it('redirects the home page to the admin panel', function () {
    $this->get('/')->assertRedirect('/admin');
});

it('redirects guests from the admin panel to login', function () {
    $this->get('/admin')->assertRedirect();
});

it('shows the admin login page', function () {
    $this->get('/admin/login')->assertOk();
});

it('seeds the administrator account', function () {
    $this->seed();

    $this->assertDatabaseHas('users', [
        'email' => 'admin@miranda-felina.test',
    ]);
});
