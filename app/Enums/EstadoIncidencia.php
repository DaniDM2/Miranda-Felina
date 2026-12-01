<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum EstadoIncidencia: string implements HasLabel
{
    case Abierta = 'abierta';
    case EnCurso = 'en_curso';
    case Resuelta = 'resuelta';

    public function getLabel(): string
    {
        return match ($this) {
            self::Abierta => 'Abierta',
            self::EnCurso => 'En curso',
            self::Resuelta => 'Resuelta',
        };
    }
}
