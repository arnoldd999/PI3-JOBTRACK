import { defineStore } from 'pinia'
import { analyticsApi, ApiError } from '../api/client'

export const useAnalyticsStore = defineStore('analytics', {
  state: () => ({
    summary: null,
    loading: false,
    error: null,
  }),

  actions: {
    async fetchSummary() {
      this.loading = true
      this.error = null
      try {
        this.summary = await analyticsApi.summary()
      } catch (err) {
        this.error = err instanceof ApiError ? err.message : 'Error al cargar analítica'
        throw err
      } finally {
        this.loading = false
      }
    },
  },
})
