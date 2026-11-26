<?php

use App\Enums\RoleName;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Spatie\Permission\Models\Role;

it('creates the three business roles', function () {
    $this->seed(RoleSeeder::class);

    foreach (RoleName::cases() as $role) {
        $this->assertDatabaseHas('roles', [
            'name' => $role->value,
            'guard_name' => RoleSeeder::GUARD,
        ]);
    }

    $this->assertDatabaseMissing('roles', [
        'name' => 'panel_user',
    ]);
});

it('assigns super_admin to the seeded administrator', function () {
    $this->seed();

    $admin = User::query()
        ->where('email', 'admin@miranda-felina.test')
        ->first();

    expect($admin)->not->toBeNull()
        ->and($admin->hasRole(RoleName::SuperAdmin))->toBeTrue();
});

it('gives user and role permissions only to super_admin', function () {
    $this->seed(RoleSeeder::class);

    $admin = Role::findByName(RoleName::SuperAdmin->value, RoleSeeder::GUARD);
    $gestora = Role::findByName(RoleName::Gestora->value, RoleSeeder::GUARD);
    $alimentadora = Role::findByName(RoleName::Alimentadora->value, RoleSeeder::GUARD);

    expect($admin->hasPermissionTo('ViewAny:User'))->toBeTrue()
        ->and($admin->hasPermissionTo('ViewAny:Role'))->toBeTrue()
        ->and($gestora->permissions)->toBeEmpty()
        ->and($alimentadora->permissions)->toBeEmpty();
});

it('labels business roles for the panel', function () {
    expect(RoleName::SuperAdmin->label())->toBe('Admin')
        ->and(RoleName::Gestora->label())->toBe('Gestora')
        ->and(RoleName::Alimentadora->label())->toBe('Alimentadora')
        ->and(RoleName::labelFor('super_admin'))->toBe('Admin');
});

it('assigns roles from factory states', function () {
    expect(User::factory()->admin()->create()->hasRole(RoleName::SuperAdmin))->toBeTrue()
        ->and(User::factory()->gestora()->create()->hasRole(RoleName::Gestora))->toBeTrue()
        ->and(User::factory()->alimentadora()->create()->hasRole(RoleName::Alimentadora))->toBeTrue();
});
