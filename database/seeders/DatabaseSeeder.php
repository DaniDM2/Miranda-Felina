<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@miranda-felina.test')],
            [
                'name' => env('ADMIN_NAME', 'Administrador'),
                'apellidos' => '',
                'password' => env('ADMIN_PASSWORD', 'password'),
                'email_verified_at' => now(),
            ],
        );

        $superAdmin = Role::query()->where('name', 'super_admin')->first();

        if ($superAdmin !== null) {
            $admin->assignRole($superAdmin);
        }
    }
}
