<?php

namespace App\Filament\Resources\Colonias\Pages;

use App\Filament\Actions\InformeCensoActions;
use App\Filament\Resources\Colonias\ColoniaResource;
use App\Filament\Resources\Colonias\Pages\Concerns\RefrescaCensoColonia;
use App\Models\Colonia;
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
        /** @var Colonia $colonia */
        $colonia = $this->getRecord();

        return [
            InformeCensoActions::xlsxColonia($colonia),
            InformeCensoActions::pdfColonia($colonia),
            ViewAction::make(),
            DeleteAction::make(),
            RestoreAction::make(),
            ForceDeleteAction::make(),
        ];
    }
}
