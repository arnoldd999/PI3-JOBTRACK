import { defineStore } from 'pinia'
import { profileApi, ApiError } from '../api/client'
import { jtToast } from '../utils/toast'

export const useProfileStore = defineStore('profile', {
  state: () => ({
    profile: null,
    loading: false,
    saving: false,
    cvUploading: false,
    cvDeleting: false,
    error: null,
    cvError: null,
    saved: false,
  }),

  actions: {
    async fetch() {
      this.loading = true
      this.error = null
      try {
        const data = await profileApi.get()
        this.profile = data.profile
      } catch (err) {
        this.error = err instanceof ApiError ? err.message : 'Error al cargar perfil'
        throw err
      } finally {
        this.loading = false
      }
    },

    async save(payload) {
      this.saving = true
      this.error = null
      this.saved = false
      try {
        const data = await profileApi.update(payload)
        this.profile = data.profile
        this.saved = true
        jtToast.success('Perfil guardado')
        return data.profile
      } catch (err) {
        this.error = err instanceof ApiError ? err.message : 'Error al guardar perfil'
        throw err
      } finally {
        this.saving = false
      }
    },

    async uploadCv(file) {
      this.cvUploading = true
      this.cvError = null
      try {
        const data = await profileApi.uploadCv(file)
        this.profile = data.profile
        jtToast.success('CV subido correctamente')
        return data.profile
      } catch (err) {
        this.cvError = err instanceof ApiError ? err.message : 'Error al subir el CV'
        throw err
      } finally {
        this.cvUploading = false
      }
    },

    async downloadCv() {
      this.cvError = null
      try {
        const blob = await profileApi.downloadCv()
        const filename = this.profile?.cv_filename || 'cv'
        const url = URL.createObjectURL(blob)
        const link = document.createElement('a')
        link.href = url
        link.download = filename
        link.click()
        URL.revokeObjectURL(url)
      } catch (err) {
        this.cvError = err instanceof ApiError ? err.message : 'Error al descargar el CV'
        throw err
      }
    },

    async deleteCv() {
      this.cvDeleting = true
      this.cvError = null
      try {
        const data = await profileApi.deleteCv()
        this.profile = data.profile
        jtToast.success('CV eliminado')
        return data.profile
      } catch (err) {
        this.cvError = err instanceof ApiError ? err.message : 'Error al eliminar el CV'
        throw err
      } finally {
        this.cvDeleting = false
      }
    },
  },
})
