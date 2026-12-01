<?php

use App\Enums\EstadoIncidencia;
use App\Enums\TipoIncidencia;
use App\Filament\Resources\Colonias\Pages\ViewColonia;
use App\Filament\Resources\Colonias\RelationManagers\IncidenciasRelationManager;
use App\Filament\Resources\Incidencias\Pages\CreateIncidencia;
use App\Filament\Resources\Incidencias\Pages\EditIncidencia;
use App\Models\Colonia;
use App\Models\Incidencia;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

function incidenciaForm(Colonia $colonia, array $overrides = []): array
{
    return [
        'colonia_id' => $colonia->id,
        'fecha' => '2026-11-15',
        'tipo' => TipoIncidencia::Salud,
        'estado' => EstadoIncidencia::Abierta,
        'descripcion' => 'Descripción de prueba',
        ...$overrides,
    ];
}

function incidenciaPlaceholderJpeg(string $nombre = 'INC'): string
{
    $path = sys_get_temp_dir()."/{$nombre}.jpg";
    $image = imagecreatetruecolor(20, 20);
    $color = imagecolorallocate($image, 80, 120, 40);
    imagefilledrectangle($image, 0, 0, 19, 19, $color);
    imagejpeg($image, $path, 80);
    imagedestroy($image);

    return $path;
}

it('fills incidencias from the factory', function () {
    $incidencia = Incidencia::factory()->create();

    expect($incidencia->colonia)->toBeInstanceOf(Colonia::class)
        ->and($incidencia->user)->toBeInstanceOf(User::class)
        ->and($incidencia->tipo)->toBeInstanceOf(TipoIncidencia::class)
        ->and($incidencia->estado)->toBeInstanceOf(EstadoIncidencia::class)
        ->and($incidencia->fecha)->not->toBeNull();
});

it('belongs to a colonia and a user', function () {
    $colonia = Colonia::factory()->create();
    $user = User::factory()->create();
    $incidencia = Incidencia::factory()->create([
        'colonia_id' => $colonia->id,
        'user_id' => $user->id,
    ]);

    expect($incidencia->colonia->is($colonia))->toBeTrue()
        ->and($incidencia->user->is($user))->toBeTrue()
        ->and($colonia->incidencias()->pluck('id'))->toContain($incidencia->id)
        ->and($user->incidencias()->pluck('id'))->toContain($incidencia->id);
});

it('seeds example incidencias with photos', function () {
    Storage::fake('public');

    $this->seed();

    $this->assertDatabaseHas('incidencias', [
        'tipo' => TipoIncidencia::Salud->value,
        'estado' => EstadoIncidencia::EnCurso->value,
    ]);
    $this->assertDatabaseHas('incidencias', [
        'tipo' => TipoIncidencia::Vandalismo->value,
        'estado' => EstadoIncidencia::Resuelta->value,
    ]);

    $conFoto = Incidencia::query()
        ->where('tipo', TipoIncidencia::Salud)
        ->first();
    $sinFoto = Incidencia::query()
        ->where('tipo', TipoIncidencia::Alimentacion)
        ->first();

    expect($conFoto)->not->toBeNull()
        ->and($conFoto->hasMedia(Incidencia::FOTOS_COLLECTION))->toBeTrue()
        ->and($sinFoto)->not->toBeNull()
        ->and($sinFoto->hasMedia(Incidencia::FOTOS_COLLECTION))->toBeFalse();
});

it('attaches optional photos', function () {
    Storage::fake('public');

    $incidencia = Incidencia::factory()->create();
    $incidencia->addMedia(incidenciaPlaceholderJpeg('INC-FOTO'))
        ->toMediaCollection(Incidencia::FOTOS_COLLECTION);

    expect($incidencia->hasMedia(Incidencia::FOTOS_COLLECTION))->toBeTrue();
});

it('includes incidencia fields on the create page', function () {
    actingAsAdmin();

    Livewire::test(CreateIncidencia::class)
        ->assertSuccessful()
        ->assertFormFieldExists('fecha')
        ->assertFormFieldExists('tipo')
        ->assertFormFieldExists('estado')
        ->assertFormFieldExists('colonia_id')
        ->assertFormFieldExists('descripcion')
        ->assertFormFieldExists('fotos');
});

it('creates an incidencia linked to a colonia and stamps the author', function () {
    $colonia = Colonia::factory()->create();
    $admin = actingAsAdmin();

    Livewire::test(CreateIncidencia::class)
        ->fillForm(incidenciaForm($colonia, [
            'tipo' => TipoIncidencia::Conflicto,
            'estado' => EstadoIncidencia::EnCurso,
        ]))
        ->call('create')
        ->assertHasNoFormErrors();

    $incidencia = Incidencia::query()->where('descripcion', 'Descripción de prueba')->first();

    expect($incidencia)->not->toBeNull()
        ->and($incidencia->colonia_id)->toBe($colonia->id)
        ->and($incidencia->user_id)->toBe($admin->id)
        ->and($incidencia->tipo)->toBe(TipoIncidencia::Conflicto)
        ->and($incidencia->estado)->toBe(EstadoIncidencia::EnCurso);
});

it('ignores a tampered user_id on create', function () {
    $colonia = Colonia::factory()->create();
    $otro = User::factory()->create();
    $admin = actingAsAdmin();

    Livewire::test(CreateIncidencia::class)
        ->fillForm(incidenciaForm($colonia, [
            'user_id' => $otro->id,
        ]))
        ->call('create')
        ->assertHasNoFormErrors();

    $incidencia = Incidencia::query()->where('descripcion', 'Descripción de prueba')->first();

    expect($incidencia)->not->toBeNull()
        ->and($incidencia->user_id)->toBe($admin->id);
});

it('does not change the author on update', function () {
    $autor = User::factory()->create();
    $incidencia = Incidencia::factory()->create([
        'user_id' => $autor->id,
        'descripcion' => 'Antes',
    ]);
    $admin = actingAsAdmin();

    Livewire::test(EditIncidencia::class, ['record' => $incidencia->getKey()])
        ->fillForm(incidenciaForm($incidencia->colonia, [
            'descripcion' => 'Después',
            'estado' => EstadoIncidencia::Resuelta,
            'user_id' => $admin->id,
        ]))
        ->call('save')
        ->assertHasNoFormErrors();

    $incidencia->refresh();

    expect($incidencia->descripcion)->toBe('Después')
        ->and($incidencia->estado)->toBe(EstadoIncidencia::Resuelta)
        ->and($incidencia->user_id)->toBe($autor->id);
});

it('lists incidencias on the colonia relation manager', function () {
    $colonia = Colonia::factory()->create();
    $incidencia = Incidencia::factory()->create([
        'colonia_id' => $colonia->id,
        'descripcion' => 'En el RM',
    ]);
    actingAsAdmin();

    Livewire::test(IncidenciasRelationManager::class, [
        'ownerRecord' => $colonia,
        'pageClass' => ViewColonia::class,
    ])
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$incidencia]);
});
