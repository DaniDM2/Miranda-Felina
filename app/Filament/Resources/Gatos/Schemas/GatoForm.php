<?php

namespace App\Filament\Resources\Gatos\Schemas;

use App\Enums\Sexo;
use App\Models\Colonia;
use App\Models\Gato;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class GatoForm
{
    public static function configure(Schema $schema, bool $hideColonia = false): Schema
    {
        return $schema
            ->components([
                Section::make('Identidad')
                    ->schema(self::identidadFields($hideColonia))
                    ->columns(2),
                Section::make('Observaciones')
                    ->schema([
                        Textarea::make('observaciones')
                            ->label('Observaciones')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
                Section::make('Foto')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('foto')
                            ->label('Foto')
                            ->collection(Gato::FOTO_COLLECTION)
                            ->disk('public')
                            ->image()
                            ->maxFiles(1)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                            ->maxSize(5120)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    /**
     * @return list<Field>
     */
    private static function identidadFields(bool $hideColonia): array
    {
        $bloquearIdentidad = fn (): bool => ! Gato::userCanEditIdentidad();

        $fields = [
            TextInput::make('codigo')
                ->label('Código')
                ->required()
                ->unique(ignoreRecord: true)
                ->validationMessages([
                    'unique' => 'Ya existe un gato con este código.',
                ])
                ->maxLength(255)
                ->disabled($bloquearIdentidad),
        ];

        if (! $hideColonia) {
            $fields[] = Select::make('colonia_id')
                ->label('Colonia')
                ->relationship('colonia', 'nombre')
                ->getOptionLabelFromRecordUsing(
                    fn (Colonia $record): string => "{$record->codigo} — {$record->nombre}",
                )
                ->searchable()
                ->preload()
                ->required()
                ->disabled($bloquearIdentidad);
        }

        $fields[] = Select::make('sexo')
            ->label('Sexo')
            ->options(Sexo::class)
            ->native(false)
            ->required()
            ->live()
            ->afterStateUpdated(function (mixed $state, Set $set): void {
                if (self::sexoEsDesconocido($state)) {
                    $set('esterilizado', false);
                }
            })
            ->disabled($bloquearIdentidad);

        $fields[] = Toggle::make('esterilizado')
            ->label('Esterilizado')
            ->default(false)
            ->disabled(fn (Get $get): bool => ! Gato::userCanEditIdentidad() || self::sexoEsDesconocido($get('sexo')))
            ->dehydrated(fn (): bool => Gato::userCanEditIdentidad())
            ->dehydrateStateUsing(
                fn (mixed $state, Get $get): bool => self::sexoEsDesconocido($get('sexo')) ? false : (bool) $state,
            );

        $fields[] = Toggle::make('itinerante')
            ->label('Itinerante')
            ->default(false)
            ->disabled($bloquearIdentidad);

        $fields[] = Toggle::make('cachorro')
            ->label('Cachorro')
            ->default(false)
            ->disabled($bloquearIdentidad);

        return $fields;
    }

    private static function sexoEsDesconocido(mixed $sexo): bool
    {
        if ($sexo instanceof Sexo) {
            return $sexo === Sexo::Desconocido;
        }

        return $sexo === Sexo::Desconocido->value;
    }
}
