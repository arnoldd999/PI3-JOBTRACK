# JobTrack — Guía para agentes

## Antes de codear

1. Lee **`docs/BRIEFING.md`** (fuente de verdad del proyecto).
2. Lee la fase activa en **`docs/phases/`** (scope acotado de la sesión).
3. Consulta **`docs/registro/resumen.md`** para ver qué fases ya están hechas.
4. No reabras decisiones cerradas en el briefing (sección 16).

## Reglas de trabajo

- **1 agente por bloque** (2–4 días). Ver orden en `docs/BRIEFING.md` §13.
- **No commitear** salvo que el usuario lo pida explícitamente.
- **Vue nunca llama al scraper** — solo Slim (8080) → FastAPI (8001).
- **IA solo en Slim** — nunca en Vue ni en FastAPI.
- **Python 3.12** para JobSpy; no usar 3.14.
- Actualizar **`docs/memoria/`** en paralelo cuando completes una feature relevante (sin copiar pdfdawex).
- Al **cerrar sesión o fase**: añadir entrada en **`docs/registro/LOG.md`** y actualizar **`docs/registro/resumen.md`** (plantilla en `docs/METODOLOGIA.md`).

## Workspace actual (PI3)

| Existe | Uso |
|--------|-----|
| `fetch_job.py` | Import LinkedIn/Indeed — reutilizar en `scraper/` |
| `.venv/` | Python 3.12 + jobspy |
| `oferta_linkedin.json` | Contrato JSON de referencia |
| `docs/memoria/` | Memoria DAW (entrega académica) |

## Puertos dev

| Servicio | Puerto |
|----------|--------|
| Vue | 5173 |
| Slim | 8080 |
| FastAPI | 8001 |
| PostgreSQL | 5432 |

## Fases

| # | Archivo | Entregable |
|---|---------|------------|
| 1 | `docs/phases/01-monorepo.md` | Docker Postgres, migraciones, FastAPI `/import`, Slim `/health` |
| 2 | `docs/phases/02-slim-backend.md` | Auth JWT, CRUD applications, import vía scraper |
| 3 | `docs/phases/03-vue-frontend.md` | Auth, kanban, perfil |
| 4 | `docs/phases/04-dnd-import.md` | DnD persistente, modal import URL |
| 5 | `docs/phases/05-ia-dashboard.md` | Comparador IA, dashboard, seguimiento IA, memoria |

## Prompt típico (chat nuevo, Agent mode)

```
@docs/BRIEFING.md @docs/phases/01-monorepo.md

Ejecuta Fase 1. Sin commit unless I ask.
```
