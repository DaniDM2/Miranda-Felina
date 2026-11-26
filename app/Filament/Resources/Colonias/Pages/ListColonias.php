<?php

namespace App\Filament\Resources\Colonias\Pages;

use App\Filament\Resources\Colonias\ColoniaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListColonias extends ListRecords
{
    protected static string $resource = ColoniaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
