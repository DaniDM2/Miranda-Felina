<?php

namespace App\Filament\Actions;

use App\Models\Colonia;
use App\Support\InformeCenso;
use App\Support\InformeCensoExport;
use Closure;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class InformeCensoActions
{
    public static function xlsxGlobal(): Action
    {
        return self::descarga(
            'descargarCensoXlsx',
            'XLSX',
            Heroicon::OutlinedTableCells,
            fn (): InformeCenso => InformeCenso::global(),
            'xlsx',
        );
    }

    public static function pdfGlobal(): Action
    {
        return self::descarga(
            'descargarCensoPdf',
            'PDF',
            Heroicon::OutlinedDocumentArrowDown,
            fn (): InformeCenso => InformeCenso::global(),
            'pdf',
        );
    }

    public static function xlsxColonia(Colonia $colonia): Action
    {
        return self::descarga(
            'descargarCensoXlsx',
            'XLSX',
            Heroicon::OutlinedTableCells,
            function () use ($colonia): InformeCenso {
                $colonia->refresh();

                return InformeCenso::desdeColonia($colonia);
            },
            'xlsx',
        );
    }

    public static function pdfColonia(Colonia $colonia): Action
    {
        return self::descarga(
            'descargarCensoPdf',
            'PDF',
            Heroicon::OutlinedDocumentArrowDown,
            function () use ($colonia): InformeCenso {
                $colonia->refresh();

                return InformeCenso::desdeColonia($colonia);
            },
            'pdf',
        );
    }

    /**
     * @param  Closure(): InformeCenso  $informe
     */
    private static function descarga(
        string $nombre,
        string $etiqueta,
        Heroicon $icono,
        Closure $informe,
        string $formato,
    ): Action {
        return Action::make($nombre)
            ->label($etiqueta)
            ->icon($icono)
            ->button()
            ->color('gray')
            ->action(function () use ($informe, $formato): StreamedResponse {
                $datos = $informe();

                return $formato === 'xlsx'
                    ? InformeCensoExport::xlsx($datos)
                    : InformeCensoExport::pdf($datos);
            });
    }
}
