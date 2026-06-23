<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import Card from 'primevue/card'
import InputNumber from 'primevue/inputnumber'
import Textarea from 'primevue/textarea'
import Select from 'primevue/select'
import Button from 'primevue/button'
import Tag from 'primevue/tag'
import Message from 'primevue/message'
import ProgressSpinner from 'primevue/progressspinner'
import Skeleton from 'primevue/skeleton'
import PageHeader from '../components/PageHeader.vue'
import ProfileRoleField from '../components/ProfileRoleField.vue'
import ProfileSkillsField from '../components/ProfileSkillsField.vue'
import { REMOTE_OPTIONS } from '../constants/statuses'
import { useProfileStore } from '../stores/profile'
import { isProfileCompleteForCompare } from '../utils/profile'

const profileStore = useProfileStore()

const profileComplete = computed(() => isProfileCompleteForCompare(profileStore.profile))
const hasCv = computed(() => Boolean(profileStore.profile?.cv_filename))

const form = reactive({
  target_role: '',
  skills: [],
  experience_years: null,
  remote_preference: '',
  min_salary: null,
  bio: '',
})

const localError = ref('')
const cvDragOver = ref(false)
const fileInput = ref(null)

const remoteItems = REMOTE_OPTIONS.filter((o) => o.value).map((o) => ({
  label: o.label,
  value: o.value,
}))

const cvUploadedLabel = computed(() => {
  const raw = profileStore.profile?.cv_uploaded_at
  if (!raw) return ''
  return new Date(raw).toLocaleString('es-ES', {
    dateStyle: 'medium',
    timeStyle: 'short',
  })
})

const ACCEPTED_CV_TYPES = [
  'application/pdf',
  'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
]

onMounted(async () => {
  await profileStore.fetch()
  syncForm()
})

function syncForm() {
  const p = profileStore.profile
  if (!p) return
  form.target_role = p.target_role || ''
  form.skills = Array.isArray(p.skills) ? [...p.skills] : []
  form.experience_years = p.experience_years
  form.remote_preference = p.remote_preference || ''
  form.min_salary = p.min_salary
  form.bio = p.bio || ''
}

async function submit() {
  localError.value = ''
  profileStore.saved = false
  const skills = (form.skills || []).map((s) => String(s).trim()).filter(Boolean)

  try {
    await profileStore.save({
      target_role: form.target_role.trim() || null,
      skills,
      experience_years: form.experience_years || null,
      remote_preference: form.remote_preference || null,
      min_salary: form.min_salary || null,
      bio: form.bio || null,
    })
  } catch {
    localError.value = profileStore.error
  }
}

function openFilePicker() {
  fileInput.value?.click()
}

function isValidCvFile(file) {
  if (!file) return false
  if (!ACCEPTED_CV_TYPES.includes(file.type)) {
    profileStore.cvError = 'Solo se permiten archivos PDF o DOCX'
    return false
  }
  if (file.size > 2 * 1024 * 1024) {
    profileStore.cvError = 'El archivo no puede superar 2 MB'
    return false
  }
  return true
}

async function handleCvFiles(files) {
  const file = files?.[0]
  if (!isValidCvFile(file)) return
  profileStore.cvError = null
  try {
    await profileStore.uploadCv(file)
  } catch {
    // cvError set in store
  }
}

function onFileInputChange(event) {
  handleCvFiles(event.target.files)
  event.target.value = ''
}

function onCvDrop(event) {
  cvDragOver.value = false
  handleCvFiles(event.dataTransfer?.files)
}

async function downloadCv() {
  try {
    await profileStore.downloadCv()
  } catch {
    // cvError set in store
  }
}

async function deleteCv() {
  try {
    await profileStore.deleteCv()
  } catch {
    // cvError set in store
  }
}
</script>

<template>
  <div>
    <PageHeader title="Mi perfil">
      <template #subtitle>
        <span class="text-body-2 text-muted">
          Datos profesionales para comparador IA
          <Tag v-if="profileComplete" value="Listo para comparar" severity="success" class="ml-2" />
          <Tag v-else value="Incompleto" severity="warn" class="ml-2" />
        </span>
      </template>
    </PageHeader>

    <div v-if="profileStore.loading" class="profile-skeleton" style="max-width: 720px">
      <Skeleton height="2.5rem" class="mb-3" border-radius="var(--jt-radius-md)" />
      <Skeleton height="2.5rem" class="mb-3" border-radius="var(--jt-radius-md)" />
      <Skeleton height="8rem" border-radius="var(--jt-radius-md)" />
    </div>

    <Transition v-else name="jt-fade" appear>
      <div key="profile-content" style="max-width: 720px">
      <Card class="mb-4 jt-card-interactive">
        <template #content>
          <form @submit.prevent="submit">
            <div class="field-block">
              <label class="field-label" for="target_role">Rol objetivo</label>
              <ProfileRoleField input-id="target_role" v-model="form.target_role" />
              <p class="field-hint">Puesto que buscas — sugerencias en español e inglés</p>
            </div>

            <div class="field-block">
              <label class="field-label" for="skills">Skills</label>
              <ProfileSkillsField input-id="skills" v-model="form.skills" />
              <p class="field-hint">Escribe y elige de la lista tech (ES/EN)</p>
            </div>

            <div class="grid">
              <div class="col-12 sm:col-4 field-block">
                <label class="field-label" for="exp">Años de experiencia</label>
                <InputNumber id="exp" v-model="form.experience_years" :min="0" :max="50" class="w-full" input-class="w-full" />
              </div>
              <div class="col-12 sm:col-4 field-block">
                <label class="field-label" for="remote">Preferencia remoto</label>
                <Select
                  id="remote"
                  v-model="form.remote_preference"
                  :options="remoteItems"
                  option-label="label"
                  option-value="value"
                  placeholder="Seleccionar"
                  show-clear
                  class="w-full"
                />
              </div>
              <div class="col-12 sm:col-4 field-block">
                <label class="field-label" for="salary">Salario mínimo (€/año)</label>
                <InputNumber id="salary" v-model="form.min_salary" :min="0" :step="1000" class="w-full" input-class="w-full" />
              </div>
            </div>

            <div class="field-block">
              <label class="field-label" for="bio">Bio</label>
              <Textarea id="bio" v-model="form.bio" rows="4" class="w-full" />
            </div>

            <Message v-if="localError" severity="error" class="mb-4">{{ localError }}</Message>
            <Message v-if="profileStore.saved" severity="success" class="mb-4">Perfil guardado correctamente</Message>

            <Button type="submit" label="Guardar perfil" :loading="profileStore.saving" />
          </form>
        </template>
      </Card>

      <Card class="jt-card-interactive">
        <template #title>Mi CV</template>
        <template #subtitle>
          Adjunta tu currículum en PDF o DOCX (máx. 2 MB). Opcional.
        </template>
        <template #content>
          <input
            ref="fileInput"
            type="file"
            accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
            class="hidden"
            @change="onFileInputChange"
          />

          <div v-if="hasCv" class="flex flex-column sm:flex-row align-items-start sm:align-items-center gap-3">
            <div class="flex align-items-center gap-2 flex-1">
              <i class="pi pi-file text-xl" style="color: var(--jt-primary)" />
              <div>
                <div class="font-medium">{{ profileStore.profile.cv_filename }}</div>
                <div v-if="cvUploadedLabel" class="text-caption text-muted">
                  Subido el {{ cvUploadedLabel }}
                </div>
              </div>
            </div>
            <div class="flex gap-2 flex-wrap">
              <Button label="Descargar" icon="pi pi-download" outlined :loading="profileStore.cvUploading" @click="downloadCv" />
              <Button label="Eliminar" icon="pi pi-trash" severity="danger" outlined :loading="profileStore.cvDeleting" @click="deleteCv" />
              <Button label="Reemplazar" icon="pi pi-upload" text :loading="profileStore.cvUploading" @click="openFilePicker" />
            </div>
          </div>

          <div
            v-else
            class="cv-dropzone"
            :class="{ 'cv-dropzone--active': cvDragOver }"
            @dragover.prevent="cvDragOver = true"
            @dragleave.prevent="cvDragOver = false"
            @drop.prevent="onCvDrop"
            @click="openFilePicker"
          >
            <ProgressSpinner v-if="profileStore.cvUploading" style="width: 2.5rem; height: 2.5rem" class="mb-2" />
            <template v-else>
              <i class="pi pi-cloud-upload text-4xl mb-2" style="color: var(--jt-primary)" />
              <p class="font-medium mb-1">Arrastra tu CV aquí o haz clic para seleccionar</p>
              <p class="text-caption text-muted m-0">PDF o DOCX · máximo 2 MB</p>
            </template>
          </div>

          <Message v-if="profileStore.cvError" severity="error" class="mt-4">{{ profileStore.cvError }}</Message>
        </template>
      </Card>
      </div>
    </Transition>
  </div>
</template>

<style scoped>
@media (min-width: 576px) {
  .sm\:col-4 {
    flex: 0 0 33.3333%;
    max-width: 33.3333%;
  }

  .sm\:flex-row {
    flex-direction: row !important;
  }

  .sm\:align-items-center {
    align-items: center !important;
  }
}

.cv-dropzone {
  border: 2px dashed var(--jt-border);
  border-radius: 8px;
  padding: 2rem 1rem;
  text-align: center;
  cursor: pointer;
  transition: border-color 0.15s ease, background-color 0.15s ease;
}

.cv-dropzone:hover,
.cv-dropzone--active {
  border-color: var(--jt-primary);
  background-color: var(--jt-primary-faint);
}
</style>
