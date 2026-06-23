<script setup>
import { computed, reactive, ref, watch } from 'vue'
import Dialog from 'primevue/dialog'
import InputText from 'primevue/inputtext'
import InputNumber from 'primevue/inputnumber'
import Textarea from 'primevue/textarea'
import Select from 'primevue/select'
import Button from 'primevue/button'
import Message from 'primevue/message'
import ProgressSpinner from 'primevue/progressspinner'
import { jobsApi, ApiError } from '../api/client'
import { EMPLOYMENT_TYPES, REMOTE_OPTIONS_APP } from '../constants/employmentTypes'
import { useApplicationsStore } from '../stores/applications'
import {
  applicationFieldsFromImport,
  payloadFromForm,
} from '../utils/applicationMeta'
import { fluidDialogWidth } from '../utils/dialogStyle'

const props = defineProps({
  open: { type: Boolean, default: false },
})

const emit = defineEmits(['close', 'imported'])

const appsStore = useApplicationsStore()

const step = ref('url')
const url = ref('')
const error = ref('')
const cached = ref(false)
const enrichedByAi = ref(false)
const duplicate = ref(null)
const jobPosting = ref(null)

const visible = computed({
  get: () => props.open,
  set: (v) => {
    if (!v) close()
  },
})

const employmentItems = EMPLOYMENT_TYPES.filter((t) => t.key).map((t) => ({
  label: t.label,
  value: t.key,
}))
const remoteItems = REMOTE_OPTIONS_APP.filter((o) => o.key).map((o) => ({
  label: o.label,
  value: o.key,
}))

const preview = reactive({
  applicationId: null,
  title: '',
  company: '',
  notes: '',
  location: '',
  employment_type: '',
  is_remote: '',
  experience_years: '',
  skillsText: '',
  qualifications: '',
  salary_min: '',
  salary_max: '',
  salary_currency: '',
  date_posted: '',
})

let abortController = null

watch(
  () => props.open,
  (isOpen) => {
    if (!isOpen) reset()
  }
)

function reset() {
  if (abortController) {
    abortController.abort()
    abortController = null
  }
  step.value = 'url'
  url.value = ''
  error.value = ''
  cached.value = false
  enrichedByAi.value = false
  duplicate.value = null
  jobPosting.value = null
  preview.applicationId = null
  preview.title = ''
  preview.company = ''
  preview.notes = ''
  preview.location = ''
  preview.employment_type = ''
  preview.is_remote = ''
  preview.experience_years = ''
  preview.skillsText = ''
  preview.qualifications = ''
  preview.salary_min = ''
  preview.salary_max = ''
  preview.salary_currency = ''
  preview.date_posted = ''
}

function close() {
  reset()
  emit('close')
}

function isValidUrl(value) {
  try {
    const parsed = new URL(value.trim())
    return parsed.protocol === 'http:' || parsed.protocol === 'https:'
  } catch {
    return false
  }
}

function fillPreviewFromImport(application, posting) {
  preview.applicationId = application.id
  preview.title = application.title || posting?.title || ''
  preview.company = application.company || posting?.company || ''
  preview.notes = application.notes || ''
  const extra = applicationFieldsFromImport(application, posting)
  Object.assign(preview, extra)
}

function duplicateMessage(dup) {
  if (!dup?.existing_application) return ''
  const existing = dup.existing_application
  const label = [existing.title, existing.company].filter(Boolean).join(' · ') || `#${existing.id}`
  if (dup.type === 'url') {
    return `Ya importaste esta URL. Candidatura existente: ${label}.`
  }
  return `Posible duplicado (misma empresa y título): ${label}. Revisa antes de confirmar.`
}

async function startImport() {
  error.value = ''
  const trimmed = url.value.trim()

  if (!isValidUrl(trimmed)) {
    error.value = 'Introduce una URL válida (LinkedIn o Indeed).'
    return
  }

  if (!trimmed.includes('linkedin.com') && !trimmed.includes('indeed.')) {
    error.value = 'Solo se admiten URLs de LinkedIn o Indeed.'
    return
  }

  step.value = 'loading'
  abortController = new AbortController()
  const timeoutId = setTimeout(() => abortController?.abort(), 60000)

  try {
    const data = await jobsApi.import(trimmed, abortController.signal)
    cached.value = Boolean(data.cached)
    enrichedByAi.value = Boolean(data.enriched_by_ai)
    duplicate.value = data.duplicate || null
    jobPosting.value = data.job_posting
    fillPreviewFromImport(data.application, data.job_posting)
    appsStore.upsertLocal(data.application)
    step.value = 'preview'
  } catch (err) {
    if (err.name === 'AbortError') {
      error.value = 'Tiempo de espera agotado (60 s). Comprueba el scraper e inténtalo de nuevo.'
    } else if (err instanceof ApiError) {
      error.value = err.message
    } else {
      error.value = 'No se pudo importar la oferta.'
    }
    step.value = 'error'
  } finally {
    clearTimeout(timeoutId)
    abortController = null
  }
}

async function confirmImport() {
  error.value = ''
  try {
    const payload = payloadFromForm(preview)
    const updated = await appsStore.update(preview.applicationId, {
      ...payload,
      status: 'to_apply',
    })
    emit('imported', updated)
    close()
  } catch (err) {
    error.value = err instanceof ApiError ? err.message : 'Error al guardar la candidatura.'
  }
}
</script>

<template>
  <Dialog v-model:visible="visible" modal header="Importar oferta" :style="fluidDialogWidth(720)" :closable="step !== 'loading'">
    <template v-if="step === 'url'">
      <p class="text-body-2 text-muted mb-4">
        Pega la URL de LinkedIn o Indeed. La importación puede tardar hasta 60 s.
      </p>
      <div class="field-block">
        <label class="field-label">URL de la oferta</label>
        <InputText
          v-model="url"
          type="url"
          placeholder="https://www.linkedin.com/jobs/view/…"
          class="w-full"
          @keyup.enter="startImport"
        />
      </div>
      <Message v-if="error" severity="error">{{ error }}</Message>
    </template>

    <template v-else-if="step === 'loading'">
      <div class="text-center py-6">
        <ProgressSpinner style="width: 3rem; height: 3rem" class="mb-4" />
        <p class="text-body-1">Obteniendo datos de la oferta…</p>
        <p class="text-caption text-muted">Scrape + sugerencias IA (hasta 60 s)</p>
      </div>
    </template>

    <template v-else-if="step === 'preview'">
      <Message v-if="duplicate" severity="warn" class="mb-3">{{ duplicateMessage(duplicate) }}</Message>
      <Message v-if="cached" severity="info" class="mb-3">Oferta recuperada de caché (sin re-scrapear)</Message>
      <Message v-if="enrichedByAi" severity="success" class="mb-3">
        Skills y experiencia sugeridas por IA — revísalas antes de guardar
      </Message>
      <a
        v-if="jobPosting?.job_url"
        :href="jobPosting.job_url"
        target="_blank"
        rel="noopener"
        class="text-primary text-sm flex align-items-center gap-1 mb-3"
      >
        <i class="pi pi-external-link" /> Abrir oferta original
      </a>

      <div class="grid">
        <div class="col-12 field-block">
          <label class="field-label">Título</label>
          <InputText v-model="preview.title" class="w-full" required />
        </div>
        <div class="col-12 sm:col-6 field-block">
          <label class="field-label">Empresa</label>
          <InputText v-model="preview.company" class="w-full" />
        </div>
        <div class="col-12 sm:col-6 field-block">
          <label class="field-label">Ubicación</label>
          <InputText v-model="preview.location" class="w-full" />
        </div>
        <div class="col-12 sm:col-6 field-block">
          <label class="field-label">Tipo de empleo</label>
          <Select v-model="preview.employment_type" :options="employmentItems" option-label="label" option-value="value" show-clear class="w-full" />
        </div>
        <div class="col-12 sm:col-6 field-block">
          <label class="field-label">Modalidad</label>
          <Select v-model="preview.is_remote" :options="remoteItems" option-label="label" option-value="value" show-clear class="w-full" />
        </div>
        <div class="col-12 sm:col-6 field-block">
          <label class="field-label">Años experiencia (req.)</label>
          <InputNumber v-model="preview.experience_years" :min="0" class="w-full" input-class="w-full" />
        </div>
        <div class="col-12 sm:col-6 field-block">
          <label class="field-label">Fecha publicación</label>
          <InputText v-model="preview.date_posted" type="date" class="w-full" />
        </div>
        <div class="col-12 field-block">
          <label class="field-label">Habilidades técnicas</label>
          <InputText v-model="preview.skillsText" class="w-full" />
        </div>
        <div class="col-12 field-block">
          <label class="field-label">Calificaciones / requisitos</label>
          <InputText v-model="preview.qualifications" class="w-full" />
        </div>
        <div class="col-12 sm:col-4 field-block">
          <label class="field-label">Salario mín.</label>
          <InputNumber v-model="preview.salary_min" class="w-full" input-class="w-full" />
        </div>
        <div class="col-12 sm:col-4 field-block">
          <label class="field-label">Salario máx.</label>
          <InputNumber v-model="preview.salary_max" class="w-full" input-class="w-full" />
        </div>
        <div class="col-12 sm:col-4 field-block">
          <label class="field-label">Moneda</label>
          <InputText v-model="preview.salary_currency" maxlength="10" class="w-full" />
        </div>
        <div class="col-12 field-block">
          <label class="field-label">Notas</label>
          <Textarea v-model="preview.notes" rows="3" class="w-full" />
        </div>
      </div>
      <Message v-if="error" severity="error" class="mt-2">{{ error }}</Message>
    </template>

    <template v-else-if="step === 'error'">
      <Message severity="error">{{ error }}</Message>
    </template>

    <template #footer>
      <template v-if="step === 'url'">
        <Button label="Cancelar" text @click="close" />
        <Button label="Importar" @click="startImport" />
      </template>
      <template v-else-if="step === 'preview'">
        <Button label="Cancelar" text @click="close" />
        <Button label="Añadir a Por aplicar" @click="confirmImport" />
      </template>
      <template v-else-if="step === 'error'">
        <Button label="Cerrar" text @click="close" />
        <Button label="Reintentar" @click="step = 'url'" />
      </template>
    </template>
  </Dialog>
</template>

<style scoped>
@media (min-width: 576px) {
  .sm\:col-4 { flex: 0 0 33.3333%; max-width: 33.3333%; }
  .sm\:col-6 { flex: 0 0 50%; max-width: 50%; }
}
.text-primary {
  color: var(--jt-primary);
  text-decoration: none;
}
</style>
