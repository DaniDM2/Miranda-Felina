<?php

namespace App\Filament\Resources\Colonias\Pages;

use App\Filament\Resources\Colonias\ColoniaResource;
use App\Filament\Resources\Colonias\Pages\Concerns\RefrescaCensoColonia;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditColonia extends EditRecord
{
    use RefrescaCensoColonia;

    protected static string $resource = ColoniaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            RestoreAction::make(),
            ForceDeleteAction::make(),
        ];
    }
}
