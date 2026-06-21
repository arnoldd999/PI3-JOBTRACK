# Capturas e imágenes para la memoria

Esta carpeta almacena las imágenes referenciadas en los capítulos de la memoria. Los archivos `.png` se añadirán durante el desarrollo del MVP.

## Checklist de capturas

| Archivo | Contenido | Capítulo | Estado |
|---------|-----------|----------|--------|
| `arquitectura.png` | Diagrama de capas Vue → Slim → FastAPI → PostgreSQL + LLM | 04 — Diseño | Pendiente |
| `er-diagrama.png` | Modelo entidad-relación (users, profiles, job_postings, applications, history) | 04 — Diseño | Pendiente |
| `kanban.png` | Vista kanban con 5 columnas y tarjetas de candidaturas | 05 — Desarrollo | Pendiente |
| `import-url.png` | Modal o formulario de importación por URL (LinkedIn/Indeed) | 05 — Desarrollo | Pendiente |
| `perfil.png` | Formulario de perfil profesional completo | 05 — Desarrollo | Pendiente |
| `comparador.png` | Resultado del comparador IA con 2–4 ofertas seleccionadas | 05 — Desarrollo | Pendiente |
| `dashboard.png` | Embudo de estados y seguimientos pendientes | 05 — Desarrollo | Pendiente |
| `login.png` | Pantalla de login o registro | 05 — Desarrollo | Pendiente |
| `docker-compose.png` | Terminal o panel con servicios Docker levantados | 06 — Implantación | Pendiente |
| `fetch-job-ejemplo.png` | Salida JSON del scraper (`fetch_job.py`) — opcional | 05 — Desarrollo | Pendiente |

## Notas

- **Rutas en Markdown:** usar siempre rutas relativas desde `docs/memoria/`, por ejemplo `![Kanban](imagenes/kanban.png)`.
- **Diagramas Mermaid:** si la extensión Markdown PDF no renderiza Mermaid, exportar el diagrama como PNG y sustituir el bloque de código por la imagen.
- **Resolución recomendada:** 1200–1600 px de ancho para capturas de pantalla; fondo claro para mejor legibilidad en PDF.
- **Datos sensibles:** ocultar emails, tokens JWT y claves API en las capturas.

## Herramientas sugeridas

- Capturas de pantalla: herramienta nativa de Windows (`Win + Shift + S`) o ShareX
- Diagramas ER/arquitectura: draw.io, dbdiagram.io o export desde Mermaid Live Editor
- Recorte y anotación: cualquier editor de imágenes ligero
