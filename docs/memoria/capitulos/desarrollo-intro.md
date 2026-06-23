# Desarrollo del proyecto

## Metodología

El desarrollo de JobTrack sigue una aproximación **ágil** adaptada al calendario del ciclo formativo: seis **sprints** con duración variable (entre tres y cinco días efectivos cada uno), reuniones breves de planificación al inicio y revisión al cierre, y un backlog priorizado según la tabla de requisitos funcionales del capítulo de viabilidad.

No se ha utilizado un framework Scrum completo (roles de Product Owner dedicado, daily stand-ups formales), pero sí se aplican sus principios: incrementos entregables, feedback temprano del tutor y replanificación al detectar bloqueos — por ejemplo, la incompatibilidad de JobSpy con Python 3.14, resuelta fijando la versión 3.12 en la documentación de arranque.

## Distribución temporal

| Parámetro | Valor |
|-----------|-------|
| Duración total | 3 semanas |
| Sprints | 6 (I a VI) |
| Horas estimadas | ~80 h |
| Repositorio | Monorepo (`frontend/`, `backend/`, `scraper/`, `database/`) |

## Mapa de sprints

| Sprint | Enfoque | Semana(s) |
|--------|---------|-----------|
| **I** | Laboratorio de scraping y diseño | 1 |
| **II** | PostgreSQL, Docker y FastAPI | 1 |
| **III** | API REST con Slim (auth, candidaturas, importación) | 1–2 |
| **IV** | Cliente Vue: kanban y navegación | 2 |
| **V** | Funcionalidad ampliada: perfil, IA, analítica, calendario | 2–3 |
| **VI** | Accesibilidad, pulido visual y memoria | 3 |

## Criterios transversales de calidad

Durante todos los sprints se han perseguido los siguientes criterios:

- **Código legible:** separación controlador / servicio / repositorio en PHP; composables y stores en Vue.
- **API coherente:** respuestas JSON uniformes, códigos HTTP semánticos y mensajes de error comprensibles.
- **Seguridad mínima:** contraseñas con `password_hash`, consultas preparadas, validación de URLs en importación.
- **Reproducibilidad:** `docker-compose.yml`, ficheros `.env.example` y README con pasos de arranque en Windows.

## Estructura de este capítulo

Cada sprint se documenta en un subapartado independiente (`sprint-01.md` … `sprint-06.md`) con:

1. Objetivos del sprint y relación con requisitos funcionales.
2. Tareas realizadas y decisiones técnicas relevantes.
3. Dificultades encontradas y soluciones aplicadas.
4. Ilustraciones y capturas de pantalla del incremento correspondiente.

El lector puede seguir la evolución del producto de forma cronológica o consultar directamente el sprint de su interés. La integración final del MVP se resume en el capítulo de conclusiones.

## Entorno de integración

Al cierre del sprint IV ya era posible ejecutar el flujo completo en local:

1. `docker compose up -d` — PostgreSQL.
2. Backend Slim en el puerto 8080.
3. Scraper FastAPI en el puerto 8001.
4. Frontend Vite en el puerto 5173.

Esta configuración se mantiene como referencia para las capturas de la memoria y para la demostración ante el tribunal.
