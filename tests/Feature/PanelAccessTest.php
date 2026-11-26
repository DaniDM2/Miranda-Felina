<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

it('allows a user with a business role to access the panel', function () {
    actingAsAdmin();

    $this->get('/admin')->assertOk();
});

it('allows gestora and alimentadora to access the panel', function () {
    actingAsGestora();
    $this->get('/admin')->assertOk();

    actingAsAlimentadora();
    $this->get('/admin')->assertOk();
});

it('forbids a user without a business role from the panel', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/admin')
        ->assertForbidden();
});

it('does not grant panel access with only the panel_user role', function () {
    $user = User::factory()->create();
    $user->assignRole(Role::findOrCreate('panel_user', 'web'));

    $this->actingAs($user)
        ->get('/admin')
        ->assertForbidden();
});

it('disables the shield panel_user role', function () {
    expect(config('filament-shield.panel_user.enabled'))->toBeFalse();
});
