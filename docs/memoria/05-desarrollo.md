<!-- Presupuesto: 10–12 páginas -->

# 5. Desarrollo

> **Nota:** Este capítulo documenta la implementación de cada módulo. No incluye tutoriales genéricos de REST, Vue o instalación manual de WAMP.

## 5.1. Estructura del repositorio

> [Pendiente: Describir la organización de carpetas del monorepo — `frontend/`, `backend/`, `scraper/`, `docs/`, etc.]

## 5.2. Módulo scraper (Python / JobSpy)

> [Pendiente: Documentar `fetch_job.py` — detección de portal, extracción de ID, normalización JSON.]

El scraper reutiliza los scrapers internos de JobSpy para obtener datos de una oferta a partir de su URL. Portales soportados en el MVP: LinkedIn e Indeed.

![Ejemplo salida JSON del scraper](imagenes/fetch-job-ejemplo.png)

> [Pendiente: Incluir fragmento corto (5–15 líneas) de `detect_site()` o `fetch_linkedin()` como ejemplo representativo.]

**Archivos relevantes:**

- `fetch_job.py` — script principal de extracción
- `oferta_linkedin.json`, `oferta_indeed.json` — ejemplos de salida normalizada

## 5.3. API scraper (FastAPI)

> [Pendiente: Describir el servicio FastAPI — endpoint `POST /fetch-job`, validación de URL, invocación de `fetch_job.py`, manejo de errores.]

> [Pendiente: Incluir fragmento del endpoint y modelo Pydantic de respuesta.]

## 5.4. Backend API (Slim PHP)

### 5.4.1. Autenticación JWT

> [Pendiente: Registro, login, middleware de autenticación, estructura Controller → Service → Repository.]

### 5.4.2. Gestión de candidaturas

> [Pendiente: CRUD de `applications`, cambio de estado con registro en `application_status_history`.]

### 5.4.3. Proxy de importación

> [Pendiente: `JobImportService` — consulta cache, llama a FastAPI si no existe, crea candidatura.]

### 5.4.4. Servicio LLM

> [Pendiente: `AiCompareService` — valida perfil completo, construye prompt, parsea respuesta.]

> [Pendiente: Incluir fragmento corto de un Controller o Service representativo.]

## 5.5. Frontend (Vue 3)

### 5.5.1. Configuración y rutas

> [Pendiente: Vite, Vue Router, rutas protegidas con guard de autenticación.]

![Pantalla login](imagenes/login.png)

### 5.5.2. Stores Pinia

> [Pendiente: `authStore`, `applicationsStore`, `profileStore` — estado y acciones principales.]

### 5.5.3. Kanban con drag & drop

> [Pendiente: Componente de tablero, 5 columnas, librería DnD utilizada, sincronización con API al soltar tarjeta.]

![Vista kanban](imagenes/kanban.png)

### 5.5.4. Importación por URL

> [Pendiente: Modal o formulario, validación de URL, feedback de carga y errores.]

![Importación por URL](imagenes/import-url.png)

### 5.5.5. Perfil profesional

> [Pendiente: Formulario de skills, experiencia y preferencias. Indicador de perfil completo/incompleto.]

![Perfil profesional](imagenes/perfil.png)

### 5.5.6. Comparador IA

> [Pendiente: Selector de 2–4 candidaturas, bloqueo si perfil incompleto, visualización del resultado.]

![Comparador IA](imagenes/comparador.png)

### 5.5.7. Dashboard analítico

> [Pendiente: Gráfico de embudo y lista de seguimientos pendientes.]

![Dashboard](imagenes/dashboard.png)

## 5.6. Módulo IA (comparador)

> [Pendiente: Estructura del prompt, campos enviados (perfil + ofertas), formato de respuesta esperado, manejo de errores de API.]

> [Pendiente: Mencionar opcionalmente mensaje de seguimiento IA si se implementa.]

## 5.7. Base de datos

> [Pendiente: Migraciones o scripts SQL, índices en `job_url` y `user_id`, constraints de FK.]

## 5.8. Decisiones técnicas destacadas

> [Pendiente: Justificar brevemente decisiones clave — por qué Slim, por qué servicio Python separado para scraping, por qué perfil obligatorio (Opción A), cache de `job_postings`.]
