<?php

namespace App\Filament\Widgets;

use App\Filament\Actions\InformeCensoActions;
use App\Models\User;
use App\Support\InformeCenso;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Support\Components\Attributes\Unexposed;
use Filament\Widgets\Widget;

class CensoGlobal extends Widget implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    protected static ?int $sort = -2;

    protected static bool $isLazy = false;

    /**
     * @var view-string
     */
    protected string $view = 'filament.widgets.censo-global';

    protected int|string|array $columnSpan = 'full';

    #[Unexposed]
    public static function canView(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->can('ViewAny:Colonia');
    }

    public function descargarCensoXlsxAction(): Action
    {
        return InformeCensoActions::xlsxGlobal();
    }

    public function descargarCensoPdfAction(): Action
    {
        return InformeCensoActions::pdfGlobal();
    }

    /**
     * @return array{informe: InformeCenso}
     */
    protected function getViewData(): array
    {
        return [
            'informe' => InformeCenso::global(),
        ];
    }
}
