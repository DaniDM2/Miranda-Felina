@once
    <script>
        window.constrainLeafletToMiranda = function (el, constraint) {
            const stack = el._x_dataStack ?? [];
            const component = stack.find((data) => data?.map) ?? stack[0];

            if (!component) {
                return;
            }

            const south = constraint.south;
            const north = constraint.north;
            const west = constraint.west;
            const east = constraint.east;
            const leafletBounds = [
                [south, west],
                [north, east],
            ];

            const isInside = (lat, lng) =>
                Number.isFinite(lat) &&
                Number.isFinite(lng) &&
                lat >= south &&
                lat <= north &&
                lng >= west &&
                lng <= east;

            const removeMapButton = (map, selector) => {
                map.getContainer()
                    ?.querySelector(selector)
                    ?.closest('.leaflet-control')
                    ?.remove();
            };

            const applyConstraint = (map) => {
                if (!map) {
                    return;
                }

                map.attributionControl?.setPrefix(false);
                removeMapButton(map, '.location-button');
                removeMapButton(map, '.search-button');

                map.options.maxBoundsViscosity = 1.0;
                map.setMaxBounds(leafletBounds);
                map.setMaxZoom(constraint.maxZoom);

                let minZoom = constraint.minZoom;
                try {
                    minZoom = Math.max(map.getBoundsZoom(leafletBounds, false), constraint.minZoom);
                } catch (error) {
                    minZoom = constraint.minZoom;
                }

                map.setMinZoom(minZoom);

                if (map.getZoom() < minZoom) {
                    map.setZoom(minZoom);
                }
            };

            applyConstraint(component.map);
            component.$nextTick?.(() => {
                component.map?.invalidateSize(false);
                applyConstraint(component.map);
            });

            if (typeof component.setCoordinates !== 'function' || component.__mirandaConstrained) {
                return;
            }

            const originalSetCoordinates = component.setCoordinates.bind(component);

            component.setCoordinates = function (coords) {
                if (!isInside(Number(coords?.lat), Number(coords?.lng))) {
                    const fallback = this.lastValidCoordinates
                        ?? (Number.isFinite(this.lat) && Number.isFinite(this.lng)
                            ? { lat: this.lat, lng: this.lng }
                            : null);

                    if (fallback) {
                        this.marker?.setLatLng([fallback.lat, fallback.lng]);
                        this.syncCoordinateInputs?.(fallback);
                    }

                    return false;
                }

                return originalSetCoordinates(coords);
            };

            component.__mirandaConstrained = true;
        };
    </script>
@endonce
