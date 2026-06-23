<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import Card from 'primevue/card'
import Button from 'primevue/button'
import Tag from 'primevue/tag'
import Select from 'primevue/select'
import Message from 'primevue/message'
import PageHeader from '../components/PageHeader.vue'
import KanbanSkeleton from '../components/KanbanSkeleton.vue'
import { STATUS_MAP } from '../constants/statuses'
import { useApplicationsStore } from '../stores/applications'
import {
  buildCalendarEvents,
  calendarEventMeta,
  eventsInMonth,
  formatDayLabel,
  formatEventTime,
  formatMonthYear,
  groupEventsByDay,
  isSameDay,
  monthGridDays,
} from '../utils/calendarEvents'

const appsStore = useApplicationsStore()
const router = useRouter()

const today = new Date()
const viewYear = ref(today.getFullYear())
const viewMonth = ref(today.getMonth())
const selectedDay = ref(new Date(today.getFullYear(), today.getMonth(), today.getDate()))
const typeFilter = ref('')

const filterOptions = [
  { label: 'Todos los tipos', value: '' },
  { label: 'Entrevistas', value: 'interview' },
  { label: 'Follow-ups', value: 'followup' },
  { label: 'Aplicado', value: 'applied' },
]

const allEvents = computed(() => buildCalendarEvents(appsStore.items))

const filteredEvents = computed(() => {
  if (!typeFilter.value) return allEvents.value
  return allEvents.value.filter((e) => e.type === typeFilter.value)
})

const monthEvents = computed(() =>
  eventsInMonth(filteredEvents.value, viewYear.value, viewMonth.value),
)

const groupedDays = computed(() => groupEventsByDay(monthEvents.value))

const selectedDayEvents = computed(() =>
  monthEvents.value.filter((e) => isSameDay(e.date, selectedDay.value)),
)

const gridCells = computed(() => monthGridDays(viewYear.value, viewMonth.value))

const monthLabel = computed(() => formatMonthYear(viewYear.value, viewMonth.value))

function eventCountOnDay(date) {
  if (!date) return 0
  return monthEvents.value.filter((e) => isSameDay(e.date, date)).length
}

function prevMonth() {
  if (viewMonth.value === 0) {
    viewMonth.value = 11
    viewYear.value -= 1
  } else {
    viewMonth.value -= 1
  }
}

function nextMonth() {
  if (viewMonth.value === 11) {
    viewMonth.value = 0
    viewYear.value += 1
  } else {
    viewMonth.value += 1
  }
}

function goToday() {
  const now = new Date()
  viewYear.value = now.getFullYear()
  viewMonth.value = now.getMonth()
  selectedDay.value = new Date(now.getFullYear(), now.getMonth(), now.getDate())
}

function selectDay(date) {
  if (!date) return
  selectedDay.value = date
}

function dayAriaLabel(date) {
  if (!date) return ''
  const count = eventCountOnDay(date)
  const base = date.toLocaleDateString('es-ES', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
  })
  if (isSameDay(date, selectedDay.value)) {
    return `${base}, seleccionado${count ? `, ${count} eventos` : ''}`
  }
  if (isSameDay(date, today)) {
    return `${base}, hoy${count ? `, ${count} eventos` : ''}`
  }
  return count ? `${base}, ${count} eventos` : base
}

function eventAriaLabel(event) {
  const meta = calendarEventMeta(event.type)
  const parts = [event.title, meta.label, formatEventTime(event.date)]
  if (event.company) parts.push(event.company)
  return parts.join('. ')
}

function openApplication(applicationId) {
  router.push({ name: 'kanban', query: { detail: String(applicationId) } })
}

onMounted(() => {
  appsStore.fetchAll()
})
</script>

<template>
  <div>
    <PageHeader title="Calendario" subtitle="Entrevistas, follow-ups y fechas de aplicación">
      <template #actions>
        <Button label="Hoy" icon="pi pi-calendar" outlined size="small" @click="goToday" />
      </template>
    </PageHeader>

    <KanbanSkeleton v-if="appsStore.loading" />
    <Message v-else-if="appsStore.error" severity="error" class="mb-4">{{ appsStore.error }}</Message>

    <Transition v-else name="jt-fade" appear>
      <div key="calendar-content">
      <div class="calendar-toolbar mb-4">
        <div class="flex align-items-center gap-2">
          <Button icon="pi pi-chevron-left" text rounded aria-label="Mes anterior" @click="prevMonth" />
          <span class="font-bold text-capitalize calendar-toolbar__month">{{ monthLabel }}</span>
          <Button icon="pi pi-chevron-right" text rounded aria-label="Mes siguiente" @click="nextMonth" />
        </div>
        <Select
          v-model="typeFilter"
          :options="filterOptions"
          option-label="label"
          option-value="value"
          class="calendar-toolbar__filter"
          aria-label="Filtrar por tipo de evento"
        />
      </div>

      <div class="grid">
        <div class="col-12 lg:col-5">
          <Card class="mb-4 lg:mb-0">
            <template #content>
              <div class="calendar-grid">
                <div v-for="d in ['L', 'M', 'X', 'J', 'V', 'S', 'D']" :key="d" class="calendar-grid__dow">
                  {{ d }}
                </div>
                <button
                  v-for="(cell, idx) in gridCells"
                  :key="idx"
                  type="button"
                  class="calendar-grid__day"
                  :class="{
                    'calendar-grid__day--empty': !cell,
                    'calendar-grid__day--selected': cell && isSameDay(cell, selectedDay),
                    'calendar-grid__day--today': cell && isSameDay(cell, today),
                  }"
                  :disabled="!cell"
                  :aria-label="cell ? dayAriaLabel(cell) : undefined"
                  :aria-selected="cell ? isSameDay(cell, selectedDay) : undefined"
                  @click="selectDay(cell)"
                >
                  <span v-if="cell">{{ cell.getDate() }}</span>
                  <span v-if="cell && eventCountOnDay(cell)" class="calendar-grid__dot" />
                </button>
              </div>
              <div class="flex flex-wrap gap-2 mt-3">
                <Tag
                  v-for="(meta, key) in { interview: 'Entrevista', followup: 'Follow-up', applied: 'Aplicado' }"
                  :key="key"
                  :value="meta"
                  :style="{
                    background: calendarEventMeta(key).color,
                    color: '#fff',
                    fontSize: '0.7rem',
                  }"
                />
              </div>
            </template>
          </Card>
        </div>

        <div class="col-12 lg:col-7">
          <Card class="mb-4">
            <template #title>
              {{ formatDayLabel(selectedDay) }}
            </template>
            <template #content>
              <p v-if="selectedDayEvents.length === 0" class="text-body-2 text-muted m-0">
                Sin eventos este día.
              </p>
              <button
                v-for="event in selectedDayEvents"
                :key="event.id"
                type="button"
                class="calendar-event"
                :aria-label="eventAriaLabel(event)"
                @click="openApplication(event.applicationId)"
              >
                <i
                  :class="calendarEventMeta(event.type).icon"
                  :style="{ color: calendarEventMeta(event.type).color }"
                  aria-hidden="true"
                />
                <div class="calendar-event__body">
                  <div class="font-medium">{{ event.title }}</div>
                  <div class="text-caption text-muted">
                    {{ calendarEventMeta(event.type).label }}
                    · {{ formatEventTime(event.date) }}
                    <span v-if="event.company"> · {{ event.company }}</span>
                  </div>
                </div>
                <Tag :value="STATUS_MAP[event.status]?.label" severity="secondary" />
              </button>
            </template>
          </Card>

          <Card>
            <template #title>Este mes</template>
            <template #content>
              <p v-if="groupedDays.length === 0" class="text-body-2 text-muted m-0">
                No hay eventos en este mes con el filtro actual.
              </p>
              <div v-for="group in groupedDays" :key="group.day" class="calendar-month-group">
                <div class="text-overline text-muted mb-2">{{ formatDayLabel(group.date) }}</div>
                <button
                  v-for="event in group.events"
                  :key="event.id"
                  type="button"
                  class="calendar-event calendar-event--compact"
                  :aria-label="eventAriaLabel(event)"
                  @click="openApplication(event.applicationId)"
                >
                  <i
                    :class="calendarEventMeta(event.type).icon"
                    :style="{ color: calendarEventMeta(event.type).color }"
                    aria-hidden="true"
                  />
                  <span class="text-body-2">{{ event.title }}</span>
                  <span class="text-caption text-muted ml-auto">{{ formatEventTime(event.date) }}</span>
                </button>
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
.calendar-toolbar {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
}

.calendar-toolbar__month {
  min-width: 10rem;
  text-align: center;
  text-transform: capitalize;
}

.calendar-toolbar__filter {
  min-width: 180px;
}

.calendar-grid {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 0.25rem;
}

.calendar-grid__dow {
  text-align: center;
  font-size: 0.6875rem;
  font-weight: 600;
  color: var(--jt-text-muted);
  padding: 0.25rem;
}

.calendar-grid__day {
  position: relative;
  aspect-ratio: 1;
  border: 1px solid transparent;
  border-radius: var(--jt-radius-sm);
  background: transparent;
  cursor: pointer;
  font: inherit;
  font-size: 0.8125rem;
  color: var(--jt-text);
}

.calendar-grid__day:hover:not(:disabled) {
  background: color-mix(in srgb, var(--jt-primary) 8%, transparent);
}

.calendar-grid__day--empty {
  cursor: default;
}

.calendar-grid__day--selected {
  background: color-mix(in srgb, var(--jt-primary) 15%, var(--jt-surface));
  border-color: var(--jt-primary);
  font-weight: 600;
}

.calendar-grid__day--today {
  box-shadow: inset 0 0 0 1px var(--jt-primary);
}

.calendar-grid__dot {
  position: absolute;
  bottom: 4px;
  left: 50%;
  transform: translateX(-50%);
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: var(--jt-primary);
}

.calendar-event {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  width: 100%;
  padding: 0.75rem;
  border-radius: var(--jt-radius-md);
  border: 1px solid var(--jt-border);
  margin-bottom: 0.5rem;
  cursor: pointer;
  background: transparent;
  font: inherit;
  color: inherit;
  text-align: left;
  transition: background 0.15s;
}

.calendar-event:focus-visible {
  outline: 2px solid var(--jt-primary);
  outline-offset: 2px;
}

.calendar-event:hover {
  background: color-mix(in srgb, var(--jt-primary) 6%, var(--jt-surface));
}

.calendar-event__body {
  flex: 1;
  min-width: 0;
}

.calendar-event--compact {
  padding: 0.5rem 0.75rem;
  margin-bottom: 0.375rem;
}

.calendar-month-group {
  margin-bottom: 1rem;
}

.calendar-month-group:last-child {
  margin-bottom: 0;
}

@media (min-width: 992px) {
  .lg\:col-5 {
    flex: 0 0 41.6667%;
    max-width: 41.6667%;
  }

  .lg\:col-7 {
    flex: 0 0 58.3333%;
    max-width: 58.3333%;
  }
}
</style>
