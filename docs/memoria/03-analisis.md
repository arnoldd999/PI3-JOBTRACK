<!-- Presupuesto: 5–6 páginas -->

# 3. Análisis

## 3.1. Descripción general del sistema

> [Pendiente: Resumir qué hace JobTrack, quién lo usa y cuál es el flujo principal — registro, importar ofertas, gestionar kanban, consultar analítica y usar el comparador IA.]

## 3.2. Actores

> [Pendiente: Describir el actor principal.]

| Actor | Descripción |
|-------|-------------|
| Candidato | Usuario autenticado que gestiona sus candidaturas, perfil profesional y consultas IA |

> [Pendiente: Justificar por qué no hay panel admin ni otros actores en el MVP.]

## 3.3. Casos de uso

> [Pendiente: Completar descripción, precondiciones y flujo principal de cada caso de uso.]

### UC-01: Registro e inicio de sesión

> [Pendiente: Flujo de registro, login, emisión y renovación de JWT.]

### UC-02: Gestionar kanban de candidaturas

> [Pendiente: Crear, mover (drag & drop) y eliminar candidaturas entre los 5 estados: por aplicar, aplicado, entrevista, oferta, rechazado.]

### UC-03: Importar oferta por URL

> [Pendiente: Usuario pega URL de LinkedIn o Indeed → Slim → FastAPI → datos normalizados → cache en `job_postings` → nueva candidatura.]

### UC-04: Gestionar perfil profesional

> [Pendiente: CRUD de skills, experiencia y preferencias laborales. Campos obligatorios para habilitar comparador.]

### UC-05: Comparar candidaturas con IA

> [Pendiente: Seleccionar 2–4 candidaturas → enviar perfil + ofertas al LLM → mostrar recomendación personalizada.]

### UC-06: Consultar dashboard analítico

> [Pendiente: Visualizar embudo por estado y listado de seguimientos pendientes.]

```mermaid
flowchart TD
  Candidato[Candidato]
  Candidato --> UC01[UC01_Auth]
  Candidato --> UC02[UC02_Kanban]
  Candidato --> UC03[UC03_ImportarURL]
  Candidato --> UC04[UC04_Perfil]
  Candidato --> UC05[UC05_ComparadorIA]
  Candidato --> UC06[UC06_Dashboard]
  UC03 --> FastAPI[FastAPI_JobSpy]
  UC05 --> LLM[API_LLM]
```

## 3.4. Requisitos funcionales

> [Pendiente: Expandir cada requisito con criterio de aceptación breve.]

| ID | Requisito |
|----|-----------|
| RF-01 | El sistema permitirá registrar usuarios e iniciar sesión con JWT |
| RF-02 | El sistema mostrará un kanban de 5 columnas con drag & drop |
| RF-03 | El sistema importará ofertas desde URL de LinkedIn e Indeed |
| RF-04 | El sistema almacenará ofertas en cache (`job_postings`) para evitar re-scraping |
| RF-05 | El usuario podrá gestionar su perfil profesional (skills, experiencia, preferencias) |
| RF-06 | El comparador IA exigirá perfil completo antes de ejecutarse (Opción A) |
| RF-07 | El comparador IA analizará entre 2 y 4 candidaturas seleccionadas |
| RF-08 | El dashboard mostrará embudo de estados y seguimientos pendientes |
| RF-09 | El sistema registrará historial de cambios de estado (`application_status_history`) |

## 3.5. Requisitos no funcionales

> [Pendiente: Detallar métricas o restricciones concretas donde aplique.]

| ID | Requisito |
|----|-----------|
| RNF-01 | Autenticación mediante JWT con expiración configurable |
| RNF-02 | Interfaz responsive (mínimo desktop y tablet) |
| RNF-03 | Importación por URL con tiempo de respuesta razonable (< 15 s en condiciones normales) |
| RNF-04 | Separación de capas en backend: Controller → Service → Repository |
| RNF-05 | Claves de API LLM solo en servidor, nunca expuestas al frontend |
| RNF-06 | Base de datos PostgreSQL con integridad referencial |

## 3.6. Reglas de negocio

> [Pendiente: Redactar en prosa las reglas clave.]

- **RN-01 (Opción A):** El comparador IA solo se ejecuta si el perfil profesional está completo (skills, experiencia y preferencias definidas).
- **RN-02:** Una candidatura siempre pertenece a un único usuario autenticado.
- **RN-03:** Los estados del kanban son fijos: por aplicar, aplicado, entrevista, oferta, rechazado.
- **RN-04:** La importación por URL reutiliza `job_postings` si la oferta ya fue scrapeada (misma URL o mismo ID externo).

## 3.7. Restricciones

> [Pendiente: Mencionar restricciones técnicas y legales — términos de uso de portales de empleo, dependencia de scrapers no oficiales, uso responsable de API LLM.]
