<script setup>
import { computed, ref } from 'vue'
import Card from 'primevue/card'
import Tag from 'primevue/tag'
import Button from 'primevue/button'
import Checkbox from 'primevue/checkbox'
import Dialog from 'primevue/dialog'
import Avatar from 'primevue/avatar'
import Select from 'primevue/select'
import { useApplicationsStore } from '../stores/applications'
import { STATUSES } from '../constants/statuses'
import { applicationMetaLine } from '../utils/applicationMeta'
import { matchScoreColor, matchScoreLabel } from '../utils/matchScore'
import { fluidDialogWidth } from '../utils/dialogStyle'

const props = defineProps({
  application: { type: Object, required: true },
  selected: { type: Boolean, default: false },
  selectionMode: { type: Boolean, default: false },
})

const emit = defineEmits(['edit', 'delete', 'toggle-select', 'follow-up', 'detail', 'move'])

const appsStore = useApplicationsStore()
const deleteDialog = ref(false)
const moveTarget = ref(null)

const moveOptions = computed(() =>
  STATUSES.filter((s) => s.key !== props.application.status).map((s) => ({
    label: s.label,
    value: s.key,
  })),
)

const metaLine = computed(() => applicationMetaLine(props.application))
const skills = computed(() => props.application.skills || [])
const matchColor = computed(() => matchScoreColor(props.application.match_score))
const hasMatchScore = computed(() => props.application.match_score != null)

const companyInitial = computed(() => {
  const name = props.application.company || props.application.title || '?'
  return name.slice(0, 1).toUpperCase()
})

const checklistProgress = computed(() => {
  const items = props.application.checklist
  if (!Array.isArray(items) || items.length === 0) return null
  const done = items.filter((item) => item.done).length
  return { done, total: items.length }
})

async function confirmDelete() {
  await appsStore.remove(props.application.id)
  deleteDialog.value = false
  emit('delete', props.application)
}

function onMoveSelect(statusKey) {
  if (!statusKey || statusKey === props.application.status) return
  emit('move', { application: props.application, status: statusKey })
  moveTarget.value = null
}
</script>

<template>
  <div class="kanban-card-wrapper jt-card-interactive">
    <Card
      :class="{ 'kanban-card--selected': selected }"
      class="kanban-card mb-0"
    >
      <template #content>
        <div class="kanban-card__top card-drag-handle">
          <Checkbox
            v-if="selectionMode"
            :model-value="selected"
            binary
            class="no-drag kanban-card__checkbox"
            @update:model-value="emit('toggle-select', application.id)"
          />

          <div class="kanban-card__brand">
            <img
              v-if="application.job_posting_logo"
              :src="application.job_posting_logo"
              :alt="application.company || ''"
              class="kanban-card__logo"
            />
            <Avatar
              v-else
              :label="companyInitial"
              class="kanban-card__logo-fallback"
              shape="circle"
            />
            <div class="kanban-card__headline min-w-0">
              <div v-if="application.company" class="kanban-card__company">
                {{ application.company }}
              </div>
              <h3 class="kanban-card__title">
                {{ application.title || 'Sin título' }}
              </h3>
            </div>
          </div>

          <div class="kanban-card__badges no-drag">
            <i class="pi pi-arrows-alt card-drag-handle kanban-card__drag-hint" aria-hidden="true" title="Arrastrar" />
            <Tag
              v-if="checklistProgress"
              :value="`${checklistProgress.done}/${checklistProgress.total}`"
              severity="secondary"
              class="cursor-pointer"
              @click.stop="emit('detail', application)"
            />
            <Tag
              v-if="hasMatchScore"
              :value="matchScoreLabel(application.match_score)"
              class="cursor-pointer"
              :style="{ background: matchColor, color: '#fff' }"
              @click.stop="emit('detail', application)"
            />
          </div>
        </div>

        <p v-if="metaLine" class="kanban-card__meta text-truncate-1">
          {{ metaLine }}
        </p>

        <div v-if="skills.length" class="kanban-card__skills">
          <Tag
            v-for="skill in skills.slice(0, 4)"
            :key="skill"
            :value="skill"
            severity="info"
          />
          <Tag v-if="skills.length > 4" :value="`+${skills.length - 4}`" outlined />
        </div>

        <a
          v-if="application.job_posting_url"
          :href="application.job_posting_url"
          target="_blank"
          rel="noopener"
          class="no-drag kanban-card__link"
          @click.stop
        >
          <i class="pi pi-external-link" aria-hidden="true" /> Ver oferta
        </a>
      </template>

      <template #footer>
        <div class="kanban-card__actions no-drag">
          <Select
            v-model="moveTarget"
            :options="moveOptions"
            option-label="label"
            option-value="value"
            placeholder="Mover a…"
            class="kanban-card__move"
            aria-label="Mover candidatura a otro estado"
            @update:model-value="onMoveSelect"
          />
          <Button label="Detalle" icon="pi pi-id-card" text size="small" @click="emit('detail', application)" />
          <Button label="IA" icon="pi pi-sparkles" text size="small" aria-label="Seguimiento IA" @click="emit('follow-up', application)" />
          <Button icon="pi pi-pencil" text size="small" aria-label="Editar" @click="emit('edit', application)" />
          <Button icon="pi pi-trash" text size="small" severity="danger" aria-label="Eliminar" @click="deleteDialog = true" />
        </div>
      </template>
    </Card>

    <Dialog v-model:visible="deleteDialog" modal header="Eliminar candidatura" :style="fluidDialogWidth(400)">
      <p class="m-0">¿Eliminar esta candidatura? Esta acción no se puede deshacer.</p>
      <template #footer>
        <Button label="Cancelar" text @click="deleteDialog = false" />
        <Button label="Eliminar" severity="danger" @click="confirmDelete" />
      </template>
    </Dialog>
  </div>
</template>

<style scoped>
.kanban-card-wrapper {
  touch-action: none;
}

.kanban-card--selected {
  outline: 2px solid var(--jt-primary);
  box-shadow: var(--jt-shadow-md);
}

.kanban-card__top {
  display: flex;
  align-items: flex-start;
  gap: 0.5rem;
  margin-bottom: 0.5rem;
}

.kanban-card__checkbox {
  flex-shrink: 0;
  margin-top: 0.35rem;
}

.kanban-card__brand {
  display: flex;
  align-items: flex-start;
  gap: 0.625rem;
  flex: 1;
  min-width: 0;
}

.kanban-card__logo {
  width: 2rem;
  height: 2rem;
  border-radius: var(--jt-radius-sm);
  object-fit: contain;
  background: var(--jt-surface);
  border: 1px solid var(--jt-border);
  flex-shrink: 0;
}

.kanban-card__logo-fallback {
  width: 2rem !important;
  height: 2rem !important;
  font-size: 0.75rem !important;
  background: color-mix(in srgb, var(--jt-primary) 15%, var(--jt-surface)) !important;
  color: var(--jt-primary) !important;
  flex-shrink: 0;
}

.kanban-card__company {
  font-size: 0.75rem;
  font-weight: 500;
  color: var(--jt-text-muted);
  text-transform: uppercase;
  letter-spacing: 0.03em;
  margin-bottom: 0.125rem;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.kanban-card__title {
  margin: 0;
  font-size: 0.9375rem;
  font-weight: 600;
  line-height: 1.35;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.kanban-card__badges {
  display: flex;
  align-items: center;
  gap: 0.25rem;
  flex-shrink: 0;
}

.kanban-card__drag-hint {
  color: var(--jt-text-muted);
  font-size: 0.75rem;
  cursor: grab;
}

.kanban-card__meta {
  font-size: 0.75rem;
  color: var(--jt-text-muted);
  margin: 0 0 0.5rem;
}

.kanban-card__skills {
  display: flex;
  flex-wrap: wrap;
  gap: 0.25rem;
  margin-bottom: 0.5rem;
}

.kanban-card__link {
  display: inline-flex;
  align-items: center;
  gap: 0.25rem;
  font-size: 0.75rem;
  color: var(--jt-primary);
  text-decoration: none;
}

.kanban-card__link:hover {
  text-decoration: underline;
}

.kanban-card__actions {
  display: flex;
  flex-wrap: wrap;
  gap: 0.125rem;
  align-items: center;
}

.kanban-card__move {
  flex: 1 1 7rem;
  min-width: 7rem;
  max-width: 10rem;
}

.kanban-card__move :deep(.p-select) {
  width: 100%;
}

.kanban-card__move :deep(.p-select-label) {
  font-size: 0.75rem;
  padding: 0.35rem 0.5rem;
}

.card-drag-handle {
  cursor: grab;
}

.card-drag-handle:active {
  cursor: grabbing;
}

.text-truncate-1 {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
</style>
