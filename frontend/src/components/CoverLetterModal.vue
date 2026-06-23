<script setup>
import { computed, ref, watch } from 'vue'
import Dialog from 'primevue/dialog'
import Button from 'primevue/button'
import Textarea from 'primevue/textarea'
import Message from 'primevue/message'
import ProgressSpinner from 'primevue/progressspinner'
import { aiApi, ApiError } from '../api/client'
import { fluidDialogWidth } from '../utils/dialogStyle'

const props = defineProps({
  open: { type: Boolean, default: false },
  application: { type: Object, default: null },
})

const emit = defineEmits(['close'])

const loading = ref(false)
const error = ref('')
const coverLetter = ref('')
const copied = ref(false)

const visible = computed({
  get: () => props.open,
  set: (v) => {
    if (!v) close()
  },
})

watch(
  () => [props.open, props.application?.id],
  async ([isOpen]) => {
    if (!isOpen || !props.application) return
    await generate()
  }
)

async function generate() {
  loading.value = true
  error.value = ''
  coverLetter.value = ''
  try {
    const data = await aiApi.coverLetter(props.application.id)
    coverLetter.value = data.cover_letter
  } catch (err) {
    error.value = err instanceof ApiError ? err.message : 'Error al generar carta'
  } finally {
    loading.value = false
  }
}

function close() {
  coverLetter.value = ''
  error.value = ''
  copied.value = false
  emit('close')
}

async function copyText() {
  if (!coverLetter.value) return
  await navigator.clipboard.writeText(coverLetter.value)
  copied.value = true
}
</script>

<template>
  <Dialog v-model:visible="visible" modal header="Carta de presentación IA" :style="fluidDialogWidth(640)">
    <p v-if="application" class="text-body-2 text-muted mb-4">
      {{ application.title }} · {{ application.company }}
    </p>

    <div v-if="loading" class="text-center py-6">
      <ProgressSpinner style="width: 3rem; height: 3rem" class="mb-4" />
      <p class="text-body-2">Generando carta…</p>
    </div>

    <template v-else-if="coverLetter">
      <Textarea :model-value="coverLetter" rows="12" readonly class="w-full" />
      <Message v-if="copied" severity="success" class="mt-2">Copiado al portapapeles</Message>
    </template>

    <Message v-else-if="error" severity="error">{{ error }}</Message>

    <template #footer>
      <Button v-if="coverLetter" label="Copiar" icon="pi pi-copy" text @click="copyText" />
      <Button label="Cerrar" @click="close" />
    </template>
  </Dialog>
</template>
