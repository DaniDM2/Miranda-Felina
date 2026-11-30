<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum Sexo: string implements HasLabel
{
    case Macho = 'macho';
    case Hembra = 'hembra';
    case Desconocido = 'desconocido';

    public function getLabel(): string
    {
        return match ($this) {
            self::Macho => 'Macho',
            self::Hembra => 'Hembra',
            self::Desconocido => 'Desconocido',
        };
    }
}
