# Memoria JobTrack — Guía de generación del PDF

Documentación académica del proyecto **JobTrack** (kanban de candidaturas laborales con asistencia IA).

**Objetivo:** memoria final de **35–40 páginas** en PDF.

## Estructura

```
docs/memoria/
├── portada.md
├── capitulos/          ← capítulos fuente
├── imagenes/           ← capturas y diagramas
├── CAPTURAS.md
└── _memoria-entrega.md ← generado (no versionar)
```

## Generar el PDF

```powershell
.\scripts\build-memoria.ps1
```

1. Comprobar capturas en `imagenes/` según [`CAPTURAS.md`](CAPTURAS.md).
2. Abrir `_memoria-entrega.md` en el editor.
3. **Markdown PDF: Export (pdf)**.

## Requisitos

- Extensión [Markdown PDF](https://marketplace.visualstudio.com/items?itemName=yzane.markdown-pdf)
- Rutas de imagen en capítulos: `../imagenes/` (el script las normaliza)
