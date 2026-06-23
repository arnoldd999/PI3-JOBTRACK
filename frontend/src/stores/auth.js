import { defineStore } from 'pinia'
import { authApi, ApiError } from '../api/client'
import { translateAuthError } from '../utils/authMessages'

const TOKEN_KEY = 'jobtrack_token'

function readStoredToken() {
  return localStorage.getItem(TOKEN_KEY) || sessionStorage.getItem(TOKEN_KEY) || ''
}

function persistToken(token, remember) {
  localStorage.removeItem(TOKEN_KEY)
  sessionStorage.removeItem(TOKEN_KEY)
  if (remember) {
    localStorage.setItem(TOKEN_KEY, token)
  } else {
    sessionStorage.setItem(TOKEN_KEY, token)
  }
}

export const useAuthStore = defineStore('auth', {
  state: () => ({
    token: readStoredToken(),
    user: null,
    loading: false,
    error: null,
  }),

  getters: {
    isAuthenticated: (state) => Boolean(state.token),
  },

  actions: {
    async init() {
      if (!this.token) return
      try {
        const data = await authApi.me()
        this.user = data.user
      } catch {
        this.logout()
      }
    },

    async register(email, password, remember = true) {
      this.loading = true
      this.error = null
      try {
        const data = await authApi.register(email, password)
        this.setSession(data.token, data.user, remember)
        return data
      } catch (err) {
        this.error = err instanceof ApiError ? translateAuthError(err.message) : 'Error al registrarse'
        throw err
      } finally {
        this.loading = false
      }
    },

    async login(email, password, remember = true) {
      this.loading = true
      this.error = null
      try {
        const data = await authApi.login(email, password)
        this.setSession(data.token, data.user, remember)
        return data
      } catch (err) {
        this.error = err instanceof ApiError ? translateAuthError(err.message) : 'Error al iniciar sesión'
        throw err
      } finally {
        this.loading = false
      }
    },

    async loginWithGoogle(credential, remember = true) {
      this.loading = true
      this.error = null
      try {
        const data = await authApi.google(credential)
        this.setSession(data.token, data.user, remember)
        return data
      } catch (err) {
        this.error = err instanceof ApiError ? translateAuthError(err.message) : 'Error con Google'
        throw err
      } finally {
        this.loading = false
      }
    },

    setSession(token, user, remember = true) {
      this.token = token
      this.user = user
      persistToken(token, remember)
    },

    async refreshUser() {
      const data = await authApi.me()
      this.user = data.user
      return data.user
    },

    async changePassword(currentPassword, newPassword) {
      return authApi.changePassword(currentPassword, newPassword)
    },

    async exportAccount() {
      return authApi.exportAccount()
    },

    async deleteAccount() {
      await authApi.deleteAccount()
      this.logout()
    },

    logout() {
      this.token = ''
      this.user = null
      localStorage.removeItem(TOKEN_KEY)
      sessionStorage.removeItem(TOKEN_KEY)
    },
  },
})
