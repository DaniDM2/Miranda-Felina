<?php

use App\Enums\Sexo;
use App\Filament\Resources\Gatos\GatoResource;
use App\Filament\Resources\Gatos\Pages\CreateGato;
use App\Filament\Resources\Gatos\Pages\EditGato;
use App\Filament\Resources\Gatos\Pages\ListGatos;
use App\Filament\Resources\Gatos\Pages\ViewGato;
use App\Models\Gato;
use Livewire\Livewire;

it('allows the admin to manage gatos', function () {
    $admin = actingAsAdmin();
    $gato = Gato::factory()->create();

    expect($admin->can('viewAny', Gato::class))->toBeTrue()
        ->and($admin->can('create', Gato::class))->toBeTrue()
        ->and($admin->can('update', $gato))->toBeTrue()
        ->and($admin->can('delete', $gato))->toBeTrue()
        ->and($admin->can('forceDelete', $gato))->toBeTrue();

    $this->get(GatoResource::getUrl('index'))->assertOk();
    $this->get(GatoResource::getUrl('create'))->assertOk();
    $this->get(GatoResource::getUrl('view', ['record' => $gato]))->assertOk();
    $this->get(GatoResource::getUrl('edit', ['record' => $gato]))->assertOk();

    Livewire::test(ListGatos::class)->assertSuccessful();
    Livewire::test(CreateGato::class)->assertSuccessful();
    Livewire::test(ViewGato::class, ['record' => $gato->getKey()])->assertSuccessful();
    Livewire::test(EditGato::class, ['record' => $gato->getKey()])->assertSuccessful();
});

it('allows gestora to manage gatos but not force-delete', function () {
    $gestora = actingAsGestora();
    $gato = Gato::factory()->create();

    expect($gestora->can('viewAny', Gato::class))->toBeTrue()
        ->and($gestora->can('create', Gato::class))->toBeTrue()
        ->and($gestora->can('update', $gato))->toBeTrue()
        ->and($gestora->can('delete', $gato))->toBeTrue()
        ->and($gestora->can('forceDelete', $gato))->toBeFalse();

    $this->get(GatoResource::getUrl('index'))->assertOk();
    $this->get(GatoResource::getUrl('create'))->assertOk();
    $this->get(GatoResource::getUrl('edit', ['record' => $gato]))->assertOk();

    Livewire::test(CreateGato::class)->assertSuccessful();
    Livewire::test(EditGato::class, ['record' => $gato->getKey()])->assertSuccessful();
});

it('allows alimentadora to view gatos and edit observaciones', function () {
    $alimentadora = actingAsAlimentadora();
    $gato = Gato::factory()->create([
        'codigo' => 'GAT-KEEP',
        'sexo' => Sexo::Macho,
        'observaciones' => 'Antes',
    ]);

    expect($alimentadora->can('viewAny', Gato::class))->toBeTrue()
        ->and($alimentadora->can('view', $gato))->toBeTrue()
        ->and($alimentadora->can('update', $gato))->toBeTrue()
        ->and($alimentadora->can('create', Gato::class))->toBeFalse()
        ->and($alimentadora->can('delete', $gato))->toBeFalse();

    $this->get(GatoResource::getUrl('index'))->assertOk();
    $this->get(GatoResource::getUrl('view', ['record' => $gato]))->assertOk();
    $this->get(GatoResource::getUrl('edit', ['record' => $gato]))->assertOk();
    $this->get(GatoResource::getUrl('create'))->assertForbidden();

    Livewire::test(ListGatos::class)->assertSuccessful();
    Livewire::test(ViewGato::class, ['record' => $gato->getKey()])->assertSuccessful();
    Livewire::test(CreateGato::class)->assertForbidden();

    Livewire::test(EditGato::class, ['record' => $gato->getKey()])
        ->assertSuccessful()
        ->assertFormFieldExists('observaciones')
        ->assertFormFieldExists('foto')
        ->fillForm([
            'codigo' => 'HACKED',
            'sexo' => Sexo::Hembra,
            'colonia_id' => $gato->colonia_id,
            'observaciones' => 'Nueva nota',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $gato->refresh();

    expect($gato->codigo)->toBe('GAT-KEEP')
        ->and($gato->sexo)->toBe(Sexo::Macho)
        ->and($gato->observaciones)->toBe('Nueva nota');
});
