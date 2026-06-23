<script setup>
import { computed, reactive, ref, watch } from 'vue'
import Dialog from 'primevue/dialog'
import Tabs from 'primevue/tabs'
import TabList from 'primevue/tablist'
import Tab from 'primevue/tab'
import TabPanels from 'primevue/tabpanels'
import TabPanel from 'primevue/tabpanel'
import InputText from 'primevue/inputtext'
import Button from 'primevue/button'
import Tag from 'primevue/tag'
import Message from 'primevue/message'
import ProgressSpinner from 'primevue/progressspinner'
import Checkbox from 'primevue/checkbox'
import { applicationsApi, ApiError } from '../api/client'
import { useApplicationsStore } from '../stores/applications'
import {
  formatTimelineDate,
  matchScoreColor,
  matchScoreLabel,
  timelineIcon,
} from '../utils/matchScore'
import { applicationMetaItems, offerDescriptionText } from '../utils/applicationMeta'
import { fluidDialogWidth } from '../utils/dialogStyle'
import { renderMarkdown } from '../utils/renderMarkdown'

const props = defineProps({
  open: { type: Boolean, default: false },
  application: { type: Object, default: null },
})

const emit = defineEmits(['close', 'cover-letter'])

const appsStore = useApplicationsStore()
const tab = ref('offer')
const saving = ref(false)
const saveError = ref('')
const saveOk = ref(false)

const timelineLoading = ref(false)
const timelineError = ref('')
const timeline = ref([])

const matchLoading = ref(false)
const matchError = ref('')
const matchScore = ref(null)
const matchDetails = ref(null)
const matchCached = ref(false)

const contactForm = reactive({
  recruiter_name: '',
  recruiter_email: '',
  recruiter_phone: '',
  interview_at: '',
})

const checklist = ref([])
const checklistSaving = ref(false)
const checklistError = ref('')
const newTaskText = ref('')

const offerLoading = ref(false)
const offerError = ref('')
const offerApp = ref(null)

const DEFAULT_CHECKLIST = [
  { id: 'review', text: 'Revisar descripción de la oferta', done: false },
  { id: 'cv', text: 'Adaptar CV', done: false },
  { id: 'cover', text: 'Preparar carta de presentación', done: false },
  { id: 'research', text: 'Investigar la empresa', done: false },
  { id: 'apply', text: 'Enviar candidatura', done: false },
]

const visible = computed({
  get: () => props.open,
  set: (v) => {
    if (!v) close()
  },
})

const checklistProgress = computed(() => {
  const items = checklist.value
  if (!items.length) return null
  const done = items.filter((item) => item.done).length
  return { done, total: items.length }
})

const scoreColor = computed(() => matchScoreColor(matchScore.value))

const offerMeta = computed(() => applicationMetaItems(offerApp.value || props.application))

const offerDescription = computed(() =>
  offerDescriptionText(offerApp.value || props.application),
)

const offerDescriptionHtml = computed(() => renderMarkdown(offerDescription.value))

const jobPostingUrl = computed(
  () => (offerApp.value || props.application)?.job_posting_url || '',
)

watch(
  () => [props.open, props.application?.id],
  async ([isOpen]) => {
    if (!isOpen || !props.application) return
    tab.value = 'offer'
    saveError.value = ''
    saveOk.value = false
    offerApp.value = null
    offerError.value = ''
    resetContactForm()
    loadChecklist()
    await Promise.all([loadOffer(), loadTimeline(), loadMatchScore()])
  },
)

async function loadOffer() {
  offerLoading.value = true
  offerError.value = ''
  try {
    const data = await applicationsApi.get(props.application.id)
    offerApp.value = data.application
  } catch (err) {
    offerError.value = err instanceof ApiError ? err.message : 'Error al cargar la oferta'
  } finally {
    offerLoading.value = false
  }
}

function loadChecklist() {
  const items = props.application?.checklist
  checklist.value = Array.isArray(items) && items.length ? items.map((item) => ({ ...item })) : []
  checklistError.value = ''
  newTaskText.value = ''
}

function resetContactForm() {
  const app = props.application
  contactForm.recruiter_name = app?.recruiter_name || ''
  contactForm.recruiter_email = app?.recruiter_email || ''
  contactForm.recruiter_phone = app?.recruiter_phone || ''
  contactForm.interview_at = app?.interview_at ? app.interview_at.slice(0, 16) : ''
}

async function loadTimeline() {
  timelineLoading.value = true
  timelineError.value = ''
  try {
    const data = await applicationsApi.history(props.application.id)
    timeline.value = data.timeline || []
  } catch (err) {
    timelineError.value = err instanceof ApiError ? err.message : 'Error al cargar historial'
  } finally {
    timelineLoading.value = false
  }
}

async function loadMatchScore(refresh = false) {
  matchLoading.value = true
  matchError.value = ''
  try {
    const data = await applicationsApi.matchScore(props.application.id, refresh)
    matchScore.value = data.match_score
    matchDetails.value = data.match_details
    matchCached.value = data.cached
    appsStore.upsertLocal({
      ...props.application,
      match_score: data.match_score,
      match_details: data.match_details,
    })
  } catch (err) {
    matchError.value = err instanceof ApiError ? err.message : 'Error al calcular encaje'
  } finally {
    matchLoading.value = false
  }
}

async function saveChecklist() {
  checklistSaving.value = true
  checklistError.value = ''
  try {
    const updated = await appsStore.update(props.application.id, { checklist: checklist.value })
    checklist.value = updated.checklist || checklist.value
  } catch (err) {
    checklistError.value = err instanceof ApiError ? err.message : 'Error al guardar tareas'
  } finally {
    checklistSaving.value = false
  }
}

async function toggleTask(item, value) {
  item.done = value
  await saveChecklist()
}

async function addTask() {
  const text = newTaskText.value.trim()
  if (!text) return
  checklist.value.push({
    id: `task_${Date.now()}`,
    text,
    done: false,
  })
  newTaskText.value = ''
  await saveChecklist()
}

async function removeTask(index) {
  checklist.value.splice(index, 1)
  await saveChecklist()
}

async function initDefaultChecklist() {
  checklist.value = DEFAULT_CHECKLIST.map((item) => ({ ...item }))
  await saveChecklist()
}

async function saveContact() {
  saving.value = true
  saveError.value = ''
  saveOk.value = false
  try {
    const payload = {
      recruiter_name: contactForm.recruiter_name || null,
      recruiter_email: contactForm.recruiter_email || null,
      recruiter_phone: contactForm.recruiter_phone || null,
      interview_at: contactForm.interview_at
        ? new Date(contactForm.interview_at).toISOString()
        : null,
    }
    await appsStore.update(props.application.id, payload)
    saveOk.value = true
    await loadTimeline()
  } catch (err) {
    saveError.value = err instanceof ApiError ? err.message : 'Error al guardar'
  } finally {
    saving.value = false
  }
}

function close() {
  emit('close')
}
</script>

<template>
  <Dialog
    v-if="application"
    v-model:visible="visible"
    modal
    :style="fluidDialogWidth(720)"
  >
    <template #header>
      <div>
        <div class="flex align-items-center flex-wrap gap-2">
          <span class="font-bold">{{ application.title || 'Sin título' }}</span>
          <Tag
            v-if="matchScore != null"
            :value="`Encaje ${matchScoreLabel(matchScore)}`"
            :style="{ background: scoreColor, color: '#fff' }"
          />
        </div>
        <p v-if="application.company" class="text-muted m-0 mt-1 text-sm">{{ application.company }}</p>
      </div>
    </template>

    <Tabs v-model:value="tab">
      <TabList>
        <Tab value="offer">Oferta</Tab>
        <Tab value="contact">Contacto</Tab>
        <Tab value="tasks">
          Tareas
          <Tag v-if="checklistProgress" :value="`${checklistProgress.done}/${checklistProgress.total}`" severity="info" class="ml-1" />
        </Tab>
        <Tab value="timeline">Timeline</Tab>
        <Tab value="match">Encaje</Tab>
      </TabList>
      <TabPanels>
        <TabPanel value="offer">
          <div v-if="offerLoading" class="text-center py-5">
            <ProgressSpinner class="mb-2" />
            <p class="text-body-2 m-0">Cargando oferta…</p>
          </div>
          <Message v-else-if="offerError" severity="error" class="mt-2">{{ offerError }}</Message>
          <template v-else>
            <div v-if="offerMeta.length" class="flex flex-wrap gap-2 mt-2 mb-3">
              <Tag v-for="(item, i) in offerMeta" :key="i" :value="item.text" severity="secondary" />
            </div>
            <div v-if="(offerApp || application).skills?.length" class="mb-3">
              <div class="field-label mb-1">Skills</div>
              <div class="flex flex-wrap gap-1">
                <Tag
                  v-for="skill in (offerApp || application).skills"
                  :key="skill"
                  :value="skill"
                  severity="info"
                />
              </div>
            </div>
            <div v-if="(offerApp || application).qualifications" class="mb-3">
              <div class="field-label mb-1">Requisitos</div>
              <p class="text-body-2 m-0">{{ (offerApp || application).qualifications }}</p>
            </div>
            <div v-if="offerDescription" class="offer-description">
              <div class="field-label mb-2">Descripción</div>
              <div class="offer-description__body" v-html="offerDescriptionHtml" />
            </div>
            <Message v-else severity="info" class="mt-2">
              No hay descripción guardada. Importa la oferta por URL o añade notas al editar.
            </Message>
            <a
              v-if="jobPostingUrl"
              :href="jobPostingUrl"
              target="_blank"
              rel="noopener noreferrer"
              class="auth-form__link inline-flex align-items-center gap-1 mt-3"
            >
              <i class="pi pi-external-link" />
              Ver oferta original
            </a>
          </template>
        </TabPanel>

        <TabPanel value="contact">
          <div class="grid mt-2">
            <div class="col-12 field-block">
              <label class="field-label">Nombre reclutador</label>
              <InputText v-model="contactForm.recruiter_name" class="w-full" />
            </div>
            <div class="col-12 sm:col-6 field-block">
              <label class="field-label">Email</label>
              <InputText v-model="contactForm.recruiter_email" type="email" class="w-full" />
            </div>
            <div class="col-12 sm:col-6 field-block">
              <label class="field-label">Teléfono</label>
              <InputText v-model="contactForm.recruiter_phone" class="w-full" />
            </div>
            <div class="col-12 sm:col-6 field-block">
              <label class="field-label">Fecha entrevista</label>
              <InputText v-model="contactForm.interview_at" type="datetime-local" class="w-full" />
              <p class="field-hint">Aparece en Dashboard y en el timeline</p>
            </div>
          </div>
          <Message v-if="saveOk" severity="success" class="mt-2">Contacto guardado</Message>
          <Message v-if="saveError" severity="error" class="mt-2">{{ saveError }}</Message>
          <Button label="Guardar contacto" class="mt-2" :loading="saving" @click="saveContact" />
        </TabPanel>

        <TabPanel value="tasks">
          <Message v-if="checklist.length === 0" severity="info" class="mt-2">
            Sin tareas todavía. Usa la plantilla sugerida o añade las tuyas.
          </Message>
          <div v-else class="mt-2">
            <div
              v-for="(item, index) in checklist"
              :key="item.id"
              class="checklist-item"
              :class="{ 'checklist-item--done': item.done }"
            >
              <Checkbox
                :model-value="item.done"
                binary
                :disabled="checklistSaving"
                @update:model-value="(v) => toggleTask(item, v)"
              />
              <span class="checklist-item__text flex-1">{{ item.text }}</span>
              <Button icon="pi pi-times" text rounded size="small" :disabled="checklistSaving" @click="removeTask(index)" />
            </div>
          </div>
          <div class="flex gap-2 mt-3">
            <InputText v-model="newTaskText" placeholder="Nueva tarea" class="flex-1" @keyup.enter="addTask" />
            <Button label="Añadir" :loading="checklistSaving" @click="addTask" />
          </div>
          <Button
            v-if="checklist.length === 0"
            label="Usar checklist sugerida"
            outlined
            class="mt-3"
            :loading="checklistSaving"
            @click="initDefaultChecklist"
          />
          <Message v-if="checklistError" severity="error" class="mt-2">{{ checklistError }}</Message>
        </TabPanel>

        <TabPanel value="timeline">
          <div v-if="timelineLoading" class="text-center py-5">
            <ProgressSpinner />
          </div>
          <Message v-else-if="timelineError" severity="error">{{ timelineError }}</Message>
          <ul v-else-if="timeline.length" class="timeline-list mt-2">
            <li v-for="(event, i) in timeline" :key="i" class="timeline-item">
              <div
                class="timeline-item__dot"
                :class="{ 'timeline-item__dot--primary': event.type === 'interview' }"
              >
                <i :class="timelineIcon(event.type)" />
              </div>
              <div>
                <div class="font-medium text-sm">{{ event.label }}</div>
                <div class="text-caption text-muted">{{ formatTimelineDate(event.at) }}</div>
              </div>
            </li>
          </ul>
          <Message v-else severity="info">Sin eventos todavía.</Message>
        </TabPanel>

        <TabPanel value="match">
          <div v-if="matchLoading" class="text-center py-5">
            <ProgressSpinner class="mb-2" />
            <p class="text-body-2 m-0">Calculando encaje…</p>
          </div>
          <Message v-else-if="matchError" severity="error">{{ matchError }}</Message>
          <template v-else-if="matchDetails">
            <div v-if="matchDetails.profile_incomplete" class="text-body-2">
              {{ matchDetails.message }}
            </div>
            <template v-else>
              <div class="flex align-items-center gap-3 mb-4">
                <div class="match-score-ring" :style="{ borderColor: scoreColor }">
                  {{ matchScore }}%
                </div>
                <div>
                  <div class="text-body-2">Puntuación ponderada</div>
                  <div class="text-caption text-muted">
                    {{ matchCached ? 'Desde caché' : 'Recién calculada' }}
                  </div>
                </div>
                <div class="flex-1" />
                <Button label="Recalcular" text size="small" @click="loadMatchScore(true)" />
              </div>

              <div v-if="matchDetails.skills" class="dashboard-list-item">
                <div class="font-medium">Skills (40%)</div>
                <div class="text-sm text-muted">
                  Puntuación: {{ matchDetails.skills.score }}%
                  <span v-if="matchDetails.skills.matched?.length">
                    · Coinciden: {{ matchDetails.skills.matched.join(', ') }}
                  </span>
                  <span v-if="matchDetails.skills.missing?.length">
                    · Faltan: {{ matchDetails.skills.missing.join(', ') }}
                  </span>
                </div>
              </div>
              <div v-if="matchDetails.experience" class="dashboard-list-item">
                <div class="font-medium">Experiencia (25%)</div>
                <div class="text-sm text-muted">
                  Puntuación: {{ matchDetails.experience.score }}%
                  <span v-if="matchDetails.experience.user_years != null">
                    · Tú: {{ matchDetails.experience.user_years }} años
                  </span>
                  <span v-if="matchDetails.experience.required_years != null">
                    · Req.: {{ matchDetails.experience.required_years }} años
                  </span>
                </div>
              </div>
              <div v-if="matchDetails.remote" class="dashboard-list-item">
                <div class="font-medium">Modalidad (20%)</div>
                <div class="text-sm text-muted">Puntuación: {{ matchDetails.remote.score }}%</div>
              </div>
              <div v-if="matchDetails.salary" class="dashboard-list-item">
                <div class="font-medium">Salario (15%)</div>
                <div class="text-sm text-muted">Puntuación: {{ matchDetails.salary.score }}%</div>
              </div>
            </template>
          </template>
        </TabPanel>
      </TabPanels>
    </Tabs>

    <template #footer>
      <Button label="Carta IA" icon="pi pi-file-edit" text @click="emit('cover-letter', application)" />
      <div class="flex-1" />
      <Button label="Cerrar" text @click="close" />
    </template>
  </Dialog>
</template>

<style scoped>
@media (min-width: 576px) {
  .sm\:col-6 { flex: 0 0 50%; max-width: 50%; }
}
.text-sm { font-size: 0.875rem; }

.offer-description__body {
  max-height: min(50vh, 420px);
  overflow-y: auto;
  padding: 1rem;
  border-radius: var(--jt-radius-md);
  background: var(--jt-background);
  border: 1px solid var(--jt-border);
  word-break: break-word;
  font-size: 0.875rem;
  line-height: 1.55;
}

.offer-description__body :deep(p) {
  margin: 0 0 0.75rem;
}

.offer-description__body :deep(p:last-child) {
  margin-bottom: 0;
}

.offer-description__body :deep(h1),
.offer-description__body :deep(h2),
.offer-description__body :deep(h3),
.offer-description__body :deep(h4) {
  margin: 1rem 0 0.5rem;
  font-family: var(--jt-font-heading);
  font-weight: 600;
  line-height: 1.3;
}

.offer-description__body :deep(h1:first-child),
.offer-description__body :deep(h2:first-child),
.offer-description__body :deep(h3:first-child) {
  margin-top: 0;
}

.offer-description__body :deep(ul),
.offer-description__body :deep(ol) {
  margin: 0 0 0.75rem;
  padding-left: 1.25rem;
}

.offer-description__body :deep(li) {
  margin-bottom: 0.35rem;
}

.offer-description__body :deep(strong) {
  font-weight: 600;
}

.offer-description__body :deep(a) {
  color: var(--jt-primary);
  text-decoration: underline;
}

.offer-description__body :deep(a:hover) {
  opacity: 0.85;
}
</style>
