const API_URL = import.meta.env.VITE_API_URL || 'http://localhost:8080'

function getAuthToken() {
  return localStorage.getItem('jobtrack_token') || sessionStorage.getItem('jobtrack_token') || ''
}

export class ApiError extends Error {
  constructor(message, status, code = null) {
    super(message)
    this.status = status
    this.code = code
  }
}

export async function apiRequest(path, options = {}) {
  const headers = {
    'Content-Type': 'application/json',
    ...options.headers,
  }

  const token = getAuthToken()
  if (token) {
    headers.Authorization = `Bearer ${token}`
  }

  const response = await fetch(`${API_URL}${path}`, {
    ...options,
    headers,
    signal: options.signal,
  })

  let data = null
  const text = await response.text()
  if (text) {
    try {
      data = JSON.parse(text)
    } catch {
      data = { error: text }
    }
  }

  if (!response.ok) {
    const message =
      typeof data?.error === 'string'
        ? data.error
        : response.status === 502
          ? 'El scraper no pudo obtener la oferta. Inténtalo más tarde.'
          : data?.error || response.statusText
    throw new ApiError(message, response.status, data?.code ?? null)
  }

  return data
}

export const authApi = {
  register: (email, password) =>
    apiRequest('/auth/register', {
      method: 'POST',
      body: JSON.stringify({ email, password }),
    }),
  login: (email, password) =>
    apiRequest('/auth/login', {
      method: 'POST',
      body: JSON.stringify({ email, password }),
    }),
  google: (credential) =>
    apiRequest('/auth/google', {
      method: 'POST',
      body: JSON.stringify({ credential }),
    }),
  me: () => apiRequest('/auth/me'),
  changePassword: (current_password, new_password) =>
    apiRequest('/auth/password', {
      method: 'PATCH',
      body: JSON.stringify({ current_password, new_password }),
    }),
  deleteAccount: () =>
    apiRequest('/auth/account', {
      method: 'DELETE',
    }),
  exportAccount: async () => {
    const headers = {}
    const token = getAuthToken()
    if (token) {
      headers.Authorization = `Bearer ${token}`
    }

    const response = await fetch(`${API_URL}/api/account/export`, { headers })

    if (!response.ok) {
      let message = 'Error al exportar los datos'
      try {
        const data = await response.json()
        if (typeof data?.error === 'string') {
          message = data.error
        }
      } catch {
        // ignore
      }
      throw new ApiError(message, response.status)
    }

    const blob = await response.blob()
    const disposition = response.headers.get('Content-Disposition') || ''
    const match = disposition.match(/filename="?([^";]+)"?/)
    const filename = match?.[1] || `jobtrack-export-${new Date().toISOString().slice(0, 10)}.json`

    const url = URL.createObjectURL(blob)
    const link = document.createElement('a')
    link.href = url
    link.download = filename
    document.body.appendChild(link)
    link.click()
    link.remove()
    URL.revokeObjectURL(url)
  },
}

export const profileApi = {
  get: () => apiRequest('/api/profile'),
  update: (payload) =>
    apiRequest('/api/profile', {
      method: 'PUT',
      body: JSON.stringify(payload),
    }),
  uploadCv: async (file) => {
    const form = new FormData()
    form.append('file', file)

    const headers = {}
    const token = getAuthToken()
    if (token) {
      headers.Authorization = `Bearer ${token}`
    }

    const response = await fetch(`${API_URL}/api/profile/cv`, {
      method: 'POST',
      headers,
      body: form,
    })

    const text = await response.text()
    let data = null
    if (text) {
      try {
        data = JSON.parse(text)
      } catch {
        data = { error: text }
      }
    }

    if (!response.ok) {
      const message = typeof data?.error === 'string' ? data.error : 'Error al subir el CV'
      throw new ApiError(message, response.status, data?.code ?? null)
    }

    return data
  },
  downloadCv: async () => {
    const headers = {}
    const token = getAuthToken()
    if (token) {
      headers.Authorization = `Bearer ${token}`
    }

    const response = await fetch(`${API_URL}/api/profile/cv`, { headers })

    if (!response.ok) {
      let message = 'Error al descargar el CV'
      try {
        const data = await response.json()
        if (typeof data?.error === 'string') {
          message = data.error
        }
      } catch {
        // ignore
      }
      throw new ApiError(message, response.status)
    }

    return response.blob()
  },
  deleteCv: () =>
    apiRequest('/api/profile/cv', {
      method: 'DELETE',
    }),
}

export const applicationsApi = {
  list: () => apiRequest('/api/applications'),
  get: (id) => apiRequest(`/api/applications/${id}`),
  create: (payload) =>
    apiRequest('/api/applications', {
      method: 'POST',
      body: JSON.stringify(payload),
    }),
  update: (id, payload) =>
    apiRequest(`/api/applications/${id}`, {
      method: 'PATCH',
      body: JSON.stringify(payload),
    }),
  remove: (id) =>
    apiRequest(`/api/applications/${id}`, {
      method: 'DELETE',
    }),
  history: (id) => apiRequest(`/api/applications/${id}/history`),
  matchScore: (id, refresh = false) =>
    apiRequest(`/api/applications/${id}/match-score${refresh ? '?refresh=1' : ''}`),
}

export const jobsApi = {
  import: (url, signal) =>
    apiRequest('/api/jobs/import', {
      method: 'POST',
      body: JSON.stringify({ url }),
      signal,
    }),
}

export const aiApi = {
  compareOffers: (applicationIds) =>
    apiRequest('/api/ai/compare-offers', {
      method: 'POST',
      body: JSON.stringify({ application_ids: applicationIds }),
    }),
  followUpMessage: (applicationId) =>
    apiRequest('/api/ai/follow-up-message', {
      method: 'POST',
      body: JSON.stringify({ application_id: applicationId }),
    }),
  coverLetter: (applicationId) =>
    apiRequest('/api/ai/cover-letter', {
      method: 'POST',
      body: JSON.stringify({ application_id: applicationId }),
    }),
}

export const analyticsApi = {
  summary: () => apiRequest('/api/analytics/summary'),
}
