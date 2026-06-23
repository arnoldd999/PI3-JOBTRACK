export const EMPLOYMENT_TYPES = [
  { key: '', label: '—' },
  { key: 'fulltime', label: 'Tiempo completo' },
  { key: 'parttime', label: 'Parcial' },
  { key: 'contract', label: 'Contrato' },
  { key: 'internship', label: 'Prácticas' },
  { key: 'temporary', label: 'Temporal' },
  { key: 'volunteer', label: 'Voluntariado' },
]

export const EMPLOYMENT_TYPE_MAP = Object.fromEntries(
  EMPLOYMENT_TYPES.filter((t) => t.key).map((t) => [t.key, t.label])
)

export const REMOTE_OPTIONS_APP = [
  { key: '', label: '—' },
  { key: 'true', label: 'Remoto' },
  { key: 'false', label: 'Presencial' },
]
