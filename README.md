# Rifa Laravel App

Laravel 12 web application and API for managing a raffle. The interface is in Spanish.

## GitHub and hosting

GitHub stores this source code; it does not run Laravel or PHP websites. To make the app available at a public URL, deploy it to a PHP host. Configure the web server document root to this repository's public directory. Never point the web root at the repository root.

The host must provide PHP 8.2 or later, Composer, SQLite or MySQL, and writable storage and bootstrap/cache directories. The storage directory must persist between deploys because raffle JSON files and uploaded receipts are stored there.

## Local setup

1. Install PHP 8.2+, Composer, and the required PHP extensions.
2. Run composer run setup. This installs Composer packages, creates .env and an SQLite database when needed, runs migrations, and copies sample JSON data only when the data files do not already exist.
3. Set RIFA_USERNAME and RIFA_PASSWORD in .env to your local login.
4. Run php artisan serve and open the URL it prints.

The current Blade views do not load Vite assets, so Node.js is not required to serve the app.

## Deploying to a PHP host

1. Clone this repository or connect it to the host's Git deployment.
2. Install production dependencies with composer install --no-dev --optimize-autoloader.
3. Set these environment values in the host's private environment settings:
   - APP_ENV=production
   - APP_DEBUG=false
   - APP_URL to the public HTTPS URL
   - APP_KEY to a generated Laravel key
   - RIFA_USERNAME and RIFA_PASSWORD to a unique, strong login
   - DB_CONNECTION and database settings for the host, or use persistent SQLite storage
   - SESSION_DRIVER=file, CACHE_STORE=file, and QUEUE_CONNECTION=sync for a simple single-server setup
4. Make storage and bootstrap/cache writable by PHP. Keep storage on persistent storage.
5. Run php artisan migrate --force.
6. Run php tools/initialize-data.php once on a new installation. It creates sample data only if the JSON files are missing; it never overwrites existing raffle data.
7. Configure the host's document root to public.

Do not commit .env, production credentials, or real participant data. The sample data lives in tests/Fixtures and is copied to writable storage during setup.

## Routes

- / — login
- /panel — admin panel
- /rifa — raffle management
- /buscar — participant lookup
- /subir_comprobante and /archivos — receipt upload and listing
- /api/* — JSON API
## Autenticación de la API

La web inicia sesión con el guard de sesión `web` de Laravel (`Auth::attempt`) y protege sus páginas con `auth:web`. La API es independiente de esa sesión: `POST /api/login` devuelve un JWT firmado; el cliente debe enviar `Authorization: Bearer <token>` en las rutas protegidas. El token expira según `JWT_TTL` (minutos). `POST /api/logout` informa que el cliente debe eliminar el token; al ser stateless, el servidor no conserva una lista de revocación.

Configura `JWT_SECRET` con un secreto aleatorio de al menos 32 caracteres en cada entorno, `JWT_ISSUER` con el URL de la aplicación, y define `RIFA_USERNAME` / `RIFA_PASSWORD` fuera del repositorio. Genera un secreto, por ejemplo, con `php -r "echo bin2hex(random_bytes(32));"`. Los endpoints REST para participantes son `GET/POST /api/participantes`, `PUT/DELETE /api/participantes/{id}`; `/api/registrar`, `/api/actualizar` y `/api/eliminar?id=...` siguen disponibles temporalmente por compatibilidad.

## Guia tecnica para el Certamen 2

Consulta [docs/GUIA_TECNICA_CERTAMEN_2.md](docs/GUIA_TECNICA_CERTAMEN_2.md) para estudiar paso a paso la arquitectura y la migracion.
