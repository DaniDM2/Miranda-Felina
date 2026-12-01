<?php

namespace App\Filament\Resources\Colonias\Pages;

use App\Filament\Resources\Colonias\ColoniaResource;
use App\Filament\Resources\Colonias\Pages\Concerns\RefrescaCensoColonia;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewColonia extends ViewRecord
{
    use RefrescaCensoColonia;

    protected static string $resource = ColoniaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
