<?php

use App\Filament\Resources\Colonias\ColoniaResource;
use App\Filament\Resources\Colonias\Pages\CreateColonia;
use App\Filament\Resources\Colonias\Pages\EditColonia;
use App\Filament\Resources\Colonias\Pages\ListColonias;
use App\Filament\Resources\Colonias\Pages\ViewColonia;
use App\Models\Colonia;
use Livewire\Livewire;

it('allows the admin to manage colonias', function () {
    $admin = actingAsAdmin();
    $colonia = Colonia::factory()->create();

    expect($admin->can('viewAny', Colonia::class))->toBeTrue()
        ->and($admin->can('create', Colonia::class))->toBeTrue()
        ->and($admin->can('update', $colonia))->toBeTrue()
        ->and($admin->can('delete', $colonia))->toBeTrue();

    $this->get(ColoniaResource::getUrl('index'))->assertOk();
    $this->get(ColoniaResource::getUrl('create'))->assertOk();
    $this->get(ColoniaResource::getUrl('view', ['record' => $colonia]))->assertOk();
    $this->get(ColoniaResource::getUrl('edit', ['record' => $colonia]))->assertOk();

    Livewire::test(ListColonias::class)->assertSuccessful();
    Livewire::test(CreateColonia::class)->assertSuccessful();
    Livewire::test(ViewColonia::class, ['record' => $colonia->getKey()])->assertSuccessful();
    Livewire::test(EditColonia::class, ['record' => $colonia->getKey()])->assertSuccessful();
});

it('allows gestora to manage colonias', function () {
    $gestora = actingAsGestora();
    $colonia = Colonia::factory()->create();

    expect($gestora->can('viewAny', Colonia::class))->toBeTrue()
        ->and($gestora->can('create', Colonia::class))->toBeTrue()
        ->and($gestora->can('update', $colonia))->toBeTrue()
        ->and($gestora->can('delete', $colonia))->toBeTrue()
        ->and($gestora->can('forceDelete', $colonia))->toBeFalse();

    $this->get(ColoniaResource::getUrl('index'))->assertOk();
    $this->get(ColoniaResource::getUrl('create'))->assertOk();
    $this->get(ColoniaResource::getUrl('edit', ['record' => $colonia]))->assertOk();

    Livewire::test(CreateColonia::class)->assertSuccessful();
    Livewire::test(EditColonia::class, ['record' => $colonia->getKey()])->assertSuccessful();
});

it('allows alimentadora to view colonias but not mutate them', function () {
    $alimentadora = actingAsAlimentadora();
    $colonia = Colonia::factory()->create();

    expect($alimentadora->can('viewAny', Colonia::class))->toBeTrue()
        ->and($alimentadora->can('view', $colonia))->toBeTrue()
        ->and($alimentadora->can('create', Colonia::class))->toBeFalse()
        ->and($alimentadora->can('update', $colonia))->toBeFalse()
        ->and($alimentadora->can('delete', $colonia))->toBeFalse();

    $this->get(ColoniaResource::getUrl('index'))->assertOk();
    $this->get(ColoniaResource::getUrl('view', ['record' => $colonia]))->assertOk();
    $this->get(ColoniaResource::getUrl('create'))->assertForbidden();
    $this->get(ColoniaResource::getUrl('edit', ['record' => $colonia]))->assertForbidden();

    Livewire::test(ListColonias::class)->assertSuccessful();
    Livewire::test(ViewColonia::class, ['record' => $colonia->getKey()])->assertSuccessful();
    Livewire::test(CreateColonia::class)->assertForbidden();
    Livewire::test(EditColonia::class, ['record' => $colonia->getKey()])->assertForbidden();
});
