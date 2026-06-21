# Metodología de desarrollo — JobTrack

> Registro vivo del **cómo** y **cuándo** se avanza. Alimenta el capítulo 2 de la memoria (`docs/memoria/02-planificacion.md`).
> Spec técnica: `docs/BRIEFING.md`. Tareas por bloque: `docs/phases/`.

---

## 1. Enfoque

Desarrollo **iterativo e incremental** en un proyecto individual DAW:

1. **Análisis y diseño** — briefing, modelo de datos, contratos API (documentados antes de codear a escala).
2. **Laboratorio** — validar piezas aisladas (scraper Python) antes del monorepo.
3. **Fases de implementación** — bloques de 2–4 días, 1 agente Cursor por fase (`docs/phases/`).
4. **Entrega continua local** — cada fase deja algo verificable (`curl`, UI, Docker).
5. **Documentación en paralelo** — registro diario + memoria académica (no copiar pdfdawex).

No es Scrum formal (sin daily ni sprint review con equipo), pero sí **ciclos cortos con retrospectiva escrita** al cerrar cada entrada del registro.

---

## 2. Artefactos

| Artefacto | Rol |
|-----------|-----|
| `docs/BRIEFING.md` | Qué construir (spec fija) |
| `docs/phases/XX-*.md` | Scope del bloque actual |
| **`docs/registro/LOG.md`** | **Qué se hizo, cuándo y cuánto** (evidencia metodológica) |
| `docs/registro/resumen.md` | Vista agregada por semana/fase (para memoria y Gantt real) |
| `docs/memoria/02-planificacion.md` | Redacción final DAW (se completa desde el registro) |

---

## 3. Cómo registrar (cada día o al cerrar sesión)

Añade una entrada **al inicio** de `docs/registro/LOG.md` (más reciente arriba), usando esta plantilla:

```markdown
## YYYY-MM-DD — Día N — Fase X · [título corto]

| Campo | Valor |
|-------|-------|
| **Horas** | ~X h |
| **Fase** | 0 / 1 / 2 / … (ver `docs/phases/`) |
| **Agente / herramienta** | Cursor Agent / manual / … |
| **Estado fase** | en curso · completada · bloqueada |

### Tareas realizadas
- [x] Tarea concreta (archivo o endpoint)
- [ ] Dejado pendiente (con motivo)

### Verificación
- Comando, captura o criterio comprobado

### Incidencias y decisiones
- Qué falló, qué se decidió (enlazar `BRIEFING.md` §16 si aplica)

### Próximo paso
- Una línea: siguiente tarea o fase
```

**Reglas:**

- **Una entrada por jornada** (o por sesión larga partida en morning/afternoon si lo prefieres).
- Marca tareas con `- [x]` / `- [ ]` — el historial **no se reescribe**; corrige en una entrada nueva.
- Al **completar una fase**, actualiza también `docs/registro/resumen.md`.
- Los agentes: al terminar un bloque, **añaden entrada al LOG** aunque no commiteen.

---

## 4. Relación con la memoria (cap. 2)

Al exportar el PDF, redactar en `02-planificacion.md`:

| Sección memoria | Fuente |
|-----------------|--------|
| §2.1 Metodología | Este archivo §1 + párrafo propio |
| §2.2 Fases | `docs/phases/` + `resumen.md` |
| §2.3 Cronograma | Tabla y Gantt de `resumen.md` (fechas **reales**) |
| §2.5 Riesgos | Entradas LOG con incidencias + `BRIEFING.md` §14 |

El registro demuestra metodología **por hechos** (tareas y días), no solo por teoría.

---

## 5. Calendario orientativo (4 semanas)

| Semana | Fase(s) | Objetivo |
|--------|---------|----------|
| 1 | 0→1 | Scraper validado + monorepo + Docker + FastAPI import |
| 2 | 2→3 | Slim auth/CRUD + Vue auth/kanban/perfil |
| 3 | 4 | DnD + import modal + dashboard lite (si adelantas) |
| 4 | 5 | IA + pulido + memoria PDF |

Ajustar fechas en `resumen.md` según el LOG real.

---

## 6. Índice rápido

- [Registro cronológico](registro/LOG.md)
- [Resumen por fase/semana](registro/resumen.md)
