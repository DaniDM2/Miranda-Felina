<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use BezhanSalleh\FilamentShield\Facades\FilamentShield;
use Filament\Facades\Filament;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public const GUARD = 'web';

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Filament::setCurrentPanel(Filament::getPanel('admin'));

        foreach (RoleName::cases() as $roleName) {
            Role::query()->firstOrCreate([
                'name' => $roleName->value,
                'guard_name' => self::GUARD,
            ]);
        }

        $permissions = FilamentShield::getEntitiesPermissions() ?? [];

        foreach ($permissions as $permission) {
            Permission::query()->firstOrCreate([
                'name' => $permission,
                'guard_name' => self::GUARD,
            ]);
        }

        Role::findByName(RoleName::SuperAdmin->value, self::GUARD)
            ->syncPermissions($permissions);

        Role::findByName(RoleName::Gestora->value, self::GUARD)->syncPermissions([
            'ViewAny:Colonia',
            'View:Colonia',
            'Create:Colonia',
            'Update:Colonia',
            'Delete:Colonia',
            'DeleteAny:Colonia',
            'Restore:Colonia',
            'RestoreAny:Colonia',
            'ViewAny:Gato',
            'View:Gato',
            'Create:Gato',
            'Update:Gato',
            'Delete:Gato',
            'DeleteAny:Gato',
            'Restore:Gato',
            'RestoreAny:Gato',
            'ViewAny:Incidencia',
            'View:Incidencia',
            'Create:Incidencia',
            'Update:Incidencia',
            'Delete:Incidencia',
            'DeleteAny:Incidencia',
        ]);

        Role::findByName(RoleName::Alimentadora->value, self::GUARD)->syncPermissions([
            'ViewAny:Colonia',
            'View:Colonia',
            'ViewAny:Gato',
            'View:Gato',
            'Update:Gato',
            'ViewAny:Incidencia',
            'View:Incidencia',
            'Create:Incidencia',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
