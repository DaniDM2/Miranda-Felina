<x-filament-widgets::widget>
    @once
    <style>
        .mapa-colonias {
            position: relative;
            z-index: 0;
            height: 32rem;
            width: 100%;
            overflow: hidden;
            border-radius: 0.75rem;
        }

        .mapa-colonias-popup {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            max-width: 16rem;
            font-size: 0.875rem;
            line-height: 1.25rem;
            overflow-wrap: anywhere;
        }

        .mapa-colonias-popup a {
            margin-top: 0.25rem;
            font-weight: 600;
            text-decoration: underline;
        }
    </style>

    <script>
        window.mapaColonias = function (markers, center, constraint) {
            const leafletCss = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            const leafletJs = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';

            const loadLeaflet = () => {
                if (window.L) {
                    return Promise.resolve();
                }

                if (! window.__mirandaLeaflet) {
                    window.__mirandaLeaflet = new Promise((resolve, reject) => {
                        if (! document.querySelector(`link[href="${leafletCss}"]`)) {
                            const link = document.createElement('link');
                            link.rel = 'stylesheet';
                            link.href = leafletCss;
                            link.integrity = 'sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=';
                            link.crossOrigin = '';
                            document.head.appendChild(link);
                        }

                        const script = document.createElement('script');
                        script.src = leafletJs;
                        script.integrity = 'sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=';
                        script.crossOrigin = '';
                        script.onload = () => resolve();
                        script.onerror = () => reject(new Error('No se pudo cargar Leaflet'));
                        document.head.appendChild(script);
                    });
                }

                return window.__mirandaLeaflet;
            };

            const popup = (marker) => {
                const container = document.createElement('div');
                container.className = 'mapa-colonias-popup';

                const nombre = document.createElement('strong');
                nombre.textContent = marker.nombre;

                const codigo = document.createElement('div');
                codigo.textContent = `Código: ${marker.codigo}`;

                const direccion = document.createElement('div');
                const textoDireccion = typeof marker.direccion === 'string' ? marker.direccion.trim() : '';
                direccion.textContent = `Dirección: ${textoDireccion !== '' ? textoDireccion : '—'}`;

                const enlace = document.createElement('a');
                enlace.href = marker.url;
                enlace.textContent = 'Ver detalles';

                container.append(nombre, codigo, direccion, enlace);

                return container;
            };

            return {
                map: null,

                boot() {
                    loadLeaflet()
                        .then(() => this.draw())
                        .catch(() => {});
                },

                draw() {
                    if (this.map || ! window.L) {
                        return;
                    }

                    const L = window.L;
                    const bounds = L.latLngBounds(
                        [constraint.south, constraint.west],
                        [constraint.north, constraint.east],
                    );

                    this.map = L.map(this.$el, {
                        maxBounds: bounds,
                        maxBoundsViscosity: 1,
                        maxZoom: constraint.maxZoom,
                    });

                    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: constraint.maxZoom,
                        attribution: '&copy; OpenStreetMap',
                    }).addTo(this.map);

                    let minZoom = constraint.minZoom;

                    try {
                        minZoom = Math.max(this.map.getBoundsZoom(bounds, false), constraint.minZoom);
                    } catch (error) {
                        minZoom = constraint.minZoom;
                    }

                    this.map.setMinZoom(minZoom);

                    markers.forEach((marker) => {
                        L.marker([marker.lat, marker.lng])
                            .addTo(this.map)
                            .bindPopup(popup(marker), { maxWidth: 280 });
                    });

                    if (markers.length === 0) {
                        this.map.setView([center.lat, center.lng], minZoom);
                    } else if (markers.length === 1) {
                        this.map.setView([markers[0].lat, markers[0].lng], Math.min(15, constraint.maxZoom));
                    } else {
                        this.map.fitBounds(L.latLngBounds(markers.map((marker) => [marker.lat, marker.lng])), {
                            padding: [32, 32],
                            maxZoom: 16,
                        });
                    }

                    this.$nextTick?.(() => this.map?.invalidateSize(false));
                },
            };
        };
    </script>
    @endonce

    <x-filament::section
        heading="Mapa de colonias"
        :description="count($markers) === 0 ? 'No hay colonias ubicadas.' : null"
    >
        <div
            id="mapa-colonias"
            wire:ignore
            x-data="mapaColonias(@js($markers), @js($center), @js($constraint))"
            x-init="boot()"
            class="mapa-colonias"
        ></div>
    </x-filament::section>
</x-filament-widgets::widget>
