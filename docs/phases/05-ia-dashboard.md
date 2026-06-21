# Fase 5 — IA compare + dashboard + memoria

> Referencia: `docs/BRIEFING.md`. Requiere Fases 2–4 completadas.

## Objetivo

Comparador IA, mensaje de seguimiento, dashboard analítico lite y actualización de capítulos de memoria.

## Entregables

- [ ] `AiService` en Slim — prompts, llamada LLM (`OPENAI_API_KEY` solo backend)
- [ ] `POST /api/ai/compare-offers` — 2–4 `application_ids`, recomendación explícita
- [ ] Bloqueo comparador si perfil incompleto (skills, experience_years, remote_preference) — modal → Ajustes
- [ ] `POST /api/ai/follow-up-message` — borrador seguimiento para una candidatura
- [ ] `GET /api/analytics/summary` — embudo por estado + follow-ups pendientes (`next_followup_at`)
- [ ] UI: selección múltiple en kanban → comparar; vista dashboard; botón seguimiento IA
- [ ] Actualizar `docs/memoria/` capítulos 05-desarrollo, 06-implantacion (y otros según avance)

## Restricciones

- Clave LLM nunca en frontend ni en scraper
- **No commit** salvo que el usuario lo pida
- Recortable si falta tiempo: comparador IA → post-MVP (documentar en memoria)

## Verificación

- Comparar 2 ofertas con perfil completo → respuesta con recomendación
- Perfil incompleto → bloqueo con enlace a ajustes
- Dashboard muestra conteos por estado
