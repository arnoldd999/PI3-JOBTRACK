import { STATUSES } from '../constants/statuses'

/**
 * @param {object} app
 * @param {string} query
 * @param {string} statusFilter - empty = all
 */
export function matchesKanbanFilter(app, query, statusFilter = '') {
  if (statusFilter && app.status !== statusFilter) {
    return false
  }

  const q = query.trim().toLowerCase()
  if (!q) {
    return true
  }

  const haystack = [
    app.title,
    app.company,
    app.notes,
    app.location,
    app.qualifications,
    ...(Array.isArray(app.skills) ? app.skills : []),
  ]
    .filter(Boolean)
    .join(' ')
    .toLowerCase()

  return haystack.includes(q)
}

/**
 * @param {object[]} items
 * @param {string} query
 * @param {string} statusFilter
 */
export function filterApplications(items, query, statusFilter = '') {
  return items.filter((app) => matchesKanbanFilter(app, query, statusFilter))
}

/**
 * @param {object[]} items
 */
export function groupApplicationsByStatus(items) {
  const grouped = Object.fromEntries(STATUSES.map((s) => [s.key, []]))

  for (const app of items) {
    if (grouped[app.status]) {
      grouped[app.status].push(app)
    }
  }

  for (const key of Object.keys(grouped)) {
    grouped[key].sort((a, b) => a.position_in_column - b.position_in_column)
  }

  return grouped
}
