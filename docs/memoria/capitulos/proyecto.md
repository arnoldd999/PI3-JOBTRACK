# Descripción y objetivo del proyecto

## Descripción

**JobTrack** es un portal web orientado a personas en búsqueda activa de empleo que necesitan un único punto de referencia para sus candidaturas. A diferencia de guardar enlaces en el navegador o anotar estados en una hoja de cálculo, la aplicación ofrece un flujo visual tipo kanban: cada oferta es una tarjeta que el usuario desplaza entre columnas según avance el proceso (interés, aplicado, entrevista, oferta, rechazado, etc.).

El ciclo de vida de una candidatura comienza con la **importación por URL**. El usuario pega el enlace de una oferta publicada en LinkedIn o Indeed; el sistema delega la extracción de datos al microservicio FastAPI y persiste la oferta de forma normalizada. Si la misma URL ya existía en la base de datos, se reutiliza el registro para evitar duplicados. A continuación se crea o actualiza la candidatura del usuario y, cuando está configurada la API de IA, se puede enriquecer la descripción o calcular una puntuación de encaje respecto al perfil.

El **perfil profesional** recoge rol objetivo, habilidades, experiencia resumida y CV en texto o archivo. Este perfil alimenta las funciones de IA: comparación entre varias ofertas abiertas, redacción asistida de cartas de presentación y sugerencias de mensajes de seguimiento. Un **panel de analítica** resume el embudo de estados y ayuda a detectar cuellos de botella (por ejemplo, muchas candidaturas en «aplicado» sin respuesta).

La aplicación incluye **onboarding** guiado para nuevos usuarios, **bandeja de entrada** con recordatorios, **vista de calendario** derivada de fechas relevantes, **ajustes de cuenta** y criterios de **accesibilidad** (regiones live, contraste y navegación por teclado) incorporados en la fase final del proyecto.

## Objetivo general

Diseñar e implementar un MVP de gestión de candidaturas laborales accesible desde el navegador, que integre importación automática de ofertas, seguimiento visual del pipeline de selección y asistencia mediante IA, demostrando competencias del ciclo DAW en desarrollo full-stack, bases de datos, APIs REST, despliegue local con contenedores y documentación técnica.

## Objetivos específicos

1. **Analizar** el problema de la dispersión de información en procesos de selección y definir requisitos funcionales acotados a un MVP.
2. **Diseñar** la arquitectura en capas (cliente SPA, API PHP, scraper Python, PostgreSQL) y el modelo de datos relacional.
3. **Implementar** autenticación segura con JWT y registro de usuarios, incluyendo OAuth con Google.
4. **Desarrollar** el tablero kanban con arrastre entre columnas, búsqueda y detalle de candidatura.
5. **Integrar** el servicio de scraping y la API de IA para importación enriquecida y herramientas de apoyo al candidato.
6. **Validar** el sistema en entorno local documentado (Docker + scripts de arranque) y redactar la memoria del proyecto.

## Alcance del MVP

| Incluido | Fuera de alcance (mejoras futuras) |
|----------|-------------------------------------|
| Importación LinkedIn/Indeed por URL | Sincronización con todos los portales nacionales |
| Kanban con estados configurables | Aplicación móvil nativa |
| Perfil, CV y puntuación de encaje | Envío automático de correos al reclutador |
| Comparador y cartas IA | Despliegue productivo en cloud |
| Analítica básica y calendario | Suite completa de tests automatizados |

El alcance se ha mantenido deliberadamente acotado para entregar un producto demostrable en el plazo de tres semanas, dejando trazada una hoja de ruta de evolución en el capítulo de mejoras.
