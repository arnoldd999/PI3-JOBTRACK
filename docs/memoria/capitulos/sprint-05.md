# Sprint V — Producto ampliado (perfil, IA y analítica)

**Semanas:** 2–3 · **Horas estimadas:** 12 h · **Requisitos:** RF-03, RF-07, RF-09 a RF-16

## Objetivos

- Completar el perfil profesional y la subida de CV.
- Finalizar importación por URL con vista previa y feedback de duplicados.
- Integrar servicios de IA (DeepSeek): enriquecimiento, comparador, cartas y follow-up.
- Entregar dashboard analítico, calendario, bandeja de entrada y onboarding.

## Tareas realizadas

### 1. Perfil profesional

`ProfileView` permite editar rol objetivo, habilidades con autocompletado, resumen y CV (texto o archivo). El indicador de completitud bloquea o advierte cuando las funciones de IA requieren datos mínimos (`ProfileIncompleteModal`).

![Formulario de perfil profesional](../imagenes/perfil.png)

### 2. Importación de ofertas

`ImportJobModal` guía al usuario: pegar URL → llamada a `POST /api/jobs/import` → vista previa de título, empresa y descripción → confirmación. Se muestran avisos si la oferta estaba en caché o si ya existía una candidatura duplicada.

![Modal de importación por URL](../imagenes/import-url.png)

### 3. Servicios de inteligencia artificial

En el backend, servicios dedicados encapsulan los prompts y la comunicación con DeepSeek:

| Servicio | Función |
|----------|---------|
| `AiJobEnrichmentService` | Resume y estructura la descripción de la oferta |
| `AiCompareService` | Tabla comparativa entre 2–4 candidaturas seleccionadas |
| `AiCoverLetterService` | Carta de presentación personalizada |
| `AiFollowUpService` | Borrador de email de seguimiento |
| `MatchScoreService` | Puntuación heurística + IA de encaje perfil–oferta |

![Comparador de ofertas con IA](../imagenes/comparador.png)

Modales asociados en frontend: `CompareModal`, `CoverLetterModal`, `FollowUpModal`.

### 4. Detalle ampliado de candidatura

`ApplicationDetailModal` muestra historial de estados (`status_history`), notas, fechas de entrevista, checklist de tareas y accesos a acciones de IA desde la tarjeta.

### 5. Analítica y vistas complementarias

- **DashboardView** — embudo por estado, contadores y seguimientos sugeridos.
- **CalendarView** — eventos derivados de fechas límite y entrevistas (`calendarEvents.js`).
- **InboxView** — recordatorios agrupados (entrevistas próximas, candidaturas estancadas).
- **OnboardingWizard** — pasos guiados tras el primer acceso.

![Panel de analítica](../imagenes/dashboard.png)

### 6. OAuth Google en interfaz

`GoogleSignInButton` y `AuthSocialSection` integran el flujo de ID token con la pantalla de autenticación unificada (tabs login/registro).

## Decisiones técnicas

- **IA opcional:** sin `DEEPSEEK_API_KEY` las rutas devuelven error controlado; la app sigue usable para kanban e importación.
- **Renderizado Markdown** en respuestas largas de IA (`renderMarkdown.js`) con sanitización básica.
- **Checklist por candidatura** (migración 006) para tareas tipo «enviar portfolio» sin salir de JobTrack.

## Dificultades

- **Latencia de IA:** spinners y deshabilitación de botones durante la generación; mensajes si se excede timeout.
- **Coste de tokens:** prompts acotados con extractos de descripción y perfil, no volcado íntegro de CV en cada petición.

## Resultado del sprint

El MVP alcanza el alcance funcional previsto: un candidato puede importar ofertas, organizarlas en kanban, mantener perfil, obtener métricas y apoyarse en IA para decisiones y redacción. Queda pendiente el pulido de accesibilidad y la documentación final (sprint VI).
