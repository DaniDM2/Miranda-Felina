<?php

namespace Database\Seeders;

use App\Enums\TipoCaseta;
use App\Models\Colonia;
use Illuminate\Database\Seeder;

class ColoniaSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->colonias() as $colonia) {
            Colonia::query()->updateOrCreate(
                ['codigo' => $colonia['codigo']],
                $colonia,
            );
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function colonias(): array
    {
        return [
            [
                'nombre' => 'Centro',
                'codigo' => 'COL-01',
                'tiene_caseta' => true,
                'tipo_caseta' => TipoCaseta::Madera,
                'direccion' => 'Plaza de España, Miranda de Ebro',
                'latitud' => 42.6863,
                'longitud' => -2.9470,
                'machos_esterilizados' => 8,
                'machos_enteros' => 3,
                'hembras_esterilizadas' => 11,
                'hembras_enteras' => 2,
                'itinerantes' => 1,
                'sexo_desconocido' => 0,
                'cachorros' => 2,
                'caracteristicas' => 'Colonia urbana junto al casco histórico.',
            ],
            [
                'nombre' => 'Anduva',
                'codigo' => 'COL-02',
                'tiene_caseta' => true,
                'tipo_caseta' => TipoCaseta::Iglu,
                'direccion' => 'Polígono Industrial de Anduva, Miranda de Ebro',
                'latitud' => 42.6798,
                'longitud' => -2.9515,
                'machos_esterilizados' => 5,
                'machos_enteros' => 4,
                'hembras_esterilizadas' => 6,
                'hembras_enteras' => 3,
                'itinerantes' => 2,
                'sexo_desconocido' => 1,
                'cachorros' => 0,
                'caracteristicas' => 'Entorno industrial; acceso por la ronda.',
            ],
            [
                'nombre' => 'Bayas',
                'codigo' => 'COL-03',
                'tiene_caseta' => false,
                'tipo_caseta' => null,
                'direccion' => 'Barrio de Bayas, Miranda de Ebro',
                'latitud' => 42.6935,
                'longitud' => -2.9320,
                'machos_esterilizados' => 3,
                'machos_enteros' => 2,
                'hembras_esterilizadas' => 4,
                'hembras_enteras' => 1,
                'itinerantes' => 0,
                'sexo_desconocido' => 0,
                'cachorros' => 1,
                'caracteristicas' => null,
            ],
        ];
    }
}
