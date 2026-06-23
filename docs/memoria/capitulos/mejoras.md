# Líneas de mejora futura

El MVP de JobTrack cubre el flujo esencial del candidato, pero un producto maduro en el mercado laboral requeriría ampliar integraciones, fiabilidad y operación. A continuación se recogen las mejoras más relevantes, ordenadas por impacto estimado.

## 1. Ampliación de portales de empleo

Actualmente la importación se limita a URLs de **LinkedIn** e **Indeed** mediante JobSpy. Una evolución natural incluiría:

- Adaptadores para **InfoJobs**, **Glassdoor**, **Tecnoempleo** y portales sectoriales.
- Cola de importación asíncrona (Redis + worker) para ofertas que tardan en scrapearse.
- Detección de ofertas expiradas y actualización periódica del estado «cerrada».

## 2. Notificaciones por correo electrónico

El candidato suele depender del email del reclutador. JobTrack podría:

- Enviar **recordatorios** de entrevistas y fechas límite (SMTP, SendGrid o Amazon SES).
- Sugerir follow-ups cuando una candidatura lleva N días sin cambio en «aplicado».
- Resumen semanal del embudo con métricas clave.

Requiere gestión de consentimiento GDPR y plantillas HTML accesibles.

## 3. Suite de pruebas automatizadas

Para garantizar regresiones mínimas al cambiar el scraper o la API:

- **PHPUnit** para servicios y repositorios del backend Slim.
- **Vitest** + Vue Test Utils para componentes críticos (kanban, modales de importación).
- **Pruebas de contrato** entre Slim y FastAPI con URLs de fixture grabadas.
- Pipeline **CI** (GitHub Actions) que levante PostgreSQL, ejecute migraciones y lance los tests en cada push.

## 4. Despliegue en la nube

El entorno actual es local. Un despliegue productivo podría estructurarse así:

| Componente | Opción de hosting |
|------------|-------------------|
| Frontend estático | Netlify, Vercel o S3 + CloudFront |
| API Slim | VPS, Railway o contenedor en AWS ECS |
| FastAPI scraper | Mismo cluster o función serverless con timeout alto |
| PostgreSQL | RDS, Supabase o Neon |

Aspectos a resolver: HTTPS, secretos en gestor de claves, backups automáticos y escalado del scraper bajo carga.

## 5. Calendario e integración externa

La vista de calendario actual es derivada de datos internos. Mejoras posibles:

- Exportación **ICS** para Google Calendar u Outlook.
- Sincronización bidireccional de entrevistas.
- Zona horaria explícita por usuario.

## 6. Otras mejoras de producto

- **Modo equipo / mentores:** compartir tablero de solo lectura con orientador laboral.
- **Plantillas de CV** exportables a PDF desde el perfil.
- **PWA** con soporte offline de lectura del kanban.
- **Internacionalización** (i18n) más allá del español/valenciano de la memoria.
- **Rate limiting** y auditoría de uso de IA por usuario.

## Priorización sugerida

```
Corto plazo  → Tests CI + corrección de bugs del scraper
Medio plazo  → Email + un portal adicional (InfoJobs)
Largo plazo  → Cloud + PWA + funciones colaborativas
```

Esta hoja de ruta permite evolucionar JobTrack sin reescribir la arquitectura actual: el desacoplamiento entre Vue, Slim, FastAPI y PostgreSQL facilita sustituir o escalar cada pieza de forma independiente.
