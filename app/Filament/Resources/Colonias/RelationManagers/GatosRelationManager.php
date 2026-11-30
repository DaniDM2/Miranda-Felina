<?php

namespace App\Filament\Resources\Colonias\RelationManagers;

use App\Filament\Resources\Gatos\Schemas\GatoForm;
use App\Filament\Resources\Gatos\Tables\GatosTable;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class GatosRelationManager extends RelationManager
{
    protected static string $relationship = 'gatos';

    protected static ?string $title = 'Gatos';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        return GatoForm::configure($schema, hideColonia: true);
    }

    public function table(Table $table): Table
    {
        return GatosTable::configure($table, forColoniaRelation: true);
    }
}
