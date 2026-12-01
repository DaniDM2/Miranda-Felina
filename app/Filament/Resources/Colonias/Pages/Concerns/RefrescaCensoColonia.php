<?php

namespace App\Filament\Resources\Colonias\Pages\Concerns;

use App\Support\AporteCenso;
use Livewire\Attributes\On;

trait RefrescaCensoColonia
{
    #[On('colonia-censo-actualizado')]
    public function refrescarCenso(): void
    {
        $this->getRecord()->refresh();
        $this->refreshFormData(AporteCenso::CAMPOS);
    }
}
