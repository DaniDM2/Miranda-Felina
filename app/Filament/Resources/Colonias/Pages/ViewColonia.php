<?php

namespace App\Filament\Resources\Colonias\Pages;

use App\Filament\Actions\InformeCensoActions;
use App\Filament\Resources\Colonias\ColoniaResource;
use App\Filament\Resources\Colonias\Pages\Concerns\RefrescaCensoColonia;
use App\Models\Colonia;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewColonia extends ViewRecord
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
            EditAction::make(),
        ];
    }
}
