<?php

use App\Enums\Sexo;
use App\Filament\Resources\Colonias\Pages\ViewColonia;
use App\Filament\Resources\Colonias\RelationManagers\GatosRelationManager;
use App\Filament\Resources\Gatos\Pages\CreateGato;
use App\Filament\Resources\Gatos\Pages\EditGato;
use App\Models\Colonia;
use App\Models\Gato;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

function gatoForm(Colonia $colonia, array $overrides = []): array
{
    return [
        'codigo' => 'T-G01',
        'colonia_id' => $colonia->id,
        'sexo' => Sexo::Macho,
        'esterilizado' => true,
        'itinerante' => false,
        'cachorro' => false,
        'observaciones' => 'Notas de prueba',
        ...$overrides,
    ];
}

function placeholderJpeg(string $codigo = 'TEST'): string
{
    $path = sys_get_temp_dir()."/{$codigo}.jpg";
    $image = imagecreatetruecolor(20, 20);
    $color = imagecolorallocate($image, 120, 80, 40);
    imagefilledrectangle($image, 0, 0, 19, 19, $color);
    imagejpeg($image, $path, 80);
    imagedestroy($image);

    return $path;
}

it('fills gatos from the factory', function () {
    $gato = Gato::factory()->create();

    expect($gato->codigo)->not->toBeEmpty()
        ->and($gato->colonia)->toBeInstanceOf(Colonia::class)
        ->and($gato->sexo)->toBeInstanceOf(Sexo::class)
        ->and($gato->esterilizado)->toBeIn([true, false]);
});

it('belongs to a colonia', function () {
    $colonia = Colonia::factory()->create();
    $gato = Gato::factory()->create(['colonia_id' => $colonia->id]);

    expect($gato->colonia->is($colonia))->toBeTrue()
        ->and($colonia->gatos()->pluck('id'))->toContain($gato->id);
});

it('seeds example gatos with photos', function () {
    Storage::fake('public');

    $this->seed();

    $this->assertDatabaseHas('gatos', ['codigo' => 'GAT-01']);
    $this->assertDatabaseHas('gatos', ['codigo' => 'GAT-05']);
    $this->assertDatabaseHas('gatos', ['codigo' => 'GAT-10']);

    $conFoto = Gato::query()->where('codigo', 'GAT-01')->first();
    $sinFoto = Gato::query()->where('codigo', 'GAT-03')->first();

    expect($conFoto)->not->toBeNull()
        ->and($conFoto->hasMedia(Gato::FOTO_COLLECTION))->toBeTrue()
        ->and($sinFoto)->not->toBeNull()
        ->and($sinFoto->hasMedia(Gato::FOTO_COLLECTION))->toBeFalse();
});

it('attaches an optional photo', function () {
    Storage::fake('public');

    $gato = Gato::factory()->create(['codigo' => 'GAT-FOTO']);
    $gato->addMedia(placeholderJpeg('GAT-FOTO'))
        ->toMediaCollection(Gato::FOTO_COLLECTION);

    expect($gato->hasMedia(Gato::FOTO_COLLECTION))->toBeTrue();
});

it('includes gato fields on the create page', function () {
    actingAsAdmin();

    Livewire::test(CreateGato::class)
        ->assertSuccessful()
        ->assertFormFieldExists('codigo')
        ->assertFormFieldExists('colonia_id')
        ->assertFormFieldExists('sexo')
        ->assertFormFieldExists('esterilizado')
        ->assertFormFieldExists('itinerante')
        ->assertFormFieldExists('cachorro')
        ->assertFormFieldExists('observaciones')
        ->assertFormFieldExists('foto');
});

it('creates a gato linked to a colonia', function () {
    $colonia = Colonia::factory()->create();
    actingAsAdmin();

    Livewire::test(CreateGato::class)
        ->fillForm(gatoForm($colonia, [
            'itinerante' => true,
            'cachorro' => true,
        ]))
        ->call('create')
        ->assertHasNoFormErrors();

    $gato = Gato::query()->where('codigo', 'T-G01')->first();

    expect($gato)->not->toBeNull()
        ->and($gato->colonia_id)->toBe($colonia->id)
        ->and($gato->sexo)->toBe(Sexo::Macho)
        ->and($gato->esterilizado)->toBeTrue()
        ->and($gato->itinerante)->toBeTrue()
        ->and($gato->cachorro)->toBeTrue()
        ->and($gato->observaciones)->toBe('Notas de prueba');
});

it('requires a unique codigo', function () {
    $colonia = Colonia::factory()->create();
    Gato::factory()->create(['codigo' => 'DUP-G01']);
    actingAsAdmin();

    Livewire::test(CreateGato::class)
        ->fillForm(gatoForm($colonia, ['codigo' => 'DUP-G01']))
        ->call('create')
        ->assertHasFormErrors(['codigo' => 'Ya existe un gato con este código.']);
});

it('updates a gato from the edit page', function () {
    $gato = Gato::factory()->create(['codigo' => 'ED-G01', 'observaciones' => 'Antes']);
    actingAsAdmin();

    Livewire::test(EditGato::class, ['record' => $gato->getKey()])
        ->fillForm(gatoForm($gato->colonia, [
            'codigo' => 'ED-G01',
            'sexo' => Sexo::Hembra,
            'observaciones' => 'Después',
        ]))
        ->call('save')
        ->assertHasNoFormErrors();

    $gato->refresh();

    expect($gato->sexo)->toBe(Sexo::Hembra)
        ->and($gato->observaciones)->toBe('Después');
});

it('lists gatos on the colonia relation manager', function () {
    $colonia = Colonia::factory()->create();
    $gato = Gato::factory()->create([
        'colonia_id' => $colonia->id,
        'codigo' => 'GAT-RM',
    ]);
    actingAsAdmin();

    Livewire::test(GatosRelationManager::class, [
        'ownerRecord' => $colonia,
        'pageClass' => ViewColonia::class,
    ])
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$gato]);
});
