<x-filament-widgets::widget>
    <x-filament::section :heading="$informe->titulo">
        <x-slot name="afterHeader">
            <div class="flex items-center gap-2">
                {{ $this->descargarCensoXlsxAction }}
                {{ $this->descargarCensoPdfAction }}
            </div>
        </x-slot>

        @include('filament.censo.tabla', ['informe' => $informe])
    </x-filament::section>

    <x-filament-actions::modals />
</x-filament-widgets::widget>
