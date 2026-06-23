export function matchScoreColor(score) {
  if (score == null) return '#a8a29e'
  if (score >= 75) return '#1f6b4a'
  if (score >= 50) return '#b45309'
  return '#9f4a3c'
}

export function matchScoreLabel(score) {
  if (score == null) return '—'
  return `${score}%`
}

export function formatTimelineDate(iso) {
  if (!iso) return ''
  return new Date(iso).toLocaleString('es-ES', {
    dateStyle: 'medium',
    timeStyle: 'short',
  })
}

export function timelineIcon(type) {
  const icons = {
    created: 'pi pi-plus-circle',
    applied: 'pi pi-send',
    status_change: 'pi pi-arrows-h',
    interview: 'pi pi-calendar',
  }
  return icons[type] || 'pi pi-circle'
}
