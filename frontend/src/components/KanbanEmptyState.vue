<script setup>
import { useRouter } from 'vue-router'
import Card from 'primevue/card'
import Button from 'primevue/button'
import Tag from 'primevue/tag'

const router = useRouter()
const emit = defineEmits(['import', 'create-manual'])

const EXAMPLE_URL = 'https://www.linkedin.com/jobs/view/4431332854/'

defineProps({
  profileIncomplete: { type: Boolean, default: false },
})
</script>

<template>
  <Card class="kanban-empty">
    <template #content>
      <div class="kanban-empty__inner">
        <div class="kanban-empty__icon-wrap">
          <i class="pi pi-inbox kanban-empty__icon" />
        </div>

        <h2 class="text-h5 mb-2">Tu kanban está vacío</h2>
        <p class="text-body-2 text-muted kanban-empty__copy">
          Importa tu primera oferta desde LinkedIn o Indeed. JobTrack extrae título, empresa,
          skills y más en segundos.
        </p>

        <Button
          label="Importar mi primera oferta"
          icon="pi pi-link"
          size="large"
          class="kanban-empty__cta"
          @click="emit('import')"
        />

        <p class="text-caption text-muted m-0 mb-3">
          <button type="button" class="auth-form__link auth-form__link-btn" @click="emit('create-manual')">
            O créala manualmente
          </button>
        </p>

        <div class="kanban-empty__example">
          <span class="text-overline text-muted">Ejemplo de URL</span>
          <code class="kanban-empty__url">{{ EXAMPLE_URL }}</code>
        </div>

        <Tag
          v-if="profileIncomplete"
          severity="warn"
          icon="pi pi-user"
          value="Completa tu perfil para el comparador IA"
          class="kanban-empty__tag cursor-pointer"
          @click="router.push({ name: 'profile' })"
        />
      </div>
    </template>
  </Card>
</template>

<style scoped>
.kanban-empty :deep(.p-card-body) {
  padding: 0;
}

.kanban-empty__inner {
  text-align: center;
  padding: 2.5rem 1.5rem;
  border: 2px dashed var(--jt-border);
  border-radius: var(--jt-radius-lg);
  background: color-mix(in srgb, var(--jt-primary) 4%, var(--jt-surface));
}

.kanban-empty__icon-wrap {
  width: 4.5rem;
  height: 4.5rem;
  margin: 0 auto 1.25rem;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: color-mix(in srgb, var(--jt-primary) 12%, var(--jt-surface));
}

.kanban-empty__icon {
  font-size: 2rem;
  color: var(--jt-primary);
}

.kanban-empty__copy {
  max-width: 420px;
  margin: 0 auto 1.5rem;
  line-height: 1.5;
}

.kanban-empty__cta {
  margin-bottom: 0.75rem;
}

.kanban-empty__example {
  max-width: 520px;
  margin: 0 auto 1rem;
  text-align: left;
  padding: 0.75rem 1rem;
  border-radius: var(--jt-radius-md);
  background: var(--jt-background);
  border: 1px solid var(--jt-border);
}

.kanban-empty__url {
  display: block;
  margin-top: 0.375rem;
  font-size: 0.75rem;
  word-break: break-all;
  color: var(--jt-text-muted);
}

.kanban-empty__tag {
  margin-top: 0.5rem;
}
</style>
