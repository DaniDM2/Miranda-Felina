<?php

namespace Database\Seeders;

use App\Enums\TipoCaseta;
use App\Models\Colonia;
use App\Support\AporteCenso;
use Illuminate\Database\Seeder;
use RuntimeException;

class ColoniaSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->colonias() as $colonia) {
            $conFotos = $colonia['con_fotos'] ?? false;
            unset($colonia['con_fotos']);

            $existente = Colonia::query()->withTrashed()->where('codigo', $colonia['codigo'])->exists();

            if ($existente) {
                foreach (AporteCenso::CAMPOS as $campo) {
                    unset($colonia[$campo]);
                }
            }

            $record = Colonia::query()->withTrashed()->updateOrCreate(
                ['codigo' => $colonia['codigo']],
                $colonia,
            );

            if ($record->trashed()) {
                $record->restore();
            }

            if ($conFotos && ! $record->hasMedia(Colonia::FOTOS_COLLECTION)) {
                $this->attachPlaceholderFoto($record);
            }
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
                'con_fotos' => true,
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

    private function attachPlaceholderFoto(Colonia $colonia): void
    {
        if (! function_exists('imagecreatetruecolor')) {
            throw new RuntimeException('GD is required to seed colonia photos.');
        }

        $path = sys_get_temp_dir().'/'.$colonia->codigo.'.jpg';
        $image = imagecreatetruecolor(640, 480);
        $hash = crc32($colonia->codigo);
        $background = imagecolorallocate($image, ($hash >> 16) & 255, ($hash >> 8) & 255, $hash & 255);
        $textColor = imagecolorallocate($image, 255, 255, 255);

        imagefilledrectangle($image, 0, 0, 639, 479, $background);
        imagestring($image, 5, 24, 220, $colonia->codigo, $textColor);
        imagejpeg($image, $path, 80);
        imagedestroy($image);

        $colonia->addMedia($path)
            ->usingFileName($colonia->codigo.'.jpg')
            ->toMediaCollection(Colonia::FOTOS_COLLECTION);

        @unlink($path);
    }
}
