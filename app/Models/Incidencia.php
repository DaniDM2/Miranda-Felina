<?php

namespace App\Models;

use App\Enums\EstadoIncidencia;
use App\Enums\TipoIncidencia;
use Database\Factories\IncidenciaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Incidencia extends Model implements HasMedia
{
    /** @use HasFactory<IncidenciaFactory> */
    use HasFactory, InteractsWithMedia;

    public const FOTOS_COLLECTION = 'fotos';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'colonia_id',
        'user_id',
        'fecha',
        'tipo',
        'descripcion',
        'estado',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'tipo' => TipoIncidencia::class,
            'estado' => EstadoIncidencia::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Incidencia $incidencia): void {
            $userId = auth()->id();

            if ($userId !== null) {
                $incidencia->user_id = $userId;
            }
        });

        static::updating(function (Incidencia $incidencia): void {
            if ($incidencia->isDirty('user_id')) {
                $incidencia->user_id = $incidencia->getOriginal('user_id');
            }
        });
    }

    /**
     * @return BelongsTo<Colonia, $this>
     */
    public function colonia(): BelongsTo
    {
        return $this->belongsTo(Colonia::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(self::FOTOS_COLLECTION)
            ->useDisk('public')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
    }
}
