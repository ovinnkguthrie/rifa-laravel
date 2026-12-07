# Sistema de Rifa — versión Laravel

Conversión completa del repositorio original (PHP procedural) a **Laravel 12**.

## Equivalencia de archivos

| Original (PHP) | Laravel |
|---|---|
| `Parte_API/login.php` | `app/Http/Controllers/Api/AuthController.php@login` → `POST /api/login` |
| `Parte_API/logout.php` | `Api/AuthController.php@logout` → `GET /api/logout` |
| `Parte_API/participantes.php` | `Api/ParticipanteController.php@index` → `GET /api/participantes` |
| `Parte_API/registrar.php` | `Api/ParticipanteController.php@store` → `POST /api/registrar` |
| `Parte_API/actualizar.php` | `Api/ParticipanteController.php@update` → `POST /api/actualizar` |
| `Parte_API/eliminar.php` | `Api/ParticipanteController.php@destroy` → `GET /api/eliminar?id=` |
| `Parte_API/premios.php` | `Api/PremioController.php@index` → `GET /api/premios` |
| `Parte_Sistema/index.php` | `Web/AuthController.php@showLogin` + `resources/views/auth/login.blade.php` → `/` |
| `Parte_Sistema/salir.php` | `Web/AuthController.php@logout` → `/salir` |
| `Parte_Sistema/panel.php` | `Web/PanelController.php` + `views/panel.blade.php` → `/panel` |
| `Parte_Sistema/rifa.php` | `Web/RifaController.php` + `views/rifa.blade.php` → `/rifa` |
| `Parte_Sistema/buscar.php` | `Web/BuscarController.php` + `views/buscar.blade.php` → `/buscar` |
| `Parte_Sistema/subir_comprobante.php` | `Web/ComprobanteController.php@create/store` + `views/subir_comprobante.blade.php` |
| `Parte_Sistema/archivos.php` | `Web/ComprobanteController.php@index` + `views/archivos.blade.php` |
| `session_start()` + `$_SESSION["autenticado"]` | sesiones de Laravel + middleware `autenticado` (`app/Http/Middleware/EnsureAuthenticated.php`) |
| `file_get_contents` / `file_put_contents` sobre `*.json` | `app/Services/JsonStore.php` (archivos en `storage/app/data/`) |
| `comprobantes/` | `storage/app/comprobantes/` |

Se conservan los mensajes, códigos HTTP y validaciones del código original
(incluidos los textos con erratas, p. ej. `"Metodo no premitido. Utilice GET"`).

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
mkdir -p storage/app/data storage/app/comprobantes
php artisan serve
```

Los archivos `participantes.json` y `premios.json` originales están en
`storage/app/data/` y una copia de referencia en `tests/Fixtures/`.

## Pruebas

```bash
php artisan test
```

`tests/Feature/RifaApiTest.php` cubre la API y el flujo web.

`tools/compare_api.sh` compara la respuesta de la API original (PHP) con la de
Laravel usando las mismas entradas (25 casos, todos coincidentes).
