# Fase 1 — Esqueleto monorepo + infra base

> Referencia: `docs/BRIEFING.md`. Workspace: PI3 (`fetch_job.py`, `docs/memoria/`, `.venv` Python 3.12 ya funcionan).

## Objetivo

Estructurar PI3 como monorepo (o preparar migración a `jobtrack/`) con infra mínima funcional. **Sin Vue. Sin IA.**

## Entregables

- [ ] `docker-compose.yml` — PostgreSQL 5432
- [ ] `database/migrations/` — 5 tablas MVP (`users`, `user_profiles`, `job_postings`, `applications`, `application_status_history`)
- [ ] `scraper/` — FastAPI con:
  - `GET /health`
  - `POST /import` `{ "url" }` — delega en `fetch_job.py` (copiar/adaptar desde raíz PI3)
- [ ] `backend/` — Slim con `GET /health` + `.env.example`
- [ ] `docs/job-import-contract.json` — schema/contrato derivado de `oferta_linkedin.json`
- [ ] `README.md` — arranque en Windows (Docker, venv, comandos)

## Estructura objetivo

```
├── backend/
├── scraper/
├── database/migrations/
├── docs/
│   ├── BRIEFING.md
│   ├── job-import-contract.json
│   └── phases/
├── docker-compose.yml
├── .env.example
└── README.md
```

## Restricciones

- JobSpy / `fetch_job.py` solo en Python 3.12
- FastAPI expone el mismo JSON que `oferta_linkedin.json`
- Slim aún no llama al scraper en esta fase (solo `/health`)
- **No commit** salvo que el usuario lo pida

## Verificación al terminar

Comandos `curl` (o equivalente PowerShell) para probar:

1. Postgres levantado (`docker compose up -d`)
2. FastAPI health + import end-to-end con URL LinkedIn de prueba
3. Slim health responde 200

Ejemplo import scraper:

```powershell
curl -X POST http://localhost:8001/import -H "Content-Type: application/json" -d "{\"url\": \"https://www.linkedin.com/jobs/view/4431332854/\"}"
```
