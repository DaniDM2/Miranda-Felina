<?php

namespace App\Support;

use App\Enums\Sexo;

final class AporteCenso
{
    /**
     * @var list<string>
     */
    public const CAMPOS = [
        'machos_esterilizados',
        'machos_enteros',
        'hembras_esterilizadas',
        'hembras_enteras',
        'itinerantes',
        'sexo_desconocido',
        'cachorros',
    ];

    /**
     * @return array<string, int>
     */
    public static function desde(Sexo $sexo, bool $esterilizado, bool $itinerante, bool $cachorro): array
    {
        $aporte = self::ceros();

        $aporte[match ($sexo) {
            Sexo::Macho => $esterilizado ? 'machos_esterilizados' : 'machos_enteros',
            Sexo::Hembra => $esterilizado ? 'hembras_esterilizadas' : 'hembras_enteras',
            Sexo::Desconocido => 'sexo_desconocido',
        }] = 1;

        if ($itinerante) {
            $aporte['itinerantes'] = 1;
        }

        if ($cachorro) {
            $aporte['cachorros'] = 1;
        }

        return $aporte;
    }

    /**
     * @return array<string, int>
     */
    public static function ceros(): array
    {
        return array_fill_keys(self::CAMPOS, 0);
    }

    /**
     * @param  array<string, int>  $antes
     * @param  array<string, int>  $despues
     * @return array<string, int>
     */
    public static function diferencia(array $antes, array $despues): array
    {
        $delta = [];

        foreach (self::CAMPOS as $campo) {
            $delta[$campo] = ($despues[$campo] ?? 0) - ($antes[$campo] ?? 0);
        }

        return $delta;
    }
}
