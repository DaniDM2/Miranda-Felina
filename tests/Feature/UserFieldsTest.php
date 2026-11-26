<?php

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
    Gate::before(fn (): bool => true);

    $this->actingAs(User::factory()->create());

    Livewire::test(CreateUser::class)
        ->assertSuccessful()
        ->assertFormFieldExists('apellidos')
        ->assertFormFieldExists('telefono');
});
