<?php

use App\Enums\TipoCaseta;
use App\Filament\Resources\Colonias\Pages\CreateColonia;
use App\Filament\Resources\Colonias\Pages\EditColonia;
use App\Models\Colonia;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

function coloniaForm(array $overrides = []): array
{
    return [
        'nombre' => 'Colonia de prueba',
        'codigo' => 'T-01',
        'tiene_caseta' => false,
        'tipo_caseta' => null,
        'direccion' => 'Calle Mayor 1, Miranda de Ebro',
        'ubicacion' => [
            'lat' => 42.681,
            'lng' => -2.951,
        ],
        'machos_esterilizados' => 1,
        'machos_enteros' => 2,
        'hembras_esterilizadas' => 3,
        'hembras_enteras' => 4,
        'itinerantes' => 0,
        'sexo_desconocido' => 0,
        'cachorros' => 1,
        'caracteristicas' => 'Notas de prueba',
        ...$overrides,
    ];
}

it('fills colonias from the factory', function () {
    $colonia = Colonia::factory()->create();

    expect($colonia->codigo)->not->toBeEmpty()
        ->and($colonia->nombre)->not->toBeEmpty()
        ->and($colonia->machos_esterilizados)->toBeGreaterThanOrEqual(0);

    if ($colonia->tiene_caseta) {
        expect($colonia->tipo_caseta)->toBeInstanceOf(TipoCaseta::class);
    } else {
        expect($colonia->tipo_caseta)->toBeNull();
    }
});

it('maps ubicacion to latitud and longitud', function () {
    $colonia = Colonia::factory()->make([
        'latitud' => 0,
        'longitud' => 0,
    ]);
    $colonia->ubicacion = [
        'lat' => 42.6863,
        'lng' => -2.947,
    ];
    $colonia->save();

    expect(round((float) $colonia->latitud, 4))->toBe(42.6863)
        ->and(round((float) $colonia->longitud, 3))->toBe(-2.947)
        ->and($colonia->ubicacion['lat'])->toBe(42.6863)
        ->and($colonia->ubicacion['lng'])->toBe(-2.947);
});

it('seeds example colonias', function () {
    $this->seed();

    $this->assertDatabaseHas('colonias', ['codigo' => 'COL-01', 'nombre' => 'Centro']);
    $this->assertDatabaseHas('colonias', ['codigo' => 'COL-02', 'nombre' => 'Anduva']);
    $this->assertDatabaseHas('colonias', ['codigo' => 'COL-03', 'nombre' => 'Bayas']);

    $conFoto = Colonia::query()->where('codigo', 'COL-01')->first();
    $sinFoto = Colonia::query()->where('codigo', 'COL-03')->first();

    expect($conFoto)->not->toBeNull()
        ->and($conFoto->hasMedia(Colonia::FOTOS_COLLECTION))->toBeTrue()
        ->and($sinFoto)->not->toBeNull()
        ->and($sinFoto->hasMedia(Colonia::FOTOS_COLLECTION))->toBeFalse();
});

it('attaches optional photos to a colonia', function () {
    Storage::fake('public');

    $colonia = Colonia::factory()->create(['codigo' => 'COL-FOTO']);
    $path = sys_get_temp_dir().'/COL-FOTO.jpg';
    $image = imagecreatetruecolor(20, 20);
    $color = imagecolorallocate($image, 40, 80, 120);
    imagefilledrectangle($image, 0, 0, 19, 19, $color);
    imagejpeg($image, $path, 80);
    imagedestroy($image);

    $colonia->addMedia($path)
        ->toMediaCollection(Colonia::FOTOS_COLLECTION);

    expect($colonia->hasMedia(Colonia::FOTOS_COLLECTION))->toBeTrue();
});

it('includes colonia fields on the create page', function () {
    actingAsAdmin();

    Livewire::test(CreateColonia::class)
        ->assertSuccessful()
        ->assertFormFieldExists('nombre')
        ->assertFormFieldExists('codigo')
        ->assertFormFieldExists('tiene_caseta')
        ->assertFormFieldExists('direccion')
        ->assertFormFieldExists('ubicacion')
        ->assertFormFieldExists('machos_esterilizados')
        ->assertFormFieldExists('caracteristicas')
        ->assertFormFieldExists('fotos');
});

it('creates a colonia with coordinates and census counts', function () {
    actingAsAdmin();

    Livewire::test(CreateColonia::class)
        ->fillForm(coloniaForm())
        ->call('create')
        ->assertHasNoFormErrors();

    $colonia = Colonia::query()->where('codigo', 'T-01')->first();

    expect($colonia)->not->toBeNull()
        ->and($colonia->nombre)->toBe('Colonia de prueba')
        ->and((float) $colonia->latitud)->toBe(42.681)
        ->and((float) $colonia->longitud)->toBe(-2.951)
        ->and($colonia->tipo_caseta)->toBeNull()
        ->and($colonia->machos_esterilizados)->toBe(1)
        ->and($colonia->hembras_enteras)->toBe(4);
});

it('rejects coordinates outside Miranda de Ebro', function () {
    actingAsAdmin();

    Livewire::test(CreateColonia::class)
        ->fillForm(coloniaForm([
            'ubicacion' => [
                'lat' => 40.4168,
                'lng' => -3.7038,
            ],
        ]))
        ->call('create')
        ->assertHasFormErrors(['ubicacion']);

    expect(Colonia::query()->where('codigo', 'T-01')->exists())->toBeFalse();
});

it('knows whether coordinates fall inside the municipality', function () {
    expect(Colonia::containsCoordinates(42.686, -2.947))->toBeTrue()
        ->and(Colonia::containsCoordinates(40.4168, -3.7038))->toBeFalse();
});

it('requires a map pin before creating a colonia', function () {
    actingAsAdmin();

    Livewire::test(CreateColonia::class)
        ->fillForm(coloniaForm([
            'ubicacion' => null,
        ]))
        ->call('create')
        ->assertHasFormErrors(['ubicacion']);

    expect(Colonia::query()->where('codigo', 'T-01')->exists())->toBeFalse();
});

it('requires a unique codigo', function () {
    Colonia::factory()->create(['codigo' => 'DUP-01']);
    actingAsAdmin();

    Livewire::test(CreateColonia::class)
        ->fillForm(coloniaForm(['codigo' => 'DUP-01']))
        ->call('create')
        ->assertHasFormErrors(['codigo' => 'Ya existe una colonia con este código.']);
});

it('clears tipo_caseta when the colonia has no shelter', function () {
    actingAsAdmin();

    Livewire::test(CreateColonia::class)
        ->fillForm(coloniaForm([
            'tiene_caseta' => false,
            'tipo_caseta' => TipoCaseta::Iglu,
        ]))
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Colonia::query()->where('codigo', 'T-01')->first()?->tipo_caseta)->toBeNull();
});

it('stores tipo_caseta when the colonia has a shelter', function () {
    actingAsAdmin();

    Livewire::test(CreateColonia::class)
        ->fillForm(coloniaForm([
            'tiene_caseta' => true,
            'tipo_caseta' => TipoCaseta::Madera,
        ]))
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Colonia::query()->where('codigo', 'T-01')->first()?->tipo_caseta)->toBe(TipoCaseta::Madera);
});

it('rejects negative census counts', function () {
    actingAsAdmin();

    Livewire::test(CreateColonia::class)
        ->fillForm(coloniaForm([
            'machos_esterilizados' => -1,
        ]))
        ->call('create')
        ->assertHasFormErrors(['machos_esterilizados']);
});

it('updates a colonia from the edit page', function () {
    $colonia = Colonia::factory()->create(['codigo' => 'ED-01']);
    actingAsAdmin();

    Livewire::test(EditColonia::class, ['record' => $colonia->getKey()])
        ->fillForm(coloniaForm([
            'nombre' => 'Colonia editada',
            'codigo' => 'ED-01',
            'ubicacion' => [
                'lat' => 42.69,
                'lng' => -2.94,
            ],
        ]))
        ->call('save')
        ->assertHasNoFormErrors();

    $colonia->refresh();

    expect($colonia->nombre)->toBe('Colonia editada')
        ->and((float) $colonia->latitud)->toBe(42.69)
        ->and((float) $colonia->longitud)->toBe(-2.94);
});
