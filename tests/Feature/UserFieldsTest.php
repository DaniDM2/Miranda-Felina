<?php

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Models\User;
use Livewire\Livewire;

it('persists apellidos and telefono when seeding the administrator', function () {
    $this->seed();

    $this->assertDatabaseHas('users', [
        'email' => 'admin@miranda-felina.test',
        'apellidos' => '',
        'telefono' => null,
    ]);
});

it('fills apellidos and telefono from the factory', function () {
    $generated = User::factory()->create();

    expect($generated->apellidos)->not->toBeEmpty()
        ->and(array_key_exists('telefono', $generated->getAttributes()))->toBeTrue();

    $user = User::factory()->create([
        'apellidos' => 'López',
        'telefono' => '612345678',
    ]);

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'apellidos' => 'López',
        'telefono' => '612345678',
    ]);
});

it('builds the full name for the filament panel', function () {
    $user = User::factory()->make([
        'name' => 'Ana',
        'apellidos' => 'García Pérez',
    ]);

    expect($user->nombreCompleto)->toBe('Ana García Pérez')
        ->and($user->getFilamentName())->toBe('Ana García Pérez');
});

it('includes apellidos and telefono on the create user page', function () {
    actingAsAdmin();

    Livewire::test(CreateUser::class)
        ->assertSuccessful()
        ->assertFormFieldExists('apellidos')
        ->assertFormFieldExists('telefono');
});

it('shows a readable unique email validation message', function () {
    User::factory()->create(['email' => 'duplicado@miranda-felina.test']);
    actingAsAdmin();

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'Ana',
            'apellidos' => 'García',
            'email' => 'duplicado@miranda-felina.test',
            'password' => 'password',
        ])
        ->call('create')
        ->assertHasFormErrors(['email' => 'Ya existe un usuario con este correo electrónico.']);
});
