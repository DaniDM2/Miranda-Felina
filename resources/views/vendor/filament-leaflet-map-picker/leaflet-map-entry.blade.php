@php
    $id = $getId();
    $statePath = $getStatePath();
    $normalizedState = $getNormalizedState();
@endphp

@include('filament.colonias.constrain-leaflet-to-miranda')

<x-dynamic-component
    :component="$getEntryWrapperView()"
    :entry="$entry"
>
    <div
        wire:ignore
        x-load
        x-load-css="[@js(\Filament\Support\Facades\FilamentAsset::getStyleHref('leaflet-map-picker', 'afsakar/filament-leaflet-map-picker'))]"
        x-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('leaflet-map-picker-entry', 'afsakar/filament-leaflet-map-picker') }}"
        x-data="leafletMapEntry({
            location: {{ json_encode($normalizedState) }},
            config: {
                defaultZoom: {{ $getDefaultZoom() }},
                defaultLocation: {{ json_encode($getDefaultLocation()) }},
                tileProvider: '{{ $getTileProvider() }}',
                showTileControl: {{ $getShowTileControl() ? 'true' : 'false' }},
                customMarker: {{ $getCustomMarker() ? json_encode($getCustomMarker()) : 'null' }},
                customTiles: {{ json_encode($getCustomTiles()) }},
                markerIconPath: '{{ $getMarkerIconPath() }}',
                markerShadowPath: '{{ $getMarkerShadowPath() }}',
                map_type_text: @js(__('filament-leaflet-map-picker::leaflet-map-picker.map_type'))
            }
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
        </div>
    </div>
</x-dynamic-component>
