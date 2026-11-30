<?php

namespace App\Filament\Resources\Gatos\Pages;

use App\Filament\Resources\Gatos\GatoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGatos extends ListRecords
{
    protected static string $resource = GatoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
