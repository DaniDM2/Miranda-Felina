<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum TipoCaseta: string implements HasLabel
{
    case Iglu = 'iglu';
    case Madera = 'madera';
    case Plastico = 'plastico';
    case Obra = 'obra';
    case Otra = 'otra';

    public function getLabel(): string
    {
        return match ($this) {
            self::Iglu => 'Iglú',
            self::Madera => 'Madera',
            self::Plastico => 'Plástico',
            self::Obra => 'Obra',
            self::Otra => 'Otra',
        };
    }
}
