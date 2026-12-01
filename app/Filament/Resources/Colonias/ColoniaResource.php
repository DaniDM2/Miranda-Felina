<?php

namespace App\Filament\Resources\Colonias;

use App\Filament\Resources\Colonias\Pages\CreateColonia;
use App\Filament\Resources\Colonias\Pages\EditColonia;
use App\Filament\Resources\Colonias\Pages\ListColonias;
use App\Filament\Resources\Colonias\Pages\ViewColonia;
use App\Filament\Resources\Colonias\RelationManagers\GatosRelationManager;
use App\Filament\Resources\Colonias\RelationManagers\IncidenciasRelationManager;
use App\Filament\Resources\Colonias\Schemas\ColoniaForm;
use App\Filament\Resources\Colonias\Schemas\ColoniaInfolist;
use App\Filament\Resources\Colonias\Tables\ColoniasTable;
use App\Models\Colonia;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ColoniaResource extends Resource
{
    protected static ?string $model = Colonia::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static ?string $navigationLabel = 'Colonias';

    protected static ?string $modelLabel = 'colonia';

    protected static ?string $pluralModelLabel = 'colonias';

    protected static ?string $recordTitleAttribute = 'nombre';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return ColoniaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ColoniaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ColoniasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            GatosRelationManager::class,
            IncidenciasRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListColonias::route('/'),
            'create' => CreateColonia::route('/create'),
            'view' => ViewColonia::route('/{record}'),
            'edit' => EditColonia::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
