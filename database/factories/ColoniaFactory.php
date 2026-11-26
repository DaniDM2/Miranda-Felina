<?php

namespace Database\Factories;

use App\Enums\TipoCaseta;
use App\Models\Colonia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Colonia>
 */
class ColoniaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tieneCaseta = fake()->boolean(40);

        return [
            'nombre' => fake()->unique()->streetName(),
            'codigo' => fake()->unique()->bothify('COL-##??'),
            'tiene_caseta' => $tieneCaseta,
            'tipo_caseta' => $tieneCaseta ? fake()->randomElement(TipoCaseta::cases()) : null,
            'direccion' => fake()->address(),
            'latitud' => fake()->latitude(Colonia::BOUNDS_SOUTH, Colonia::BOUNDS_NORTH),
            'longitud' => fake()->longitude(Colonia::BOUNDS_WEST, Colonia::BOUNDS_EAST),
            'machos_esterilizados' => fake()->numberBetween(0, 20),
            'machos_enteros' => fake()->numberBetween(0, 15),
            'hembras_esterilizadas' => fake()->numberBetween(0, 20),
            'hembras_enteras' => fake()->numberBetween(0, 15),
            'itinerantes' => fake()->numberBetween(0, 8),
            'sexo_desconocido' => fake()->numberBetween(0, 5),
            'cachorros' => fake()->numberBetween(0, 10),
            'caracteristicas' => fake()->optional()->sentence(),
        ];
    }
}
