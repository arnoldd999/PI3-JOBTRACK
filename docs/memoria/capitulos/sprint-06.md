# Sprint VI — Pulido, accesibilidad y memoria

**Semana:** 3 · **Horas estimadas:** 4 h · **Requisitos:** RF-17, RF-18

## Objetivos

- Mejorar accesibilidad (a11y) y experiencia de usuario en temas claro/oscuro.
- Revisar textos, estados de error y consistencia visual.
- Capturar ilustraciones para la memoria y automatizar la generación del documento de entrega.

## Tareas realizadas

### 1. Accesibilidad

- Componente **A11yLiveRegion** para anunciar cambios dinámicos a lectores de pantalla (movimiento de tarjeta, importación exitosa, errores de IA).
- Utilidad **a11yAnnounce.js** centraliza mensajes cortos en español.
- Revisión de etiquetas `aria-*` en modales PrimeVue, botones icono y navegación móvil.
- Contraste de colores verificado en tema oscuro (`theme.js`, variables CSS).

### 2. Ajustes y legal

`SettingsView` agrupa preferencia de tema, información de cuenta y enlace a cierre de sesión. Vistas legales (`LegalView`, contenido en `legalPages.js`) cubren aviso de privacidad y términos de uso básicos para el MVP.

### 3. Pulido visual y motion

Hoja `motion.css` con transiciones suaves respetando `prefers-reduced-motion`. Skeletons en dashboard y kanban para perceived performance. Toasts unificados (`toast.js`) para feedback de acciones.

### 4. Documentación y memoria

- Redacción de capítulos en `docs/memoria/capitulos/`.
- Guía de capturas en `CAPTURAS.md` con checklist de PNG en `imagenes/`.
- Script **`scripts/build-memoria.ps1`** que concatena portada + capítulos en `_memoria-entrega.md`, normaliza rutas `../imagenes/` → `imagenes/` y elimina bloques Mermaid no exportables a PDF.

### 5. Revisión de arranque

Actualización del README raíz con requisitos Python 3.12, pasos Docker, variables Google OAuth y comandos de verificación (`curl` health scraper, backend).

## Capturas incorporadas

| Ilustración | Archivo |
|-------------|---------|
| Login / registro | `login.png` |
| Bienvenida | `welcome.png` |
| Kanban | `kanban.png` |
| Importación | `import-url.png` |
| Perfil | `perfil.png` |
| Comparador IA | `comparador.png` |
| Dashboard | `dashboard.png` |
| Docker | `docker-compose.png` |

## Decisiones técnicas

- **Memoria modular en Markdown** facilita mantenimiento y diff en Git frente a un único documento monolítico editado a mano.
- **SVG para Gantt y arquitectura** garantiza nitidez en PDF sin depender de extensiones Mermaid.

## Dificultades

- **Exportación PDF:** algunas extensiones no renderizan Mermaid; se optó por diagramas SVG estáticos.
- **Datos sensibles en capturas:** emails y tokens ofuscados manualmente antes de insertar imágenes en la memoria.

## Resultado del sprint

Producto presentable para defensa del proyecto: interfaz coherente, criterios mínimos de accesibilidad, documentación de usuario (README) y memoria académica generable con un comando. El repositorio queda en estado de entrega con MVP funcional y trazabilidad de sprints I–VI.
