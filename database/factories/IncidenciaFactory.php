<?php

namespace Database\Factories;

use App\Enums\EstadoIncidencia;
use App\Enums\TipoIncidencia;
use App\Models\Colonia;
use App\Models\Incidencia;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Incidencia>
 */
class IncidenciaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'colonia_id' => Colonia::factory(),
            'user_id' => User::factory(),
            'fecha' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'tipo' => fake()->randomElement(TipoIncidencia::cases()),
            'descripcion' => fake()->optional()->sentence(),
            'estado' => fake()->randomElement(EstadoIncidencia::cases()),
        ];
    }
}
