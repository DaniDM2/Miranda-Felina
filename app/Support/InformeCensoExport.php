<?php

namespace App\Support;

use Dompdf\Dompdf;
use Dompdf\Options;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Border;
use OpenSpout\Common\Entity\Style\BorderPart;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\CellVerticalAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Options as XlsxOptions;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class InformeCensoExport
{
    public static function xlsx(InformeCenso $informe): StreamedResponse
    {
        $opciones = self::opcionesXlsx();

        return response()->streamDownload(function () use ($informe, $opciones): void {
            $writer = new Writer($opciones);
            $writer->openToFile('php://output');
            $writer->getCurrentSheet()->setName('Censo');
            self::escribirXlsx($writer, $informe);
            $writer->close();
        }, $informe->nombreArchivo('xlsx'), [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public static function pdf(InformeCenso $informe): StreamedResponse
    {
        return response()->streamDownload(function () use ($informe): void {
            echo self::renderPdf($informe);
        }, $informe->nombreArchivo('pdf'), [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public static function renderPdf(InformeCenso $informe): string
    {
        $options = new Options;
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view('filament.censo.documento', ['informe' => $informe])->render());
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->output();
    }

    private static function opcionesXlsx(): XlsxOptions
    {
        $opciones = new XlsxOptions;
        $opciones->setColumnWidth(16, 1);
        $opciones->setColumnWidth(26, 2);
        $opciones->setColumnWidth(16, 3);
        $opciones->setColumnWidth(28, 4);
        $opciones->setColumnWidth(16, 5);
        $opciones->setColumnWidth(18, 6);

        $opciones->mergeCells(0, 1, 5, 1);
        $opciones->mergeCells(0, 3, 0, 5);
        $opciones->mergeCells(1, 3, 2, 3);
        $opciones->mergeCells(3, 3, 4, 3);
        $opciones->mergeCells(5, 3, 5, 4);
        $opciones->mergeCells(1, 6, 2, 6);
        $opciones->mergeCells(3, 6, 4, 6);
        $opciones->mergeCells(1, 10, 2, 10);
        $opciones->mergeCells(3, 10, 4, 10);
        $opciones->mergeCells(0, 14, 1, 14);

        return $opciones;
    }

    private static function escribirXlsx(Writer $writer, InformeCenso $informe): void
    {
        $claro = self::estilo(InformeCensoPaleta::FONDO, InformeCensoPaleta::TEXTO, false);
        $vacia = self::estilo(InformeCensoPaleta::FONDO, InformeCensoPaleta::TEXTO, false);
        $machos = self::estilo(InformeCensoPaleta::MACHOS, InformeCensoPaleta::TEXTO_CLARO);
        $esterilizados = self::estilo(InformeCensoPaleta::ESTERILIZADOS, InformeCensoPaleta::TEXTO_CLARO);
        $enteros = self::estilo(InformeCensoPaleta::ENTEROS, InformeCensoPaleta::TEXTO_CLARO);
        $hembras = self::estilo(InformeCensoPaleta::HEMBRAS, InformeCensoPaleta::TEXTO_CLARO);
        $hembrasSuave = self::estilo(InformeCensoPaleta::HEMBRAS_SUAVE, InformeCensoPaleta::TEXTO);
        $desconocidos = self::estilo(InformeCensoPaleta::DESCONOCIDOS, InformeCensoPaleta::TEXTO_CLARO);
        $desconocidosSuave = self::estilo(InformeCensoPaleta::DESCONOCIDOS_SUAVE, InformeCensoPaleta::TEXTO);
        $total = self::estilo(InformeCensoPaleta::TOTAL, InformeCensoPaleta::TEXTO);
        $porcentaje = self::estilo(InformeCensoPaleta::PORCENTAJE, InformeCensoPaleta::TEXTO);
        $titulo = self::estilo(InformeCensoPaleta::FONDO, InformeCensoPaleta::TEXTO);
        $titulo->setFontSize(16);
        $titulo->setCellAlignment(CellAlignment::LEFT);
        $granTotal = self::estilo(InformeCensoPaleta::FONDO, InformeCensoPaleta::TEXTO);
        $granTotal->setFontSize(16);

        $writer->addRow(self::fila([
            [$informe->titulo, $titulo],
            ['', $titulo],
            ['', $titulo],
            ['', $titulo],
            ['', $titulo],
            ['', $titulo],
        ]));
        $writer->addRow(Row::fromValues([]));

        $writer->addRow(self::fila([
            ['', $vacia],
            ['Machos', $machos],
            ['', $machos],
            ['Hembras', $hembras],
            ['', $hembras],
            ['Desconocidos', $desconocidos],
        ]));
        $writer->addRow(self::fila([
            ['', $vacia],
            ['Machos esterilizados', $esterilizados],
            ['M. Enteros', $enteros],
            ['Hembras esterilizadas', $hembras],
            ['H. Enteras', $hembrasSuave],
            ['', $desconocidos],
        ]));
        $writer->addRow(self::fila([
            ['', $vacia],
            [$informe->machosEsterilizados, $claro],
            [$informe->machosEnteros, $claro],
            [$informe->hembrasEsterilizadas, $claro],
            [$informe->hembrasEnteras, $claro],
            ['', $desconocidosSuave],
        ]));
        $writer->addRow(self::fila([
            ['Total', $total],
            [$informe->totalMachos(), $claro],
            ['', $claro],
            [$informe->totalHembras(), $claro],
            ['', $claro],
            [$informe->desconocidos(), $desconocidosSuave],
        ]));
        $writer->addRow(self::fila([
            ['', $vacia],
            ['Machos esterilizados', $esterilizados],
            ['M. Enteros', $enteros],
            ['Hembras esterilizadas', $hembras],
            ['H. Enteras', $hembrasSuave],
            ['', $desconocidosSuave],
        ]));
        $writer->addRow(self::fila([
            ['', $vacia],
            [$informe->porcentajeMachosEsterilizados(), $porcentaje],
            [$informe->porcentajeMachosEnteros(), $porcentaje],
            [$informe->porcentajeHembrasEsterilizadas(), $porcentaje],
            [$informe->porcentajeHembrasEnteras(), $porcentaje],
            ['', $desconocidosSuave],
        ]));
        $writer->addRow(Row::fromValues([]));

        $writer->addRow(self::fila([
            ['', $vacia],
            ['TOTAL M y H esterilizados', $esterilizados],
            ['', $esterilizados],
            ['TOTAL M y H animales enteros', $enteros],
            ['', $enteros],
        ]));
        $writer->addRow(self::fila([
            ['Total', $total],
            [$informe->totalEsterilizados(), $claro],
            [$informe->porcentajeEsterilizados(), $porcentaje],
            [$informe->totalEnteros(), $claro],
            [$informe->porcentajeEnteros(), $porcentaje],
        ]));
        $writer->addRow(self::fila([
            [$informe->granTotal(), $granTotal],
        ]));
        $writer->addRow(Row::fromValues([]));

        $writer->addRow(self::fila([
            ['Desglose de desconocidos', $desconocidos],
            ['', $desconocidos],
        ]));
        $writer->addRow(self::fila([
            ['Itinerantes', $desconocidosSuave],
            [$informe->itinerantes, $claro],
        ]));
        $writer->addRow(self::fila([
            ['Sexo desconocido', $desconocidosSuave],
            [$informe->sexoDesconocido, $claro],
        ]));
        $writer->addRow(self::fila([
            ['Cachorros', $desconocidosSuave],
            [$informe->cachorros, $claro],
        ]));
    }

    private static function estilo(string $fondo, string $texto, bool $negrita = true): Style
    {
        $estilo = new Style;
        $estilo->setBackgroundColor($fondo);
        $estilo->setFontColor($texto);
        $estilo->setFontSize(11);
        $estilo->setFontName('Calibri');
        $estilo->setCellAlignment(CellAlignment::CENTER);
        $estilo->setCellVerticalAlignment(CellVerticalAlignment::CENTER);
        $estilo->setShouldWrapText();
        $estilo->setBorder(new Border(
            new BorderPart(Border::LEFT, Color::BLACK, Border::WIDTH_THIN),
            new BorderPart(Border::RIGHT, Color::BLACK, Border::WIDTH_THIN),
            new BorderPart(Border::TOP, Color::BLACK, Border::WIDTH_THIN),
            new BorderPart(Border::BOTTOM, Color::BLACK, Border::WIDTH_THIN),
        ));

        if ($negrita) {
            $estilo->setFontBold();
        }

        return $estilo;
    }

    /**
     * @param  list<array{0: string|int, 1: Style}>  $celdas
     */
    private static function fila(array $celdas): Row
    {
        return new Row(array_map(
            fn (array $celda): Cell => Cell::fromValue($celda[0] === '' ? null : $celda[0], $celda[1]),
            $celdas,
        ));
    }
}
