# Planificación temporal — Diagrama de Gantt

![Diagrama de Gantt del proyecto JobTrack](../imagenes/gantt.svg)

El desarrollo de JobTrack se ha organizado en **tres semanas** de calendario académico, con una dedicación estimada de **~80 horas** en total. El trabajo se estructura en **seis sprints** incrementales; cada sprint entrega un incremento verificable del producto.

## Semana 1

| Sprint | Actividades principales | Horas est. | Entregable |
|--------|-------------------------|------------|------------|
| **I — Laboratorio y diseño** | Pruebas de scraping con JobSpy; definición de casos de uso; boceto de arquitectura y modelo de datos | 12 h | Informe de viabilidad del scrape; diagramas iniciales |
| **II — Base de datos y scraper** | Docker Compose con PostgreSQL; migraciones SQL; microservicio FastAPI con endpoint `/import` | 14 h | BD operativa; API de scraping documentada |
| **III — Backend Slim (inicio)** | Esqueleto Slim; conexión PDO; repositorios; registro/login JWT | 14 h | API de autenticación y usuarios |

## Semana 2

| Sprint | Actividades principales | Horas est. | Entregable |
|--------|-------------------------|------------|------------|
| **III — Backend Slim (continuación)** | CRUD de candidaturas; importación vía ScraperClient; middleware JWT | 8 h | Endpoints REST de aplicaciones e importación |
| **IV — Frontend Vue kanban** | Proyecto Vite+Vue; Pinia; tablero con columnas; drag-and-drop; rutas protegidas | 16 h | Interfaz kanban funcional contra la API |

## Semana 3

| Sprint | Actividades principales | Horas est. | Entregable |
|--------|-------------------------|------------|------------|
| **V — Producto ampliado** | Perfil, IA (comparador, cartas, follow-up); dashboard; calendario; inbox; onboarding | 12 h | MVP con funciones de valor añadido |
| **VI — Pulido y memoria** | Accesibilidad; tema oscuro; capturas; redacción de memoria; script de build PDF | 4 h | Memoria y demo lista para entrega |

## Dependencias entre sprints

```
Sprint I  ──► Sprint II  ──► Sprint III  ──► Sprint IV  ──► Sprint V  ──► Sprint VI
(diseño)      (datos+API      (backend         (kanban)        (IA+extras)     (a11y+doc)
               scraper)        REST)
```

No se inicia el frontend kanban (IV) hasta disponer de endpoints estables de candidaturas (III). Las funciones de IA (V) requieren perfil de usuario y ofertas importadas. La memoria (VI) se redacta en paralelo con las últimas correcciones de interfaz.

## Hitos de revisión

| Hito | Fin de semana | Criterio de aceptación |
|------|---------------|------------------------|
| H1 — Datos y scrape | Semana 1 | `curl` al scraper devuelve JSON válido; tablas creadas en PostgreSQL |
| H2 — API completa | Semana 2 (mitad) | Login JWT + listado/creación de candidaturas vía Postman o curl |
| H3 — Kanban usable | Semana 2 | Usuario mueve tarjetas entre columnas persistiendo en BD |
| H4 — MVP cerrado | Semana 3 (mitad) | Importación, perfil, al menos una función IA y dashboard |
| H5 — Entrega | Semana 3 | PDF de memoria y repositorio con README de arranque |

La figura SVG al inicio de este capítulo resume visualmente la superposición de sprints III y V entre semanas, coherente con la metodología ágil adoptada en el proyecto.
