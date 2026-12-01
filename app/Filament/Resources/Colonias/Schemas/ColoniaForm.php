<?php

namespace App\Filament\Resources\Colonias\Schemas;

use Afsakar\LeafletMapPicker\LeafletMapPicker;
use Afsakar\LeafletMapPicker\Support\CoordinateNormalizer;
use App\Enums\TipoCaseta;
use App\Models\Colonia;
use Closure;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ColoniaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identidad')
                    ->schema([
                        TextInput::make('nombre')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('codigo')
                            ->label('Código')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->validationMessages([
                                'unique' => 'Ya existe una colonia con este código.',
                            ])
                            ->maxLength(255),
                    ])
                    ->columns(2),
                Section::make('Caseta')
                    ->schema([
                        Toggle::make('tiene_caseta')
                            ->label('Tiene caseta')
                            ->default(false)
                            ->live()
                            ->afterStateUpdated(function (mixed $state, Set $set): void {
                                if (! $state) {
                                    $set('tipo_caseta', null);
                                }
                            }),
                        Select::make('tipo_caseta')
                            ->label('Tipo de caseta')
                            ->options(TipoCaseta::class)
                            ->native(false)
                            ->visible(fn (Get $get): bool => (bool) $get('tiene_caseta'))
                            ->required(fn (Get $get): bool => (bool) $get('tiene_caseta'))
                            ->dehydrateStateUsing(function (mixed $state, Get $get): ?TipoCaseta {
                                if (! $get('tiene_caseta')) {
                                    return null;
                                }

                                return $state instanceof TipoCaseta
                                    ? $state
                                    : TipoCaseta::tryFrom((string) $state);
                            }),
                    ])
                    ->columns(2),
                Section::make('Ubicación')
                    ->schema([
                        TextInput::make('direccion')
                            ->label('Dirección')
                            ->required()
                            ->columnSpanFull(),
                        LeafletMapPicker::make('ubicacion')
                            ->label('Ubicación')
                            ->required()
                            ->defaultLocation([
                                'lat' => Colonia::DEFAULT_LATITUD,
                                'lng' => Colonia::DEFAULT_LONGITUD,
                            ])
                            ->defaultZoom(14)
                            ->draggable()
                            ->clickable()
                            ->showCoordinateInputs()
                            ->tileProvider('openstreetmap')
                            ->hideTileControl()
                            ->geocoderEndpoint(Colonia::nominatimEndpoint())
                            ->rule(function (): Closure {
                                return function (string $attribute, mixed $value, Closure $fail): void {
                                    $coords = CoordinateNormalizer::normalize($value);

                                    if ($coords === null) {
                                        return;
                                    }

                                    if (! Colonia::containsCoordinates($coords['lat'], $coords['lng'])) {
                                        $fail('La ubicación debe estar dentro del municipio de Miranda de Ebro.');
                                    }
                                };
                            })
                            ->columnSpanFull(),
                    ]),
                Section::make('Censo')
                    ->schema(self::censoInputs())
                    ->columns(2),
                Section::make('Características')
                    ->schema([
                        Textarea::make('caracteristicas')
                            ->label('Características')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
                Section::make('Fotos')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('fotos')
                            ->label('Fotos')
                            ->collection(Colonia::FOTOS_COLLECTION)
                            ->disk('public')
                            ->image()
                            ->multiple()
                            ->maxFiles(10)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                            ->maxSize(5120)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    /**
     * @return list<TextInput>
     */
    private static function censoInputs(): array
    {
        $fields = [
            'machos_esterilizados' => 'Machos esterilizados',
            'machos_enteros' => 'Machos enteros',
            'hembras_esterilizadas' => 'Hembras esterilizadas',
            'hembras_enteras' => 'Hembras enteras',
            'itinerantes' => 'Itinerantes',
            'sexo_desconocido' => 'Sexo desconocido',
            'cachorros' => 'Cachorros',
        ];

        $inputs = [];

        foreach ($fields as $name => $label) {
            $inputs[] = TextInput::make($name)
                ->label($label)
                ->numeric()
                ->integer()
                ->minValue(0)
                ->default(0)
                ->required();
        }

        return $inputs;
    }
}
