<?php

namespace App\Models;

use App\Enums\TipoCaseta;
use App\Support\AporteCenso;
use Database\Factories\ColoniaFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property array{lat: float, lng: float} $ubicacion
 */
class Colonia extends Model implements HasMedia
{
    /** @use HasFactory<ColoniaFactory> */
    use HasFactory, InteractsWithMedia, SoftDeletes;

    public const FOTOS_COLLECTION = 'fotos';

    public const DEFAULT_LATITUD = 42.686;

    public const DEFAULT_LONGITUD = -2.947;

    /** OSM relation 344449 (municipio de Miranda de Ebro). */
    public const BOUNDS_SOUTH = 42.5941012;

    public const BOUNDS_NORTH = 42.7411078;

    public const BOUNDS_WEST = -3.0557684;

    public const BOUNDS_EAST = -2.8579918;

    public const MIN_ZOOM = 12;

    public const MAX_ZOOM = 18;

    /**
     * @return array{south: float, north: float, west: float, east: float, minZoom: int, maxZoom: int}
     */
    public static function mapConstraint(): array
    {
        return [
            'south' => self::BOUNDS_SOUTH,
            'north' => self::BOUNDS_NORTH,
            'west' => self::BOUNDS_WEST,
            'east' => self::BOUNDS_EAST,
            'minZoom' => self::MIN_ZOOM,
            'maxZoom' => self::MAX_ZOOM,
        ];
    }

    public static function containsCoordinates(float $latitud, float $longitud): bool
    {
        return $latitud >= self::BOUNDS_SOUTH
            && $latitud <= self::BOUNDS_NORTH
            && $longitud >= self::BOUNDS_WEST
            && $longitud <= self::BOUNDS_EAST;
    }

    public static function nominatimEndpoint(): string
    {
        $viewbox = implode(',', [
            (string) self::BOUNDS_WEST,
            (string) self::BOUNDS_NORTH,
            (string) self::BOUNDS_EAST,
            (string) self::BOUNDS_SOUTH,
        ]);

        return 'https://nominatim.openstreetmap.org/search?viewbox='.$viewbox.'&bounded=1';
    }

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
     * @param  array<string, int>  $aporte
     */
    public static function ajustarCenso(int $coloniaId, array $aporte): void
    {
        DB::transaction(function () use ($coloniaId, $aporte): void {
            foreach (AporteCenso::CAMPOS as $campo) {
                $delta = $aporte[$campo] ?? 0;

                if ($delta === 0) {
                    continue;
                }

                if ($delta > 0) {
                    static::query()->withTrashed()->whereKey($coloniaId)->increment($campo, $delta);

                    continue;
                }

                $cantidad = abs($delta);
                $afectadas = static::query()
                    ->withTrashed()
                    ->whereKey($coloniaId)
                    ->where($campo, '>=', $cantidad)
                    ->decrement($campo, $cantidad);

                if ($afectadas === 0) {
                    static::query()
                        ->withTrashed()
                        ->whereKey($coloniaId)
                        ->where($campo, '<', $cantidad)
                        ->update([$campo => 0]);
                }
            }
        });
    }

    /**
     * @return HasMany<Gato, $this>
     */
    public function gatos(): HasMany
    {
        return $this->hasMany(Gato::class);
    }

    /**
     * @return HasMany<Incidencia, $this>
     */
    public function incidencias(): HasMany
    {
        return $this->hasMany(Incidencia::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(self::FOTOS_COLLECTION)
            ->useDisk('public')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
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
