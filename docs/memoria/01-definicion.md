<!-- Presupuesto: 3–4 páginas -->

# 1. Definición del proyecto

## 1.1. Contexto y motivación

> [Pendiente: Describir el problema de la búsqueda de empleo dispersa — ofertas en LinkedIn, Indeed y otros portales sin un punto único de seguimiento. Mencionar la dificultad de comparar candidaturas y recordar en qué fase está cada proceso.]

## 1.2. Propuesta: JobTrack

> [Pendiente: Presentar JobTrack como kanban de candidaturas laborales que centraliza el seguimiento, permite importar ofertas por URL y ofrece un comparador asistido por IA basado en el perfil profesional del usuario.]

## 1.3. Objetivos

### 1.3.1. Objetivo general

> [Pendiente: Redactar el objetivo general del proyecto — desarrollar una aplicación web que ayude al candidato a organizar, analizar y priorizar sus procesos de selección.]

### 1.3.2. Objetivos específicos

> [Pendiente: Listar objetivos específicos alineados con el MVP:]
>
> - Autenticación segura con JWT
> - Kanban con 5 estados y drag & drop
> - Importación de ofertas por URL (LinkedIn, Indeed)
> - Perfil profesional obligatorio para el comparador IA
> - Comparador IA de 2–4 candidaturas con recomendación personalizada
> - Dashboard analítico lite (embudo + seguimientos pendientes)

## 1.4. Alcance del MVP

### 1.4.1. Funcionalidades incluidas

> [Pendiente: Detallar brevemente cada funcionalidad del MVP con una frase de descripción.]

### 1.4.2. Fuera de alcance

> [Pendiente: Explicitar exclusiones:]
>
> - Panel de administración
> - Tutoriales genéricos de REST, Angular o instalación manual de WAMP
> - ZipRecruiter/Glassdoor, cola Redis, fallback IA por texto pegado (v1.5)

## 1.5. Stack tecnológico

> [Pendiente: Completar la tabla con una línea de justificación por capa.]

| Capa | Tecnología | Rol |
|------|------------|-----|
| Frontend | Vue 3 + Vite + Pinia + Vue Router | Interfaz de usuario SPA |
| Backend | Slim PHP + JWT | API REST, lógica de negocio |
| Scraper | FastAPI + JobSpy (Python 3.12) | Extracción de ofertas por URL |
| Base de datos | PostgreSQL | Persistencia |
| IA | API LLM (vía Slim) | Comparador y seguimiento |

## 1.6. Referencia de estructura

> [Pendiente: Mencionar que la memoria sigue la estructura del proyecto de referencia DAW (definición → planificación → análisis → diseño → desarrollo → implantación → conclusiones → bibliografía), adaptada a un documento de 35–40 páginas.]
