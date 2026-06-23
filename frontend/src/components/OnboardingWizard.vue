<script setup>
import { computed, reactive, ref, watch } from 'vue'
import Dialog from 'primevue/dialog'
import InputNumber from 'primevue/inputnumber'
import Textarea from 'primevue/textarea'
import Select from 'primevue/select'
import Button from 'primevue/button'
import Tag from 'primevue/tag'
import Message from 'primevue/message'
import ProgressSpinner from 'primevue/progressspinner'
import Divider from 'primevue/divider'
import ProfileRoleField from './ProfileRoleField.vue'
import ProfileSkillsField from './ProfileSkillsField.vue'
import { REMOTE_OPTIONS } from '../constants/statuses'
import { useProfileStore } from '../stores/profile'
import { isProfileCompleteForCompare } from '../utils/profile'
import { fluidDialogWidth } from '../utils/dialogStyle'

const props = defineProps({
  open: { type: Boolean, default: false },
})

const emit = defineEmits(['close', 'complete', 'import'])

const profileStore = useProfileStore()
const step = ref(1)
const localError = ref('')
const saving = ref(false)
const cvDragOver = ref(false)
const cvFileInput = ref(null)

const ACCEPTED_CV_TYPES = [
  'application/pdf',
  'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
]

const form = reactive({
  target_role: '',
  bio: '',
  skills: [],
  experience_years: null,
  remote_preference: '',
  min_salary: null,
})

const remoteItems = REMOTE_OPTIONS.filter((o) => o.value).map((o) => ({
  label: o.label,
  value: o.value,
}))

const stepLabels = ['Objetivo', 'Perfil', 'Primera oferta']

const visible = computed({
  get: () => props.open,
  set: (v) => {
    if (!v) emit('close')
  },
})

const canAdvanceStep1 = computed(() => form.target_role.trim().length >= 2)
const canAdvanceStep2 = computed(() => isProfileCompleteForCompare({
  skills: form.skills,
  experience_years: form.experience_years,
  remote_preference: form.remote_preference,
}))

watch(
  () => props.open,
  (isOpen) => {
    if (isOpen) {
      step.value = 1
      localError.value = ''
      syncFromProfile()
    }
  }
)

function syncFromProfile() {
  const p = profileStore.profile
  if (!p) return
  form.target_role = p.target_role || ''
  form.bio = p.bio || ''
  form.skills = Array.isArray(p.skills) ? [...p.skills] : []
  form.experience_years = p.experience_years
  form.remote_preference = p.remote_preference || ''
  form.min_salary = p.min_salary
}

async function saveProfile(markComplete = false) {
  localError.value = ''
  saving.value = true
  const skills = (form.skills || []).map((s) => String(s).trim()).filter(Boolean)

  try {
    await profileStore.save({
      target_role: form.target_role.trim() || null,
      bio: form.bio.trim() || null,
      skills,
      experience_years: form.experience_years ?? null,
      remote_preference: form.remote_preference || null,
      min_salary: form.min_salary ?? null,
      onboarding_completed: markComplete,
    })
    return true
  } catch {
    localError.value = profileStore.error
    return false
  } finally {
    saving.value = false
  }
}

async function nextFromStep1() {
  if (!canAdvanceStep1.value) return
  if (await saveProfile(false)) step.value = 2
}

async function nextFromStep2() {
  if (!canAdvanceStep2.value) {
    localError.value = 'Completa skills, años de experiencia y preferencia remota'
    return
  }
  if (await saveProfile(false)) step.value = 3
}

async function finishWithImport() {
  if (await saveProfile(true)) {
    emit('complete')
    emit('import')
    emit('close')
  }
}

async function skipToKanban() {
  if (await saveProfile(true)) {
    emit('complete')
    emit('close')
  }
}

function openCvPicker() {
  cvFileInput.value?.click()
}

function isValidCvFile(file) {
  if (!file) return false
  if (!ACCEPTED_CV_TYPES.includes(file.type)) {
    localError.value = 'Solo se permiten archivos PDF o DOCX'
    return false
  }
  if (file.size > 2 * 1024 * 1024) {
    localError.value = 'El archivo no puede superar 2 MB'
    return false
  }
  return true
}

async function handleCvFiles(files) {
  const file = files?.[0]
  if (!isValidCvFile(file)) return
  localError.value = ''
  try {
    await profileStore.uploadCv(file)
  } catch {
    localError.value = profileStore.cvError
  }
}

function onCvFileChange(event) {
  handleCvFiles(event.target.files)
  event.target.value = ''
}

function onCvDrop(event) {
  cvDragOver.value = false
  handleCvFiles(event.dataTransfer?.files)
}
</script>

<template>
  <Dialog
    v-model:visible="visible"
    modal
    header="Configura tu búsqueda"
    :style="fluidDialogWidth(560)"
    :closable="false"
  >
    <template #header>
      <div class="flex align-items-center justify-content-between w-full">
        <span class="font-bold">Configura tu búsqueda</span>
        <Tag :value="`Paso ${step}/3`" severity="info" />
      </div>
    </template>

    <div class="onboarding-steps">
      <div
        v-for="(label, i) in stepLabels"
        :key="label"
        class="onboarding-step"
        :class="{ 'onboarding-step--active': step === i + 1 }"
      >
        {{ label }}
      </div>
    </div>

    <div v-if="step === 1">
      <p class="text-body-2 text-muted mb-4">
        ¿Qué tipo de puesto buscas? Esto ayuda a la IA a priorizar ofertas.
      </p>
      <div class="field-block">
        <label class="field-label" for="ob-role">Rol objetivo</label>
        <ProfileRoleField
          input-id="ob-role"
          v-model="form.target_role"
          placeholder="Ej. Full Stack Developer"
        />
      </div>
      <div class="field-block">
        <label class="field-label" for="ob-bio">Bio breve (opcional)</label>
        <Textarea id="ob-bio" v-model="form.bio" rows="3" class="w-full" />
        <p class="field-hint">Una frase sobre tu experiencia o intereses</p>
      </div>
    </div>

    <div v-else-if="step === 2">
      <p class="text-body-2 text-muted mb-4">
        Datos mínimos para el comparador IA y recomendaciones personalizadas.
      </p>
      <div class="field-block">
        <label class="field-label" for="ob-skills">Skills</label>
        <ProfileSkillsField input-id="ob-skills" v-model="form.skills" />
        <p class="field-hint">Escribe y elige de la lista tech (ES/EN)</p>
      </div>
      <div class="grid">
        <div class="col-12 sm:col-6 field-block">
          <label class="field-label" for="ob-exp">Años de experiencia</label>
          <InputNumber id="ob-exp" v-model="form.experience_years" :min="0" :max="50" class="w-full" input-class="w-full" />
        </div>
        <div class="col-12 sm:col-6 field-block">
          <label class="field-label" for="ob-remote">Preferencia remoto</label>
          <Select
            id="ob-remote"
            v-model="form.remote_preference"
            :options="remoteItems"
            option-label="label"
            option-value="value"
            placeholder="Seleccionar"
            class="w-full"
          />
        </div>
      </div>
      <div class="field-block">
        <label class="field-label" for="ob-salary">Salario mínimo deseado (€/año, opcional)</label>
        <InputNumber id="ob-salary" v-model="form.min_salary" :min="0" :step="1000" class="w-full" input-class="w-full" />
      </div>

      <Divider />

      <p class="text-body-2 text-muted mb-2">CV (opcional) — PDF o DOCX, máx. 2 MB</p>
      <input
        ref="cvFileInput"
        type="file"
        accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
        class="hidden"
        @change="onCvFileChange"
      />
      <div v-if="profileStore.profile?.cv_filename" class="flex align-items-center gap-2 mb-2">
        <i class="pi pi-check-circle text-green-500" />
        <span class="text-body-2">{{ profileStore.profile.cv_filename }}</span>
      </div>
      <div
        class="onboarding-cv-drop"
        :class="{ 'onboarding-cv-drop--active': cvDragOver }"
        @dragover.prevent="cvDragOver = true"
        @dragleave.prevent="cvDragOver = false"
        @drop.prevent="onCvDrop"
        @click="openCvPicker"
      >
        <ProgressSpinner v-if="profileStore.cvUploading" style="width: 1.5rem; height: 1.5rem" />
        <template v-else>
          <i class="pi pi-paperclip mr-1" />
          <span class="text-body-2">
            {{ profileStore.profile?.cv_filename ? 'Cambiar CV' : 'Adjuntar CV' }}
          </span>
        </template>
      </div>
    </div>

    <div v-else class="text-center py-4">
      <i class="pi pi-sparkles text-5xl mb-3" style="color: var(--jt-primary)" />
      <h3 class="text-h6 mb-2">¡Perfil listo!</h3>
      <p class="text-body-2 text-muted mb-5">
        Importa tu primera oferta para ver el kanban en acción. Puedes pegar una URL
        de LinkedIn o Indeed.
      </p>
      <Button label="Importar mi primera oferta" icon="pi pi-link" size="large" @click="finishWithImport" />
      <div class="mt-4">
        <Button label="Ir al kanban sin importar" text size="small" @click="skipToKanban" />
      </div>
    </div>

    <Message v-if="localError" severity="error" class="mt-4">{{ localError }}</Message>

    <template v-if="step < 3" #footer>
      <Button v-if="step > 1" label="Atrás" text :disabled="saving" @click="step--" />
      <div class="flex-1" />
      <Button
        v-if="step === 1"
        label="Continuar"
        :disabled="!canAdvanceStep1"
        :loading="saving"
        @click="nextFromStep1"
      />
      <Button
        v-if="step === 2"
        label="Continuar"
        :disabled="!canAdvanceStep2"
        :loading="saving"
        @click="nextFromStep2"
      />
    </template>
  </Dialog>
</template>

<style scoped>
@media (min-width: 576px) {
  .sm\:col-6 {
    flex: 0 0 50%;
    max-width: 50%;
  }
}

.onboarding-cv-drop {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 0.5rem 1rem;
  border: 1px dashed var(--jt-border);
  border-radius: 6px;
  cursor: pointer;
  min-height: 40px;
  transition: border-color 0.15s ease, background-color 0.15s ease;
}

.onboarding-cv-drop:hover,
.onboarding-cv-drop--active {
  border-color: var(--jt-primary);
  background-color: var(--jt-primary-faint);
}
</style>
