<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $admin = User::query()->firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@miranda-felina.test')],
            [
                'name' => env('ADMIN_NAME', 'Administrador'),
                'apellidos' => '',
                'password' => env('ADMIN_PASSWORD', 'password'),
                'email_verified_at' => now(),
            ],
        );

        $admin->assignRole(RoleName::SuperAdmin);

        $this->call(ColoniaSeeder::class);
        $this->call(GatoSeeder::class);
        $this->call(IncidenciaSeeder::class);
    }
}
