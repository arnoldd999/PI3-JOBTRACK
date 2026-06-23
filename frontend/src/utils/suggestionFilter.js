/**
 * Normaliza texto para búsqueda insensible a mayúsculas y acentos.
 * @param {string} str
 */
export function normalizeForSearch(str) {
  return String(str)
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLowerCase()
}

/**
 * Filtra sugerencias por substring.
 * @param {string[]} suggestions
 * @param {string} query
 * @param {number} limit
 */
export function filterSuggestions(suggestions, query, limit = 12) {
  const q = normalizeForSearch(query.trim())
  if (!q) {
    return suggestions.slice(0, limit)
  }
  return suggestions.filter((item) => normalizeForSearch(item).includes(q)).slice(0, limit)
}
