<?php

namespace App\Filament\Resources\Incidencias\Tables;

use App\Enums\EstadoIncidencia;
use App\Enums\TipoIncidencia;
use App\Models\Incidencia;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use OccTherapist\AdvancedTableExportForFilament\Actions\TableExportBulkAction;
use OccTherapist\AdvancedTableExportForFilament\Actions\TableExportHeaderAction;

class IncidenciasTable
{
    public static function configure(Table $table, bool $forColoniaRelation = false): Table
    {
        return $table
            ->columns(self::columns($forColoniaRelation))
            ->defaultSort('fecha', 'desc')
            ->filters(self::filters($forColoniaRelation))
            ->headerActions(self::headerActions($forColoniaRelation))
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make(array_values(array_filter([
                    $forColoniaRelation ? null : TableExportBulkAction::make(),
                    DeleteBulkAction::make(),
                ]))),
            ]);
    }

    /**
     * @return list<Column>
     */
    private static function columns(bool $forColoniaRelation): array
    {
        $columns = [
            SpatieMediaLibraryImageColumn::make('fotos')
                ->label('Fotos')
                ->collection(Incidencia::FOTOS_COLLECTION)
                ->circular()
                ->stacked()
                ->limit(3),
            TextColumn::make('fecha')
                ->label('Fecha')
                ->date()
                ->sortable(),
            TextColumn::make('tipo')
                ->label('Tipo')
                ->badge()
                ->sortable(),
            TextColumn::make('estado')
                ->label('Estado')
                ->badge()
                ->sortable(),
        ];

        if (! $forColoniaRelation) {
            $columns[] = TextColumn::make('colonia.codigo')
                ->label('Colonia')
                ->searchable()
                ->sortable();
        }

        $columns[] = TextColumn::make('user.name')
            ->label('Registrada por')
            ->formatStateUsing(function (?string $state, Incidencia $record): string {
                return $record->user?->nombreCompleto ?: ($state ?? '-');
            })
            ->searchable();

        $columns[] = TextColumn::make('descripcion')
            ->label('Descripción')
            ->limit(40)
            ->toggleable();

        return $columns;
    }

    /**
     * @return list<BaseFilter>
     */
    private static function filters(bool $forColoniaRelation): array
    {
        $filters = [];

        if (! $forColoniaRelation) {
            $filters[] = SelectFilter::make('colonia_id')
                ->label('Colonia')
                ->relationship('colonia', 'nombre')
                ->searchable()
                ->preload();
        }

        $filters[] = SelectFilter::make('tipo')
            ->label('Tipo')
            ->options(TipoIncidencia::class);

        $filters[] = SelectFilter::make('estado')
            ->label('Estado')
            ->options(EstadoIncidencia::class);

        return $filters;
    }

    /**
     * @return list<Action>
     */
    private static function headerActions(bool $forColoniaRelation): array
    {
        if ($forColoniaRelation) {
            return [
                CreateAction::make(),
            ];
        }

        return [
            TableExportHeaderAction::make(),
        ];
    }
}
