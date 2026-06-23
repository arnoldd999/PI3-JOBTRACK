export const STATUSES = [
  { key: 'to_apply', label: 'Por aplicar', color: '#78716c', icon: 'pi pi-inbox' },
  { key: 'applied', label: 'Aplicado', color: '#2d5a4a', icon: 'pi pi-send' },
  { key: 'interview', label: 'Entrevista', color: '#4a7c6f', icon: 'pi pi-calendar' },
  { key: 'offer', label: 'Oferta', color: '#1f6b4a', icon: 'pi pi-check-circle' },
  { key: 'rejected', label: 'Rechazado', color: '#9f4a3c', icon: 'pi pi-times-circle' },
]

export const STATUS_MAP = Object.fromEntries(STATUSES.map((s) => [s.key, s]))

export const REMOTE_OPTIONS = [
  { value: '', label: 'Sin preferencia' },
  { value: 'onsite', label: 'Presencial' },
  { value: 'remote', label: 'Remoto' },
  { value: 'hybrid', label: 'Híbrido' },
]
