# Sprint I — Laboratorio de scraping y diseño

**Semana:** 1 · **Horas estimadas:** 12 h · **Requisitos:** RF-04 (análisis)

## Objetivos

- Validar la extracción de datos de ofertas desde URLs de LinkedIn e Indeed mediante la librería JobSpy.
- Definir el alcance del MVP y los actores del sistema (candidato, API, scraper, base de datos).
- Elaborar los primeros diagramas de arquitectura y el modelo conceptual de datos.

## Tareas realizadas

### 1. Prueba de concepto del scraper

Se ejecutaron scripts de laboratorio en Python 3.12 que invocan JobSpy con una URL de ejemplo. Se comprobó que la respuesta incluye campos utilizables por la aplicación: título del puesto, nombre de empresa, ubicación, descripción, tipo de empleo y URL canónica. Se documentó la necesidad de normalizar la URL para evitar duplicados cuando el portal añade parámetros de seguimiento.

![Ejemplo de respuesta JSON del scraper](../imagenes/fetch-job-ejemplo.png)

### 2. Análisis de casos de uso

Se identificaron los flujos prioritarios:

- **Registrar usuario** e iniciar sesión.
- **Importar oferta** pegando un enlace.
- **Gestionar pipeline** en tablero kanban.
- **Consultar perfil** y obtener ayuda de IA.

Los casos secundarios (calendario, comparador, cartas) se planificaron para el sprint V sin bloquear el núcleo del producto.

### 3. Diseño de arquitectura

Se adoptó una arquitectura de tres capas más microservicio:

- **Presentación:** SPA Vue servida por Vite.
- **Aplicación:** API REST Slim que orquesta reglas de negocio.
- **Integración:** FastAPI para scraping; API DeepSeek para IA.
- **Datos:** PostgreSQL relacional.

![Diagrama de arquitectura del sistema](../imagenes/arquitectura.svg)

### 4. Boceto del modelo de datos

Entidades principales acordadas: `users`, `profiles`, `job_postings` (catálogo global de ofertas), `applications` (relación usuario–oferta con estado y metadatos) y `status_history` para auditoría de cambios de columna en el kanban.

## Decisiones técnicas

| Decisión | Alternativa descartada | Motivo |
|----------|------------------------|--------|
| Microservicio FastAPI para scrape | Scraping dentro de PHP | Ecosistema Python de JobSpy; aislamiento de fallos |
| Ofertas globales + candidaturas por usuario | Duplicar oferta por usuario | Menos almacenamiento; coherencia al reimportar |
| Monorepo | Repositorios separados | Simplicidad en proyecto académico |

## Dificultades

- **Versión de Python:** JobSpy no soporta Python 3.14; se fijó 3.12 en el entorno virtual del proyecto.
- **Variabilidad del HTML de portales:** se asume que JobSpy se actualiza; el MVP no implementa parsers propios.

## Resultado del sprint

Al finalizar el sprint I existía confianza en la viabilidad del scraping bajo demanda y un diseño estable que guio la implementación de la base de datos (sprint II) y del backend (sprint III). No se desplegó código de producción aún; el valor fue reducir incertidumbre técnica antes de invertir horas en la API.
