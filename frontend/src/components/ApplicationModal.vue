<script setup>
import { computed, reactive, watch } from 'vue'
import Dialog from 'primevue/dialog'
import InputText from 'primevue/inputtext'
import InputNumber from 'primevue/inputnumber'
import Textarea from 'primevue/textarea'
import Select from 'primevue/select'
import Button from 'primevue/button'
import { STATUSES } from '../constants/statuses'
import { EMPLOYMENT_TYPES, REMOTE_OPTIONS_APP } from '../constants/employmentTypes'
import { payloadFromForm, skillsToText } from '../utils/applicationMeta'
import { fluidDialogWidth } from '../utils/dialogStyle'

const props = defineProps({
  open: { type: Boolean, default: false },
  application: { type: Object, default: null },
})

const emit = defineEmits(['close', 'save'])

const isEdit = computed(() => Boolean(props.application))

const visible = computed({
  get: () => props.open,
  set: (v) => {
    if (!v) emit('close')
  },
})

const form = reactive({
  title: '',
  company: '',
  notes: '',
  status: 'to_apply',
  next_followup_at: '',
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
  recruiter_name: '',
  recruiter_email: '',
  recruiter_phone: '',
  interview_at: '',
})

const employmentItems = EMPLOYMENT_TYPES.filter((t) => t.key).map((t) => ({
  label: t.label,
  value: t.key,
}))
const remoteItems = REMOTE_OPTIONS_APP.filter((o) => o.key).map((o) => ({
  label: o.label,
  value: o.key,
}))
const statusItems = STATUSES.map((s) => ({ label: s.label, value: s.key }))

watch(
  () => [props.open, props.application],
  () => {
    if (!props.open) return
    const app = props.application
    form.title = app?.title || ''
    form.company = app?.company || ''
    form.notes = app?.notes || ''
    form.status = app?.status || 'to_apply'
    form.next_followup_at = app?.next_followup_at ? app.next_followup_at.slice(0, 10) : ''
    form.location = app?.location || ''
    form.employment_type = app?.employment_type || ''
    form.is_remote =
      app?.is_remote === true ? 'true' : app?.is_remote === false ? 'false' : ''
    form.experience_years = app?.experience_years ?? ''
    form.skillsText = skillsToText(app?.skills)
    form.qualifications = app?.qualifications || ''
    form.salary_min = app?.salary_min ?? ''
    form.salary_max = app?.salary_max ?? ''
    form.salary_currency = app?.salary_currency || ''
    form.date_posted = app?.date_posted ? app.date_posted.slice(0, 10) : ''
    form.recruiter_name = app?.recruiter_name || ''
    form.recruiter_email = app?.recruiter_email || ''
    form.recruiter_phone = app?.recruiter_phone || ''
    form.interview_at = app?.interview_at ? app.interview_at.slice(0, 16) : ''
  },
  { immediate: true }
)

function submit() {
  const payload = payloadFromForm(form)
  emit('save', {
    ...payload,
    next_followup_at: form.next_followup_at
      ? new Date(form.next_followup_at + 'T12:00:00').toISOString()
      : null,
    interview_at: form.interview_at ? new Date(form.interview_at).toISOString() : null,
  })
}
</script>

<template>
  <Dialog
    v-model:visible="visible"
    modal
    :header="isEdit ? 'Editar candidatura' : 'Nueva candidatura'"
    :style="fluidDialogWidth(720)"
  >
    <form @submit.prevent="submit">
      <div class="grid">
        <div class="col-12 field-block">
          <label class="field-label">Título</label>
          <InputText v-model="form.title" class="w-full" required />
        </div>
        <div class="col-12 sm:col-6 field-block">
          <label class="field-label">Empresa</label>
          <InputText v-model="form.company" class="w-full" />
        </div>
        <div class="col-12 sm:col-6 field-block">
          <label class="field-label">Ubicación</label>
          <InputText v-model="form.location" class="w-full" />
        </div>
        <div class="col-12 sm:col-6 field-block">
          <label class="field-label">Tipo de empleo</label>
          <Select v-model="form.employment_type" :options="employmentItems" option-label="label" option-value="value" show-clear class="w-full" />
        </div>
        <div class="col-12 sm:col-6 field-block">
          <label class="field-label">Modalidad</label>
          <Select v-model="form.is_remote" :options="remoteItems" option-label="label" option-value="value" show-clear class="w-full" />
        </div>
        <div class="col-12 sm:col-6 field-block">
          <label class="field-label">Años experiencia (req.)</label>
          <InputNumber v-model="form.experience_years" :min="0" :max="40" class="w-full" input-class="w-full" />
        </div>
        <div class="col-12 sm:col-6 field-block">
          <label class="field-label">Fecha publicación</label>
          <InputText v-model="form.date_posted" type="date" class="w-full" />
        </div>
        <div class="col-12 field-block">
          <label class="field-label">Habilidades técnicas</label>
          <InputText v-model="form.skillsText" class="w-full" />
          <p class="field-hint">Separadas por comas</p>
        </div>
        <div class="col-12 field-block">
          <label class="field-label">Calificaciones / requisitos</label>
          <InputText v-model="form.qualifications" class="w-full" />
        </div>
        <div class="col-12 sm:col-4 field-block">
          <label class="field-label">Salario mín.</label>
          <InputNumber v-model="form.salary_min" class="w-full" input-class="w-full" />
        </div>
        <div class="col-12 sm:col-4 field-block">
          <label class="field-label">Salario máx.</label>
          <InputNumber v-model="form.salary_max" class="w-full" input-class="w-full" />
        </div>
        <div class="col-12 sm:col-4 field-block">
          <label class="field-label">Moneda</label>
          <InputText v-model="form.salary_currency" maxlength="10" class="w-full" />
        </div>
        <div class="col-12 sm:col-6 field-block">
          <label class="field-label">Estado</label>
          <Select v-model="form.status" :options="statusItems" option-label="label" option-value="value" class="w-full" />
        </div>
        <div v-if="isEdit" class="col-12 sm:col-6 field-block">
          <label class="field-label">Próximo seguimiento</label>
          <InputText v-model="form.next_followup_at" type="date" class="w-full" />
          <p class="field-hint">Aparece en Dashboard si la fecha ya pasó</p>
        </div>
        <div v-if="isEdit" class="col-12 sm:col-6 field-block">
          <label class="field-label">Fecha entrevista</label>
          <InputText v-model="form.interview_at" type="datetime-local" class="w-full" />
        </div>
        <div v-if="isEdit" class="col-12 sm:col-4 field-block">
          <label class="field-label">Reclutador</label>
          <InputText v-model="form.recruiter_name" class="w-full" />
        </div>
        <div v-if="isEdit" class="col-12 sm:col-4 field-block">
          <label class="field-label">Email reclutador</label>
          <InputText v-model="form.recruiter_email" type="email" class="w-full" />
        </div>
        <div v-if="isEdit" class="col-12 sm:col-4 field-block">
          <label class="field-label">Tel. reclutador</label>
          <InputText v-model="form.recruiter_phone" class="w-full" />
        </div>
        <div class="col-12 field-block">
          <label class="field-label">Notas</label>
          <Textarea v-model="form.notes" rows="3" class="w-full" />
        </div>
      </div>
    </form>

    <template #footer>
      <Button label="Cancelar" text @click="emit('close')" />
      <Button :label="isEdit ? 'Guardar' : 'Crear'" @click="submit" />
    </template>
  </Dialog>
</template>

<style scoped>
@media (min-width: 576px) {
  .sm\:col-4 { flex: 0 0 33.3333%; max-width: 33.3333%; }
  .sm\:col-6 { flex: 0 0 50%; max-width: 50%; }
}
</style>
