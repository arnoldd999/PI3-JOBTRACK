import { defineStore } from 'pinia'
import { buildInboxItems } from '../utils/inboxItems'
import { getReadInboxIds, markAllInboxRead, markInboxRead } from '../utils/inboxRead'
import { useAnalyticsStore } from './analytics'
import { useApplicationsStore } from './applications'
import { useProfileStore } from './profile'

export const useInboxStore = defineStore('inbox', {
  state: () => ({
    readIds: getReadInboxIds(),
    loaded: false,
  }),

  getters: {
    items() {
      const apps = useApplicationsStore()
      const analytics = useAnalyticsStore()
      const profile = useProfileStore()

      return buildInboxItems({
        applications: apps.items,
        profile: profile.profile,
        analyticsSummary: analytics.summary,
      })
    },

    unreadCount(state) {
      return this.items.filter((item) => !state.readIds.has(item.id)).length
    },
  },

  actions: {
    async refresh() {
      const apps = useApplicationsStore()
      const analytics = useAnalyticsStore()
      const profile = useProfileStore()

      const tasks = [analytics.fetchSummary()]
      if (!apps.items.length) {
        tasks.push(apps.fetchAll())
      }
      try {
        if (!profile.profile) {
          tasks.push(profile.fetch())
        }
      } catch {
        /* optional */
      }

      await Promise.all(tasks)
      this.readIds = getReadInboxIds()
      this.loaded = true
    },

    markRead(id) {
      markInboxRead(id)
      this.readIds = getReadInboxIds()
    },

    markAllRead() {
      markAllInboxRead(this.items.map((i) => i.id))
      this.readIds = getReadInboxIds()
    },
  },
})
