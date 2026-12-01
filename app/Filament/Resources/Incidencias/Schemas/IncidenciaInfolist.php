<?php

namespace App\Filament\Resources\Incidencias\Schemas;

use App\Models\Incidencia;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class IncidenciaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Incidencia')
                    ->schema([
                        TextEntry::make('fecha')
                            ->label('Fecha')
                            ->date(),
                        TextEntry::make('tipo')
                            ->label('Tipo')
                            ->badge(),
                        TextEntry::make('estado')
                            ->label('Estado')
                            ->badge(),
                        TextEntry::make('colonia.codigo')
                            ->label('Colonia')
                            ->formatStateUsing(function (?string $state, Incidencia $record): string {
                                if ($record->colonia === null) {
                                    return '-';
                                }

                                return "{$record->colonia->codigo} — {$record->colonia->nombre}";
                            }),
                        TextEntry::make('user.nombreCompleto')
                            ->label('Registrada por')
                            ->placeholder('-'),
                        TextEntry::make('descripcion')
                            ->label('Descripción')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Fotos')
                    ->schema([
                        SpatieMediaLibraryImageEntry::make('fotos')
                            ->label('Fotos')
                            ->collection(Incidencia::FOTOS_COLLECTION)
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
