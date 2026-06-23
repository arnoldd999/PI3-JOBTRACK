<script setup>
import { ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import InputText from 'primevue/inputtext'
import IconField from 'primevue/iconfield'
import InputIcon from 'primevue/inputicon'

defineProps({
  fullWidth: { type: Boolean, default: false },
})

const emit = defineEmits(['searched'])

const route = useRoute()
const router = useRouter()
const query = ref('')

watch(
  () => route.query.q,
  (q) => {
    if (route.name === 'kanban' && typeof q === 'string') {
      query.value = q
    }
  },
  { immediate: true },
)

function submit() {
  const q = query.value.trim()
  if (!q) {
    router.push({ name: 'kanban' })
  } else {
    router.push({ name: 'kanban', query: { q } })
  }
  emit('searched')
}

function onKeydown(event) {
  if (event.key === 'Enter') {
    event.preventDefault()
    submit()
  }
}
</script>

<template>
  <IconField class="app-search" :class="{ 'app-search--full': fullWidth }">
    <InputIcon class="pi pi-search" />
    <InputText
      v-model="query"
      placeholder="Buscar candidaturas…"
      class="w-full"
      aria-label="Buscar candidaturas"
      @keydown="onKeydown"
    />
  </IconField>
</template>

<style scoped>
.app-search {
  width: 100%;
  max-width: 280px;
}

.app-search--full {
  max-width: none;
}

@media (min-width: 576px) {
  .app-search:not(.app-search--full) {
    max-width: 280px;
  }
}
</style>
