# Sprint II — Base de datos, Docker y FastAPI

**Semana:** 1 · **Horas estimadas:** 14 h · **Requisitos:** RF-04 (implementación base)

## Objetivos

- Desplegar PostgreSQL en contenedor Docker con variables de entorno reproducibles.
- Definir y aplicar migraciones SQL del esquema inicial.
- Implementar el microservicio FastAPI con endpoint de salud e importación por URL.

## Tareas realizadas

### 1. Docker Compose

Se configuró `docker-compose.yml` con un servicio `postgres` (imagen oficial 16), volumen persistente, puerto 5432 expuesto y credenciales alineadas con el backend. Las migraciones en `database/migrations/` se montan en `/docker-entrypoint-initdb.d` para ejecución automática en el primer arranque.

![Servicios Docker en ejecución](../imagenes/docker-compose.png)

### 2. Esquema relacional

La migración `001_init.sql` crea las tablas nucleares:

- **users** — email único, hash de contraseña, timestamps.
- **profiles** — datos profesionales ligados 1:1 al usuario.
- **job_postings** — ofertas normalizadas indexadas por URL.
- **applications** — estado kanban, notas, fechas y FK a usuario y oferta.
- **status_history** — registro append-only de transiciones.

Migraciones posteriores (`002`–`007`) amplían campos de tarjeta, onboarding, OAuth Google, puntuación de encaje, checklist y almacenamiento de CV.

![Modelo entidad-relación](../imagenes/er-diagrama.svg)

### 3. Microservicio FastAPI

En la carpeta `scraper/` se implementó una aplicación FastAPI con:

- `GET /health` — comprobación de disponibilidad.
- `POST /import` — cuerpo JSON `{ "url": "..." }`; devuelve estructura normalizada para el backend Slim.

El servicio utiliza JobSpy de forma síncrona en un executor para no bloquear el event loop. Se añadió manejo de errores HTTP 422 para URLs inválidas y 502 cuando el portal no responde.

### 4. Pruebas manuales

Desde PowerShell se verificó:

```powershell
curl http://localhost:8001/health
curl -X POST http://localhost:8001/import -H "Content-Type: application/json" -d "{\"url\":\"<URL_OFERTA>\"}"
```

## Decisiones técnicas

- **PostgreSQL frente a MySQL:** tipos JSONB y rigor del esquema; alineación con competencias del ciclo.
- **Migraciones SQL versionadas** frente a ORM automático: trazabilidad explícita en el repositorio.
- **Puerto 8001** para el scraper, distinto del 8080 del backend, facilitando ejecución paralela en desarrollo.

## Dificultades

- **Reaplicar migraciones en BD existente:** documentado el procedimiento manual con `docker exec` y `psql` cuando el volumen ya fue creado.
- **Tiempo de respuesta del scrape:** algunas URLs tardan varios segundos; el backend deberá configurar timeout generoso (abordado en sprint III).

## Resultado del sprint

PostgreSQL accesible en local, esquema creado y microservicio de importación operativo. El sprint III puede consumir el endpoint `/import` desde PHP sin modificar la capa de persistencia.
