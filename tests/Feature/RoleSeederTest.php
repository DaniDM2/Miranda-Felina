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
        ->and($gestora->hasPermissionTo('ViewAny:User'))->toBeFalse()
        ->and($alimentadora->hasPermissionTo('ViewAny:User'))->toBeFalse()
        ->and($gestora->hasPermissionTo('ViewAny:Role'))->toBeFalse()
        ->and($alimentadora->hasPermissionTo('ViewAny:Role'))->toBeFalse();
});

it('assigns colonia permissions according to the role matrix', function () {
    $this->seed(RoleSeeder::class);

    $admin = Role::findByName(RoleName::SuperAdmin->value, RoleSeeder::GUARD);
    $gestora = Role::findByName(RoleName::Gestora->value, RoleSeeder::GUARD);
    $alimentadora = Role::findByName(RoleName::Alimentadora->value, RoleSeeder::GUARD);

    expect($admin->hasPermissionTo('ViewAny:Colonia'))->toBeTrue()
        ->and($admin->hasPermissionTo('ForceDelete:Colonia'))->toBeTrue()
        ->and($gestora->hasPermissionTo('ViewAny:Colonia'))->toBeTrue()
        ->and($gestora->hasPermissionTo('Create:Colonia'))->toBeTrue()
        ->and($gestora->hasPermissionTo('Update:Colonia'))->toBeTrue()
        ->and($gestora->hasPermissionTo('Delete:Colonia'))->toBeTrue()
        ->and($gestora->hasPermissionTo('Restore:Colonia'))->toBeTrue()
        ->and($gestora->hasPermissionTo('ForceDelete:Colonia'))->toBeFalse()
        ->and($alimentadora->hasPermissionTo('ViewAny:Colonia'))->toBeTrue()
        ->and($alimentadora->hasPermissionTo('View:Colonia'))->toBeTrue()
        ->and($alimentadora->hasPermissionTo('Create:Colonia'))->toBeFalse()
        ->and($alimentadora->hasPermissionTo('Update:Colonia'))->toBeFalse()
        ->and($alimentadora->hasPermissionTo('Delete:Colonia'))->toBeFalse();
});

it('assigns gato permissions according to the role matrix', function () {
    $this->seed(RoleSeeder::class);

    $admin = Role::findByName(RoleName::SuperAdmin->value, RoleSeeder::GUARD);
    $gestora = Role::findByName(RoleName::Gestora->value, RoleSeeder::GUARD);
    $alimentadora = Role::findByName(RoleName::Alimentadora->value, RoleSeeder::GUARD);

    expect($admin->hasPermissionTo('ViewAny:Gato'))->toBeTrue()
        ->and($admin->hasPermissionTo('ForceDelete:Gato'))->toBeTrue()
        ->and($gestora->hasPermissionTo('ViewAny:Gato'))->toBeTrue()
        ->and($gestora->hasPermissionTo('Create:Gato'))->toBeTrue()
        ->and($gestora->hasPermissionTo('Update:Gato'))->toBeTrue()
        ->and($gestora->hasPermissionTo('Delete:Gato'))->toBeTrue()
        ->and($gestora->hasPermissionTo('Restore:Gato'))->toBeTrue()
        ->and($gestora->hasPermissionTo('ForceDelete:Gato'))->toBeFalse()
        ->and($alimentadora->hasPermissionTo('ViewAny:Gato'))->toBeTrue()
        ->and($alimentadora->hasPermissionTo('View:Gato'))->toBeTrue()
        ->and($alimentadora->hasPermissionTo('Update:Gato'))->toBeTrue()
        ->and($alimentadora->hasPermissionTo('Create:Gato'))->toBeFalse()
        ->and($alimentadora->hasPermissionTo('Delete:Gato'))->toBeFalse();
});

it('assigns incidencia permissions according to the role matrix', function () {
    $this->seed(RoleSeeder::class);

    $admin = Role::findByName(RoleName::SuperAdmin->value, RoleSeeder::GUARD);
    $gestora = Role::findByName(RoleName::Gestora->value, RoleSeeder::GUARD);
    $alimentadora = Role::findByName(RoleName::Alimentadora->value, RoleSeeder::GUARD);

    expect($admin->hasPermissionTo('ViewAny:Incidencia'))->toBeTrue()
        ->and($admin->hasPermissionTo('ForceDelete:Incidencia'))->toBeTrue()
        ->and($gestora->hasPermissionTo('ViewAny:Incidencia'))->toBeTrue()
        ->and($gestora->hasPermissionTo('Create:Incidencia'))->toBeTrue()
        ->and($gestora->hasPermissionTo('Update:Incidencia'))->toBeTrue()
        ->and($gestora->hasPermissionTo('Delete:Incidencia'))->toBeTrue()
        ->and($gestora->hasPermissionTo('ForceDelete:Incidencia'))->toBeFalse()
        ->and($alimentadora->hasPermissionTo('ViewAny:Incidencia'))->toBeTrue()
        ->and($alimentadora->hasPermissionTo('View:Incidencia'))->toBeTrue()
        ->and($alimentadora->hasPermissionTo('Create:Incidencia'))->toBeTrue()
        ->and($alimentadora->hasPermissionTo('Update:Incidencia'))->toBeFalse()
        ->and($alimentadora->hasPermissionTo('Delete:Incidencia'))->toBeFalse();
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
