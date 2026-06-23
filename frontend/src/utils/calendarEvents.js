const TYPE_META = {
  interview: { label: 'Entrevista', icon: 'pi pi-calendar', color: '#4a7c6f' },
  followup: { label: 'Follow-up', icon: 'pi pi-clock', color: '#b45309' },
  applied: { label: 'Aplicado', icon: 'pi pi-send', color: '#2d5a4a' },
}

export function calendarEventMeta(type) {
  return TYPE_META[type] || TYPE_META.followup
}

export function buildCalendarEvents(applications) {
  const events = []

  for (const app of applications) {
    const base = {
      applicationId: app.id,
      title: app.title || 'Sin título',
      company: app.company || '',
      status: app.status,
    }

    if (app.interview_at) {
      const date = new Date(app.interview_at)
      events.push({
        ...base,
        id: `interview-${app.id}`,
        type: 'interview',
        at: app.interview_at,
        date,
      })
    }

    if (app.next_followup_at) {
      const date = new Date(app.next_followup_at)
      events.push({
        ...base,
        id: `followup-${app.id}`,
        type: 'followup',
        at: app.next_followup_at,
        date,
      })
    }

    if (app.applied_at) {
      const date = new Date(app.applied_at)
      events.push({
        ...base,
        id: `applied-${app.id}`,
        type: 'applied',
        at: app.applied_at,
        date,
      })
    }
  }

  return events.sort((a, b) => a.date.getTime() - b.date.getTime())
}

export function isSameDay(a, b) {
  return (
    a.getFullYear() === b.getFullYear() &&
    a.getMonth() === b.getMonth() &&
    a.getDate() === b.getDate()
  )
}

export function daysInMonth(year, month) {
  return new Date(year, month + 1, 0).getDate()
}

export function formatMonthYear(year, month) {
  return new Date(year, month, 1).toLocaleDateString('es-ES', {
    month: 'long',
    year: 'numeric',
  })
}

export function formatDayLabel(date) {
  return date.toLocaleDateString('es-ES', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
  })
}

export function formatEventTime(date) {
  const hasTime = date.getHours() !== 0 || date.getMinutes() !== 0
  if (!hasTime) return 'Todo el día'
  return date.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })
}

export function eventsInMonth(events, year, month) {
  return events.filter((e) => e.date.getFullYear() === year && e.date.getMonth() === month)
}

export function groupEventsByDay(events) {
  const map = new Map()

  for (const event of events) {
    const key = event.date.toISOString().slice(0, 10)
    if (!map.has(key)) map.set(key, [])
    map.get(key).push(event)
  }

  return [...map.entries()]
    .sort(([a], [b]) => a.localeCompare(b))
    .map(([day, dayEvents]) => ({
      day,
      date: new Date(day + 'T12:00:00'),
      events: dayEvents,
    }))
}

export function monthGridDays(year, month) {
  const firstDow = new Date(year, month, 1).getDay()
  const mondayStart = (firstDow + 6) % 7
  const totalDays = daysInMonth(year, month)
  const cells = []

  for (let i = 0; i < mondayStart; i++) cells.push(null)
  for (let d = 1; d <= totalDays; d++) cells.push(new Date(year, month, d))

  return cells
}
