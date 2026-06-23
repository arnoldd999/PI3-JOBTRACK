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
  <Dialog v-model:visible="visible" modal header="Perfil incompleto" :style="fluidDialogWidth(480)">
    <p class="m-0">
      Para usar el comparador IA necesitas completar al menos:
      <strong>skills</strong>, <strong>años de experiencia</strong> y
      <strong>preferencia remota</strong>.
    </p>
    <template #footer>
      <Button label="Cerrar" text @click="emit('close')" />
      <RouterLink :to="{ name: 'profile' }" @click="emit('close')">
        <Button label="Ir a Mi perfil" />
      </RouterLink>
    </template>
  </Dialog>
</template>
