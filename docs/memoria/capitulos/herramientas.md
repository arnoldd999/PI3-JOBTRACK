# Herramientas y tecnologías

En esta sección se describen las herramientas empleadas durante el análisis, diseño, desarrollo e implantación de JobTrack. La elección responde a criterios de madurez del ecosistema, curva de aprendizaje acorde al ciclo formativo y capacidad de integración entre capas.

## Entorno de desarrollo

| Herramienta | Uso en el proyecto |
|-------------|-------------------|
| **Visual Studio Code** | Editor principal: resaltado de sintaxis, terminal integrada, extensiones para Vue, PHP y Markdown PDF |
| **Git** | Control de versiones, ramas de trabajo y historial de cambios del monorepo |
| **Docker Desktop** | Contenedor PostgreSQL y orquestación local mediante `docker-compose` |
| **Composer** | Gestión de dependencias PHP del backend Slim |
| **npm** | Gestión de dependencias y scripts del frontend Vue (Vite) |
| **Python 3.12 + venv** | Entorno del microservicio FastAPI y librería JobSpy para scraping |

## Stack tecnológico por capa

### Frontend — Vue 3 y PrimeVue

**Vue 3** (Composition API) proporciona reactividad y componentes reutilizables para las vistas de kanban, perfil, analítica y autenticación. **Vite** actúa como bundler y servidor de desarrollo con recarga en caliente. **PrimeVue** aporta componentes de interfaz coherentes (diálogos, tablas, formularios, toasts) y soporte de temas claro/oscuro. **Pinia** centraliza el estado de sesión, candidaturas y perfil. **Vue Router** gestiona rutas públicas y protegidas.

### Backend — Slim 4 (PHP)

**Slim Framework 4** implementa la API REST que expone recursos de usuarios, perfiles, candidaturas, importación e IA. La arquitectura se organiza en controladores, servicios y repositorios, con inyección de dependencias ligera y middleware JWT para rutas autenticadas. **PDO** accede a PostgreSQL de forma parametrizada.

### Persistencia — PostgreSQL

**PostgreSQL 16** almacena usuarios, perfiles, ofertas normalizadas (`job_postings`), candidaturas (`applications`), historial de estados y metadatos de CV. Las migraciones SQL versionadas permiten reproducir el esquema en cualquier entorno.

### Microservicio de scraping — FastAPI

**FastAPI** expone un endpoint de importación que recibe una URL de oferta, invoca **JobSpy** para extraer título, empresa, ubicación, descripción y metadatos, y devuelve JSON al backend Slim. Se ejecuta de forma independiente en el puerto 8001.

### Seguridad — JWT y Google OAuth

La autenticación se basa en **JSON Web Tokens** firmados con clave secreta; el cliente envía el token en la cabecera `Authorization`. Opcionalmente, el registro e inicio de sesión con **Google OAuth 2.0** verifica el ID token en servidor y vincula o crea la cuenta del usuario.

### Inteligencia artificial — DeepSeek

Las funciones de enriquecimiento de ofertas, comparador multi-oferta, generación de cartas de presentación y borradores de seguimiento consumen la API de **DeepSeek** mediante peticiones HTTP desde servicios PHP dedicados, con prompts estructurados y validación de respuestas.

## Herramientas de documentación y entrega

| Herramienta | Uso |
|-------------|-----|
| Markdown | Redacción de la memoria en capítulos modulares |
| Markdown PDF (extensión VS Code) | Exportación de `_memoria-entrega.md` a PDF |
| PowerShell (`build-memoria.ps1`) | Concatenación automatizada de capítulos |

## Resumen de versiones relevantes

| Componente | Versión orientativa |
|------------|---------------------|
| PHP | 8.2+ |
| Vue | 3.x |
| Slim | 4.x |
| PostgreSQL | 16 (imagen Docker) |
| Python | 3.12 (requisito JobSpy) |
| FastAPI | 0.1xx |

La coherencia entre versiones documentadas en `composer.json`, `package.json` y `docker-compose.yml` garantiza la reproducibilidad del entorno de desarrollo descrito en el README del repositorio.
