<?php

use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use BezhanSalleh\FilamentShield\Resources\Roles\Pages\ListRoles;
use BezhanSalleh\FilamentShield\Resources\Roles\RoleResource;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

it('allows the admin to view users and roles', function () {
    $admin = actingAsAdmin();

    expect($admin->can('viewAny', User::class))->toBeTrue()
        ->and($admin->can('viewAny', Role::class))->toBeTrue();

    $this->get(UserResource::getUrl('index'))->assertOk();
    $this->get(RoleResource::getUrl('index'))->assertOk();

    Livewire::test(ListUsers::class)->assertSuccessful();
    Livewire::test(ListRoles::class)->assertSuccessful();
});

it('denies gestora from users and roles', function () {
    $gestora = actingAsGestora();

    expect($gestora->can('viewAny', User::class))->toBeFalse()
        ->and($gestora->can('viewAny', Role::class))->toBeFalse();

    $this->get(UserResource::getUrl('index'))->assertForbidden();
    $this->get(RoleResource::getUrl('index'))->assertForbidden();

    Livewire::test(ListUsers::class)->assertForbidden();
    Livewire::test(ListRoles::class)->assertForbidden();
});

it('denies alimentadora from users and roles', function () {
    $alimentadora = actingAsAlimentadora();

    expect($alimentadora->can('viewAny', User::class))->toBeFalse()
        ->and($alimentadora->can('viewAny', Role::class))->toBeFalse();

    $this->get(UserResource::getUrl('index'))->assertForbidden();
    $this->get(RoleResource::getUrl('index'))->assertForbidden();

    Livewire::test(ListUsers::class)->assertForbidden();
    Livewire::test(ListRoles::class)->assertForbidden();
});
