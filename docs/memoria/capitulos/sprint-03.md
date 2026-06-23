# Sprint III — Backend REST con Slim

**Semanas:** 1–2 · **Horas estimadas:** 22 h · **Requisitos:** RF-01, RF-02, RF-04, RF-05 (API)

## Objetivos

- Montar la aplicación Slim 4 con enrutamiento, middleware y respuestas JSON homogéneas.
- Implementar autenticación JWT (registro, login, middleware de rutas protegidas).
- Exponer CRUD de candidaturas e integración con el scraper FastAPI.
- Añadir soporte opcional de Google OAuth.

## Tareas realizadas

### 1. Estructura del backend

Organización bajo `backend/src/`:

| Carpeta | Responsabilidad |
|---------|-----------------|
| `Controllers/` | Entrada HTTP; validación básica de petición |
| `Services/` | Lógica de negocio (importación, auth, IA) |
| `Repositories/` | Acceso a datos con PDO |
| `Middleware/` | Verificación JWT |
| `Clients/` | Cliente HTTP hacia FastAPI |
| `Support/` | Helpers JSON, JWT, mapeo de campos |

El punto de entrada `public/index.php` carga variables de entorno, instancia la aplicación Slim y registra rutas desde `routes.php`.

![Organización de capas del backend](../imagenes/arquitectura.svg)

### 2. Autenticación y usuarios

- **POST /auth/register** — crea usuario con contraseña hasheada (`password_hash`).
- **POST /auth/login** — devuelve JWT con expiración configurable.
- **POST /auth/google** — verifica ID token de Google y crea o vincula cuenta.

El middleware `JwtMiddleware` extrae el claim `sub` como identificador de usuario para rutas bajo `/api/`.

![Pantalla de autenticación](../imagenes/login.png)

### 3. Candidaturas e importación

- **GET /api/applications** — listado del usuario autenticado con datos de oferta embebidos.
- **POST /api/applications** — creación manual de candidatura.
- **PATCH /api/applications/{id}** — actualización de estado, notas, fechas.
- **DELETE /api/applications/{id}** — eliminación lógica o física según diseño.
- **POST /api/jobs/import** — orquesta: llamada al scraper → upsert en `job_postings` → creación de `application` → opcional enriquecimiento IA.

`JobImportService` detecta duplicados (misma URL u oferta ya vinculada) y devuelve metadatos `cached`, `duplicate` y `enriched_by_ai` para que el frontend informe al usuario.

### 4. Perfil y cuenta (base)

Endpoints iniciales de lectura/escritura de perfil y gestión de cuenta preparados para el sprint V (skills, rol objetivo, CV).

## Decisiones técnicas

- **JWT stateless** frente a sesiones PHP: coherente con SPA Vue en otro origen (CORS).
- **Repositorios explícitos** frente a Active Record: claridad en proyecto evaluable.
- **ScraperClient** con Guzzle y verificación SSL configurable para entornos de desarrollo.

## Dificultades

- **CORS:** cabeceras permitidas para `localhost:5173` en middleware de desarrollo.
- **Mapeo scrape → BD:** `ApplicationFieldMapper` unifica nombres de campos heterogéneos del JSON del scraper.

## Resultado del sprint

API REST funcional que permite registrar usuarios, obtener token y gestionar candidaturas vinculadas a ofertas importadas. El frontend (sprint IV) dispone de contrato estable documentado en el código de rutas y probado con peticiones autenticadas.
