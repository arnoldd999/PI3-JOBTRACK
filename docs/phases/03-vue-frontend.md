# Fase 3 — Vue auth + kanban + perfil

> Referencia: `docs/BRIEFING.md`. Requiere Fase 2 completada.

## Objetivo

SPA Vue 3 con autenticación, tablero kanban (5 columnas, sin DnD aún) y pantalla de perfil profesional.

## Entregables

- [ ] `frontend/` — Vue 3 + Vite + Pinia + Vue Router
- [ ] Login / registro contra Slim (`VITE_API_URL=http://localhost:8080`)
- [ ] Guard de rutas con JWT (store Pinia)
- [ ] Vista kanban: 5 columnas (`to_apply`, `applied`, `interview`, `offer`, `rejected`)
- [ ] Listar/crear/editar/eliminar tarjetas vía API (click o formulario; DnD en fase 4)
- [ ] Ajustes → Mi perfil: formulario skills, experience_years, remote_preference, min_salary…
- [ ] Layout base (nav, logout)

## Restricciones

- Vue **nunca** llama a FastAPI — solo Slim
- Sin módulo IA en esta fase
- **No commit** salvo que el usuario lo pida

## Verificación

- Flujo registro → login → kanban con tarjetas de prueba
- Guardar perfil y recargar — datos persisten
