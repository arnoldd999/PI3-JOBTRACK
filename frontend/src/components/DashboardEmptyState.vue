<script setup>
import { useRouter } from 'vue-router'
import Card from 'primevue/card'
import Button from 'primevue/button'

const router = useRouter()
const emit = defineEmits(['import'])

defineProps({
  profileIncomplete: { type: Boolean, default: false },
})
</script>

<template>
  <Card class="dashboard-empty">
    <template #content>
      <div class="dashboard-empty__inner">
        <i class="pi pi-chart-bar dashboard-empty__icon" />
        <h2 class="text-h5 mb-2">Aún no hay datos que analizar</h2>
        <p class="text-body-2 text-muted dashboard-empty__copy">
          Importa tu primera candidatura y mueve tarjetas en el kanban. Aquí verás el embudo,
          entrevistas, follow-ups y actividad semanal.
        </p>
        <div class="flex flex-wrap justify-content-center gap-2">
          <Button label="Importar oferta" icon="pi pi-link" size="large" @click="emit('import')" />
          <Button
            label="Ir al kanban"
            icon="pi pi-th-large"
            size="large"
            outlined
            @click="router.push({ name: 'kanban' })"
          />
        </div>
        <p v-if="profileIncomplete" class="text-caption text-muted mt-4 mb-0">
          <RouterLink :to="{ name: 'profile' }" class="auth-form__link">Completa tu perfil</RouterLink>
          para usar el comparador IA.
        </p>
      </div>
    </template>
  </Card>
</template>

<style scoped>
.dashboard-empty :deep(.p-card-body) {
  padding: 0;
}

.dashboard-empty__inner {
  text-align: center;
  padding: 2.5rem 1.5rem;
  border-radius: var(--jt-radius-lg);
  background: color-mix(in srgb, var(--jt-primary) 4%, var(--jt-surface));
  border: 1px solid var(--jt-border);
}

.dashboard-empty__icon {
  font-size: 2.5rem;
  color: var(--jt-primary);
  margin-bottom: 1rem;
  display: block;
}

.dashboard-empty__copy {
  max-width: 440px;
  margin: 0 auto 1.5rem;
  line-height: 1.5;
}
</style>
