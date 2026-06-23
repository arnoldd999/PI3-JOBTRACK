# Estudio de viabilidad

Antes de abordar la implementación se ha realizado un análisis de viabilidad técnica, de mercado y organizativa del proyecto JobTrack, con el fin de justificar la inversión de tiempo (~80 horas) y la elección de funcionalidades del MVP.

## Ventajas

- **Necesidad real:** candidatos y recién graduados gestionan procesos de selección complejos; un kanban especializado aporta claridad frente a herramientas genéricas.
- **Stack alineado con el ciclo DAW:** Vue, PHP, SQL y Docker cubren competencias del módulo de proyecto y facilitan la evaluación por parte del tribunal.
- **Separación de responsabilidades:** el scraper en Python evita mezclar extracción web frágil con la lógica de negocio PHP; el frontend permanece desacoplado vía API REST.
- **Reutilización de ofertas:** almacenar `job_postings` de forma global reduce llamadas al scraper y homogeneiza datos entre usuarios que importen la misma URL.
- **Diferenciación con IA:** enriquecimiento, comparación y redacción asistida añaden valor perceptible sin requerir un equipo de datos.
- **Coste de infraestructura en desarrollo:** PostgreSQL en Docker y APIs con planes gratuitos o de bajo coste permiten prototipar sin gasto inicial elevado.

## Desventajas y riesgos

| Riesgo | Mitigación adoptada |
|--------|---------------------|
| Cambios en el HTML de LinkedIn/Indeed | Uso de JobSpy mantenida por la comunidad; fallback manual si falla el scrape |
| Dependencia de API de IA externa | Funciones degradadas si no hay clave; mensajes claros al usuario |
| Scraping y términos de uso de portales | Uso educativo/MVP; importación bajo demanda del usuario, no rastreo masivo |
| Plazo corto (3 semanas) | Priorización estricta por sprints; funciones avanzadas relegadas a mejoras |
| Seguridad de tokens y CVs | JWT en cabecera, contraseñas hasheadas, almacenamiento de CV en disco con control de acceso |

## Segmentación de usuarios

| Segmento | Necesidad principal | Cómo responde JobTrack |
|----------|--------------------|-----------------------|
| Estudiante DAW en prácticas | Organizar primeras candidaturas | Kanban simple, onboarding, perfil guiado |
| Profesional en transición | Comparar ofertas y priorizar | Comparador IA y puntuación de encaje |
| Usuario intensivo en portales | Evitar duplicar datos al importar | Caché de ofertas y detección de duplicados |
| Usuario con perfil incompleto | Saber qué falta para usar IA | Indicadores de perfil y modal de aviso |

La segmentación no implica multi-tenant empresarial en el MVP: un usuario equivale a una cuenta individual con sus candidaturas aisladas por `user_id`.

## Requisitos funcionales

| ID | Requisito | Prioridad | Sprint |
|----|-----------|-----------|--------|
| RF-01 | Registro e inicio de sesión con email y contraseña | Alta | III |
| RF-02 | Inicio de sesión con Google OAuth | Media | III |
| RF-03 | Gestión de perfil profesional (rol, skills, CV) | Alta | V |
| RF-04 | Importar oferta por URL (LinkedIn/Indeed) | Alta | I–II |
| RF-05 | Visualizar candidaturas en tablero kanban | Alta | IV |
| RF-06 | Cambiar estado mediante arrastre o selector | Alta | IV |
| RF-07 | Ver detalle, notas e historial de una candidatura | Alta | V |
| RF-08 | Buscar y filtrar candidaturas en el tablero | Media | IV |
| RF-09 | Enriquecer oferta con IA tras importación | Media | V |
| RF-10 | Comparar 2–4 ofertas con IA | Media | V |
| RF-11 | Generar carta de presentación asistida | Media | V |
| RF-12 | Generar borrador de seguimiento (follow-up) | Baja | V |
| RF-13 | Panel de analítica / embudo de estados | Media | V |
| RF-14 | Calendario con fechas de entrevistas y límites | Baja | V |
| RF-15 | Bandeja de recordatorios | Baja | V |
| RF-16 | Onboarding inicial para nuevos usuarios | Media | V |
| RF-17 | Tema claro/oscuro y criterios de accesibilidad | Media | VI |
| RF-18 | Ajustes de cuenta y cierre de sesión | Media | VI |

## Viabilidad económica y temporal

El proyecto se ha planteado como trabajo académico sin modelo de negocio inmediato. Los costes directos se limitan al consumo opcional de la API DeepSeek y a la máquina de desarrollo del alumno. La planificación en seis sprints de tres semanas resulta viable siempre que se respete el orden de dependencias: primero datos y APIs, después interfaz kanban, y por último funciones de valor añadido e informe.

## Conclusión de viabilidad

JobTrack es **viable** como MVP formativo: resuelve un problema reconocible, utiliza tecnologías dominadas en el ciclo, asume riesgos conocidos del scraping con mitigaciones razonables y entrega un artefacto demostrable en el plazo previsto. Las limitaciones asumidas (un solo entorno local, cobertura parcial de portales, IA opcional) no invalidan el aprendizaje ni la utilidad para el usuario objetivo.
