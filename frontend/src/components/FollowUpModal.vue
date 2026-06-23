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
const message = ref('')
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
  message.value = ''
  try {
    const data = await aiApi.followUpMessage(props.application.id)
    message.value = data.message
  } catch (err) {
    error.value = err instanceof ApiError ? err.message : 'Error al generar mensaje'
  } finally {
    loading.value = false
  }
}

function close() {
  message.value = ''
  error.value = ''
  copied.value = false
  emit('close')
}

async function copyMessage() {
  if (!message.value) return
  await navigator.clipboard.writeText(message.value)
  copied.value = true
}
</script>

<template>
  <Dialog v-model:visible="visible" modal header="Seguimiento IA" :style="fluidDialogWidth(640)">
    <p v-if="application" class="text-body-2 text-muted mb-4">
      {{ application.title }} · {{ application.company }}
    </p>

    <div v-if="loading" class="text-center py-6">
      <ProgressSpinner style="width: 3rem; height: 3rem" class="mb-4" />
      <p class="text-body-2">Generando borrador…</p>
    </div>

    <template v-else-if="message">
      <Textarea :model-value="message" rows="8" readonly class="w-full" />
      <Message v-if="copied" severity="success" class="mt-2">Copiado al portapapeles</Message>
    </template>

    <Message v-else-if="error" severity="error">{{ error }}</Message>

    <template #footer>
      <Button v-if="message" label="Copiar" icon="pi pi-copy" text @click="copyMessage" />
      <Button label="Cerrar" @click="close" />
    </template>
  </Dialog>
</template>
