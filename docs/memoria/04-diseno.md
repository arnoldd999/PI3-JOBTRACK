<!-- Presupuesto: 8–10 páginas -->

# 4. Diseño

## 4.1. Arquitectura del sistema

> [Pendiente: Describir la arquitectura multi-capa y la comunicación entre servicios.]

```mermaid
flowchart LR
  Vue[Vue3_Frontend] -->|JWT_REST| Slim[Slim_PHP_API]
  Slim --> PG[(PostgreSQL)]
  Slim -->|HTTP| FastAPI[FastAPI_JobSpy]
  FastAPI --> Cache[job_postings_cache]
  Slim -->|prompt| LLM[LLM_API]
```

![Arquitectura del sistema](imagenes/arquitectura.png)

> [Pendiente: Si Mermaid no se renderiza en el PDF, usar la imagen exportada `imagenes/arquitectura.png`.]

### 4.1.1. Capas del backend Slim

> [Pendiente: Explicar responsabilidad de cada capa.]

| Capa | Responsabilidad |
|------|-----------------|
| Controller | Recibe peticiones HTTP, valida entrada, devuelve respuestas JSON |
| Service | Lógica de negocio, orquestación (scraper, LLM, reglas) |
| Repository | Acceso a datos PostgreSQL |

## 4.2. Modelo de datos

> [Pendiente: Describir relaciones entre entidades y justificar diseño normalizado.]

![Diagrama entidad-relación](imagenes/er-diagrama.png)

### 4.2.1. Tabla `users`

> [Pendiente: Campos — id, email, password_hash, created_at, etc.]

### 4.2.2. Tabla `user_profiles`

> [Pendiente: Campos — user_id (FK), skills (JSON/array), experience, preferences, profile_complete (computed o flag).]

### 4.2.3. Tabla `job_postings`

> [Pendiente: Campos — id, external_id, site, job_url, title, company, location, description, raw_json, scraped_at.]

### 4.2.4. Tabla `applications`

> [Pendiente: Campos — id, user_id (FK), job_posting_id (FK), status, notes, applied_at, created_at.]

### 4.2.5. Tabla `application_status_history`

> [Pendiente: Campos — id, application_id (FK), from_status, to_status, changed_at.]

```mermaid
erDiagram
  users ||--o| user_profiles : has
  users ||--o{ applications : owns
  job_postings ||--o{ applications : references
  applications ||--o{ application_status_history : tracks
```

## 4.3. Diseño de la API REST

> [Pendiente: Completar endpoints con método, ruta y descripción breve.]

### 4.3.1. Autenticación

| Método | Ruta | Descripción |
|--------|------|-------------|
| POST | `/api/auth/register` | Registro de usuario |
| POST | `/api/auth/login` | Login, devuelve JWT |
| GET | `/api/auth/me` | Usuario autenticado |

### 4.3.2. Candidaturas (kanban)

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/api/applications` | Listar candidaturas del usuario |
| POST | `/api/applications` | Crear candidatura |
| PATCH | `/api/applications/{id}` | Actualizar estado u otros campos |
| DELETE | `/api/applications/{id}` | Eliminar candidatura |

### 4.3.3. Importación de ofertas

| Método | Ruta | Descripción |
|--------|------|-------------|
| POST | `/api/jobs/import` | Importar oferta por URL (proxy a FastAPI) |

### 4.3.4. Perfil profesional

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/api/profile` | Obtener perfil |
| PUT | `/api/profile` | Actualizar perfil |

### 4.3.5. IA

| Método | Ruta | Descripción |
|--------|------|-------------|
| POST | `/api/ai/compare` | Comparar 2–4 candidaturas (exige perfil completo) |

### 4.3.6. Analítica

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/api/analytics/funnel` | Datos del embudo por estado |
| GET | `/api/analytics/follow-ups` | Seguimientos pendientes |

## 4.4. Flujo de importación por URL

> [Pendiente: Describir paso a paso el flujo y manejo de errores.]

```mermaid
sequenceDiagram
  participant U as Usuario
  participant V as Vue
  participant S as Slim
  participant F as FastAPI
  participant DB as PostgreSQL

  U->>V: Pega URL LinkedIn/Indeed
  V->>S: POST /api/jobs/import
  S->>DB: Buscar en job_postings por URL
  alt Cache hit
    DB-->>S: Oferta existente
  else Cache miss
    S->>F: POST /fetch-job
    F-->>S: JSON normalizado
    S->>DB: INSERT job_postings
  end
  S->>DB: INSERT applications
  S-->>V: Candidatura creada
  V-->>U: Tarjeta en kanban
```

## 4.5. Diseño de interfaz de usuario

> [Pendiente: Describir navegación, layout y componentes principales por vista.]

| Vista | Ruta Vue | Descripción |
|-------|----------|-------------|
| Login / Registro | `/login` | Formularios de autenticación |
| Kanban | `/` o `/board` | 5 columnas con drag & drop |
| Perfil | `/profile` | Skills, experiencia, preferencias |
| Comparador | `/compare` | Selector 2–4 ofertas + resultado IA |
| Dashboard | `/dashboard` | Embudo + seguimientos pendientes |

![Pantalla kanban](imagenes/kanban.png)

> [Pendiente: Añadir wireframes o capturas reales cuando el frontend esté implementado.]

## 4.6. Seguridad

> [Pendiente: Detallar medidas de seguridad.]

- JWT en cabecera `Authorization: Bearer`
- Contraseñas hasheadas (bcrypt o argon2)
- Validación de entrada en Controller y Service
- CORS configurado solo para origen del frontend
- Clave API LLM en variables de entorno del servidor Slim
- Aislamiento de datos por `user_id` en todas las consultas

## 4.7. Diseño del módulo IA

> [Pendiente: Esquema del prompt del comparador — entrada (perfil + N ofertas), salida (recomendación estructurada), validación de perfil completo antes de la llamada.]
