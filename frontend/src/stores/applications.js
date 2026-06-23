import { defineStore } from 'pinia'
import { applicationsApi, ApiError } from '../api/client'
import { STATUSES } from '../constants/statuses'
import { jtToast } from '../utils/toast'

export const useApplicationsStore = defineStore('applications', {
  state: () => ({
    items: [],
    loading: false,
    error: null,
    savingOrder: false,
  }),

  getters: {
    byStatus: (state) => {
      const grouped = Object.fromEntries(STATUSES.map((s) => [s.key, []]))
      for (const app of state.items) {
        if (grouped[app.status]) {
          grouped[app.status].push(app)
        }
      }
      for (const key of Object.keys(grouped)) {
        grouped[key].sort((a, b) => a.position_in_column - b.position_in_column)
      }
      return grouped
    },
  },

  actions: {
    async fetchAll() {
      this.loading = true
      this.error = null
      try {
        const data = await applicationsApi.list()
        this.items = data.applications || []
      } catch (err) {
        this.error = err instanceof ApiError ? err.message : 'Error al cargar candidaturas'
        throw err
      } finally {
        this.loading = false
      }
    },

    async create(payload) {
      const data = await applicationsApi.create(payload)
      this.items.push(data.application)
      jtToast.success('Candidatura creada')
      return data.application
    },

    async update(id, payload) {
      const data = await applicationsApi.update(id, payload)
      const index = this.items.findIndex((a) => a.id === id)
      if (index !== -1) {
        this.items[index] = data.application
      } else {
        this.items.push(data.application)
      }
      jtToast.success('Candidatura actualizada')
      return data.application
    },

    async remove(id) {
      await applicationsApi.remove(id)
      this.items = this.items.filter((a) => a.id !== id)
      jtToast.success('Candidatura eliminada')
    },

    /**
     * Persist column order after drag & drop.
     * @param {Record<string, import('vue').Ref<array>|array>} columnsByStatus
     */
    async persistFromColumns(columnsByStatus) {
      const updates = []
      let anyStatusChange = false

      for (const status of STATUSES) {
        const list = columnsByStatus[status.key]
        const apps = Array.isArray(list) ? list : list?.value ?? []

        apps.forEach((app, index) => {
          const item = this.items.find((i) => i.id === app.id)
          if (!item) return

          const statusChanged = item.status !== status.key
          const positionChanged = item.position_in_column !== index

          if (statusChanged) {
            anyStatusChange = true
          }

          if (statusChanged || positionChanged) {
            updates.push({
              id: app.id,
              status: status.key,
              position_in_column: index,
            })
            item.status = status.key
            item.position_in_column = index
          }
        })
      }

      if (updates.length === 0) return

      this.savingOrder = true
      try {
        await Promise.all(updates.map((u) => applicationsApi.update(u.id, u)))
        jtToast.info(anyStatusChange ? 'Candidatura movida' : 'Orden actualizado')
      } catch (err) {
        await this.fetchAll()
        throw err
      } finally {
        this.savingOrder = false
      }
    },

    upsertLocal(application) {
      const index = this.items.findIndex((a) => a.id === application.id)
      if (index !== -1) {
        this.items[index] = application
      } else {
        this.items.push(application)
      }
    },
  },
})
