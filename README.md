# JobTrack

Kanban de búsqueda de empleo — importación LinkedIn/Indeed, seguimiento de candidaturas e IA (MVP).

**Spec:** [`docs/BRIEFING.md`](docs/BRIEFING.md) · **Fases:** [`docs/phases/`](docs/phases/)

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

### 5. Sin PHP local (Docker)

```powershell
docker run --rm -v "${PWD}/backend:/app" -w /app composer:latest install
docker run --rm -v "${PWD}/backend:/app" -w /app -p 8080:8080 php:8.2-cli `
  php -S 0.0.0.0:8080 -t public public/index.php
```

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

Import standalone sin FastAPI:

```powershell
.\.venv\Scripts\python.exe fetch_job.py "https://www.linkedin.com/jobs/view/4431332854/" -o oferta_linkedin.json
```

## Documentación

- Memoria DAW: [`docs/memoria/`](docs/memoria/)
- Registro de avance: [`docs/registro/LOG.md`](docs/registro/LOG.md)
