<?php

use App\Enums\RoleName;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

function actingAsAdmin(): User
{
    return actingAsRole(RoleName::SuperAdmin);
}

function actingAsGestora(): User
{
    return actingAsRole(RoleName::Gestora);
}

function actingAsAlimentadora(): User
{
    return actingAsRole(RoleName::Alimentadora);
}

function actingAsRole(RoleName $role): User
{
    test()->seed(RoleSeeder::class);

    $user = match ($role) {
        RoleName::SuperAdmin => User::factory()->admin()->create(),
        RoleName::Gestora => User::factory()->gestora()->create(),
        RoleName::Alimentadora => User::factory()->alimentadora()->create(),
    };

    test()->actingAs($user);

    return $user;
}
