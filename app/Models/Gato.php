<?php

namespace App\Models;

use App\Enums\Sexo;
use App\Support\AporteCenso;
use Database\Factories\GatoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Gato extends Model implements HasMedia
{
    /** @use HasFactory<GatoFactory> */
    use HasFactory, InteractsWithMedia, SoftDeletes;

    public const FOTO_COLLECTION = 'foto';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'colonia_id',
        'codigo',
        'sexo',
        'esterilizado',
        'itinerante',
        'cachorro',
        'observaciones',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            'sexo' => Sexo::class,
            'esterilizado' => 'boolean',
            'itinerante' => 'boolean',
            'cachorro' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Gato $gato): void {
            if (self::sexoDe($gato->sexo) === Sexo::Desconocido) {
                $gato->esterilizado = false;
            }
        });

        static::created(function (Gato $gato): void {
            Colonia::ajustarCenso((int) $gato->colonia_id, $gato->aporteCenso());
        });

        static::updated(function (Gato $gato): void {
            if (! $gato->wasChanged(['colonia_id', 'sexo', 'esterilizado', 'itinerante', 'cachorro'])) {
                return;
            }

            $coloniaAnterior = (int) $gato->getOriginal('colonia_id');
            $coloniaActual = (int) $gato->colonia_id;
            $antes = $gato->aporteCensoOriginal();
            $despues = $gato->aporteCenso();

            if ($coloniaAnterior === $coloniaActual) {
                Colonia::ajustarCenso($coloniaActual, AporteCenso::diferencia($antes, $despues));

                return;
            }

            Colonia::ajustarCenso($coloniaAnterior, AporteCenso::diferencia($antes, AporteCenso::ceros()));
            Colonia::ajustarCenso($coloniaActual, $despues);
        });

        static::deleted(function (Gato $gato): void {
            if ($gato->isForceDeleting() && $gato->getOriginal('deleted_at') !== null) {
                return;
            }

            Colonia::ajustarCenso(
                (int) $gato->colonia_id,
                AporteCenso::diferencia($gato->aporteCenso(), AporteCenso::ceros()),
            );
        });

        static::restored(function (Gato $gato): void {
            Colonia::ajustarCenso((int) $gato->colonia_id, $gato->aporteCenso());
        });
    }

    public static function userCanEditIdentidad(?User $user = null): bool
    {
        $user ??= auth()->user();

        return $user instanceof User && $user->can('create', self::class);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function formDataAllowedFor(array $data): array
    {
        if (self::userCanEditIdentidad()) {
            return $data;
        }

        return Arr::only($data, ['observaciones']);
    }

    /**
     * @return BelongsTo<Colonia, $this>
     */
    public function colonia(): BelongsTo
    {
        return $this->belongsTo(Colonia::class);
    }

    /**
     * @return array<string, int>
     */
    private function aporteCenso(): array
    {
        return AporteCenso::desde(
            self::sexoDe($this->sexo),
            (bool) $this->esterilizado,
            (bool) $this->itinerante,
            (bool) $this->cachorro,
        );
    }

    /**
     * @return array<string, int>
     */
    private function aporteCensoOriginal(): array
    {
        return AporteCenso::desde(
            self::sexoDe($this->getOriginal('sexo')),
            (bool) $this->getOriginal('esterilizado'),
            (bool) $this->getOriginal('itinerante'),
            (bool) $this->getOriginal('cachorro'),
        );
    }

    private static function sexoDe(mixed $sexo): Sexo
    {
        if ($sexo instanceof Sexo) {
            return $sexo;
        }

        return Sexo::from((string) $sexo);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(self::FOTO_COLLECTION)
            ->useDisk('public')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
    }
}
