# Anexos — Ilustraciones del proyecto

Este apartado reúne las capturas de pantalla y diagramas referenciados a lo largo de la memoria, con la numeración de la tabla de ilustraciones.

---

## Ilustración 1 — Pantalla de autenticación

Vista de inicio de sesión y registro con pestañas y botón de acceso con Google.

![Ilustración 1: Autenticación](../imagenes/login.png)

---

## Ilustración 2 — Página de bienvenida

Landing interna tras el primer acceso, con llamada a la acción hacia el kanban o la importación.

![Ilustración 2: Bienvenida](../imagenes/welcome.png)

---

## Ilustración 3 — Tablero kanban

Columnas de estado con tarjetas de candidaturas, búsqueda y acceso a importación.

![Ilustración 3: Kanban](../imagenes/kanban.png)

---

## Ilustración 4 — Importación por URL

Modal con vista previa de la oferta importada desde LinkedIn o Indeed.

![Ilustración 4: Importación](../imagenes/import-url.png)

---

## Ilustración 5 — Perfil profesional

Formulario de perfil con rol, habilidades e indicador de completitud para funciones de IA.

![Ilustración 5: Perfil](../imagenes/perfil.png)

---

## Ilustración 6 — Comparador IA

Resultado de la comparación entre varias ofertas seleccionadas en el tablero.

![Ilustración 6: Comparador](../imagenes/comparador.png)

---

## Ilustración 7 — Panel de analítica

Embudo de estados y métricas agregadas de candidaturas.

![Ilustración 7: Dashboard](../imagenes/dashboard.png)

---

## Ilustración 8 — Servicios Docker

Terminal con el resultado de `docker compose ps` mostrando PostgreSQL en ejecución.

![Ilustración 8: Docker Compose](../imagenes/docker-compose.png)

---

## Diagrama de Gantt

Planificación de seis sprints en tres semanas (véase capítulo de planificación).

![Diagrama de Gantt](../imagenes/gantt.svg)

---

## Ilustración 9 — Arquitectura del sistema

Capas: cliente Vue, API Slim, PostgreSQL, microservicio FastAPI y API DeepSeek.

![Ilustración 9: Arquitectura](../imagenes/arquitectura.svg)

---

## Ilustración 10 — Modelo entidad-relación

Esquema de tablas principales del sistema JobTrack.

![Ilustración 10: Modelo ER](../imagenes/er-diagrama.svg)

---

## Ilustración 11 — Respuesta del scraper

Salida JSON de ejemplo al invocar el endpoint de importación del microservicio FastAPI.

![Ilustración 11: JSON scraper](../imagenes/fetch-job-ejemplo.png)

*Nota: si el archivo no está disponible, sustituir por captura de terminal con la respuesta de `POST /import`.*

---

## Ilustraciones 12–19 — Referencia cruzada

Las ilustraciones 12 a 19 (estructura backend, rutas frontend, detalle de tarjeta, modales de detalle y IA, calendario, inbox y ajustes) se documentan en los capítulos de sprint IV–VI. Las capturas correspondientes pueden añadirse a `imagenes/` siguiendo la guía `CAPTURAS.md` antes de exportar el PDF definitivo.

| N.º | Descripción | Sprint |
|-----|-------------|--------|
| 12 | Capas del backend Slim | III |
| 13 | Rutas y bienvenida Vue | IV |
| 14 | Tarjeta en columna kanban | IV |
| 15 | Modal detalle candidatura | V |
| 16 | Carta de presentación IA | V |
| 17 | Vista calendario | V |
| 18 | Bandeja de entrada | V |
| 19 | Ajustes de cuenta | VI |

---

*Para regenerar el documento completo antes de exportar a PDF, ejecutar desde la raíz del repositorio:*

```powershell
.\scripts\build-memoria.ps1
```
