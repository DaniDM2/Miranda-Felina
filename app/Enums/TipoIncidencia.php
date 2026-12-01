<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum TipoIncidencia: string implements HasLabel
{
    case Salud = 'salud';
    case Conflicto = 'conflicto';
    case Alimentacion = 'alimentacion';
    case Vandalismo = 'vandalismo';
    case Otro = 'otro';

    public function getLabel(): string
    {
        return match ($this) {
            self::Salud => 'Salud',
            self::Conflicto => 'Conflicto',
            self::Alimentacion => 'Alimentación',
            self::Vandalismo => 'Vandalismo',
            self::Otro => 'Otro',
        };
    }
}
