<?php

namespace App\Filament\Resources\Incidencias\Schemas;

use App\Enums\EstadoIncidencia;
use App\Enums\TipoIncidencia;
use App\Models\Colonia;
use App\Models\Incidencia;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class IncidenciaForm
{
    public static function configure(Schema $schema, bool $hideColonia = false): Schema
    {
        return $schema
            ->components([
                Section::make('Incidencia')
                    ->schema(self::incidenciaFields($hideColonia))
                    ->columns(2),
                Section::make('Fotos')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('fotos')
                            ->label('Fotos')
                            ->collection(Incidencia::FOTOS_COLLECTION)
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
     * @return list<Field>
     */
    private static function incidenciaFields(bool $hideColonia): array
    {
        $fields = [
            DatePicker::make('fecha')
                ->label('Fecha')
                ->default(now())
                ->required()
                ->native(false),
            Select::make('tipo')
                ->label('Tipo')
                ->options(TipoIncidencia::class)
                ->native(false)
                ->required(),
            Select::make('estado')
                ->label('Estado')
                ->options(EstadoIncidencia::class)
                ->default(EstadoIncidencia::Abierta)
                ->native(false)
                ->required(),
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
                ->required();
        }

        $fields[] = Textarea::make('descripcion')
            ->label('Descripción')
            ->rows(4)
            ->columnSpanFull();

        return $fields;
    }
}
