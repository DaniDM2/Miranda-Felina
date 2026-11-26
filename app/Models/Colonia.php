<?php

namespace App\Models;

use App\Enums\TipoCaseta;
use Database\Factories\ColoniaFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property array{lat: float, lng: float} $ubicacion
 */
class Colonia extends Model
{
    /** @use HasFactory<ColoniaFactory> */
    use HasFactory, SoftDeletes;

    public const DEFAULT_LATITUD = 42.686;

    public const DEFAULT_LONGITUD = -2.947;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nombre',
        'codigo',
        'tiene_caseta',
        'tipo_caseta',
        'direccion',
        'latitud',
        'longitud',
        'ubicacion',
        'machos_esterilizados',
        'machos_enteros',
        'hembras_esterilizadas',
        'hembras_enteras',
        'itinerantes',
        'sexo_desconocido',
        'cachorros',
        'caracteristicas',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            'tiene_caseta' => 'boolean',
            'tipo_caseta' => TipoCaseta::class,
            'latitud' => 'decimal:7',
            'longitud' => 'decimal:7',
            'machos_esterilizados' => 'integer',
            'machos_enteros' => 'integer',
            'hembras_esterilizadas' => 'integer',
            'hembras_enteras' => 'integer',
            'itinerantes' => 'integer',
            'sexo_desconocido' => 'integer',
            'cachorros' => 'integer',
        ];
    }

    /**
     * @return Attribute<array{lat: float, lng: float}, array{lat?: mixed, lng?: mixed}|null>
     */
    protected function ubicacion(): Attribute
    {
        return Attribute::make(
            get: fn (): array => [
                'lat' => (float) $this->latitud,
                'lng' => (float) $this->longitud,
            ],
            set: function (mixed $value): array {
                if (! is_array($value)) {
                    return [
                        'latitud' => null,
                        'longitud' => null,
                    ];
                }

                return [
                    'latitud' => $value['lat'] ?? null,
                    'longitud' => $value['lng'] ?? null,
                ];
            },
        );
    }
}
