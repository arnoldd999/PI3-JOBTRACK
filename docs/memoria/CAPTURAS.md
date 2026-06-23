# Guía rápida — capturas para la memoria

Servicios necesarios antes de capturar:

```powershell
docker compose up -d
cd backend; composer start          # :8080
cd scraper; ..\.venv\Scripts\python.exe -m uvicorn main:app --port 8001
cd frontend; npm run dev            # :5173
```

Oculta emails reales y tokens en las capturas.

| # | Archivo | Cómo obtenerla |
|---|---------|----------------|
| 1 | `imagenes/login.png` | `/login` o `/register` — AuthView con tabs + Google |
| 2 | `imagenes/welcome.png` | `/welcome` — landing con hero |
| 3 | `imagenes/kanban.png` | Kanban con tarjetas en varias columnas |
| 4 | `imagenes/import-url.png` | Modal import en paso preview |
| 5 | `imagenes/perfil.png` | Perfil con skills e indicador listo |
| 6 | `imagenes/comparador.png` | Modal comparador IA |
| 7 | `imagenes/dashboard.png` | Dashboard con embudo |
| 8 | `imagenes/docker-compose.png` | Terminal `docker compose ps` |

Diagramas incluidos (SVG):

- `imagenes/gantt.svg`
- `imagenes/arquitectura.svg`
- `imagenes/er-diagrama.svg` (opcional)

Exportar PDF:

```powershell
.\scripts\build-memoria.ps1
```

Abrir `docs/memoria/_memoria-entrega.md` → **Markdown PDF: Export (pdf)**.
