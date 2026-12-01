<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Colonias\ColoniaResource;
use App\Models\Colonia;
use App\Models\User;
use Filament\Support\Components\Attributes\Unexposed;
use Filament\Widgets\Widget;

class MapaColonias extends Widget
{
    protected static ?int $sort = -4;

    protected static bool $isLazy = false;

    /**
     * @var view-string
     */
    protected string $view = 'filament.widgets.mapa-colonias';

    protected int|string|array $columnSpan = 'full';

    #[Unexposed]
    public static function canView(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->can('ViewAny:Colonia');
    }

    /**
     * @return array{
     *     markers: list<array{nombre: string, codigo: string, direccion: string, lat: float, lng: float, url: string}>,
     *     center: array{lat: float, lng: float},
     *     constraint: array{south: float, north: float, west: float, east: float, minZoom: int, maxZoom: int}
     * }
     */
    protected function getViewData(): array
    {
        return [
            'markers' => $this->markers(),
            'center' => [
                'lat' => Colonia::DEFAULT_LATITUD,
                'lng' => Colonia::DEFAULT_LONGITUD,
            ],
            'constraint' => Colonia::mapConstraint(),
        ];
    }

    /**
     * @return list<array{nombre: string, codigo: string, direccion: string, lat: float, lng: float, url: string}>
     */
    private function markers(): array
    {
        return Colonia::query()
            ->whereNotNull('latitud')
            ->whereNotNull('longitud')
            ->orderBy('nombre')
            ->get()
            ->map(fn (Colonia $colonia): array => [
                'nombre' => $colonia->nombre,
                'codigo' => $colonia->codigo,
                'direccion' => $colonia->direccion,
                'lat' => (float) $colonia->latitud,
                'lng' => (float) $colonia->longitud,
                'url' => ColoniaResource::getUrl('view', ['record' => $colonia]),
            ])
            ->all();
    }
}
