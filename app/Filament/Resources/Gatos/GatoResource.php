<?php

namespace App\Filament\Resources\Gatos;

use App\Filament\Resources\Gatos\Pages\CreateGato;
use App\Filament\Resources\Gatos\Pages\EditGato;
use App\Filament\Resources\Gatos\Pages\ListGatos;
use App\Filament\Resources\Gatos\Pages\ViewGato;
use App\Filament\Resources\Gatos\Schemas\GatoForm;
use App\Filament\Resources\Gatos\Schemas\GatoInfolist;
use App\Filament\Resources\Gatos\Tables\GatosTable;
use App\Models\Gato;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GatoResource extends Resource
{
    protected static ?string $model = Gato::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static ?string $navigationLabel = 'Gatos';

    protected static ?string $modelLabel = 'gato';

    protected static ?string $pluralModelLabel = 'gatos';

    protected static ?string $recordTitleAttribute = 'codigo';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return GatoForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return GatoInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GatosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGatos::route('/'),
            'create' => CreateGato::route('/create'),
            'view' => ViewGato::route('/{record}'),
            'edit' => EditGato::route('/{record}/edit'),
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
