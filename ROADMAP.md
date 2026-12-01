# Roadmap Miranda Felina

Panel interno de gestión CER (captura, esterilización, retorno) de colonias felinas. Este documento fija el modelo, los roles, el mapa y el informe de censo a implementar sobre el panel Filament ya existente.

Los informes programados quedan fuera de este ciclo. El export Excel/PDF desde tablas ya está disponible y se reutilizará para la descarga manual del censo.

## Decisiones cerradas

- **Censo híbrido.** Los números del informe salen de campos de censo en la colonia. Los gatos con código son seguimiento individual y **no** alimentan el informe.
- **Visibilidad.** Todo el mundo ve todas las colonias. El rol solo limita qué puede crear, editar o borrar.
- **Censo.** Solo gestora y admin lo editan. La alimentadora no toca los números ni las fotos de colonia; sí observaciones (gato) y crear incidencias (con fotos).

## Objetivo y alcance

Cubrir el CRUD de usuarios, colonias, gatos e incidencias; ubicar colonias en un mapa Leaflet + OpenStreetMap; y generar en el panel la tabla de esterilización (global y por colonia) con descarga manual.

Fuera de este ciclo:

- Informes programados / envío automático.
- Asignación usuario ↔ colonia (una gestora o alimentadora “dueña” de colonias concretas).
- Tags de características.

## Estado actual (fases 0 y 1 hechas)

El repo ya tiene:

- Laravel 12 + Filament 4, Docker, CI (Pint, PHPStan, Pest).
- CRUD de usuarios (`name`, `apellidos`, `email`, `telefono`, `password`) y asignación de roles Shield.
- Export XLSX/CSV/PDF en tablas.
- Roles de negocio: Admin (`super_admin`, etiqueta en UI), Gestora y Alimentadora. Seeder y `canAccessPanel` restringido a esos roles.

Hay CRUD de colonias, gatos e incidencias, con fotos en colonia/gato/incidencia. Faltan el mapa del dashboard y el informe de censo.

## Modelo de datos

```mermaid
erDiagram
    User ||--o{ Incidencia : crea
    Colonia ||--o{ Gato : tiene
    Colonia ||--o{ Incidencia : registra
    Colonia ||--o{ Media : fotos
    Gato ||--o{ Media : foto
    Incidencia ||--o{ Media : fotos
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

El censo y los gatos identificados no se mezclan. Evita doble conteo. Más adelante se puede avisar si el número de gatos registrados supera el total del censo.

### Gatos (identificados)

Ficha de seguimiento. No entra en el informe de censo.

| Campo | Notas |
| --- | --- |
| `codigo` | Único global. |
| `sexo` | Macho, hembra o desconocido. |
| `esterilizado` | Boolean. |
| `observaciones` | Texto. |
| `colonia_id` | Pertenece a una colonia. |

Opcional en v1, solo para la ficha (no suman al censo): flags `itinerante` y `cachorro`.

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

Spatie Media Library: varias imágenes en la colonia (gestora/admin) y en la incidencia (todos al crear; gestora/admin también al editar). Los gatos ya tienen foto en ficha.

## Informe de censo

Widget o página **Censo** que se recálcula al guardar colonias. Misma tabla a nivel global (suma de todas las colonias) y, en la ficha, a nivel de una colonia.

Descarga **manual** (botón XLSX/PDF) reutilizando `occtherapist/advanced-table-export-for-filament`. Sin informes programados.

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
| Editar observaciones de gato | sí | sí | sí |
| Subir fotos de colonia | no | sí | sí |
| Crear incidencias (con fotos) | sí | sí | sí |
| Editar incidencias | no | sí | sí |
| Crear / editar / borrar colonias y gatos | no | sí | sí |
| Borrar incidencias | no | sí | sí |
| Usuarios y roles Shield | no | no | sí |

La alimentadora entra a la ficha de colonia (vista, no el CRUD): ve censo y fotos; no las cambia. En el gato edita observaciones y foto. Crea incidencias (con fotos) y no las edita después.

## Mapa

Dos superficies, ambas con Leaflet y teselas OpenStreetMap. Sin API key.

1. **Formulario de colonia.** Picker [`afsakar/filament-leaflet-map-picker`](https://github.com/afsakar/filament-leaflet-map-picker) (Filament 4) + búsqueda Nominatim. Guardar `latitud` y `longitud` en columnas propias.
2. **Dashboard.** Widget con todas las colonias: marcador, popup con nombre y código, enlace a la ficha. Si el picker no cubre multi-marcador, widget Livewire propio con Leaflet.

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
- [x] Media Library en colonia (gestora/admin) y en incidencias.

### 5 — Mapa del panel

- [ ] Widget del dashboard con todas las colonias.

### 6 — Informe censo

- [ ] Tabla tipo captura (global y por colonia).
- [ ] Export manual XLSX/PDF.
- [ ] Tests del agregado.

### Después de este ciclo

- Asignación usuario ↔ colonia.
- Informes programados.
- Tags de características.
- Aviso si gatos registrados > total del censo.

## Recomendaciones de implementación

- El informe lee **solo** el censo de colonia. Los gatos identificados son otra vista.
- Enums PHP para sexo, tipo de caseta, tipo/estado de incidencia.
- Factories y seeders de ejemplo para colonias y gatos, además del admin.
- Regenerar políticas Shield al crear cada recurso.
- Centro del mapa en Miranda de Ebro; el geocoder de Nominatim es búsqueda explícita (no autocompletado continuo), para respetar su uso justo.
- No persistir totales ni porcentajes: un servicio/value object de censo evita duplicar lógica entre widget, ficha y export.
