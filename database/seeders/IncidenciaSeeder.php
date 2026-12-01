<?php

namespace Database\Seeders;

use App\Enums\EstadoIncidencia;
use App\Enums\TipoIncidencia;
use App\Models\Colonia;
use App\Models\Incidencia;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class IncidenciaSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->where('email', env('ADMIN_EMAIL', 'admin@miranda-felina.test'))->first();

        if ($user === null) {
            return;
        }

        foreach ($this->incidencias() as $incidencia) {
            $colonia = Colonia::query()->withTrashed()->where('codigo', $incidencia['colonia_codigo'])->first();

            if ($colonia === null) {
                continue;
            }

            $conFotos = $incidencia['con_fotos'];
            unset($incidencia['colonia_codigo'], $incidencia['con_fotos']);

            $record = Incidencia::query()->updateOrCreate(
                [
                    'colonia_id' => $colonia->id,
                    'fecha' => $incidencia['fecha'],
                    'tipo' => $incidencia['tipo'],
                    'descripcion' => $incidencia['descripcion'],
                ],
                [
                    ...$incidencia,
                    'colonia_id' => $colonia->id,
                    'user_id' => $user->id,
                ],
            );

            if ($conFotos && ! $record->hasMedia(Incidencia::FOTOS_COLLECTION)) {
                $this->attachPlaceholderFoto($record, 'inc-'.$record->id);
            }
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function incidencias(): array
    {
        return [
            [
                'colonia_codigo' => 'COL-01',
                'fecha' => '2026-11-12',
                'tipo' => TipoIncidencia::Salud,
                'descripcion' => 'Gato con cojera en la pata trasera derecha. Se le perdió de vista al atardecer.',
                'estado' => EstadoIncidencia::EnCurso,
                'con_fotos' => true,
            ],
            [
                'colonia_codigo' => 'COL-01',
                'fecha' => '2026-11-20',
                'tipo' => TipoIncidencia::Alimentacion,
                'descripcion' => 'Falta pienso en el punto de la plaza. Reponer mañana.',
                'estado' => EstadoIncidencia::Abierta,
                'con_fotos' => false,
            ],
            [
                'colonia_codigo' => 'COL-02',
                'fecha' => '2026-10-05',
                'tipo' => TipoIncidencia::Vandalismo,
                'descripcion' => 'Caseta desplazada y comedero roto. Fotos del estado.',
                'estado' => EstadoIncidencia::Resuelta,
                'con_fotos' => true,
            ],
            [
                'colonia_codigo' => 'COL-03',
                'fecha' => '2026-11-28',
                'tipo' => TipoIncidencia::Conflicto,
                'descripcion' => 'Vecino se queja del olor junto al solar. Hablar con la gestora.',
                'estado' => EstadoIncidencia::Abierta,
                'con_fotos' => false,
            ],
        ];
    }

    private function attachPlaceholderFoto(Incidencia $incidencia, string $nombre): void
    {
        if (! function_exists('imagecreatetruecolor')) {
            throw new RuntimeException('GD is required to seed incidencia photos.');
        }

        $path = sys_get_temp_dir().'/'.$nombre.'.jpg';
        $image = imagecreatetruecolor(640, 480);
        $hash = crc32($nombre);
        $background = imagecolorallocate($image, ($hash >> 16) & 255, ($hash >> 8) & 255, $hash & 255);
        $textColor = imagecolorallocate($image, 255, 255, 255);

        imagefilledrectangle($image, 0, 0, 639, 479, $background);
        imagestring($image, 5, 24, 220, $nombre, $textColor);
        imagejpeg($image, $path, 80);
        imagedestroy($image);

        $incidencia->addMedia($path)
            ->usingFileName($nombre.'.jpg')
            ->toMediaCollection(Incidencia::FOTOS_COLLECTION);

        @unlink($path);
    }
}
