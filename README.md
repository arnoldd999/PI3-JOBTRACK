# JobTrack

Kanban de búsqueda de empleo — importación LinkedIn/Indeed, seguimiento de candidaturas e IA.

**Memoria DAW:** [`docs/memoria/`](docs/memoria/)

## Estructura

```
├── backend/           # Slim API (PHP 8.x) — puerto 8080
├── scraper/           # FastAPI + JobSpy — puerto 8001
├── database/migrations/
├── docs/
├── docker-compose.yml # PostgreSQL 5432
└── .env.example
```

## Requisitos

| Herramienta | Versión | Uso |
|-------------|---------|-----|
| Docker Desktop | reciente | PostgreSQL |
| Python | **3.12** | Scraper (JobSpy no funciona en 3.14) |
| PHP | 8.2+ | Backend Slim |
| Composer | 2.x | Dependencias PHP |

## Arranque rápido (Windows)

### 1. Variables de entorno

```powershell
Copy-Item .env.example .env
Copy-Item backend\.env.example backend\.env
```

### 2. PostgreSQL

```powershell
docker compose up -d
docker compose ps
```

Las migraciones en `database/migrations/` se aplican automáticamente al crear el volumen por primera vez.

**BD ya existente** — aplicar migraciones nuevas manualmente:

```powershell
Get-Content database\migrations\003_onboarding.sql | docker exec -i jobtrack-postgres psql -U jobtrack -d jobtrack
Get-Content database\migrations\004_google_oauth.sql | docker exec -i jobtrack-postgres psql -U jobtrack -d jobtrack
```

### Google OAuth (opcional)

1. Crear OAuth Client ID (Web) en Google Cloud Console.
2. Origin autorizado: `http://localhost:5173`
3. Añadir el mismo Client ID en `backend/.env` (`GOOGLE_CLIENT_ID`) y `frontend/.env` (`VITE_GOOGLE_CLIENT_ID`).
4. Reiniciar Slim y `npm run dev`. Botón “Continuar con Google” en login/registro.

**Recrear BD desde cero:**

```powershell
docker compose down -v
docker compose up -d
```

### 3. Scraper (FastAPI)

Usar el venv existente en la raíz (Python 3.12 + JobSpy):

```powershell
.\.venv\Scripts\python.exe -m pip install -r scraper\requirements.txt
cd scraper
..\.venv\Scripts\python.exe -m uvicorn main:app --host 0.0.0.0 --port 8001 --reload
```

Verificar:

```powershell
curl http://localhost:8001/health
curl -X POST http://localhost:8001/import `
  -H "Content-Type: application/json" `
  -d '{\"url\": \"https://www.linkedin.com/jobs/view/4431332854/\"}'
```

Contrato JSON: [`docs/job-import-contract.json`](docs/job-import-contract.json)

### 4. Backend Slim

```powershell
cd backend
composer install
composer start
# Equivalente: php -S localhost:8080 -t public public/index.php
```

Verificar:

```powershell
curl http://localhost:8080/health
```

Respuesta esperada: `{"status":"ok","service":"jobtrack-api"}`

**Sin PHP/Composer local (Docker):**

```powershell
docker run --rm -v "${PWD}/backend:/app" -w /app composer:latest install
docker run --rm -v "${PWD}/backend:/app" -w /app --env-file backend/.env -p 8080:8080 `
  --add-host=host.docker.internal:host-gateway php:8.2-cli `
  php -S 0.0.0.0:8080 -t public public/index.php
```

> Requiere extensión `pdo_pgsql`. Imagen `php:8.2-cli` puede necesitar `docker-php-ext-install pdo pdo_pgsql` — preferible PHP local con extensión PostgreSQL.

## Verificación Fase 2 — API auth + applications + import

Con Postgres, scraper (8001) y Slim (8080) en marcha:

```powershell
# 1. Registro
$reg = Invoke-RestMethod -Uri http://localhost:8080/auth/register -Method POST `
  -ContentType application/json `
  -Body '{"email":"demo@jobtrack.local","password":"demo12345"}'
$token = $reg.token

# 2. Perfil
Invoke-RestMethod -Uri http://localhost:8080/auth/me -Headers @{ Authorization = "Bearer $token" }

# 3. Import oferta (Guzzle → FastAPI → cache job_postings + application to_apply)
$import = Invoke-RestMethod -Uri http://localhost:8080/api/jobs/import -Method POST `
  -ContentType application/json `
  -Headers @{ Authorization = "Bearer $token" } `
  -Body '{"url":"https://www.linkedin.com/jobs/view/4431332854/"}'
$import.cached   # false la 1ª vez; true si repites la misma URL

# 4. Listar candidaturas
Invoke-RestMethod -Uri http://localhost:8080/api/applications `
  -Headers @{ Authorization = "Bearer $token" }

# 5. Cambiar estado → application_status_history
$appId = $import.application.id
Invoke-RestMethod -Uri "http://localhost:8080/api/applications/$appId" -Method PATCH `
  -ContentType application/json `
  -Headers @{ Authorization = "Bearer $token" } `
  -Body '{"status":"applied"}'

# Comprobar historial en Postgres:
# docker exec -it jobtrack-postgres psql -U jobtrack -d jobtrack -c "SELECT * FROM application_status_history;"
```

### Endpoints Fase 2

| Método | Ruta | Auth |
|--------|------|------|
| POST | `/auth/register` | — |
| POST | `/auth/login` | — |
| GET | `/auth/me` | JWT |
| GET/PUT | `/api/profile` | JWT |
| GET/POST | `/api/applications` | JWT |
| PATCH/DELETE | `/api/applications/{id}` | JWT |
| POST | `/api/jobs/import` | JWT |

Arquitectura backend: `Routes → JwtMiddleware → Controller → Service → Repository` + `ScraperClient` (HTTP Guzzle).

### 5. Frontend Vue (Fase 3)

```powershell
Copy-Item frontend\.env.example frontend\.env
cd frontend
npm install
npm run dev
```

Abre http://localhost:5173 — login/registro contra Slim (`VITE_API_URL=http://localhost:8080`).

**Verificación Fase 3:**
1. Registro → redirige al kanban
2. Crear tarjeta manual (+ Nueva tarjeta)
3. Mover entre columnas con selector «Mover a…»
4. Editar / eliminar tarjeta
5. Mi perfil → guardar skills y recargar — datos persisten

> Vue **solo** llama a Slim (8080), nunca al scraper (8001).

**Verificación Fase 4:**
1. **Importar URL** → pegar LinkedIn/Indeed → loading → preview editable → «Añadir a Por aplicar»
2. Repetir misma URL → badge «caché» (sin re-scrapear)
3. **Drag & drop** entre columnas → F5 → posición y columna persisten
4. Reordenar dentro de una columna → F5 → orden persisten
5. Errores: URL inválida, timeout 45 s, scraper caído (502)

**Verificación Fase 5** (requiere `DEEPSEEK_API_KEY` en `backend/.env`):

```powershell
# Analytics
Invoke-RestMethod http://localhost:8080/api/analytics/summary -Headers @{ Authorization = "Bearer $token" }

# Compare (perfil completo + 2-4 application_ids)
Invoke-RestMethod -Uri http://localhost:8080/api/ai/compare-offers -Method POST `
  -Headers @{ Authorization = "Bearer $token" } -ContentType application/json `
  -Body '{"application_ids":[1,2]}'

# Follow-up
Invoke-RestMethod -Uri http://localhost:8080/api/ai/follow-up-message -Method POST `
  -Headers @{ Authorization = "Bearer $token" } -ContentType application/json `
  -Body '{"application_id":1}'
```

UI:
1. Kanban → **Comparar IA** → seleccionar 2–4 tarjetas → recomendación
2. Perfil incompleto → modal → enlace a Mi perfil
3. **Dashboard** → embudo + follow-ups
4. Tarjeta → **Seguimiento IA** → copiar borrador

**SSL en Windows (cURL error 60):** PHP no encuentra certificados CA. En dev local (`backend/.env`):

```env
DEEPSEEK_SSL_VERIFY=false
GOOGLE_SSL_VERIFY=false
```

Estas variables también aplican a la verificación de tokens Google (`/auth/google`). Alternativa: [cacert.pem](https://curl.se/ca/cacert.pem) en `SSL_CA_FILE` o `php.ini`.

## Puertos dev

| Servicio | Puerto |
|----------|--------|
| Vue (Fase 3) | 5173 |
| Slim | 8080 |
| FastAPI scraper | 8001 |
| PostgreSQL | 5432 |

## Flujo de datos

```
Vue (5173) → Slim (8080) → FastAPI (8001) → fetch_job.py / JobSpy
                ↓
           PostgreSQL (5432)
```

Vue **nunca** llama al scraper directamente.

## Laboratorio scraper (CLI)

Import standalone sin FastAPI (desde `scraper/`):

```powershell
cd scraper
..\.venv\Scripts\python.exe fetch_job.py "https://www.linkedin.com/jobs/view/4431332854/" -o ..\oferta_linkedin.json
```

## Documentación

- Memoria DAW: [`docs/memoria/`](docs/memoria/) — generar PDF con `.\scripts\build-memoria.ps1`
