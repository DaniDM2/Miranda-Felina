<?php

namespace Database\Factories;

use App\Enums\Sexo;
use App\Models\Colonia;
use App\Models\Gato;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Gato>
 */
class GatoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'colonia_id' => Colonia::factory(),
            'codigo' => fake()->unique()->bothify('GAT-##??'),
            'sexo' => fake()->randomElement(Sexo::cases()),
            'esterilizado' => function (array $attributes): bool {
                $sexo = $attributes['sexo'] ?? null;

                if ($sexo === Sexo::Desconocido || $sexo === Sexo::Desconocido->value) {
                    return false;
                }

                return fake()->boolean(60);
            },
            'itinerante' => fake()->boolean(15),
            'cachorro' => fake()->boolean(20),
            'observaciones' => fake()->optional()->sentence(),
        ];
    }
}
