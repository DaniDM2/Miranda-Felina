<?php

namespace App\Models;

use App\Enums\Sexo;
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

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(self::FOTO_COLLECTION)
            ->useDisk('public')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
    }
}
