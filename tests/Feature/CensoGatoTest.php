<?php

use App\Enums\Sexo;
use App\Filament\Resources\Colonias\Pages\EditColonia;
use App\Filament\Resources\Colonias\Pages\ListColonias;
use App\Filament\Resources\Colonias\Pages\ViewColonia;
use App\Filament\Resources\Colonias\RelationManagers\GatosRelationManager;
use App\Filament\Resources\Gatos\Pages\CreateGato;
use App\Filament\Resources\Gatos\Pages\ListGatos;
use App\Filament\Resources\Incidencias\Pages\ListIncidencias;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\Colonia;
use App\Models\Gato;
use App\Support\AporteCenso;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

/**
 * @param  array<string, int>  $overrides
 * @return array<string, int>
 */
function censoBase(array $overrides = []): array
{
    return [
        'machos_esterilizados' => 0,
        'machos_enteros' => 0,
        'hembras_esterilizadas' => 0,
        'hembras_enteras' => 0,
        'itinerantes' => 0,
        'sexo_desconocido' => 0,
        'cachorros' => 0,
        ...$overrides,
    ];
}

/**
 * @param  array<string, int>  $esperado
 */
function expectCenso(Colonia $colonia, array $esperado): void
{
    $colonia->refresh();

    expect($colonia->only(AporteCenso::CAMPOS))->toBe($esperado);
}

it('disables sterilization and stores false when sex is unknown', function () {
    $colonia = Colonia::factory()->create();
    actingAsAdmin();

    Livewire::test(CreateGato::class)
        ->fillForm([
            'codigo' => 'T-DESC',
            'colonia_id' => $colonia->id,
            'sexo' => Sexo::Macho,
            'esterilizado' => true,
        ])
        ->assertFormFieldEnabled('esterilizado')
        ->fillForm([
            'sexo' => Sexo::Desconocido,
            'esterilizado' => true,
        ])
        ->assertFormFieldDisabled('esterilizado')
        ->call('create')
        ->assertHasNoFormErrors();

    $gato = Gato::query()->where('codigo', 'T-DESC')->first();

    expect($gato)->not->toBeNull()
        ->and($gato->sexo)->toBe(Sexo::Desconocido)
        ->and($gato->esterilizado)->toBeFalse();
});

it('forces esterilizado false for unknown sex on the model', function () {
    $colonia = Colonia::factory()->create(censoBase());
    $gato = Gato::factory()->create([
        'colonia_id' => $colonia->id,
        'sexo' => Sexo::Desconocido,
        'esterilizado' => true,
        'itinerante' => true,
        'cachorro' => false,
    ]);

    expect($gato->esterilizado)->toBeFalse();

    expectCenso($colonia, censoBase([
        'sexo_desconocido' => 1,
        'itinerantes' => 1,
    ]));
});

it('adds a cat on top of the existing census', function () {
    $colonia = Colonia::factory()->create(censoBase([
        'machos_esterilizados' => 8,
        'machos_enteros' => 3,
        'hembras_esterilizadas' => 11,
        'hembras_enteras' => 2,
        'itinerantes' => 1,
        'cachorros' => 2,
    ]));

    Gato::factory()->create([
        'colonia_id' => $colonia->id,
        'sexo' => Sexo::Macho,
        'esterilizado' => false,
        'itinerante' => true,
        'cachorro' => true,
    ]);

    expectCenso($colonia, censoBase([
        'machos_esterilizados' => 8,
        'machos_enteros' => 4,
        'hembras_esterilizadas' => 11,
        'hembras_enteras' => 2,
        'itinerantes' => 2,
        'cachorros' => 3,
    ]));
});

it('moves the census adjustment when sex or colony changes', function () {
    $origen = Colonia::factory()->create(censoBase([
        'machos_esterilizados' => 8,
        'hembras_esterilizadas' => 11,
    ]));
    $destino = Colonia::factory()->create(censoBase([
        'machos_esterilizados' => 1,
    ]));

    $gato = Gato::factory()->create([
        'colonia_id' => $origen->id,
        'sexo' => Sexo::Macho,
        'esterilizado' => true,
        'itinerante' => false,
        'cachorro' => false,
    ]);

    expectCenso($origen, censoBase([
        'machos_esterilizados' => 9,
        'hembras_esterilizadas' => 11,
    ]));

    $gato->update([
        'sexo' => Sexo::Hembra,
        'esterilizado' => true,
    ]);

    expectCenso($origen, censoBase([
        'machos_esterilizados' => 8,
        'hembras_esterilizadas' => 12,
    ]));

    $gato->update(['observaciones' => 'Sin cambio de censo']);

    expectCenso($origen, censoBase([
        'machos_esterilizados' => 8,
        'hembras_esterilizadas' => 12,
    ]));

    $gato->update(['colonia_id' => $destino->id]);

    expectCenso($origen, censoBase([
        'machos_esterilizados' => 8,
        'hembras_esterilizadas' => 11,
    ]));
    expectCenso($destino, censoBase([
        'machos_esterilizados' => 1,
        'hembras_esterilizadas' => 1,
    ]));
});

it('removes the adjustment on delete and puts it back on restore', function () {
    $colonia = Colonia::factory()->create(censoBase([
        'machos_enteros' => 3,
    ]));
    $gato = Gato::factory()->create([
        'colonia_id' => $colonia->id,
        'sexo' => Sexo::Macho,
        'esterilizado' => false,
        'itinerante' => false,
        'cachorro' => false,
    ]);

    expectCenso($colonia, censoBase(['machos_enteros' => 4]));

    $gato->delete();

    expectCenso($colonia, censoBase(['machos_enteros' => 3]));

    $gato->restore();

    expectCenso($colonia, censoBase(['machos_enteros' => 4]));
});

it('does not subtract twice when force-deleting an already deleted cat', function () {
    $colonia = Colonia::factory()->create(censoBase());
    $gato = Gato::factory()->create([
        'colonia_id' => $colonia->id,
        'sexo' => Sexo::Macho,
        'esterilizado' => true,
        'itinerante' => false,
        'cachorro' => false,
    ]);

    $colonia->update(['machos_esterilizados' => 0]);
    $gato->delete();
    $gato->forceDelete();

    expectCenso($colonia, censoBase());
});

it('does not add the same cat again when the seeder saves it unchanged', function () {
    $colonia = Colonia::factory()->create(censoBase(['hembras_enteras' => 2]));
    $gato = Gato::factory()->create([
        'colonia_id' => $colonia->id,
        'codigo' => 'GAT-UNA',
        'sexo' => Sexo::Hembra,
        'esterilizado' => false,
        'itinerante' => false,
        'cachorro' => false,
    ]);

    Gato::query()->updateOrCreate(
        ['codigo' => 'GAT-UNA'],
        [
            'colonia_id' => $colonia->id,
            'sexo' => Sexo::Hembra,
            'esterilizado' => false,
            'itinerante' => false,
            'cachorro' => false,
            'observaciones' => $gato->observaciones,
        ],
    );

    expectCenso($colonia, censoBase(['hembras_enteras' => 3]));
});

it('updates colony census from seeded cats without resetting it on a second seed', function () {
    Storage::fake('public');

    $this->seed();

    $centro = Colonia::query()->where('codigo', 'COL-01')->first();

    expect($centro)->not->toBeNull();
    expectCenso($centro, [
        'machos_esterilizados' => 9,
        'machos_enteros' => 4,
        'hembras_esterilizadas' => 12,
        'hembras_enteras' => 2,
        'itinerantes' => 2,
        'sexo_desconocido' => 1,
        'cachorros' => 3,
    ]);

    $this->seed();

    expectCenso($centro, [
        'machos_esterilizados' => 9,
        'machos_enteros' => 4,
        'hembras_esterilizadas' => 12,
        'hembras_enteras' => 2,
        'itinerantes' => 2,
        'sexo_desconocido' => 1,
        'cachorros' => 3,
    ]);
});

it('hides table export actions', function () {
    actingAsAdmin();

    foreach ([ListColonias::class, ListGatos::class, ListIncidencias::class, ListUsers::class] as $page) {
        Livewire::test($page)
            ->assertSuccessful()
            ->assertDontSee('advanced-table-export-for-filament::export.action_label');
    }
});

it('refreshes the colony view when a cat is saved from the relation manager', function () {
    $colonia = Colonia::factory()->create(censoBase([
        'machos_esterilizados' => 8,
    ]));
    actingAsAdmin();

    $pagina = Livewire::test(ViewColonia::class, ['record' => $colonia->getKey()])
        ->assertSchemaStateSet([
            'machos_esterilizados' => 8,
        ]);

    Livewire::test(GatosRelationManager::class, [
        'ownerRecord' => $colonia,
        'pageClass' => ViewColonia::class,
    ])
        ->callTableAction('create', data: [
            'codigo' => 'T-VISTA',
            'sexo' => Sexo::Macho,
            'esterilizado' => true,
            'itinerante' => false,
            'cachorro' => false,
        ])
        ->assertHasNoTableActionErrors()
        ->assertDispatched('colonia-censo-actualizado');

    $pagina->dispatch('colonia-censo-actualizado')
        ->assertSchemaStateSet([
            'machos_esterilizados' => 9,
        ]);

    $gato = Gato::query()->where('codigo', 'T-VISTA')->first();

    Livewire::test(GatosRelationManager::class, [
        'ownerRecord' => $colonia->fresh(),
        'pageClass' => ViewColonia::class,
    ])
        ->callTableAction('edit', $gato, data: [
            'codigo' => 'T-VISTA',
            'sexo' => Sexo::Hembra,
            'esterilizado' => true,
            'itinerante' => true,
            'cachorro' => false,
        ])
        ->assertHasNoTableActionErrors()
        ->assertDispatched('colonia-censo-actualizado');

    $pagina->dispatch('colonia-censo-actualizado')
        ->assertSchemaStateSet([
            'machos_esterilizados' => 8,
            'hembras_esterilizadas' => 1,
            'itinerantes' => 1,
        ]);
});

it('refreshes the colony edit form when a cat is saved from the relation manager', function () {
    $colonia = Colonia::factory()->create(censoBase([
        'machos_enteros' => 3,
    ]));
    actingAsAdmin();

    $pagina = Livewire::test(EditColonia::class, ['record' => $colonia->getKey()]);

    Livewire::test(GatosRelationManager::class, [
        'ownerRecord' => $colonia,
        'pageClass' => EditColonia::class,
    ])
        ->callTableAction('create', data: [
            'codigo' => 'T-EDIT',
            'sexo' => Sexo::Macho,
            'esterilizado' => false,
            'itinerante' => false,
            'cachorro' => false,
        ])
        ->assertHasNoTableActionErrors();

    $pagina->dispatch('colonia-censo-actualizado')
        ->assertSchemaStateSet([
            'machos_enteros' => 4,
        ]);
});
