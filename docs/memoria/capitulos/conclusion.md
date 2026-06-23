# Conclusiones

El proyecto **JobTrack** ha cumplido el objetivo planteado al inicio del ciclo: ofrecer un portal web que centralice la gestión de candidaturas laborales mediante un tablero kanban, importación automática desde los portales más utilizados y asistencia basada en inteligencia artificial, todo ello apoyado en un stack moderno y alineado con el currículo de Desarrollo de Aplicaciones Web.

## Logros alcanzados

Desde el punto de vista **funcional**, el MVP permite registrar usuarios (incluido acceso con Google), importar ofertas por URL, visualizar y mover candidaturas entre estados, mantener un perfil profesional con CV, consultar analíticas del embudo de selección y utilizar herramientas de IA para comparar ofertas, redactar cartas de presentación y borradores de seguimiento. El flujo principal — de la URL de la oferta a la tarjeta en el kanban — funciona de forma repetible en entorno local.

Desde el punto de vista **técnico**, se ha demostrado competencia en el diseño de APIs REST con Slim y PHP, consumo de bases de datos relacionales con PostgreSQL y migraciones versionadas, desarrollo de SPA con Vue 3 y gestión de estado con Pinia, integración de microservicios (FastAPI + JobSpy), contenedorización con Docker y prácticas básicas de seguridad (JWT, hashing de contraseñas, consultas parametrizadas).

Desde el punto de vista **metodológico**, la división en seis sprints y tres semanas ha permitido entregar incrementos verificables, detectar pronto el bloqueo con Python 3.14 y reorientar la documentación, y mantener un backlog priorizado sin perder de vista el alcance académico del trabajo.

## Limitaciones del MVP

Es necesario reconocer las restricciones asumidas: cobertura limitada a LinkedIn e Indeed en el scraper; dependencia de servicios externos (API de IA, HTML de portales); ausencia de despliegue en producción y de una batería exhaustiva de pruebas automatizadas; y funcionalidades de notificación por correo o sincronización bidireccional con portales dejadas para evolución futura.

Estas limitaciones no restan validez al aprendizaje ni a la demostración del producto, pero definen con claridad la frontera entre el entregable actual y un producto comercializable.

## Aprendizajes personales

La elaboración de JobTrack ha consolidado la importancia de **separar responsabilidades** entre capas y de invertir tiempo en el diseño de datos antes de construir la interfaz. La integración del scraper y de la IA ha puesto de manifiesto que los fallos más costosos suelen estar en los límites del sistema — timeouts, formatos JSON heterogéneos, claves API ausentes — más que en la lógica visual del kanban.

Asimismo, la redacción de esta memoria ha reforzado la necesidad de **documentar decisiones** en el momento en que se toman, facilitando la defensa ante el tribunal y el mantenimiento del código por terceros.

## Valoración final

En conjunto, JobTrack constituye una respuesta práctica a un problema real de los candidatos en búsqueda de empleo, implementada con tecnologías pertinentes al perfil del desarrollador web y ejecutada dentro del plazo previsto. El proyecto sienta una base sólida sobre la que aplicar las mejoras descritas en el capítulo siguiente, y demuestra la capacidad de llevar a cabo un desarrollo full-stack completo, desde el análisis inicial hasta la entrega documentada.
