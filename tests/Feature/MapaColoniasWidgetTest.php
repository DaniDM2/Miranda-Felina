<?php

use App\Filament\Resources\Colonias\ColoniaResource;
use App\Filament\Widgets\MapaColonias;
use App\Models\Colonia;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;

it('shows colony markers with a link to the detail view', function () {
    actingAsAlimentadora();

    $colonia = Colonia::factory()->create([
        'nombre' => 'Colonia Centro',
        'codigo' => 'COL-MAPA',
        'direccion' => 'Calle Mayor 1, Miranda de Ebro',
        'latitud' => 42.6863,
        'longitud' => -2.947,
    ]);

    $url = ColoniaResource::getUrl('view', ['record' => $colonia]);
    $encodedUrl = substr(json_encode(substr(json_encode($url), 1, -1)), 1, -1);

    Livewire::test(MapaColonias::class)
        ->assertSuccessful()
        ->assertSee('Mapa de colonias')
        ->assertSee('Colonia Centro')
        ->assertSee('COL-MAPA')
        ->assertSee('Calle Mayor 1, Miranda de Ebro')
        ->assertSee('Ver detalles')
        ->assertSee($encodedUrl, false);

    $this->get('/admin')
        ->assertOk()
        ->assertSee('Mapa de colonias')
        ->assertSee('mapa-colonias')
        ->assertSee('Colonia Centro')
        ->assertSee($encodedUrl, false);
});

it('omits soft deleted colonies and colonies without coordinates', function () {
    actingAsAlimentadora();

    $borrada = Colonia::factory()->create([
        'nombre' => 'Colonia Borrada',
        'codigo' => 'COL-DEL',
    ]);
    $borrada->delete();

    Schema::table('colonias', function ($table): void {
        $table->decimal('latitud', 10, 7)->nullable()->change();
        $table->decimal('longitud', 10, 7)->nullable()->change();
    });

    $sinCoordenadas = Colonia::factory()->create([
        'nombre' => 'Colonia Sin Mapa',
        'codigo' => 'COL-NULL',
    ]);
    $sinCoordenadas->forceFill([
        'latitud' => null,
        'longitud' => null,
    ])->save();

    Livewire::test(MapaColonias::class)
        ->assertSuccessful()
        ->assertSee('No hay colonias ubicadas.')
        ->assertDontSee('Colonia Borrada')
        ->assertDontSee('COL-DEL')
        ->assertDontSee('Colonia Sin Mapa')
        ->assertDontSee('COL-NULL');
});
