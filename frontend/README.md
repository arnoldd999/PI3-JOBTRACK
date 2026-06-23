# JobTrack — Frontend (Vue 3 + PrimeVue)

SPA del kanban. Llama **solo** a Slim (`VITE_API_URL`), nunca al scraper.

## Stack

| Paquete | Uso |
|---------|-----|
| Vue 3 + Vite | SPA |
| **PrimeVue 4** (Aura) | UI |
| PrimeFlex / PrimeIcons | Layout e iconos |
| Pinia | Estado |
| Vue Router | Rutas + guards JWT |
| vuedraggable | Kanban DnD |

## Arranque

```powershell
Copy-Item .env.example .env   # si no existe
npm install
npm run dev
```

http://localhost:5173

## Personalizar UI

| Archivo | Qué cambiar |
|---------|------------|
| `src/plugins/primevue.js` | Preset Aura, tema claro/oscuro |
| `src/style.css` | Tokens `--jt-*`, layout, motion |

## Estructura

```
src/
├── plugins/primevue.js
├── components/
├── views/
├── stores/
└── api/client.js
```

## Build

```powershell
npm run build
```
