<?php

namespace App\Filament\Resources\Gatos\Tables;

use App\Enums\Sexo;
use App\Models\Gato;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Livewire\Component;

class GatosTable
{
    public static function configure(Table $table, bool $forColoniaRelation = false): Table
    {
        $bulkActions = [
            self::notificarCenso(DeleteBulkAction::make(), $forColoniaRelation),
            self::notificarCenso(RestoreBulkAction::make(), $forColoniaRelation),
        ];

        if (! $forColoniaRelation) {
            $bulkActions[] = ForceDeleteBulkAction::make();
        }

        return $table
            ->columns(self::columns($forColoniaRelation))
            ->defaultSort('codigo')
            ->filters(self::filters($forColoniaRelation))
            ->headerActions(self::headerActions($forColoniaRelation))
            ->recordActions([
                ViewAction::make(),
                self::notificarCenso(
                    EditAction::make()
                        ->mutateFormDataUsing(fn (array $data): array => Gato::formDataAllowedFor($data)),
                    $forColoniaRelation,
                ),
                self::notificarCenso(DeleteAction::make(), $forColoniaRelation),
            ])
            ->toolbarActions([
                BulkActionGroup::make($bulkActions),
            ]);
    }

    /**
     * @return list<Column>
     */
    private static function columns(bool $forColoniaRelation): array
    {
        $columns = [
            SpatieMediaLibraryImageColumn::make('foto')
                ->label('Foto')
                ->collection(Gato::FOTO_COLLECTION)
                ->circular(),
            TextColumn::make('codigo')
                ->label('Código')
                ->searchable()
                ->sortable(),
        ];

        if (! $forColoniaRelation) {
            $columns[] = TextColumn::make('colonia.codigo')
                ->label('Colonia')
                ->searchable()
                ->sortable();
        }

        $columns[] = TextColumn::make('sexo')
            ->label('Sexo')
            ->badge()
            ->sortable();

        $columns[] = IconColumn::make('esterilizado')
            ->label('Esterilizado')
            ->boolean();

        $columns[] = IconColumn::make('itinerante')
            ->label('Itinerante')
            ->boolean()
            ->toggleable(isToggledHiddenByDefault: true);

        $columns[] = IconColumn::make('cachorro')
            ->label('Cachorro')
            ->boolean()
            ->toggleable(isToggledHiddenByDefault: true);

        $columns[] = TextColumn::make('created_at')
            ->label('Creado')
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true);

        $columns[] = TextColumn::make('updated_at')
            ->label('Actualizado')
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true);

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

        $filters[] = SelectFilter::make('sexo')
            ->label('Sexo')
            ->options(Sexo::class);

        $filters[] = TrashedFilter::make();

        return $filters;
    }

    /**
     * @return list<Action>
     */
    private static function headerActions(bool $forColoniaRelation): array
    {
        if (! $forColoniaRelation) {
            return [];
        }

        return [
            self::notificarCenso(CreateAction::make(), true),
        ];
    }

    private static function notificarCenso(Action $action, bool $forColoniaRelation): Action
    {
        if (! $forColoniaRelation) {
            return $action;
        }

        return $action->after(
            fn (Component $livewire) => $livewire->dispatch('colonia-censo-actualizado'),
        );
    }
}
