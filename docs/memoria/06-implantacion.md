<!-- Presupuesto: 3–4 páginas -->

# 6. Implantación

## 6.1. Requisitos del entorno

> [Pendiente: Listar requisitos mínimos — Docker Desktop (opción A) o servicios locales (opción B).]

| Componente | Versión mínima |
|------------|----------------|
| Node.js | 20+ |
| PHP | 8.2+ |
| Composer | 2.x |
| Python | 3.12 |
| PostgreSQL | 15+ |
| Docker Compose | 2.x (si se usa contenedores) |

## 6.2. Despliegue con Docker Compose

> [Pendiente: Describir `docker-compose.yml` — servicios: `db`, `api` (Slim), `scraper` (FastAPI), `frontend` (Vite dev o build estático).]

```bash
# [Pendiente: Comandos reales cuando exista docker-compose.yml]
docker compose up -d
```

![Servicios levantados](imagenes/docker-compose.png)

## 6.3. Despliegue con servicios locales

> [Pendiente: Alternativa sin Docker — pasos resumidos:]
>
> 1. Levantar PostgreSQL y crear base de datos
> 2. Configurar `.env` en backend y scraper
> 3. `composer install` + servidor PHP integrado o Apache
> 4. `pip install -r requirements.txt` + `uvicorn` para FastAPI
> 5. `npm install` + `npm run dev` para Vue

## 6.4. Variables de entorno

> [Pendiente: Documentar variables clave en tabla.]

| Variable | Servicio | Descripción |
|----------|----------|-------------|
| `DATABASE_URL` | Slim | Conexión PostgreSQL |
| `JWT_SECRET` | Slim | Clave firma JWT |
| `LLM_API_KEY` | Slim | Clave API del proveedor LLM |
| `SCRAPER_URL` | Slim | URL base del servicio FastAPI |
| `VITE_API_URL` | Vue | URL base de la API Slim |

> [Pendiente: Referenciar `.env.example` cuando exista en el repositorio.]

## 6.5. Pruebas

### 6.5.1. Pruebas manuales

> [Pendiente: Tabla de casos de prueba alineados con UC-01 a UC-06 — pasos, resultado esperado, OK/KO.]

| Caso | Pasos | Resultado esperado |
|------|-------|-------------------|
| Login | Registro + login | JWT válido, redirección al kanban |
| Importar URL | Pegar URL LinkedIn | Tarjeta creada en "por aplicar" |
| Kanban DnD | Arrastrar tarjeta a "entrevista" | Estado actualizado en BD |
| Comparador sin perfil | Intentar comparar | Mensaje de perfil incompleto |
| Comparador con perfil | Seleccionar 3 ofertas | Recomendación IA mostrada |
| Dashboard | Abrir vista analítica | Embudo con conteos correctos |

### 6.5.2. Pruebas automatizadas

> [Pendiente: Mencionar tests unitarios o de integración si existen — PHPUnit, pytest, Vitest. Si no hay, indicarlo brevemente.]

## 6.6. Problemas encontrados en implantación

> [Pendiente: Documentar incidencias reales durante el despliegue y cómo se resolvieron.]
