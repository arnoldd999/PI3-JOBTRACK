# Fase 2 — Slim auth + applications + import

> Referencia: `docs/BRIEFING.md`. Requiere Fase 1 completada.

## Objetivo

API REST Slim funcional: autenticación JWT, CRUD de candidaturas e importación de ofertas vía FastAPI con cache en PostgreSQL.

## Entregables

- [ ] Auth: `POST /auth/register`, `POST /auth/login`, `GET /auth/me`
- [ ] Perfil: `GET/PUT /api/profile` (estructura mínima; validación completa en fase Vue/IA)
- [ ] Applications: `GET`, `POST`, `PATCH`, `DELETE /api/applications/{id}`
- [ ] Historial: insert en `application_status_history` al cambiar `status`
- [ ] Import: `POST /api/jobs/import` `{ "url" }` → Guzzle → FastAPI → upsert `job_postings` (cache por `job_url`)
- [ ] Capas: Routes → Middleware (JWT) → Controller → Service → Repository
- [ ] `ScraperClient` — HTTP a `SCRAPER_URL`, timeout `SCRAPER_TIMEOUT`
- [ ] Tests manuales documentados en README o comentarios de verificación

## Restricciones

- No `shell_exec` — solo HTTP a FastAPI
- JWT secret desde `.env`
- Mismo `job_url` → devolver cache, no re-scrapear
- **No commit** salvo que el usuario lo pida

## Verificación

```powershell
# Register + login → token
# POST /api/jobs/import con URL LinkedIn
# GET /api/applications — tarjeta creada en to_apply
# PATCH status → comprobar application_status_history
```
