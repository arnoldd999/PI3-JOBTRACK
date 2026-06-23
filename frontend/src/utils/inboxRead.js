const STORAGE_KEY = 'jobtrack_inbox_read'

function loadReadIds() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY)
    const parsed = raw ? JSON.parse(raw) : []
    return Array.isArray(parsed) ? parsed : []
  } catch {
    return []
  }
}

function saveReadIds(ids) {
  localStorage.setItem(STORAGE_KEY, JSON.stringify([...new Set(ids)]))
}

export function getReadInboxIds() {
  return new Set(loadReadIds())
}

export function markInboxRead(id) {
  const ids = loadReadIds()
  if (!ids.includes(id)) {
    ids.push(id)
    saveReadIds(ids)
  }
}

export function markAllInboxRead(ids) {
  saveReadIds([...loadReadIds(), ...ids])
}
