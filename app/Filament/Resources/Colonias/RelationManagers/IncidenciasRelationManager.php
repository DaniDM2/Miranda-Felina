<?php

namespace App\Filament\Resources\Colonias\RelationManagers;

use App\Filament\Resources\Incidencias\Schemas\IncidenciaForm;
use App\Filament\Resources\Incidencias\Tables\IncidenciasTable;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class IncidenciasRelationManager extends RelationManager
{
    protected static string $relationship = 'incidencias';

    protected static ?string $title = 'Incidencias';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        return IncidenciaForm::configure($schema, hideColonia: true);
    }

    public function table(Table $table): Table
    {
        return IncidenciasTable::configure($table, forColoniaRelation: true);
    }
}
