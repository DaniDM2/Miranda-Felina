<?php

namespace App\Filament\Resources\Gatos\Pages;

use App\Filament\Resources\Gatos\GatoResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewGato extends ViewRecord
{
    protected static string $resource = GatoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
