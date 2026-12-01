<?php

namespace App\Filament\Resources\Colonias\Schemas;

use Afsakar\LeafletMapPicker\LeafletMapPickerEntry;
use App\Models\Colonia;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ColoniaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identidad')
                    ->schema([
                        TextEntry::make('nombre')
                            ->label('Nombre'),
                        TextEntry::make('codigo')
                            ->label('Código'),
                    ])
                    ->columns(2),
                Section::make('Caseta')
                    ->schema([
                        IconEntry::make('tiene_caseta')
                            ->label('Tiene caseta')
                            ->boolean(),
                        TextEntry::make('tipo_caseta')
                            ->label('Tipo de caseta')
                            ->placeholder('-'),
                    ])
                    ->columns(2),
                Section::make('Ubicación')
                    ->schema([
                        TextEntry::make('direccion')
                            ->label('Dirección')
                            ->columnSpanFull(),
                        LeafletMapPickerEntry::make('ubicacion')
                            ->label('Ubicación')
                            ->defaultLocation([
                                'lat' => Colonia::DEFAULT_LATITUD,
                                'lng' => Colonia::DEFAULT_LONGITUD,
                            ])
                            ->defaultZoom(14)
                            ->tileProvider('openstreetmap')
                            ->hideTileControl()
                            ->columnSpanFull(),
                    ]),
                Section::make('Censo')
                    ->schema([
                        TextEntry::make('machos_esterilizados')
                            ->label('Machos esterilizados'),
                        TextEntry::make('machos_enteros')
                            ->label('Machos enteros'),
                        TextEntry::make('hembras_esterilizadas')
                            ->label('Hembras esterilizadas'),
                        TextEntry::make('hembras_enteras')
                            ->label('Hembras enteras'),
                        TextEntry::make('itinerantes')
                            ->label('Itinerantes'),
                        TextEntry::make('sexo_desconocido')
                            ->label('Sexo desconocido'),
                        TextEntry::make('cachorros')
                            ->label('Cachorros'),
                    ])
                    ->columns(2),
                Section::make('Características')
                    ->schema([
                        TextEntry::make('caracteristicas')
                            ->label('Características')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),
                Section::make('Fotos')
                    ->schema([
                        SpatieMediaLibraryImageEntry::make('fotos')
                            ->label('Fotos')
                            ->collection(Colonia::FOTOS_COLLECTION)
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
