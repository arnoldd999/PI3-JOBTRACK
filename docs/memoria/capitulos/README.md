# Capítulos de la memoria JobTrack

Los archivos de este directorio son las fuentes Markdown de la memoria académica. Se concatenan en orden mediante el script de build.

## Generar el PDF

Desde la raíz del repositorio:

```powershell
.\scripts\build-memoria.ps1
```

El resultado se escribe en `docs/memoria/_memoria-entrega.md`. Abrir ese archivo en VS Code y usar la extensión **Markdown PDF: Export (pdf)**.

Las rutas de imagen en los capítulos usan `../imagenes/`; el script las normaliza a `imagenes/` para la entrega.
