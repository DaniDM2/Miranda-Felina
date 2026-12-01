<?php

use App\Filament\Resources\Colonias\Pages\EditColonia;
use App\Filament\Resources\Colonias\Pages\ListColonias;
use App\Filament\Resources\Colonias\Pages\ViewColonia;
use App\Filament\Widgets\CensoGlobal;
use App\Models\Colonia;
use App\Support\InformeCenso;
use App\Support\InformeCensoExport;
use Livewire\Livewire;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * @return array<string, int>
 */
function censoEjemplo(): array
{
    return [
        'machos_esterilizados' => 131,
        'machos_enteros' => 84,
        'hembras_esterilizadas' => 134,
        'hembras_enteras' => 44,
        'itinerantes' => 10,
        'sexo_desconocido' => 5,
        'cachorros' => 4,
    ];
}

function informeEjemplo(): InformeCenso
{
    $censo = censoEjemplo();

    return new InformeCenso(
        titulo: 'Censo global',
        archivo: 'censo-global',
        machosEsterilizados: $censo['machos_esterilizados'],
        machosEnteros: $censo['machos_enteros'],
        hembrasEsterilizadas: $censo['hembras_esterilizadas'],
        hembrasEnteras: $censo['hembras_enteras'],
        itinerantes: $censo['itinerantes'],
        sexoDesconocido: $censo['sexo_desconocido'],
        cachorros: $censo['cachorros'],
    );
}

function textoXlsx(string $binario): string
{
    $ruta = tempnam(sys_get_temp_dir(), 'censo');
    file_put_contents($ruta, $binario);

    $zip = new ZipArchive;
    $zip->open($ruta);
    $xml = $zip->getFromName('xl/worksheets/sheet1.xml');
    $zip->close();
    unlink($ruta);

    return $xml === false ? '' : $xml;
}

it('calcula el ejemplo de la captura', function () {
    $informe = informeEjemplo();

    expect($informe->totalMachos())->toBe(215)
        ->and($informe->totalHembras())->toBe(178)
        ->and($informe->desconocidos())->toBe(19)
        ->and($informe->granTotal())->toBe(412)
        ->and($informe->totalEsterilizados())->toBe(265)
        ->and($informe->totalEnteros())->toBe(128)
        ->and($informe->porcentajeMachosEsterilizados())->toBe('60,93%')
        ->and($informe->porcentajeMachosEnteros())->toBe('39,07%')
        ->and($informe->porcentajeHembrasEsterilizadas())->toBe('75,28%')
        ->and($informe->porcentajeHembrasEnteras())->toBe('24,72%')
        ->and($informe->porcentajeEsterilizados())->toBe('64,32%')
        ->and($informe->porcentajeEnteros())->toBe('35,68%')
        ->and($informe->itinerantes)->toBe(10)
        ->and($informe->sexoDesconocido)->toBe(5)
        ->and($informe->cachorros)->toBe(4);
});

it('muestra cero por ciento cuando el denominador es cero', function () {
    $informe = new InformeCenso(
        titulo: 'Censo global',
        archivo: 'censo-global',
        machosEsterilizados: 0,
        machosEnteros: 0,
        hembrasEsterilizadas: 0,
        hembrasEnteras: 0,
        itinerantes: 0,
        sexoDesconocido: 0,
        cachorros: 0,
    );

    expect($informe->porcentajeMachosEsterilizados())->toBe('0,00%')
        ->and($informe->porcentajeHembrasEnteras())->toBe('0,00%')
        ->and($informe->porcentajeEsterilizados())->toBe('0,00%')
        ->and($informe->porcentajeEnteros())->toBe('0,00%')
        ->and($informe->granTotal())->toBe(0);
});

it('suma el censo global e ignora las colonias borradas', function () {
    Colonia::factory()->create([
        'nombre' => 'Centro',
        'codigo' => 'COL-412',
        ...censoEjemplo(),
    ]);

    Colonia::factory()->create([
        'machos_esterilizados' => 1,
        'machos_enteros' => 0,
        'hembras_esterilizadas' => 0,
        'hembras_enteras' => 0,
        'itinerantes' => 2,
        'sexo_desconocido' => 0,
        'cachorros' => 0,
    ]);

    $borrada = Colonia::factory()->create([
        'machos_esterilizados' => 50,
        'machos_enteros' => 0,
        'hembras_esterilizadas' => 0,
        'hembras_enteras' => 0,
        'itinerantes' => 0,
        'sexo_desconocido' => 0,
        'cachorros' => 9,
    ]);
    $borrada->delete();

    $global = InformeCenso::global();

    expect($global->titulo)->toBe('Censo global')
        ->and($global->machosEsterilizados)->toBe(132)
        ->and($global->itinerantes)->toBe(12)
        ->and($global->cachorros)->toBe(4)
        ->and($global->granTotal())->toBe(415)
        ->and($global->nombreArchivo('xlsx'))->toBe('censo-global.xlsx');

    $colonia = InformeCenso::desdeColonia(Colonia::query()->where('codigo', 'COL-412')->firstOrFail());

    expect($colonia->titulo)->toBe('Censo · Centro (COL-412)')
        ->and($colonia->granTotal())->toBe(412)
        ->and($colonia->nombreArchivo('pdf'))->toBe('censo-COL-412.pdf');
});

it('escribe el ejemplo en la tabla, el xlsx y el pdf', function () {
    $informe = informeEjemplo();
    $html = view('filament.censo.tabla', ['informe' => $informe])->render();

    expect($html)->toContain('TOTAL M y H esterilizados')
        ->and($html)->toContain('64,32%')
        ->and($html)->toContain('35,68%')
        ->and($html)->toContain('Desglose de desconocidos')
        ->and($html)->toContain('Itinerantes')
        ->and($html)->toContain('>412<');

    $xlsx = textoXlsx(contenidoDescarga(InformeCensoExport::xlsx($informe)));

    expect($xlsx)->toContain('Censo global')
        ->and($xlsx)->toContain('64,32%')
        ->and($xlsx)->toContain('35,68%')
        ->and($xlsx)->toContain('Desglose de desconocidos')
        ->and($xlsx)->toContain('>265<')
        ->and($xlsx)->toContain('>412<');

    $pdf = InformeCensoExport::renderPdf($informe);

    expect($pdf)->toStartWith('%PDF')
        ->and($pdf)->toContain("\xFE\xFF".mb_convert_encoding('Censo global', 'UTF-16BE'));
});

it('muestra la vista previa global y descarga el archivo', function () {
    actingAsAlimentadora();

    Colonia::factory()->create([
        'codigo' => 'COL-GLOB',
        ...censoEjemplo(),
    ]);

    Livewire::test(CensoGlobal::class)
        ->assertSuccessful()
        ->assertSee('Censo global')
        ->assertSee('64,32%')
        ->assertSee('Desglose de desconocidos')
        ->assertSee('XLSX')
        ->assertSee('PDF')
        ->assertActionExists('descargarCensoXlsx')
        ->callAction('descargarCensoXlsx')
        ->assertFileDownloaded('censo-global.xlsx');

    $this->get('/admin')
        ->assertOk()
        ->assertSee('Censo global')
        ->assertSee('64,32%');
});

it('ofrece la descarga de la colonia sin pintar la tabla', function () {
    $colonia = Colonia::factory()->create([
        'nombre' => 'Centro',
        'codigo' => 'COL-412',
        ...censoEjemplo(),
    ]);

    actingAsAlimentadora();

    Livewire::test(ViewColonia::class, ['record' => $colonia->getKey()])
        ->assertSuccessful()
        ->assertActionExists('descargarCensoXlsx')
        ->assertActionExists('descargarCensoPdf')
        ->assertDontSee('TOTAL M y H esterilizados')
        ->assertDontSee('Desglose de desconocidos')
        ->callAction('descargarCensoPdf')
        ->assertFileDownloaded('censo-COL-412.pdf');

    actingAsAdmin();

    Livewire::test(EditColonia::class, ['record' => $colonia->getKey()])
        ->assertSuccessful()
        ->assertActionExists('descargarCensoXlsx')
        ->assertDontSee('TOTAL M y H animales enteros');

    Livewire::test(ListColonias::class)
        ->assertSuccessful()
        ->assertActionDoesNotExist('descargarCensoXlsx')
        ->assertActionDoesNotExist('descargarCensoPdf');
});

function contenidoDescarga(StreamedResponse $respuesta): string
{
    ob_start();
    $respuesta->sendContent();
    $contenido = ob_get_clean();

    return $contenido === false ? '' : $contenido;
}
