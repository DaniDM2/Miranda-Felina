<?php

namespace App\Filament\Resources\Incidencias;

use App\Filament\Resources\Incidencias\Pages\CreateIncidencia;
use App\Filament\Resources\Incidencias\Pages\EditIncidencia;
use App\Filament\Resources\Incidencias\Pages\ListIncidencias;
use App\Filament\Resources\Incidencias\Pages\ViewIncidencia;
use App\Filament\Resources\Incidencias\Schemas\IncidenciaForm;
use App\Filament\Resources\Incidencias\Schemas\IncidenciaInfolist;
use App\Filament\Resources\Incidencias\Tables\IncidenciasTable;
use App\Models\Incidencia;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class IncidenciaResource extends Resource
{
    protected static ?string $model = Incidencia::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static ?string $navigationLabel = 'Incidencias';

    protected static ?string $modelLabel = 'incidencia';

    protected static ?string $pluralModelLabel = 'incidencias';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return IncidenciaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return IncidenciaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IncidenciasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListIncidencias::route('/'),
            'create' => CreateIncidencia::route('/create'),
            'view' => ViewIncidencia::route('/{record}'),
            'edit' => EditIncidencia::route('/{record}/edit'),
        ];
    }
}
