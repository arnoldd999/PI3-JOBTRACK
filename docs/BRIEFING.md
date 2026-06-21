# JobTrack — Briefing del proyecto

> Fuente de verdad para implementación. Los agentes deben leer este archivo antes de codear.
> La memoria DAW (`docs/memoria/`) se redacta en paralelo; no duplicar aquí texto académico.
> Metodología y avance por días/tareas: `docs/METODOLOGIA.md` + `docs/registro/LOG.md`.

**Workspace actual:** `c:\Users\apozr\Desktop\PI3` (laboratorio scraper; puede evolucionar a monorepo `jobtrack/`).

---

## 1. Qué es el proyecto

**Nombre:** JobTrack (kanban de búsqueda de empleo)

**Problema:** candidaturas dispersas (Excel, notas sueltas), sin seguimiento ni análisis.

**Solución:** app web con:

- Kanban visual (5 estados)
- Importación de ofertas pegando URL (LinkedIn, Indeed)
- Perfil profesional del usuario
- IA para comparar ofertas y recomendar la mejor (requiere perfil)
- Dashboard analítica lite
- Mensaje de seguimiento IA (MVP)

**No incluye en MVP:** panel admin, ZipRecruiter/Glassdoor, cola Redis, fallback IA por texto pegado (v1.5).

---

## 2. Stack (definitivo)

| Capa | Tecnología |
|------|------------|
| Frontend | Vue 3 + Vite + Pinia + Vue Router |
| API principal | PHP 8.x + Slim Framework + JWT |
| Scraper | FastAPI (Python 3.12) + JobSpy + `fetch_job.py` |
| BD | PostgreSQL |
| IA | API LLM (solo en Slim, nunca en Vue) |
| DevOps | Docker Compose (Postgres + scraper; Slim/Vue en terminal local al inicio) |

**Importante:**

- JobSpy no funciona en PHP ni en Python 3.14
- No usar `shell_exec` desde Slim → Slim llama a FastAPI por HTTP (Guzzle)
- Vue nunca llama al scraper directamente

---

## 3. Arquitectura

```
Vue (5173) → Slim (8080) → FastAPI (8001) → fetch_job.py / JobSpy
                ↓                ↓
           PostgreSQL (5432)   (solo import)
                ↓
           API LLM (compare, follow-up)
```

**Backend PHP:** capas Routes → Middleware → Controller → Service → Repository (+ ScraperClient, AiService).

---

## 4. Lo que ya existe en PI3

| Archivo | Qué hace |
|---------|----------|
| `fetch_job.py` | Import por URL: LinkedIn (`/jobs/view/{id}`, `currentJobId`) e Indeed (`viewjob?jk=`) |
| `test_jobspy.py` | Búsqueda masiva con JobSpy |
| `oferta_linkedin.json` | Contrato JSON de ejemplo (import) |
| `oferta_indeed.json` | Ejemplo Indeed con salario |
| `.venv/` | Python 3.12 + python-jobspy |
| `docs/memoria/` | Memoria DAW (capítulos 01–08 + README export PDF) |

**Decisión:** PI3 = laboratorio scraper. El producto completo puede ser monorepo `jobtrack/` (copiar scraper + docs) o evolucionar PI3.

**Probar import:**

```powershell
.\.venv\Scripts\python.exe fetch_job.py "https://www.linkedin.com/jobs/view/4431332854/" -o oferta_linkedin.json
```

---

## 5. Modelo de datos (PostgreSQL)

- `users`
- `user_profiles` — 1:1 con `users` (skills, experience_years, remote_preference, min_salary, etc.)
- `job_postings` — cache scrape
  - `job_url` UNIQUE, source, external_id, title, company, location, description,
  - `raw_json` JSONB, scraped_at, salary fields, company_logo…
- `applications`
  - user_id, job_posting_id (nullable), status, title/company fallback, notes,
  - applied_at, next_followup_at, position_in_column, timestamps
- `application_status_history`
  - application_id, from_status, to_status, changed_at

**Estados kanban:** `to_apply` | `applied` | `interview` | `offer` | `rejected`

---

## 6. API Slim (MVP)

| Método | Ruta |
|--------|------|
| POST | `/auth/register`, `/auth/login` |
| GET | `/auth/me` |
| GET/PUT | `/api/profile` |
| GET | `/api/applications` |
| POST | `/api/applications` |
| PATCH | `/api/applications/{id}` |
| DELETE | `/api/applications/{id}` |
| POST | `/api/jobs/import` `{ "url" }` → cache + FastAPI |
| GET | `/api/analytics/summary` |
| POST | `/api/ai/compare-offers` `{ "application_ids": [...] }` |
| POST | `/api/ai/follow-up-message` |

**FastAPI scraper:**

| Método | Ruta |
|--------|------|
| GET | `/health` |
| POST | `/import` `{ "url" }` → mismo JSON que `oferta_linkedin.json` |

**Perfil (Opción A):** comparador IA bloqueado si perfil incompleto (skills, experience_years, remote_preference mínimo). Modal → ir a Ajustes → Mi perfil.

---

## 7. Flujos UX clave

- **Import:** pegar URL → loading 10–15s → preview editable → crear tarjeta en "Por aplicar"
- **Kanban:** drag & drop → PATCH status + status_history
- **Perfil:** Ajustes → formulario → guardar
- **Comparar:** seleccionar 2–4 tarjetas → IA → recomendación explícita
- **Cache:** mismo `job_url` → no re-scrapear

---

## 8. Estructura monorepo objetivo

```
jobtrack/
├── frontend/          # Vue 3
├── backend/           # Slim (src/Controllers, Services, Repositories, Routes...)
├── scraper/           # FastAPI + fetch_job.py
├── database/migrations/
├── docs/
│   ├── BRIEFING.md
│   ├── phases/
│   └── memoria/
├── docker-compose.yml
├── .env.example
└── README.md
```

**Puertos dev:** Vue 5173 | Slim 8080 | FastAPI 8001 | Postgres 5432

---

## 9. MVP scope (checklist entrega)

- [ ] Auth JWT
- [ ] Kanban 5 columnas + DnD persistente
- [ ] Import LinkedIn + Indeed
- [ ] Perfil + comparador IA con validación
- [ ] Dashboard lite (embudo + follow-ups pendientes)
- [ ] Historial al cambiar estado
- [ ] Docker/local documentado
- [ ] Memoria PDF 35–40 pág.

**Recortable si falta tiempo:** comparador IA → post-MVP; Chart.js → solo números; deploy cloud → solo local.

---

## 10. Roadmap 4 semanas (~55–65 h)

| Semana | Foco |
|--------|------|
| 1 | BD + Slim auth + FastAPI import + Docker Postgres |
| 2 | Vue auth + CRUD + kanban + pantalla perfil |
| 3 | DnD + import modal + dashboard lite |
| 4 | Comparador IA + seguimiento IA + pulido + memoria |

---

## 11. Documentación (memoria DAW)

Referencia estructura: pdfdawex (Blog Angular + PHP REST) — 102 pág.; objetivo 35–40 pág.

Ya creado en PI3: `docs/memoria/01-definicion.md` … `08-bibliografia.md` + README export con extensión Markdown PDF.

- Escribir en paralelo al código. Agent puede actualizar capítulos tras cada feature.
- No copiar texto del pdfdawex (plagio).
- No manual Wamp 30 páginas → Docker 2 pág.

---

## 12. GitHub

- Monorepo, ramas `feature/*` → PR a `main`
- Issues = tareas del roadmap
- CI básico: `npm run build` + `composer validate`
- Commits manuales; agente redacta docs, **no commitea salvo que se pida**

---

## 13. Agentes — cómo usarlos

**Regla:** 1 agente activo por bloque (2–4 días).

| Orden | Tarea agente | Archivo fase |
|-------|--------------|--------------|
| 1 | Esqueleto monorepo + migraciones + FastAPI + Slim `/health` | `docs/phases/01-monorepo.md` |
| 2 | Slim auth + applications + import | `docs/phases/02-slim-backend.md` |
| 3 | Vue auth + kanban + perfil | `docs/phases/03-vue-frontend.md` |
| 4 | DnD + import modal | `docs/phases/04-dnd-import.md` |
| 5 | IA compare + dashboard + actualizar memoria | `docs/phases/05-ia-dashboard.md` |

**2 en paralelo solo:** scraper + migraciones SQL (contrato JSON fijado). No 3 agentes back+front+scraper el día 1.

---

## 14. Riesgos / limitaciones (mencionar en memoria)

- Scraping LinkedIn: ToS, bloqueos, sin proxies en MVP
- IA: coste API, clave solo en backend
- Ofertas manuales: menos datos para comparador
- Python 3.14 incompatible con JobSpy → usar 3.12

---

## 15. Variables `.env` (referencia)

```env
DATABASE_URL=postgresql://jobtrack:jobtrack@localhost:5432/jobtrack
JWT_SECRET=...
SCRAPER_URL=http://localhost:8001
SCRAPER_TIMEOUT=30
OPENAI_API_KEY=...
CORS_ORIGIN=http://localhost:5173
VITE_API_URL=http://localhost:8080   # solo frontend
```

---

## 16. Decisiones ya tomadas (no reabrir)

| Tema | Decisión |
|------|----------|
| Scraper | FastAPI, no subprocess PHP |
| JobSpy en PHP | No |
| Panel admin | No en MVP |
| Perfil para IA | Sí, obligatorio para comparar (Opción A) |
| Comparador IA | Sí, en MVP |
| Mensaje seguimiento IA | Sí, en MVP |
| Documentación | Estilo pdfdawex, 35–40 pág. |
| Repo docs | `docs/memoria/` en Markdown → PDF |

---

## 17. Metodología y registro de avance

| Archivo | Contenido |
|---------|-----------|
| `docs/METODOLOGIA.md` | Enfoque iterativo, plantilla de entrada, enlace a memoria cap. 2 |
| `docs/registro/LOG.md` | Diario cronológico (tareas por día/sesión) |
| `docs/registro/resumen.md` | Tabla por fase/semana — fechas y horas reales para el Gantt |

Al cerrar cada sesión o fase: nueva entrada en LOG + actualizar resumen.

## 18. Cómo arrancar un chat de agente

```
@docs/BRIEFING.md @docs/phases/XX-nombre.md @docs/registro/resumen.md

Ejecuta la fase indicada. Al terminar, actualiza docs/registro/LOG.md. Sin commit unless I ask.
```
