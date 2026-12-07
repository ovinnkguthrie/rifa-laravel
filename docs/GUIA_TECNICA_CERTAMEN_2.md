# Guía técnica de estudio — Certamen 2

Esta guía explica la migración desde `Prueba1_DiegoUlpin-master.zip` hacia la versión Laravel del proyecto. El objetivo es entender la arquitectura y poder justificar las decisiones técnicas con el código abierto al lado. Los archivos del ZIP original se usan como referencia histórica.

## 1. Qué pide cada evaluación

La Prueba 1 define las funciones que debe ofrecer el sistema: una web de reserva de rifa y una API que consulta y modifica participantes y premios en JSON. La web incluye login con CAPTCHA, páginas protegidas, búsqueda, comprobantes y reserva persistente durante la sesión.

El Certamen 2 pide conservar esas funciones y migrar su implementación a Laravel, aplicando rutas y separación MVC; usar autenticación Laravel para la web; y proteger la API con JWT. Por eso, algunas funciones se conservan, pero la forma de implementarlas cambia.

## 2. Arquitectura general actual

```mermaid
flowchart TD
    C[Cliente: navegador o consumidor de API] --> R{Laravel registra la solicitud}
    R -->|web.php| MW[Middleware auth:web, si la ruta es privada]
    R -->|api.php con prefijo /api| MA[Middleware auth:api, si la ruta es privada]
    MW --> WC[Controlador Web]
    MA --> AC[Controlador API]
    WC --> S[Sesión Laravel o servicio de almacenamiento]
    AC --> JS[JsonStore / JwtService]
    S --> V[Vista Blade]
    JS --> D[JSON en storage/app/data]
    V --> H[HTML para el navegador]
    D --> J[JSON para el cliente API]
```

### Responsabilidades por carpeta

- `routes/web.php`: URLs y métodos HTTP de la aplicación web.
- `routes/api.php`: endpoints JSON; `bootstrap/app.php` registra el archivo como rutas API, y Laravel agrega el prefijo `/api` y middleware del grupo API.
- `app/Http/Controllers/Web` y `app/Http/Controllers/Api`: reciben solicitudes, llaman a los servicios necesarios y devuelven una vista, redirección o JSON.
- `resources/views`: plantillas Blade que generan HTML.
- `app/Services/JsonStore.php`: operaciones comunes para leer, decodificar y escribir JSON.
- `app/Services/JwtService.php`: firma y verifica JWT.
- `app/Auth/RifaUserProvider.php`: conecta las credenciales configuradas con el sistema de autenticación Laravel.
- `config/auth.php`, `config/rifa.php` y `config/jwt.php`: selección de guards/proveedor y configuración de autenticación.

**Precisión sobre MVC:** controladores y vistas están separados siguiendo Laravel. Participantes y premios siguen en JSON; `JsonStore` es un servicio de acceso a datos, no un modelo Eloquent. No afirmes que el CRUD de participantes usa Eloquent o una tabla SQL: el proyecto conserva la persistencia de la Prueba 1.

## 3. Recorrido de una solicitud web

Ejemplo: agregar un número en la página de rifa.

1. El navegador envía `POST /rifa` con `accion=agregar` o `accion=quitar`.
2. La ruta en `routes/web.php` requiere `auth:web` y dirige la solicitud a `RifaController::update`.
3. El controlador obtiene `cantidad` de la sesión Laravel, la incrementa o la decrementa (sin permitir que quede bajo cero) y guarda el resultado en la sesión.
4. Laravel redirige a `/rifa`.
5. La ruta `GET /rifa` llama a `RifaController::index`; el controlador calcula `total = cantidad * 2000`.
6. `view('rifa', ...)` entrega los datos a `resources/views/rifa.blade.php`, que genera el HTML.

La estructura deja la lógica de cantidad y cálculo en el controlador y la presentación en Blade. La cantidad pertenece a la sesión; no se guarda como una reserva permanente en una base de datos.

## 4. Recorrido de autenticación web

1. `GET /` muestra `resources/views/auth/login.blade.php`.
2. El controlador genera la operación CAPTCHA y guarda el resultado esperado en la sesión Laravel.
3. El formulario envía un `POST /` con usuario, contraseña y resultado.
4. `Web\\AuthController` compara el CAPTCHA y llama a `Auth::attempt` con las credenciales.
5. Laravel usa el guard `web` y el proveedor configurado. Si autentica correctamente, se regenera el ID de sesión y se redirige al panel.
6. Las páginas privadas pasan por `auth:web`; `Auth::logout` cierra la sesión y se invalida la sesión al salir.

En el código original cada página repetía `session_start()` y la comprobación de `$_SESSION['autenticado']`. En Laravel, el guard y middleware centralizan ese mecanismo. La aplicación continúa usando sesiones para la web, pero no manipula directamente la sesión nativa con esas instrucciones.

## 5. Recorrido de autenticación API con JWT

### Emisión del token

1. Un cliente envía `POST /api/login` con JSON `usuario` y `password`.
2. `Api\\AuthController::login` valida los campos y obtiene el proveedor con `Auth::createUserProvider('users')`.
3. El proveedor valida las credenciales sin llamar a `Auth::attempt`; así no crea una sesión web para una solicitud API.
4. `JwtService::emitir` firma un JWT. Incluye `iss` (emisor), `sub` (identificador del usuario), `iat` (emisión), `nbf` (válido desde) y `exp` (expiración).
5. La respuesta JSON incluye el token, su tipo Bearer y duración. La firma usa `JWT_SECRET`; la duración se configura con `JWT_TTL`.

### Acceso a una ruta protegida

1. El cliente envía, por ejemplo, `GET /api/participantes` con `Authorization: Bearer <token>`.
2. `auth:api` activa el guard API personalizado.
3. `AppServiceProvider` obtiene el Bearer token y llama a `JwtService::validar`.
4. El servicio verifica firma, expiración, emisor y sujeto; el proveedor vuelve a resolver el usuario indicado por `sub`.
5. Si es válido, Laravel ejecuta el controlador. Si falta o no sirve, la API responde con error 401 JSON.

El JWT es stateless: el servidor no conserva una sesión API. El endpoint `POST /api/logout` informa al cliente que descarte el token; este diseño no mantiene una lista de revocación, por lo que el token existente deja de ser aceptable al expirar.

En la Prueba 1, el cierre de sesión de la API estaba especificado como GET y destruía la sesión PHP. En la versión Laravel el endpoint usa POST /api/logout: la API ya no mantiene esa sesión y el cliente indica que descarta el token. El cierre web es independiente: GET /salir invalida la sesión Laravel.
## 6. Recorrido de una operación de participantes

Ejemplo: registrar un participante.

1. El cliente manda `POST /api/participantes` con un token Bearer y un JSON que contiene nombre, apellido y número de rifa.
2. La ruta aplica `auth:api` y despacha a `ParticipanteController::store`.
3. El controlador revisa los campos, lee `participantes.json` usando `JsonStore`, calcula el siguiente ID y agrega el registro.
4. `JsonStore::write` convierte el arreglo a JSON y guarda el archivo dentro de `storage/app/data`, usando `LOCK_EX` para el acceso de escritura.
5. El controlador devuelve JSON con el participante creado y estado HTTP `201`.

Las operaciones principales definidas actualmente son `GET/POST /api/participantes`, `PUT/DELETE /api/participantes/{id}` y `GET /api/premios`. También hay rutas antiguas (`/api/registrar`, `/api/actualizar`, `/api/eliminar`) como compatibilidad.

## 7. Correspondencia con archivos originales

| PHP original | Laravel actual | Qué se reorganizó |
|---|---|---|
| `Parte_Sistema/index.php` | `/` + `Web\\AuthController` + `auth.login` | La lógica de login está en controlador; formulario en Blade. |
| `panel.php` | `/panel` + `PanelController` + `panel.blade.php` | Ruta privada, controlador y vista separados. |
| `rifa.php` | `RifaController` + `rifa.blade.php` | Sesión y cálculo en controlador; HTML en Blade. |
| `buscar.php` | `BuscarController` + `buscar.blade.php` | Búsqueda procesada por controlador y mostrada por vista. |
| `subir_comprobante.php`, `archivos.php` | `ComprobanteController` + vistas | Carga y listado pasan por acciones de controlador. |
| `Parte_API/login.php` | `POST /api/login` + `Api\\AuthController` + `JwtService` | La API deja de autenticar con sesión y emite JWT. |
| `participantes.php`, `registrar.php`, `actualizar.php`, `eliminar.php` | Rutas API + `ParticipanteController` + `JsonStore` | Los endpoints se ordenan por rutas y se centraliza acceso a JSON. |
| `premios.php` | `GET /api/premios` + `PremioController` + `JsonStore` | Consulta JSON desde endpoint Laravel. |

## 8. Decisiones técnicas que se deben poder justificar

- **Conservar JSON:** mantiene el formato de datos solicitado originalmente y reduce el cambio funcional. Se centralizó el acceso con `JsonStore`.
- **Web con sesión Laravel:** conserva el comportamiento de login del navegador, pero usa guards y middleware del framework.
- **API con JWT:** cumple el requisito del Certamen 2 de separar autenticación API de la sesión web y permite autenticar solicitudes con Bearer token.
- **Rutas por tipo de cliente:** web devuelve HTML/redirecciones; API devuelve JSON y usa sus propios métodos HTTP.
- **Vistas Blade:** separan HTML de la lógica de aplicación y permiten mostrar datos pasados desde controladores.
- **Proveedor personalizado:** la cuenta se configura por entorno; el proyecto no implementa una tabla de varios usuarios para este flujo.

## 9. Ventajas y costos de la migración

**Ventajas:** responsabilidades más claras; menos repetición de controles de sesión y lectura de archivos; rutas y middleware en un lugar reconocible; plantillas separadas; facilidad para ampliar la autenticación y los endpoints.

**Costos:** hay que aprender convenciones, configuración, Composer y flujo de Laravel; la API y los clientes ahora deben manejar tokens; conservar JSON significa que no se obtienen las relaciones ni consultas de una base relacional.

## 10. Guion técnico de presentación

1. Mostrar brevemente el árbol `routes/`, `app/Http/Controllers`, `app/Services` y `resources/views`.
2. Explicar el recorrido web de la reserva de rifa (ruta → middleware → controlador → sesión → Blade).
3. Explicar el recorrido API del registro de participante (ruta → JWT middleware → controlador → `JsonStore` → JSON response).
4. Explicar por separado el login web (`Auth::attempt`, guard `web`) y el login API (proveedor, `JwtService`, Bearer).
5. Justificar por qué se mantuvo JSON y qué responsabilidades se movieron al framework.
6. Hacer una demostración corta: una página web protegida y una consulta API con token.

Prioricen explicar el flujo técnico; la pauta del Certamen 2 da más peso a comprender y justificar el código que a mostrar muchas pantallas.

## 11. Preguntas de práctica

**¿Qué hace una ruta?** Relaciona un método y URI con una acción; puede aplicar middleware antes del controlador.

**¿Qué diferencia hay entre `web` y `api`?** `web` usa sesión/cookie y suele devolver HTML; `api` autentica con Bearer JWT y devuelve JSON.

**¿Por qué `JsonStore` no es un modelo Eloquent?** Porque no representa una entidad ligada a una tabla SQL; es un servicio que concentra lectura/escritura de archivos JSON.

**¿Dónde se calcula el total de la rifa?** En `RifaController`; la vista Blade solo presenta los valores que recibe.

**¿Qué pasa si un cliente no manda JWT?** El middleware de autenticación impide llegar al controlador y Laravel responde 401 JSON.

**¿Cómo cambió el programa respecto a PHP puro?** Se conservaron los casos de uso, pero el enrutamiento, autenticación, controladores, vistas y acceso a datos se organizaron mediante componentes de Laravel.