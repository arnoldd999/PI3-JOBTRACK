<script setup>
import { computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import Card from 'primevue/card'
import Button from 'primevue/button'
import Tag from 'primevue/tag'
import Message from 'primevue/message'
import PageHeader from '../components/PageHeader.vue'
import DashboardSkeleton from '../components/DashboardSkeleton.vue'
import { STATUSES, STATUS_MAP } from '../constants/statuses'
import { useAnalyticsStore } from '../stores/analytics'
import { useAuthStore } from '../stores/auth'
import { useProfileStore } from '../stores/profile'
import { isProfileCompleteForCompare } from '../utils/profile'

const analytics = useAnalyticsStore()
const auth = useAuthStore()
const profileStore = useProfileStore()
const router = useRouter()

const greeting = computed(() => {
  const email = auth.user?.email || ''
  const name = email.split('@')[0] || 'candidato'
  const hour = new Date().getHours()
  const part = hour < 12 ? 'Buenos días' : hour < 20 ? 'Buenas tardes' : 'Buenas noches'
  return `${part}, ${name}`
})

const funnel = computed(() => analytics.summary?.funnel || {})
const total = computed(() => analytics.summary?.total ?? 0)
const followups = computed(() => analytics.summary?.followups_due || [])
const interviews = computed(() => analytics.summary?.upcoming_interviews || [])
const profileComplete = computed(() => isProfileCompleteForCompare(profileStore.profile))
const isEmpty = computed(() => !analytics.loading && total.value === 0)

const statCards = computed(() => [
  {
    label: 'Candidaturas',
    value: total.value,
    icon: 'pi pi-briefcase',
    color: 'var(--jt-primary)',
  },
  {
    label: 'Por aplicar',
    value: funnel.value.to_apply ?? 0,
    icon: 'pi pi-inbox',
    color: STATUS_MAP.to_apply?.color,
  },
  {
    label: 'Follow-ups',
    value: followups.value.length,
    icon: 'pi pi-clock',
    color: 'var(--jt-warning)',
  },
  {
    label: 'Entrevistas',
    value: interviews.value.length,
    icon: 'pi pi-calendar',
    color: 'var(--jt-success)',
  },
])

onMounted(async () => {
  await analytics.fetchSummary()
  try {
    await profileStore.fetch()
  } catch {
    /* optional */
  }
})

function goKanbanImport() {
  router.push({ name: 'kanban', query: { import: '1' } })
}
</script>

<template>
  <div>
    <PageHeader :title="greeting" subtitle="Resumen de tu búsqueda de empleo" />

    <DashboardSkeleton v-if="analytics.loading" />
    <Message v-else-if="analytics.error" severity="error" class="mb-4">{{ analytics.error }}</Message>

    <Transition v-else name="jt-fade" appear>
      <div key="home-content">
      <Message v-if="!profileComplete" severity="warn" class="mb-4" :closable="false">
        Tu perfil está incompleto para el comparador IA.
        <RouterLink :to="{ name: 'profile' }" class="auth-form__link ml-1">Completar perfil</RouterLink>
      </Message>

      <div v-if="isEmpty" class="home-empty mb-4">
        <Card class="jt-card-interactive">
          <template #content>
            <div class="home-empty__inner">
              <i class="pi pi-sparkles home-empty__icon" />
              <h2 class="text-h5 mb-2">Empieza tu búsqueda</h2>
              <p class="text-body-2 text-muted mb-4">
                Importa una oferta de LinkedIn o Indeed y organízala en el kanban.
              </p>
              <div class="flex flex-wrap gap-2">
                <Button label="Importar oferta" icon="pi pi-link" @click="goKanbanImport" />
                <Button
                  label="Configurar perfil"
                  icon="pi pi-user"
                  outlined
                  @click="router.push({ name: 'profile' })"
                />
              </div>
            </div>
          </template>
        </Card>
      </div>

      <TransitionGroup v-else name="jt-list" tag="div" class="grid mb-4" appear>
        <div
          v-for="(stat, i) in statCards"
          :key="stat.label"
          class="col-12 sm:col-6 lg:col-3"
          :style="{ '--jt-stagger': i }"
        >
          <Card class="home-stat-card h-full jt-card-interactive">
            <template #content>
              <div class="flex align-items-center justify-content-between">
                <div>
                  <div class="text-overline text-muted">{{ stat.label }}</div>
                  <div class="text-h3 font-bold">{{ stat.value }}</div>
                </div>
                <i :class="stat.icon" class="home-stat-card__icon" :style="{ color: stat.color }" />
              </div>
            </template>
          </Card>
        </div>
      </TransitionGroup>

      <div class="flex flex-wrap gap-2 mb-4">
        <Button label="Kanban" icon="pi pi-th-large" @click="router.push({ name: 'kanban' })" />
        <Button label="Calendario" icon="pi pi-calendar" outlined @click="router.push({ name: 'calendar' })" />
        <Button label="Bandeja" icon="pi pi-inbox" outlined @click="router.push({ name: 'inbox' })" />
        <Button label="Importar URL" icon="pi pi-link" outlined @click="goKanbanImport" />
        <Button label="Dashboard" icon="pi pi-chart-bar" outlined @click="router.push({ name: 'dashboard' })" />
      </div>

      <div v-if="!isEmpty" class="grid">
        <div class="col-12 md:col-6">
          <Card class="h-full">
            <template #title>Próximas entrevistas</template>
            <template #content>
              <p v-if="interviews.length === 0" class="text-body-2 text-muted m-0">
                Sin entrevistas programadas. Añade fecha en Detalle → Contacto.
              </p>
              <ul v-else class="home-list m-0 p-0">
                <li v-for="app in interviews.slice(0, 5)" :key="app.id" class="home-list__item">
                  <span class="font-medium">{{ app.title }}</span>
                  <span v-if="app.company" class="text-muted"> · {{ app.company }}</span>
                  <div class="text-caption text-muted">
                    {{ new Date(app.interview_at).toLocaleString('es-ES') }}
                  </div>
                </li>
              </ul>
            </template>
          </Card>
        </div>

        <div class="col-12 md:col-6">
          <Card class="h-full">
            <template #title>Follow-ups pendientes</template>
            <template #content>
              <p v-if="followups.length === 0" class="text-body-2 text-muted m-0">
                Nada urgente. Define fechas de seguimiento en tus candidaturas.
              </p>
              <ul v-else class="home-list m-0 p-0">
                <li v-for="app in followups.slice(0, 5)" :key="app.id" class="home-list__item">
                  <span class="font-medium">{{ app.title }}</span>
                  <Tag
                    :value="STATUS_MAP[app.status]?.label"
                    class="ml-1"
                    severity="secondary"
                  />
                  <div class="text-caption text-muted">
                    Vence {{ new Date(app.next_followup_at).toLocaleDateString('es-ES') }}
                  </div>
                </li>
              </ul>
            </template>
          </Card>
        </div>

        <div class="col-12 mt-3">
          <Card>
            <template #title>Embudo rápido</template>
            <template #content>
              <div class="flex flex-wrap gap-2">
                <Tag
                  v-for="status in STATUSES"
                  :key="status.key"
                  :value="`${status.label}: ${funnel[status.key] ?? 0}`"
                  :style="{
                    background: (funnel[status.key] ?? 0) > 0 ? status.color : undefined,
                    color: (funnel[status.key] ?? 0) > 0 ? '#fff' : undefined,
                  }"
                />
              </div>
            </template>
          </Card>
        </div>
      </div>
      </div>
    </Transition>
  </div>
</template>

<style scoped>
@media (min-width: 576px) {
  .sm\:col-6 {
    flex: 0 0 50%;
    max-width: 50%;
  }
}

@media (min-width: 992px) {
  .lg\:col-3 {
    flex: 0 0 25%;
    max-width: 25%;
  }

  .md\:col-6 {
    flex: 0 0 50%;
    max-width: 50%;
  }
}

.h-full {
  height: 100%;
}

.home-stat-card__icon {
  font-size: 1.75rem;
  opacity: 0.85;
}

.home-empty__inner {
  text-align: center;
  padding: 1rem 0.5rem;
}

.home-empty__icon {
  font-size: 2rem;
  color: var(--jt-primary);
  margin-bottom: 0.75rem;
}

.home-list {
  list-style: none;
}

.home-list__item {
  padding: 0.625rem 0;
  border-bottom: 1px solid var(--jt-border);
}

.home-list__item:last-child {
  border-bottom: none;
}
</style>
