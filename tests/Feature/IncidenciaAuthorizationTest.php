<?php

use App\Enums\EstadoIncidencia;
use App\Enums\TipoIncidencia;
use App\Filament\Resources\Incidencias\IncidenciaResource;
use App\Filament\Resources\Incidencias\Pages\CreateIncidencia;
use App\Filament\Resources\Incidencias\Pages\EditIncidencia;
use App\Filament\Resources\Incidencias\Pages\ListIncidencias;
use App\Filament\Resources\Incidencias\Pages\ViewIncidencia;
use App\Models\Colonia;
use App\Models\Incidencia;
use Livewire\Livewire;

it('allows the admin to manage incidencias', function () {
    $admin = actingAsAdmin();
    $incidencia = Incidencia::factory()->create();

    expect($admin->can('viewAny', Incidencia::class))->toBeTrue()
        ->and($admin->can('create', Incidencia::class))->toBeTrue()
        ->and($admin->can('update', $incidencia))->toBeTrue()
        ->and($admin->can('delete', $incidencia))->toBeTrue();

    $this->get(IncidenciaResource::getUrl('index'))->assertOk();
    $this->get(IncidenciaResource::getUrl('create'))->assertOk();
    $this->get(IncidenciaResource::getUrl('view', ['record' => $incidencia]))->assertOk();
    $this->get(IncidenciaResource::getUrl('edit', ['record' => $incidencia]))->assertOk();

    Livewire::test(ListIncidencias::class)->assertSuccessful();
    Livewire::test(CreateIncidencia::class)->assertSuccessful();
    Livewire::test(ViewIncidencia::class, ['record' => $incidencia->getKey()])->assertSuccessful();
    Livewire::test(EditIncidencia::class, ['record' => $incidencia->getKey()])->assertSuccessful();
});

it('allows gestora to manage incidencias but not force-delete', function () {
    $gestora = actingAsGestora();
    $incidencia = Incidencia::factory()->create();

    expect($gestora->can('viewAny', Incidencia::class))->toBeTrue()
        ->and($gestora->can('create', Incidencia::class))->toBeTrue()
        ->and($gestora->can('update', $incidencia))->toBeTrue()
        ->and($gestora->can('delete', $incidencia))->toBeTrue()
        ->and($gestora->can('forceDelete', $incidencia))->toBeFalse();

    $this->get(IncidenciaResource::getUrl('index'))->assertOk();
    $this->get(IncidenciaResource::getUrl('create'))->assertOk();
    $this->get(IncidenciaResource::getUrl('edit', ['record' => $incidencia]))->assertOk();

    Livewire::test(CreateIncidencia::class)->assertSuccessful();
    Livewire::test(EditIncidencia::class, ['record' => $incidencia->getKey()])->assertSuccessful();
});

it('allows alimentadora to create incidencias but not edit them afterwards', function () {
    $alimentadora = actingAsAlimentadora();
    $colonia = Colonia::factory()->create();
    $incidencia = Incidencia::factory()->create([
        'colonia_id' => $colonia->id,
        'descripcion' => 'Original',
        'estado' => EstadoIncidencia::Abierta,
        'tipo' => TipoIncidencia::Salud,
    ]);

    expect($alimentadora->can('viewAny', Incidencia::class))->toBeTrue()
        ->and($alimentadora->can('view', $incidencia))->toBeTrue()
        ->and($alimentadora->can('create', Incidencia::class))->toBeTrue()
        ->and($alimentadora->can('update', $incidencia))->toBeFalse()
        ->and($alimentadora->can('delete', $incidencia))->toBeFalse();

    $this->get(IncidenciaResource::getUrl('index'))->assertOk();
    $this->get(IncidenciaResource::getUrl('create'))->assertOk();
    $this->get(IncidenciaResource::getUrl('view', ['record' => $incidencia]))->assertOk();
    $this->get(IncidenciaResource::getUrl('edit', ['record' => $incidencia]))->assertForbidden();

    Livewire::test(ListIncidencias::class)->assertSuccessful();
    Livewire::test(ViewIncidencia::class, ['record' => $incidencia->getKey()])->assertSuccessful();
    Livewire::test(EditIncidencia::class, ['record' => $incidencia->getKey()])->assertForbidden();

    Livewire::test(CreateIncidencia::class)
        ->assertSuccessful()
        ->assertFormFieldExists('fotos')
        ->fillForm([
            'colonia_id' => $colonia->id,
            'fecha' => '2026-11-18',
            'tipo' => TipoIncidencia::Alimentacion,
            'estado' => EstadoIncidencia::Abierta,
            'descripcion' => 'Creada por alimentadora',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $creada = Incidencia::query()->where('descripcion', 'Creada por alimentadora')->first();

    expect($creada)->not->toBeNull()
        ->and($creada->user_id)->toBe($alimentadora->id)
        ->and($creada->colonia_id)->toBe($colonia->id);
});
