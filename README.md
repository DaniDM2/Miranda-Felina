# Miranda Felina

Panel interno de CRUD, usuarios y roles. Los informes programados se dejan para más adelante; el export Excel/PDF desde tablas ya está disponible.

## Stack

| Capa | Tecnología |
| --- | --- |
| Lenguaje | PHP 8.4 |
| Backend | Laravel 12 |
| Panel | Filament 4 + Livewire 3 |
| Frontend | Blade + Alpine.js + Tailwind CSS 4 |
| Base de datos | PostgreSQL 17 |
| Caché y colas | Redis |
| Roles | spatie/laravel-permission + Filament Shield |
| Media | spatie/laravel-medialibrary (fotos de colonias, gatos e incidencias) |
| Exportación | occtherapist/advanced-table-export-for-filament (XLSX/CSV/PDF) |
| Tests | Pest 4 |
| Análisis | Larastan + Pint |
| Contenedores | Docker Compose |
| CI | GitHub Actions |
| Monitorización | Sentry (producción) y Telescope (local) |

## Arquitectura

Un solo deploy Laravel. Filament es la aplicación.

```text
app/
  Models/                 # Eloquent (User, y el resto de entidades cuando existan)
  Policies/               # Generadas y mantenidas con Shield
  Filament/
    Resources/            # CRUD del panel
  Providers/Filament/     # Panel admin
```

Reglas:

- El CRUD vive en Resources de Filament, pegado a Eloquent.
- Los informes de tabla son acciones de lectura sobre la query filtrada. No escriben negocio.
- Los informes programados no están instalados todavía.

## Arranque

Requisitos: Docker y Docker Compose.

```bash
docker compose up -d --build
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link
```

Panel: [http://localhost:8080/admin](http://localhost:8080/admin)

| Campo | Valor |
| --- | --- |
| Email | `admin@miranda-felina.test` |
| Contraseña | `password` |

Comandos útiles:

```bash
make sh          # shell en el contenedor PHP
make artisan     # php artisan …
make test
make lint
make analyse
```

Vite (solo si hay Blade público más allá del panel):

```bash
docker compose --profile frontend up
```

## Calidad

```bash
docker compose exec app vendor/bin/pint --test
docker compose exec app vendor/bin/phpstan analyse --memory-limit=1G
docker compose exec app php artisan test
```

CI en GitHub Actions corre Pint, PHPStan y Pest en PHP 8.4.

Sentry se activa con `SENTRY_LARAVEL_DSN`. Telescope queda en local (`TELESCOPE_ENABLED`).
