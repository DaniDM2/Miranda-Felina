<?php

namespace App\Filament\Resources\Gatos\Schemas;

use App\Models\Gato;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GatoInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identidad')
                    ->schema([
                        TextEntry::make('codigo')
                            ->label('Código'),
                        TextEntry::make('colonia.codigo')
                            ->label('Colonia')
                            ->formatStateUsing(function (?string $state, Gato $record): string {
                                if ($record->colonia === null) {
                                    return '-';
                                }

                                return "{$record->colonia->codigo} — {$record->colonia->nombre}";
                            }),
                        TextEntry::make('sexo')
                            ->label('Sexo'),
                        IconEntry::make('esterilizado')
                            ->label('Esterilizado')
                            ->boolean(),
                        IconEntry::make('itinerante')
                            ->label('Itinerante')
                            ->boolean(),
                        IconEntry::make('cachorro')
                            ->label('Cachorro')
                            ->boolean(),
                    ])
                    ->columns(2),
                Section::make('Observaciones')
                    ->schema([
                        TextEntry::make('observaciones')
                            ->label('Observaciones')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),
                Section::make('Foto')
                    ->schema([
                        SpatieMediaLibraryImageEntry::make('foto')
                            ->label('Foto')
                            ->collection(Gato::FOTO_COLLECTION)
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
