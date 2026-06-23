<script setup>
import { computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import Card from 'primevue/card'
import Tag from 'primevue/tag'
import Message from 'primevue/message'
import PageHeader from '../components/PageHeader.vue'
import DashboardSkeleton from '../components/DashboardSkeleton.vue'
import DashboardEmptyState from '../components/DashboardEmptyState.vue'
import { STATUSES, STATUS_MAP } from '../constants/statuses'
import { useAnalyticsStore } from '../stores/analytics'
import { useProfileStore } from '../stores/profile'
import { isProfileCompleteForCompare } from '../utils/profile'
import { matchScoreColor, matchScoreLabel } from '../utils/matchScore'

const analytics = useAnalyticsStore()
const profileStore = useProfileStore()
const router = useRouter()

onMounted(async () => {
  await analytics.fetchSummary()
  try {
    await profileStore.fetch()
  } catch {
    /* optional */
  }
})

const funnel = computed(() => analytics.summary?.funnel || {})
const total = computed(() => analytics.summary?.total ?? 0)
const isDashboardEmpty = computed(() => !analytics.loading && total.value === 0)
const profileIncomplete = computed(() => !isProfileCompleteForCompare(profileStore.profile))
const followups = computed(() => analytics.summary?.followups_due || [])
const interviews = computed(() => analytics.summary?.upcoming_interviews || [])
const avgDaysPerStage = computed(() => analytics.summary?.avg_days_per_stage || {})
const topMatch = computed(() => analytics.summary?.top_match || [])
const weeklyActivity = computed(() => analytics.summary?.weekly_activity || [])

const maxCount = computed(() => {
  const values = Object.values(funnel.value)
  return Math.max(...values, 1)
})

const maxWeekly = computed(() => {
  const values = weeklyActivity.value.flatMap((w) => [w.applications, w.status_changes])
  return Math.max(...values, 1)
})

function formatWeekLabel(weekStart) {
  const date = new Date(weekStart + 'T00:00:00')
  return date.toLocaleDateString('es-ES', { day: 'numeric', month: 'short' })
}
</script>

<template>
  <div>
    <PageHeader title="Dashboard" subtitle="Resumen de tu búsqueda de empleo" />

    <DashboardSkeleton v-if="analytics.loading" />
    <Message v-else-if="analytics.error" severity="error" class="mb-4">{{ analytics.error }}</Message>

    <Transition v-else name="jt-fade" appear>
      <DashboardEmptyState
        v-if="isDashboardEmpty"
        key="dashboard-empty"
        :profile-incomplete="profileIncomplete"
        @import="router.push({ name: 'kanban', query: { import: '1' } })"
      />

      <div v-else key="dashboard-content">
      <TransitionGroup name="jt-list" tag="div" class="grid mb-5" appear>
        <div class="col-12 sm:col-6 md:col-4" key="total" :style="{ '--jt-stagger': 0 }">
          <Card class="jt-card-interactive">
            <template #content>
              <div class="text-overline text-muted">Total candidaturas</div>
              <div class="text-h3 font-bold">{{ total }}</div>
            </template>
          </Card>
        </div>
        <div class="col-12 sm:col-6 md:col-4" key="followups" :style="{ '--jt-stagger': 1 }">
          <Card class="jt-card-interactive">
            <template #content>
              <div class="text-overline text-muted">Seguimientos pendientes</div>
              <div class="text-h3 font-bold">{{ followups.length }}</div>
            </template>
          </Card>
        </div>
        <div class="col-12 sm:col-6 md:col-4" key="interviews" :style="{ '--jt-stagger': 2 }">
          <Card class="jt-card-interactive">
            <template #content>
              <div class="text-overline text-muted">Entrevistas próximas</div>
              <div class="text-h3 font-bold">{{ interviews.length }}</div>
            </template>
          </Card>
        </div>
      </TransitionGroup>

      <div class="grid mb-5">
        <div class="col-12 md:col-6">
          <Card class="h-full">
            <template #title>Embudo por estado</template>
            <template #content>
              <div v-for="status in STATUSES" :key="status.key" class="funnel__row">
                <span class="funnel__label">{{ status.label }}</span>
                <div class="funnel__bar-wrap">
                  <div
                    class="funnel__bar"
                    :style="{
                      width: `${(funnel[status.key] / maxCount) * 100}%`,
                      background: status.color,
                    }"
                  />
                </div>
                <span class="funnel__count">{{ funnel[status.key] ?? 0 }}</span>
              </div>
            </template>
          </Card>
        </div>

        <div class="col-12 md:col-6">
          <Card class="h-full">
            <template #title>Tiempo medio por etapa (días)</template>
            <template #content>
              <Message v-if="total === 0" severity="info" class="mb-3">
                Importa candidaturas y mueve tarjetas en el kanban para ver tiempos medios.
              </Message>
              <div v-for="status in STATUSES" :key="status.key" class="funnel__row">
                <span class="funnel__label">{{ status.label }}</span>
                <div class="funnel__bar-wrap">
                  <div
                    v-if="avgDaysPerStage[status.key] != null"
                    class="funnel__bar"
                    :style="{
                      width: `${Math.min((avgDaysPerStage[status.key] / 30) * 100, 100)}%`,
                      background: status.color,
                    }"
                  />
                </div>
                <span class="funnel__count">
                  {{ avgDaysPerStage[status.key] != null ? `${avgDaysPerStage[status.key]} d` : '—' }}
                </span>
              </div>
            </template>
          </Card>
        </div>
      </div>

      <div class="grid mb-5">
        <div class="col-12 md:col-6">
          <Card class="h-full">
            <template #title>Top encaje (match score)</template>
            <template #content>
              <Message v-if="topMatch.length === 0" severity="info">
                Calcula el encaje desde Detalle → Encaje en tus candidaturas.
              </Message>
              <div v-for="app in topMatch" :key="app.id" class="dashboard-list-item flex align-items-start gap-2">
                <Tag
                  :value="`${app.match_score}%`"
                  :style="{ background: matchScoreColor(app.match_score), color: '#fff' }"
                />
                <div>
                  <div class="font-medium">
                    {{ app.title || 'Sin título' }}
                    <span v-if="app.company" class="text-muted"> · {{ app.company }}</span>
                  </div>
                  <div class="text-sm text-muted">
                    {{ matchScoreLabel(app.match_score) }} · {{ STATUS_MAP[app.status]?.label }}
                  </div>
                </div>
              </div>
            </template>
          </Card>
        </div>

        <div class="col-12 md:col-6">
          <Card class="h-full">
            <template #title>Actividad semanal (8 semanas)</template>
            <template #content>
              <div class="weekly-legend text-caption text-muted mb-3">
                <span><i class="weekly-dot weekly-dot--apps" /> Nuevas candidaturas</span>
                <span><i class="weekly-dot weekly-dot--changes" /> Cambios de estado</span>
              </div>
              <div v-for="week in weeklyActivity" :key="week.week_start" class="weekly__row">
                <span class="weekly__label">{{ formatWeekLabel(week.week_start) }}</span>
                <div class="weekly__bars">
                  <div
                    class="weekly__bar weekly__bar--apps"
                    :style="{ width: `${(week.applications / maxWeekly) * 100}%` }"
                    :title="`${week.applications} candidaturas`"
                  />
                  <div
                    class="weekly__bar weekly__bar--changes"
                    :style="{ width: `${(week.status_changes / maxWeekly) * 100}%` }"
                    :title="`${week.status_changes} cambios`"
                  />
                </div>
                <span class="weekly__count">{{ week.applications }}/{{ week.status_changes }}</span>
              </div>
            </template>
          </Card>
        </div>
      </div>

      <Card class="mb-5">
        <template #title>Entrevistas próximas</template>
        <template #content>
          <Message v-if="interviews.length === 0" severity="info">
            No hay entrevistas programadas. Añade fecha en Detalle → Contacto o al editar la tarjeta.
          </Message>
          <div v-for="app in interviews" :key="app.id" class="dashboard-list-item">
            <div class="font-medium">
              {{ app.title || 'Sin título' }}
              <span v-if="app.company" class="text-muted"> · {{ app.company }}</span>
            </div>
            <div class="text-sm text-muted">
              {{ STATUS_MAP[app.status]?.label }} ·
              {{ new Date(app.interview_at).toLocaleString('es-ES') }}
              <span v-if="app.recruiter_name"> · {{ app.recruiter_name }}</span>
            </div>
          </div>
        </template>
      </Card>

      <Card>
        <template #title>Follow-ups pendientes</template>
        <template #content>
          <Message v-if="followups.length === 0" severity="info">
            No hay seguimientos vencidos. Usa «Seguimiento IA» en una tarjeta o define la fecha al editar.
          </Message>
          <div v-for="app in followups" :key="app.id" class="dashboard-list-item">
            <div class="font-medium">
              {{ app.title || 'Sin título' }}
              <span v-if="app.company" class="text-muted"> · {{ app.company }}</span>
            </div>
            <div class="text-sm text-muted">
              {{ STATUS_MAP[app.status]?.label }} ·
              {{ new Date(app.next_followup_at).toLocaleDateString('es-ES') }}
            </div>
          </div>
        </template>
      </Card>
      </div>
    </Transition>
  </div>
</template>

<style scoped>
@media (min-width: 576px) {
  .sm\:col-6 { flex: 0 0 50%; max-width: 50%; }
}
@media (min-width: 768px) {
  .md\:col-4 { flex: 0 0 33.3333%; max-width: 33.3333%; }
  .md\:col-6 { flex: 0 0 50%; max-width: 50%; }
}
.h-full { height: 100%; }

.weekly-legend {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
}

.weekly-dot {
  display: inline-block;
  width: 0.65rem;
  height: 0.65rem;
  border-radius: 2px;
  margin-right: 0.25rem;
  vertical-align: middle;
}

.weekly-dot--apps { background: var(--jt-primary); }
.weekly-dot--changes { background: var(--jt-secondary); }

.weekly__row {
  display: grid;
  grid-template-columns: 4.5rem 1fr 3rem;
  align-items: center;
  gap: 0.5rem;
  margin-bottom: 0.35rem;
}

.weekly__label {
  font-size: 0.75rem;
  color: var(--jt-text-muted);
}

.weekly__bars {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.weekly__bar {
  height: 0.45rem;
  border-radius: 2px;
  min-width: 2px;
  transition: width 0.3s ease;
}

.weekly__bar--apps { background: var(--jt-primary); }
.weekly__bar--changes { background: var(--jt-secondary); }

.weekly__count {
  font-size: 0.7rem;
  text-align: right;
  color: var(--jt-text-muted);
}
</style>
