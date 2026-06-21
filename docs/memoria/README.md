# Memoria JobTrack — Guía de generación del PDF

Documentación del proyecto **JobTrack** (kanban de candidaturas laborales) estructurada según el formato DAW: definición → planificación → análisis → diseño → desarrollo → implantación → conclusiones → bibliografía.

**Objetivo:** memoria final de **35–40 páginas** (no incluir tutoriales largos de REST, Vue o WAMP).

> **Spec de implementación (agentes):** `docs/BRIEFING.md` y `AGENTS.md` en la raíz del repo.
> **Metodología y avance:** `docs/METODOLOGIA.md`, `docs/registro/LOG.md`, `docs/registro/resumen.md` — alimentan el cap. 2 (`02-planificacion.md`).
> Esta carpeta es la entrega académica; redactar en paralelo al código, no duplicar el briefing entero aquí.

## Estructura de archivos

```
docs/memoria/
├── README.md              ← este archivo
├── 01-definicion.md
├── 02-planificacion.md
├── 03-analisis.md
├── 04-diseno.md
├── 05-desarrollo.md
├── 06-implantacion.md
├── 07-conclusiones.md
├── 08-bibliografia.md
├── _memoria-completa.md   ← generar al exportar (no versionar si se prefiere)
└── imagenes/
    └── README.md          ← checklist de capturas
```

Cada capítulo incluye al inicio un comentario HTML con el presupuesto de páginas (`<!-- Presupuesto: X páginas -->`), que no aparece en el PDF.

## Requisitos

1. **Editor:** VS Code o Cursor
2. **Extensión:** [Markdown PDF](https://marketplace.visualstudio.com/items?itemName=yzane.markdown-pdf) (`yzane.markdown-pdf`)
   - En Cursor/VS Code: Extensions → buscar "Markdown PDF" → instalar

## Configuración recomendada (opcional)

Añadir en `.vscode/settings.json` del proyecto:

```json
{
  "markdown-pdf.format": "A4",
  "markdown-pdf.displayHeaderFooter": true,
  "markdown-pdf.headerTemplate": "<div style='font-size:9px; width:100%; text-align:center;'>JobTrack — Memoria</div>",
  "markdown-pdf.footerTemplate": "<div style='font-size:9px; width:100%; text-align:center;'><span class='pageNumber'></span> / <span class='totalPages'></span></div>",
  "markdown-pdf.margin.top": "20mm",
  "markdown-pdf.margin.bottom": "20mm",
  "markdown-pdf.margin.left": "20mm",
  "markdown-pdf.margin.right": "20mm"
}
```

## Generar el PDF

### Opción A — Documento único (recomendada)

1. Crear `docs/memoria/_memoria-completa.md` concatenando en este orden:
   - Portada (título, autor, ciclo, fecha — ver plantilla abajo)
   - `01-definicion.md` … `08-bibliografia.md`
2. Sustituir la portada y los placeholders `[Pendiente: …]` por el contenido definitivo.
3. Añadir las imágenes en `imagenes/` según el checklist de `imagenes/README.md`.
4. Abrir `_memoria-completa.md` en Cursor.
5. Clic derecho en el editor → **Markdown PDF: Export (pdf)**.
6. El PDF se guarda junto al `.md` (mismo nombre, extensión `.pdf`).

### Plantilla de portada

```markdown
<div style="text-align: center; margin-top: 120px;">

# JobTrack

## Kanban de candidaturas laborales con importación por URL e IA

---

**Autor:** [Nombre Apellidos]

**Ciclo formativo:** [DAW / Curso / Año]

**Tutor/a:** [Nombre]

**Fecha:** [Mes Año]

</div>

<div style="page-break-after: always;"></div>
```

### Opción B — Capítulo a capítulo

Exportar cada `0X-*.md` por separado con **Markdown PDF: Export (pdf)** y unir los PDFs con una herramienta externa (Adobe Acrobat, PDF24, etc.). Útil para revisar un capítulo antes de cerrar el documento completo.

## Imágenes y diagramas

- Rutas relativas desde `docs/memoria/`: `![Descripción](imagenes/nombre.png)`
- Los diagramas **Mermaid** en los `.md` pueden no renderizarse en el PDF. En ese caso:
  1. Exportar el diagrama desde [Mermaid Live Editor](https://mermaid.live) como PNG
  2. Guardar en `imagenes/`
  3. Sustituir el bloque ` ```mermaid ` por `![Descripción](imagenes/archivo.png)`

## Control de extensión (35–40 páginas)

| Capítulo | Presupuesto |
|----------|-------------|
| 01 Definición | 3–4 |
| 02 Planificación | 3–4 |
| 03 Análisis | 5–6 |
| 04 Diseño | 8–10 |
| 05 Desarrollo | 10–12 |
| 06 Implantación | 3–4 |
| 07 Conclusiones | 2 |
| 08 Bibliografía | 1–2 |

Si el PDF supera 40 páginas, recortar principalmente el capítulo 5 (desarrollo) eliminando fragmentos de código redundantes. No acortar análisis ni diseño.

## Flujo de redacción sugerido

1. Completar **definición** y **análisis** al inicio (requisitos estables).
2. Cerrar **diseño** cuando el modelo de BD y la API estén definidos.
3. Rellenar **desarrollo** e **implantación** al finalizar el MVP.
4. Añadir capturas a `imagenes/` y sustituir placeholders `> [Pendiente: …]`.
5. Exportar PDF y revisar numeración y saltos de página.

## Solución de problemas

| Problema | Solución |
|----------|----------|
| Imágenes no aparecen en el PDF | Comprobar que la ruta es `imagenes/foo.png` relativa al `.md` abierto |
| Mermaid sale como código | Exportar a PNG y usar imagen |
| PDF sin numeración | Activar `markdown-pdf.displayHeaderFooter` en settings |
| Caracteres especiales rotos | Guardar los `.md` en UTF-8 |
