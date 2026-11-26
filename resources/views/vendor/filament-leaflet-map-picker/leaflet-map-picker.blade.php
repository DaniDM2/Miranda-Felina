@include('filament.colonias.constrain-leaflet-to-miranda')

<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div
        wire:ignore
        x-load
        x-load-css="[@js(\Filament\Support\Facades\FilamentAsset::getStyleHref('leaflet-map-picker', 'afsakar/filament-leaflet-map-picker'))]"
        x-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('leaflet-map-picker', 'afsakar/filament-leaflet-map-picker') }}"
        x-data="leafletMapPicker({
            location: $wire.$entangle('{{ $getStatePath() }}'),
            config: {{ $getMapConfig() }},
            @if($getCustomMarker())
                customMarker: {{ json_encode($getCustomMarker()) }},
            @endif
        })"
        x-init="constrainLeafletToMiranda($el, @js(\App\Models\Colonia::mapConstraint()))"
        x-ignore
    >
        <div class="relative w-full mx-auto rounded-lg overflow-hidden shadow bg-gray-50 dark:bg-gray-700">
            <div
                x-ref="mapContainer"
                class="leaflet-map-picker w-full relative"
                style="height: {{ $getHeight() }}; z-index: 1;"
            ></div>

            @if ($getShowCoordinateInputs())
                <div class="grid grid-cols-1 gap-4 border-t border-gray-200 bg-gray-50 p-4 dark:border-gray-600 dark:bg-gray-700 sm:grid-cols-2">
                    <div>
                        <label for="{{ $field->getId() }}-latitude" class="fi-fo-field-label-content text-sm font-medium">
                            {{ __('filament-leaflet-map-picker::leaflet-map-picker.latitude') }}
                        </label>
                        <x-filament::input.wrapper class="mt-1">
                            <x-filament::input
                                id="{{ $field->getId() }}-latitude"
                                type="number"
                                step="any"
                                inputmode="decimal"
                                x-model="coordinateInputs.lat"
                                x-on:change="syncCoordinatesFromInputs()"
                                :disabled="$field->isDisabled()"
                                :readonly="$field->isReadOnly()"
                            />
                        </x-filament::input.wrapper>
                    </div>

                    <div>
                        <label for="{{ $field->getId() }}-longitude" class="fi-fo-field-label-content text-sm font-medium">
                            {{ __('filament-leaflet-map-picker::leaflet-map-picker.longitude') }}
                        </label>
                        <x-filament::input.wrapper class="mt-1">
                            <x-filament::input
                                id="{{ $field->getId() }}-longitude"
                                type="number"
                                step="any"
                                inputmode="decimal"
                                x-model="coordinateInputs.lng"
                                x-on:change="syncCoordinatesFromInputs()"
                                :disabled="$field->isDisabled()"
                                :readonly="$field->isReadOnly()"
                            />
                        </x-filament::input.wrapper>
                    </div>
                </div>
            @else
            <div class="p-4 bg-gray-50 border-t border-gray-200 dark:bg-gray-700 dark:border-gray-600" x-show="lat !== null && lng !== null">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-2 dark:text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <p class="text-sm text-gray-700 dark:text-gray-200">
                        {{ __('filament-leaflet-map-picker::leaflet-map-picker.selected_locations') }}
                        <span class="font-medium" x-text="lat !== null ? lat.toFixed(6) : ''"></span>,
                        <span class="font-medium" x-text="lng !== null ? lng.toFixed(6) : ''"></span>
                    </p>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-dynamic-component>
