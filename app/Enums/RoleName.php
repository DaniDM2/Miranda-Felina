<?php

namespace App\Enums;

enum RoleName: string
{
    case SuperAdmin = 'super_admin';
    case Gestora = 'gestora';
    case Alimentadora = 'alimentadora';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Admin',
            self::Gestora => 'Gestora',
            self::Alimentadora => 'Alimentadora',
        };
    }

    public static function labelFor(string $name): string
    {
        return self::tryFrom($name)?->label() ?? $name;
    }
}
