<!-- Presupuesto: 3–4 páginas -->

# 2. Planificación

## 2.1. Metodología

> [Pendiente: Redactar en tono académico a partir de `docs/METODOLOGIA.md` y las entradas de `docs/registro/LOG.md`.]
>
> Puntos a cubrir:
> - Desarrollo iterativo e incremental (fases 0–5, bloques de 2–4 días)
> - Laboratorio previo (scraper Python) antes del monorepo
> - Un agente/hilo por fase; verificación al cierre de cada bloque
> - Registro diario de tareas como evidencia del proceso (no solo planificación teórica)
> - Documentación en paralelo: registro operativo → memoria PDF

## 2.2. Fases del proyecto

> [Pendiente: Detallar las fases en orden:]
>
> 1. Análisis de requisitos
> 2. Diseño (arquitectura, BD, API, UI)
> 3. Backend Slim (auth, CRUD candidaturas)
> 4. Frontend Vue (kanban, vistas)
> 5. Scraper FastAPI + integración importación URL
> 6. Módulo IA (comparador, perfil obligatorio)
> 7. Pruebas e implantación

## 2.3. Cronograma

> [Pendiente: Copiar fechas **reales** desde `docs/registro/resumen.md` (tablas Progreso por fase y Calendario por semana). No inventar fechas si el registro ya las tiene.]

| Fase | Actividades principales | Duración estimada | Inicio | Fin |
|------|-------------------------|-------------------|--------|-----|
| Análisis | Requisitos, casos de uso | | | |
| Diseño | Arquitectura, ER, API | | | |
| Backend | Slim, JWT, PostgreSQL | | | |
| Frontend | Vue, Pinia, kanban | | | |
| Scraper | FastAPI, fetch_job.py | | | |
| IA | Comparador, prompts | | | |
| Pruebas | Tests manuales, ajustes | | | |

```mermaid
gantt
    title Cronograma JobTrack
    dateFormat YYYY-MM-DD
    section Analisis
    Requisitos           :a1, 2026-01-01, 7d
    section Diseno
    Arquitectura y BD    :a2, after a1, 10d
    section Desarrollo
    Backend Slim         :a3, after a2, 14d
    Frontend Vue         :a4, after a3, 14d
    Scraper FastAPI      :a5, after a2, 10d
    Modulo IA            :a6, after a4, 7d
    section Cierre
    Pruebas e implantacion :a7, after a6, 7d
```

> [Pendiente: Ajustar fechas del diagrama Gantt a las fechas reales del proyecto.]

## 2.4. Recursos y herramientas

> [Pendiente: Listar herramientas utilizadas — IDE, Git, Docker Compose, PostgreSQL, Node.js, PHP, Python 3.12, extensión Markdown PDF para la memoria. No incluir descripción de equipo humano salvo autor del proyecto.]

## 2.5. Identificación de riesgos

> [Pendiente: Completar tabla de riesgos con mitigación.]

| Riesgo | Probabilidad | Impacto | Mitigación |
|--------|--------------|---------|------------|
| Bloqueo o cambio en scrapers (LinkedIn/Indeed) | Media | Alto | Cache en `job_postings`, fallback manual |
| Límites de API LLM (coste, rate limit) | Media | Medio | Validar perfil antes de llamar, cachear respuestas |
| Perfil incompleto bloquea comparador | Baja | Medio | Validación en frontend y backend (Opción A) |
| Retraso en integración multi-servicio | Media | Medio | Docker Compose, contratos API definidos pronto |
