<script setup>
import { computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import Card from 'primevue/card'
import Button from 'primevue/button'
import Tag from 'primevue/tag'
import Message from 'primevue/message'
import PageHeader from '../components/PageHeader.vue'
import { useInboxStore } from '../stores/inbox'

const inbox = useInboxStore()
const router = useRouter()

const unreadItems = computed(() =>
  inbox.items.filter((item) => !inbox.readIds.has(item.id)),
)

const readItems = computed(() =>
  inbox.items.filter((item) => inbox.readIds.has(item.id)),
)

onMounted(() => {
  inbox.refresh()
})

function handleItemClick(item) {
  inbox.markRead(item.id)
  if (item.type === 'profile_incomplete') {
    router.push({ name: 'profile' })
    return
  }
  if (item.applicationId) {
    router.push({ name: 'kanban', query: { detail: String(item.applicationId) } })
  }
}

function itemAriaLabel(item) {
  const parts = [item.title]
  if (item.body) parts.push(item.body)
  if (item.at) parts.push(formatAt(item.at))
  return parts.join('. ')
}

function formatAt(at) {
  if (!at) return ''
  return new Date(at).toLocaleString('es-ES', {
    dateStyle: 'medium',
    timeStyle: itemHasTime(at) ? 'short' : undefined,
  })
}

function itemHasTime(at) {
  const d = new Date(at)
  return d.getHours() !== 0 || d.getMinutes() !== 0
}
</script>

<template>
  <div>
    <PageHeader title="Bandeja" subtitle="Alertas y tareas de tu búsqueda">
      <template #actions>
        <Button
          v-if="inbox.unreadCount > 0"
          label="Marcar todo leído"
          icon="pi pi-check"
          text
          size="small"
          @click="inbox.markAllRead()"
        />
      </template>
    </PageHeader>

    <Message v-if="!inbox.loaded" severity="info" class="mb-4">Cargando bandeja…</Message>

    <Transition v-else name="jt-fade" appear>
      <Card v-if="inbox.items.length === 0" key="inbox-empty">
        <template #content>
          <div class="inbox-empty text-center py-5">
            <i class="pi pi-inbox inbox-empty__icon" aria-hidden="true" />
            <h2 class="text-h6 mb-2">Bandeja vacía</h2>
            <p class="text-body-2 text-muted m-0">
              No hay alertas pendientes. ¡Buen trabajo!
            </p>
          </div>
        </template>
      </Card>

      <div v-else key="inbox-list">
      <section v-if="unreadItems.length" class="mb-4">
        <h2 class="text-overline text-muted mb-3">
          Sin leer ({{ unreadItems.length }})
        </h2>
        <TransitionGroup name="jt-list" tag="div" class="flex flex-column gap-2" appear>
          <button
            v-for="(item, i) in unreadItems"
            :key="item.id"
            type="button"
            class="inbox-item inbox-item--unread jt-card-interactive"
            :style="{ '--jt-stagger': i }"
            :aria-label="itemAriaLabel(item)"
            @click="handleItemClick(item)"
          >
            <div class="flex align-items-start gap-3 w-full text-left">
              <i :class="item.icon" class="inbox-item__icon" aria-hidden="true" />
              <div class="flex-1 min-w-0">
                <div class="flex align-items-center gap-2 flex-wrap mb-1">
                  <span class="font-medium">{{ item.title }}</span>
                  <Tag :severity="item.severity" :value="item.type === 'followup_due' ? 'Urgente' : 'Nuevo'" />
                </div>
                <p class="text-body-2 text-muted m-0 mb-1">{{ item.body }}</p>
                <p v-if="item.at" class="text-caption text-muted m-0">{{ formatAt(item.at) }}</p>
              </div>
              <i class="pi pi-chevron-right text-muted" aria-hidden="true" />
            </div>
          </button>
        </TransitionGroup>
      </section>

      <section v-if="readItems.length">
        <h2 class="text-overline text-muted mb-3">Leídos</h2>
        <TransitionGroup name="jt-list" tag="div" class="flex flex-column gap-2">
          <button
            v-for="(item, i) in readItems"
            :key="item.id"
            type="button"
            class="inbox-item jt-card-interactive"
            :style="{ '--jt-stagger': i }"
            :aria-label="itemAriaLabel(item)"
            @click="handleItemClick(item)"
          >
            <div class="flex align-items-start gap-3 w-full text-left">
              <i :class="item.icon" class="inbox-item__icon inbox-item__icon--muted" aria-hidden="true" />
              <div class="flex-1 min-w-0">
                <div class="font-medium text-muted">{{ item.title }}</div>
                <p class="text-body-2 text-muted m-0">{{ item.body }}</p>
              </div>
            </div>
          </button>
        </TransitionGroup>
      </section>
      </div>
    </Transition>
  </div>
</template>

<style scoped>
.inbox-empty__icon {
  font-size: 2.5rem;
  color: var(--jt-primary);
  margin-bottom: 0.75rem;
  display: block;
}

.inbox-item {
  display: block;
  width: 100%;
  padding: 1rem;
  border: 1px solid var(--jt-border);
  border-radius: var(--jt-radius-md);
  background: var(--jt-surface);
  font: inherit;
  color: inherit;
  cursor: pointer;
  text-align: left;
  transition:
    border-color var(--jt-duration-fast, 150ms) ease,
    opacity var(--jt-duration-fast, 150ms) ease;
}

.inbox-item:focus-visible {
  outline: 2px solid var(--jt-primary);
  outline-offset: 2px;
}

.inbox-item--unread {
  border-left: 3px solid var(--jt-primary);
}

.inbox-item__icon {
  font-size: 1.25rem;
  color: var(--jt-primary);
  margin-top: 0.125rem;
}

.inbox-item__icon--muted {
  color: var(--jt-text-muted);
}
</style>
