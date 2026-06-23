<script setup>
import { computed } from 'vue'
import Dialog from 'primevue/dialog'
import Button from 'primevue/button'
import { fluidDialogWidth } from '../utils/dialogStyle'

const props = defineProps({
  open: { type: Boolean, default: false },
})

const emit = defineEmits(['close'])

const visible = computed({
  get: () => props.open,
  set: (v) => {
    if (!v) emit('close')
  },
})
</script>

<template>
  <Dialog v-model:visible="visible" modal header="Recuperar contraseña" :style="fluidDialogWidth(420)">
    <p class="text-body-2 m-0">
      El restablecimiento por email estará disponible en una versión futura. Por ahora,
      crea una cuenta nueva con otro email o inicia sesión con Google si vinculaste tu cuenta.
    </p>
    <template #footer>
      <Button label="Entendido" text @click="emit('close')" />
    </template>
  </Dialog>
</template>
