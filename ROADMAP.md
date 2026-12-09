# Roadmap Miranda Felina

Panel interno de gestión CER (captura, esterilización, retorno) de colonias felinas. Este documento fija el modelo, los roles, el mapa y el informe de censo a implementar sobre el panel Filament ya existente.

Los informes programados quedan fuera de este ciclo. El export Excel/PDF desde tablas ya está disponible y se reutilizará para la descarga manual del censo.

## Decisiones cerradas

- **Censo híbrido.** Los números del informe salen de los campos de censo de la colonia. Esos campos se pueden cargar al margen de los gatos; si luego se crean gatos o se siembran, cada gato suma o resta en esos mismos contadores.
- **Visibilidad.** Todo el mundo ve todas las colonias. El rol solo limita qué puede crear, editar o borrar.
- **Censo.** Solo gestora y admin lo editan. La alimentadora no toca los números; sí observaciones (gato) y fotos (colonia).

## Objetivo y alcance

Cubrir el CRUD de usuarios, colonias, gatos e incidencias; ubicar colonias en un mapa Leaflet + OpenStreetMap; y generar en el panel la tabla de esterilización (global y por colonia) con descarga manual.

Fuera de este ciclo:

- Informes programados / envío automático.
- Asignación usuario ↔ colonia (una gestora o alimentadora “dueña” de colonias concretas).
- Tags de características.
- Fotos en gatos o incidencias.

## Estado actual (fases 0 y 1 hechas)

El repo ya tiene:

- Laravel 12 + Filament 4, Docker, CI (Pint, PHPStan, Pest).
- CRUD de usuarios (`name`, `apellidos`, `email`, `telefono`, `password`) y asignación de roles Shield.
- Export XLSX/CSV/PDF en tablas.
- Roles de negocio: Admin (`super_admin`, etiqueta en UI), Gestora y Alimentadora. Seeder y `canAccessPanel` restringido a esos roles.

Hay CRUD de colonias con picker de mapa. No hay gatos, incidencias, fotos ni mapa del dashboard.

## Modelo de datos

```mermaid
erDiagram
    User ||--o{ Incidencia : crea
    Colonia ||--o{ Gato : tiene
    Colonia ||--o{ Incidencia : registra
    Colonia ||--o{ Media : fotos
    User {
        string name
        string apellidos
        string email
        string telefono
    }
    Colonia {
        string nombre
        string codigo
        boolean tiene_caseta
        string tipo_caseta
        string direccion
        decimal latitud
        decimal longitud
        int machos_esterilizados
        int machos_enteros
        int hembras_esterilizadas
        int hembras_enteras
        int itinerantes
        int sexo_desconocido
        int cachorros
        text caracteristicas
    }
    Gato {
        string codigo
        string sexo
        boolean esterilizado
        text observaciones
    }
    Incidencia {
        date fecha
        string tipo
        text descripcion
        string estado
    }
```

Soft deletes en colonias y gatos. Códigos de colonia y de gato únicos a nivel global. Coordenadas en `decimal(10,7)`; no hace falta PostGIS.

### Usuarios

Ampliar `User` y el formulario Filament existente.

| Campo | Notas |
| --- | --- |
| `name` | Nombre. Filament sigue usándolo como nombre de panel. |
| `apellidos` | Nuevo. El listado puede mostrar nombre completo concatenado. |
| `email` | Ya existe, único. |
| `telefono` | Nuevo, opcional. |
| `password` | Ya existe; obligatorio al crear. |

Roles vía Shield / Spatie, **no** una columna `rol` en `users`. Un usuario puede tener más de un rol.

### Colonias (fuente del informe)

| Campo | Notas |
| --- | --- |
| `nombre` | Obligatorio. |
| `codigo` | Obligatorio, único. |
| `tiene_caseta` | Boolean. |
| `tipo_caseta` | Nullable si no hay caseta. Catálogo inicial: iglú, madera, plástico, obra, otra. |
| `direccion` | Texto libre. |
| `latitud`, `longitud` | Rellenados con el picker de mapa. Centro por defecto: Miranda de Ebro (~42.686, -2.947). |
| Censo | Enteros ≥ 0: machos esterilizados, machos enteros, hembras esterilizadas, hembras enteras, itinerantes, sexo desconocido, cachorros. |
| `caracteristicas` | Textarea en v1. Tags más adelante. |

Totales y porcentajes **calculados**, no persistidos.

El censo se carga en la colonia (formulario, seeder o volcado) y sigue siendo la fuente del informe. Cada gato identificado ajusta esos números: un alta suma, un cambio de sexo, esterilización o colonia mueve el ajuste, y una baja lo resta. Un gato entra en todos los contadores que le correspondan. El sexo desconocido no suma en machos ni hembras, y no puede constar como esterilizado.

### Gatos (identificados)

Ficha de seguimiento. Al crearse, editarse, cambiar de colonia, borrarse o restaurarse, el gato suma o resta en el censo de su colonia.

| Campo | Notas |
| --- | --- |
| `codigo` | Único global. |
| `sexo` | Macho, hembra o desconocido. |
| `esterilizado` | Boolean. Con sexo desconocido queda en false y el formulario no permite marcarlo. |
| `itinerante` | Boolean. Suma en itinerantes, además del cubo de sexo. |
| `cachorro` | Boolean. Suma en cachorros, además del cubo de sexo. |
| `observaciones` | Texto. |
| `colonia_id` | Pertenece a una colonia. |

### Incidencias

Recurso propio + relation manager en la colonia. No un textarea en la colonia.

| Campo | Notas |
| --- | --- |
| `fecha` | Obligatorio. |
| `tipo` | Salud, conflicto, alimentación, vandalismo, otro. |
| `descripcion` | Texto. |
| `estado` | Abierta, en curso, resuelta. |
| `colonia_id` | Obligatoria. |
| `user_id` | Quién la registró. |

### Fotos

Spatie Media Library en la colonia (varias imágenes). Fotos en gatos o incidencias: más adelante.

## Informe de censo

Widget o página **Censo** que se recálcula al guardar colonias. Misma tabla a nivel global (suma de todas las colonias) y, en la ficha, a nivel de una colonia.

Descarga **manual** (botón XLSX/PDF) reutilizando `occtherapist/advanced-table-export-for-filament`. Hoy es síncrona; el siguiente ciclo la pasa a cola. Sin informes programados.

### Fórmulas

Sean:

- ME, MEnt = machos esterilizados, machos enteros
- HE, HEnt = hembras esterilizadas, hembras enteras
- Otros = itinerantes + sexo desconocido + cachorros

| Celda | Cálculo |
| --- | --- |
| Total machos | ME + MEnt |
| % machos esterilizados / enteros | sobre total machos |
| Total hembras | HE + HEnt |
| % hembras esterilizadas / enteras | sobre total hembras |
| Desconocidos (celda lila) | Otros (con desglose debajo: itinerantes, sexo desconocido, cachorros) |
| TOTAL M y H esterilizados | ME + HE |
| TOTAL M y H enteros | MEnt + HEnt |
| % esterilizados / enteros | sobre ME + MEnt + HE + HEnt (sin “otros”) |
| Gran total | total machos + total hembras + otros |

Ejemplo de referencia (captura): 131 + 84 + 134 + 44 + 19 = 412. Esterilizados 265 (64,32 %), enteros 128 (35,68 %).

Los tests Pest del agregado deben cubrir este ejemplo.

## Roles y permisos

Todos ven todas las colonias. `canAccessPanel` exige uno de estos roles.

Mantener `super_admin` interno de Shield y mostrarlo en la UI como **Admin**. Roles `gestora` y `alimentadora` sembrados en el seeder.

| Acción | Alimentadora | Gestora | Admin |
| --- | --- | --- | --- |
| Ver colonias y gatos | sí | sí | sí |
| Editar censo | no | sí | sí |
| Editar observaciones y fotos | sí | sí | sí |
| Crear incidencias | sí | sí | sí |
| Crear / editar / borrar colonias y gatos | no | sí | sí |
| Borrar incidencias | no | sí | sí |
| Usuarios y roles Shield | no | no | sí |

La alimentadora entra a la ficha (vista, no el CRUD completo): en la colonia sube o actualiza fotos; en el gato edita observaciones. No tiene “Editar colonia” ni cambia conteos del censo.

## Mapa

Dos superficies, ambas con Leaflet y teselas OpenStreetMap. Sin API key.

1. **Formulario de colonia.** Picker [`afsakar/filament-leaflet-map-picker`](https://github.com/afsakar/filament-leaflet-map-picker) (Filament 4) + búsqueda Nominatim. Guardar `latitud` y `longitud` en columnas propias.
2. **Dashboard.** Widget con todas las colonias: marcador, popup con nombre y código, enlace a la ficha. Si el picker no cubre multi-marcador, widget Livewire propio con Leaflet.

## Colas

Redis y el worker ya están en Docker (`QUEUE_CONNECTION=redis`). Ningún caso de uso encola hoy: exports, informe de censo y fotos corren en el request.

Pasar a cola:

1. **Export de tablas** (XLSX/CSV/PDF del plugin Filament).
2. **Informe de censo** (XLSX/PDF). Deja de ser un `StreamedResponse` inmediato: job + aviso cuando el fichero esté listo para descargar.
3. **Conversiones de fotos** (colonias, gatos e incidencias): activar `QUEUE_CONVERSIONS_BY_DEFAULT` y registrar conversiones (p. ej. thumb). Subir el original puede seguir en el request.

Los informes programados / envío automático siguen fuera de este ciclo; cuando existan, también irán a cola.

## Fases

### 0 — Hecho

- [x] Panel, usuarios básicos, Shield, export de tablas, Docker y CI.

- [x] Campos `apellidos` y `telefono`.
- [x] Roles Admin / Gestora / Alimentadora, seeder y matriz de permisos (alimentadora: fotos y observaciones; no censo).
- [x] `canAccessPanel` restringido a esos roles.

### 2 — Colonias

- [x] CRUD: identidad, caseta, dirección, censo, características.
- [x] Picker de mapa al crear/editar.

### 3 — Gatos

- [x] CRUD ligado a colonia (`colonia_id`).
- [x] Relation manager en la ficha de colonia.

### 4 — Incidencias y fotos

- [x] Recurso de incidencias + relation manager.
- [x] Media Library en colonia.

### 5 — Mapa del panel

- [x] Widget del dashboard con todas las colonias.

### 6 — Informe censo

- [x] Tabla tipo captura (global y por colonia).
- [x] Export manual XLSX/PDF.
- [x] Tests del agregado.

### 7 — Colas

- [ ] Export de tablas (XLSX/CSV/PDF) en cola, con aviso y descarga al terminar.
- [ ] Informe de censo XLSX/PDF en cola, mismo flujo de aviso/descarga.
- [ ] Conversiones de Media Library en cola (colonias, gatos e incidencias).

### Después de este ciclo

- Asignación usuario ↔ colonia.
- Informes programados (también en cola).
- Tags de características.
- Fotos en gatos e incidencias.
- Aviso si gatos registrados > total del censo.

## Recomendaciones de implementación

- El informe lee los campos de censo de la colonia. Esos campos incluyen la base manual más el aporte de los gatos identificados.
- Enums PHP para sexo, tipo de caseta, tipo/estado de incidencia.
- Factories y seeders de ejemplo para colonias y gatos, además del admin.
- Regenerar políticas Shield al crear cada recurso.
- Centro del mapa en Miranda de Ebro; el geocoder de Nominatim es búsqueda explícita (no autocompletado continuo), para respetar su uso justo.
- No persistir totales ni porcentajes: un servicio/value object de censo evita duplicar lógica entre widget, ficha y export.
- Los jobs de export reutilizan `InformeCenso` / `InformeCensoExport` y el plugin de tablas; no duplicar la generación. El worker Docker (`queue:work redis`) ya cubre el consumo.
