# Registro de trabajo — JobTrack

Entradas **más recientes arriba**. Plantilla: `docs/METODOLOGIA.md` §3.

---

## 2026-06-21 — Día 3 — Fase 1 · monorepo + infra base

| Campo | Valor |
|-------|-------|
| **Horas** | ~4 h |
| **Fase** | 1 |
| **Agente / herramienta** | Cursor Agent |
| **Estado fase** | completada |

### Tareas realizadas
- [x] `docker-compose.yml` — PostgreSQL 5432 + init automático de migraciones
- [x] `database/migrations/001_init.sql` — 5 tablas MVP (users, user_profiles, job_postings, applications, application_status_history)
- [x] `scraper/` — FastAPI `GET /health`, `POST /import` delegando en `fetch_job.py`
- [x] `backend/` — Slim 4 con `GET /health`, CORS middleware, `composer.json`, `.env.example`
- [x] `docs/job-import-contract.json` — JSON Schema derivado de `oferta_linkedin.json` / Indeed
- [x] `README.md` + `.env.example` raíz — arranque Windows documentado

### Verificación
```powershell
# FastAPI — OK
Invoke-RestMethod http://127.0.0.1:8001/health
Invoke-RestMethod -Uri http://127.0.0.1:8001/import -Method POST -ContentType application/json -Body '{"url": "https://www.linkedin.com/jobs/view/4431332854/"}'
# → title "Junior Software Developer", company "Helic & Co"

# Postgres + Slim — pendiente en esta sesión (Docker Desktop apagado; PHP/Composer no en PATH)
docker compose up -d
curl http://localhost:8080/health
```

### Incidencias y decisiones
- Docker Desktop no estaba en ejecución → `docker compose up` falló; compose y migraciones listos para arrancar manualmente
- PHP 8.x / Composer no instalados en el host → backend Slim creado; verificación con `composer start` o contenedor Docker (documentado en README)
- Scraper reutiliza `.venv` raíz (Python 3.12 + JobSpy) en lugar de venv duplicado en `scraper/`

### Próximo paso
- Fase 2: auth JWT, CRUD applications, import vía Slim → FastAPI (`docs/phases/02-slim-backend.md`)

---

## 2026-06-21 — Día 2 — Documentación · briefing y metodología

| Campo | Valor |
|-------|-------|
| **Horas** | ~2 h |
| **Fase** | 0 (preparación) |
| **Agente / herramienta** | Cursor Agent |
| **Estado fase** | en curso |

### Tareas realizadas
- [x] `docs/BRIEFING.md` — spec completa del MVP
- [x] `AGENTS.md` + `docs/phases/01–05` — handoff por bloques
- [x] `.cursor/rules/jobtrack.mdc` — reglas persistentes
- [x] Alineación memoria: seguimiento IA en MVP; fuera de alcance v1.5
- [x] `docs/METODOLOGIA.md` + registro diario (este archivo)

### Verificación
- Estructura `docs/` revisada; fases enlazadas desde briefing §13

### Incidencias y decisiones
- Decisión: spec de implementación separada de memoria DAW (evitar mezclar tono académico y checklist técnico)

### Próximo paso
- Fase 1: monorepo, Docker Postgres, FastAPI `/import`, Slim `/health` (`docs/phases/01-monorepo.md`)

---

## 2026-06-21 — Día 1 — Fase 0 · laboratorio scraper

| Campo | Valor |
|-------|-------|
| **Horas** | ~4 h (estimado) |
| **Fase** | 0 (laboratorio) |
| **Agente / herramienta** | Cursor Agent / manual |
| **Estado fase** | completada (scraper base) |

### Tareas realizadas
- [x] Entorno Python 3.12 + `python-jobspy` (`.venv/`)
- [x] `fetch_job.py` — import por URL LinkedIn (`/jobs/view/{id}`) e Indeed (`viewjob?jk=`)
- [x] `test_jobspy.py` — búsqueda masiva JobSpy
- [x] Contratos de ejemplo: `oferta_linkedin.json`, `oferta_indeed.json`
- [x] Esqueleto memoria DAW: `docs/memoria/01–08` + README export PDF

### Verificación
```powershell
.\.venv\Scripts\python.exe fetch_job.py "https://www.linkedin.com/jobs/view/4431332854/" -o oferta_linkedin.json
```
- JSON generado con title, company, description, etc.

### Incidencias y decisiones
- JobSpy no viable en PHP ni Python 3.14 → FastAPI + 3.12 (ver `BRIEFING.md` §2)
- PI3 queda como laboratorio; producto completo en monorepo (Fase 1)

### Próximo paso
- Formalizar briefing y fases antes de montar backend/frontend

---

<!-- Añadir nuevas entradas ARRIBA de esta línea -->
