# Fase 4 — DnD + modal import URL

> Referencia: `docs/BRIEFING.md`. Requiere Fases 2 y 3 completadas.

## Objetivo

Kanban con drag & drop persistente e importación de ofertas pegando URL con preview editable.

## Entregables

- [ ] Drag & drop entre columnas → `PATCH /api/applications/{id}` (status + `position_in_column`)
- [ ] Persistencia de orden dentro de cada columna
- [ ] Modal import: pegar URL → loading 10–15s → preview editable (title, company, notes…) → crear en `to_apply`
- [ ] Integración `POST /api/jobs/import` + creación de `application` vinculada a `job_posting`
- [ ] Manejo de errores (URL inválida, scrape fallido, timeout)

## Restricciones

- Cache: si la oferta ya existe en BD, no re-scrapear
- **No commit** salvo que el usuario lo pida

## Verificación

- Import LinkedIn e Indeed desde la UI
- Mover tarjeta entre columnas — persiste tras F5
- Reordenar dentro de columna — persiste
