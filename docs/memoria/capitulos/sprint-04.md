# Sprint IV — Frontend Vue y tablero kanban

**Semana:** 2 · **Horas estimadas:** 16 h · **Requisitos:** RF-05, RF-06, RF-08

## Objetivos

- Inicializar el proyecto frontend con Vite, Vue 3, PrimeVue y Pinia.
- Implementar flujo de autenticación en cliente (almacenamiento de JWT, rutas protegidas).
- Desarrollar la vista kanban con columnas de estado, arrastre de tarjetas y sincronización con la API.

## Tareas realizadas

### 1. Configuración del proyecto

- **Vite** como herramienta de build y servidor de desarrollo (`npm run dev`, puerto 5173).
- **PrimeVue** con tema personalizado y iconos SVG locales.
- **Pinia stores:** `auth`, `applications`, `profile` (base).
- **Cliente API** (`api/client.js`) con interceptor que adjunta `Authorization: Bearer` y redirige a login en 401.

![Configuración de rutas del frontend](../imagenes/welcome.png)

### 2. Layout y navegación

`AppLayout.vue` proporciona cabecera con logo, navegación principal (Kanban, Dashboard, Calendario, Inbox, Perfil, Ajustes) y menú responsive con drawer en móvil. `AuthLayout.vue` envuelve las vistas de login y registro.

La página de bienvenida (`WelcomeView`) orienta al usuario recién registrado hacia la importación de su primera oferta.

### 3. Tablero kanban

Componentes principales:

- **KanbanView** — contenedor con barra de búsqueda y columnas.
- **KanbanColumn** — lista droppable por estado (`statuses.js`).
- **ApplicationCard** — tarjeta con logo de empresa, título, ubicación, badge de encaje y acciones rápidas.

Se utilizó la API HTML5 Drag and Drop nativa (sin librería externa pesada) con actualización optimista y rollback si el PATCH falla.

![Vista del tablero kanban](../imagenes/kanban.png)

![Detalle de tarjeta en columna](../imagenes/kanban.png)

### 4. Modales de candidatura

- **ApplicationModal** — alta manual de candidatura.
- **ApplicationDetailModal** — lectura de detalle (base para sprint V).
- **ImportJobModal** — esqueleto de importación por URL (completado en sprint V).

### 5. Estados de carga y vacío

`KanbanSkeleton` y `KanbanEmptyState` mejoran la percepción de calidad durante la carga inicial o cuando el usuario aún no tiene candidaturas.

## Decisiones técnicas

| Decisión | Motivo |
|----------|--------|
| Pinia frente a Vuex | API más simple; recomendación actual del ecosistema Vue 3 |
| Drag nativo | Menor dependencia; suficiente para columnas horizontales |
| Constantes de estado en `statuses.js` | Una sola fuente de verdad entre kanban, dashboard y filtros |

## Dificultades

- **Sincronización tras drag:** garantizar que el `status` enviado en PATCH coincide con el id de columna destino.
- **Responsive:** scroll horizontal en columnas en viewports estrechos; drawer de navegación en móvil.

## Resultado del sprint

Interfaz kanban utilizable de extremo a extremo: el usuario autenticado ve sus candidaturas, las mueve entre columnas y los cambios persisten en PostgreSQL. La base visual y de estado prepara la capa de funciones avanzadas del sprint V.
