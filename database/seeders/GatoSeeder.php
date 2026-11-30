<?php

namespace Database\Seeders;

use App\Enums\Sexo;
use App\Models\Colonia;
use App\Models\Gato;
use Illuminate\Database\Seeder;
use RuntimeException;

class GatoSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->gatos() as $gato) {
            $colonia = Colonia::query()->where('codigo', $gato['colonia_codigo'])->first();

            if ($colonia === null) {
                continue;
            }

            $conFoto = $gato['con_foto'];
            unset($gato['colonia_codigo'], $gato['con_foto']);

            $record = Gato::query()->updateOrCreate(
                ['codigo' => $gato['codigo']],
                [
                    ...$gato,
                    'colonia_id' => $colonia->id,
                ],
            );

            if ($conFoto && ! $record->hasMedia(Gato::FOTO_COLLECTION)) {
                $this->attachPlaceholderFoto($record);
            }
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function gatos(): array
    {
        return [
            [
                'colonia_codigo' => 'COL-01',
                'codigo' => 'GAT-01',
                'sexo' => Sexo::Macho,
                'esterilizado' => true,
                'itinerante' => false,
                'cachorro' => false,
                'observaciones' => 'Oreja izquierda cortada. Muy sociable en la plaza.',
                'con_foto' => true,
            ],
            [
                'colonia_codigo' => 'COL-01',
                'codigo' => 'GAT-02',
                'sexo' => Sexo::Hembra,
                'esterilizado' => true,
                'itinerante' => false,
                'cachorro' => false,
                'observaciones' => 'Tricolor, suele estar junto a la caseta.',
                'con_foto' => true,
            ],
            [
                'colonia_codigo' => 'COL-01',
                'codigo' => 'GAT-03',
                'sexo' => Sexo::Macho,
                'esterilizado' => false,
                'itinerante' => true,
                'cachorro' => false,
                'observaciones' => 'Aparece de forma irregular; no siempre está en la colonia.',
                'con_foto' => false,
            ],
            [
                'colonia_codigo' => 'COL-01',
                'codigo' => 'GAT-04',
                'sexo' => Sexo::Desconocido,
                'esterilizado' => false,
                'itinerante' => false,
                'cachorro' => true,
                'observaciones' => 'Cachorro gris; pendiente de captura.',
                'con_foto' => false,
            ],
            [
                'colonia_codigo' => 'COL-02',
                'codigo' => 'GAT-05',
                'sexo' => Sexo::Hembra,
                'esterilizado' => false,
                'itinerante' => false,
                'cachorro' => false,
                'observaciones' => 'Hembra entera del polígono; programar esterilización.',
                'con_foto' => true,
            ],
            [
                'colonia_codigo' => 'COL-02',
                'codigo' => 'GAT-06',
                'sexo' => Sexo::Macho,
                'esterilizado' => true,
                'itinerante' => false,
                'cachorro' => false,
                'observaciones' => null,
                'con_foto' => false,
            ],
            [
                'colonia_codigo' => 'COL-02',
                'codigo' => 'GAT-07',
                'sexo' => Sexo::Hembra,
                'esterilizado' => true,
                'itinerante' => false,
                'cachorro' => false,
                'observaciones' => 'Cicatriz en el lomo. Come de la caseta iglú.',
                'con_foto' => false,
            ],
            [
                'colonia_codigo' => 'COL-03',
                'codigo' => 'GAT-08',
                'sexo' => Sexo::Macho,
                'esterilizado' => false,
                'itinerante' => false,
                'cachorro' => false,
                'observaciones' => 'Macho entero de Bayas; desconfiado.',
                'con_foto' => true,
            ],
            [
                'colonia_codigo' => 'COL-03',
                'codigo' => 'GAT-09',
                'sexo' => Sexo::Hembra,
                'esterilizado' => true,
                'itinerante' => false,
                'cachorro' => false,
                'observaciones' => null,
                'con_foto' => false,
            ],
            [
                'colonia_codigo' => 'COL-03',
                'codigo' => 'GAT-10',
                'sexo' => Sexo::Desconocido,
                'esterilizado' => false,
                'itinerante' => true,
                'cachorro' => false,
                'observaciones' => 'Visto de paso junto al barrio; no se acerca.',
                'con_foto' => false,
            ],
        ];
    }

    private function attachPlaceholderFoto(Gato $gato): void
    {
        if (! function_exists('imagecreatetruecolor')) {
            throw new RuntimeException('GD is required to seed gato photos.');
        }

        $path = sys_get_temp_dir().'/'.$gato->codigo.'.jpg';
        $image = imagecreatetruecolor(640, 480);
        $hash = crc32($gato->codigo);
        $background = imagecolorallocate($image, ($hash >> 16) & 255, ($hash >> 8) & 255, $hash & 255);
        $textColor = imagecolorallocate($image, 255, 255, 255);

        imagefilledrectangle($image, 0, 0, 639, 479, $background);
        imagestring($image, 5, 24, 220, $gato->codigo, $textColor);
        imagejpeg($image, $path, 80);
        imagedestroy($image);

        $gato->addMedia($path)
            ->usingFileName($gato->codigo.'.jpg')
            ->toMediaCollection(Gato::FOTO_COLLECTION);

        @unlink($path);
    }
}
