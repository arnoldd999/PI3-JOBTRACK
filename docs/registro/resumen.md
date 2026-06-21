# Resumen metodológico — JobTrack

Vista agregada para memoria (cap. 2) y seguimiento. **Actualizar al cerrar cada fase.**

Última actualización: **2026-06-21**

---

## Progreso por fase

| Fase | Nombre | Estado | Inicio | Fin | Horas acum. | Entregable clave |
|------|--------|--------|--------|-----|-------------|------------------|
| 0 | Laboratorio scraper + docs base | completada | 2026-06-21 | 2026-06-21 | ~6 h | `fetch_job.py`, memoria esqueleto, briefing |
| 1 | Monorepo + Docker + FastAPI + Slim health | completada | 2026-06-21 | 2026-06-21 | ~4 h | `docker-compose`, migraciones, `/import`, Slim `/health` |
| 2 | Slim auth + applications + import | pendiente | | | | JWT, CRUD, cache job_postings |
| 3 | Vue auth + kanban + perfil | pendiente | | | | SPA 5 columnas |
| 4 | DnD + modal import | pendiente | | | | Drag & drop persistente |
| 5 | IA + dashboard + memoria | pendiente | | | | compare-offers, PDF memoria |

**Leyenda estado:** pendiente · en curso · completada · bloqueada

---

## Calendario real (por semana)

| Semana | Fechas | Fases | Horas | Hitos |
|--------|--------|-------|-------|-------|
| 1 | 2026-06-21 — | 0, 1 | ~10 h | Scraper OK; monorepo base; FastAPI `/import` verificado |
| 2 | — | 1–2 | | |
| 3 | — | 3–4 | | |
| 4 | — | 5 | | |

---

## Tareas completadas (índice)

| ID | Tarea | Fecha | Fase | LOG |
|----|-------|-------|------|-----|
| T-001 | Import LinkedIn/Indeed (`fetch_job.py`) | 2026-06-21 | 0 | Día 1 |
| T-002 | Esqueleto memoria DAW (01–08) | 2026-06-21 | 0 | Día 1 |
| T-003 | Briefing + fases agente + reglas Cursor | 2026-06-21 | 0 | Día 2 |
| T-004 | Registro metodológico (LOG + resumen) | 2026-06-21 | 0 | Día 2 |
| T-005 | Monorepo: docker-compose + migraciones SQL | 2026-06-21 | 1 | Día 3 |
| T-006 | FastAPI scraper `/health` + `/import` | 2026-06-21 | 1 | Día 3 |
| T-007 | Slim backend esqueleto + contrato JSON import | 2026-06-21 | 1 | Día 3 |

---

## Desviaciones y riesgos materializados

| Fecha | Riesgo | Qué pasó | Acción |
|-------|--------|----------|--------|
| 2026-06-21 | Docker Desktop apagado en sesión Fase 1 | `docker compose up` no ejecutable | Arrancar Docker antes de Fase 2; compose ya configurado |

---

## Cómo usar en la memoria

1. Copiar/adaptar la tabla **Progreso por fase** → `02-planificacion.md` §2.2–2.3
2. Ajustar Gantt con fechas **Fin** reales de esta tabla
3. **Desviaciones** → §2.5 Riesgos (filas nuevas cuando ocurran)

Detalle día a día: [`LOG.md`](LOG.md)
