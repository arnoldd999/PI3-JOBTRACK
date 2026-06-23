<script setup>
import { computed, ref, watch } from 'vue'
import Dialog from 'primevue/dialog'
import Button from 'primevue/button'
import Tag from 'primevue/tag'
import Message from 'primevue/message'
import ProgressSpinner from 'primevue/progressspinner'
import { aiApi, ApiError } from '../api/client'
import { fluidDialogWidth } from '../utils/dialogStyle'
import { matchScoreColor, matchScoreLabel } from '../utils/matchScore'

const props = defineProps({
  open: { type: Boolean, default: false },
  applicationIds: { type: Array, default: () => [] },
})

const emit = defineEmits(['close', 'profile-incomplete'])

const loading = ref(false)
const error = ref('')
const result = ref(null)

const visible = computed({
  get: () => props.open,
  set: (v) => {
    if (!v) close()
  },
})

const sortedOffers = computed(() => {
  const offers = result.value?.offers || []
  return [...offers].sort((a, b) => (b.fit_score ?? 0) - (a.fit_score ?? 0))
})

watch(
  () => [props.open, props.applicationIds],
  async ([isOpen, ids]) => {
    if (!isOpen || ids.length < 2) return
    await runCompare(ids)
  },
)

async function runCompare(ids) {
  loading.value = true
  error.value = ''
  result.value = null
  try {
    result.value = await aiApi.compareOffers(ids)
  } catch (err) {
    if (err instanceof ApiError && err.code === 'profile_incomplete') {
      emit('profile-incomplete')
      emit('close')
      return
    }
    error.value = err instanceof ApiError ? err.message : 'Error al comparar ofertas'
  } finally {
    loading.value = false
  }
}

function close() {
  result.value = null
  error.value = ''
  emit('close')
}
</script>

<template>
  <Dialog v-model:visible="visible" modal header="Comparar" :style="fluidDialogWidth(720)">
    <div v-if="loading" class="text-center py-6">
      <ProgressSpinner style="width: 3rem; height: 3rem" class="mb-4" />
      <p class="text-body-2">Analizando ofertas con IA y match score…</p>
    </div>

    <template v-else-if="result">
      <Message v-if="result.recommendation" severity="success" class="mb-4">
        <div class="font-bold mb-1">Recomendación</div>
        <div class="font-medium">{{ result.recommendation.title }}</div>
        <div class="text-body-2 mt-1">{{ result.recommendation.reason }}</div>
      </Message>

      <p v-if="result.summary" class="text-body-2 mb-4 compare-summary">{{ result.summary }}</p>

      <div class="compare-offers">
        <div
          v-for="offer in sortedOffers"
          :key="offer.application_id"
          class="compare-offer jt-card-interactive"
        >
          <div class="compare-offer__header">
            <div class="compare-offer__title-block">
              <div class="font-bold">{{ offer.title }}</div>
              <div v-if="offer.company" class="text-caption text-muted">{{ offer.company }}</div>
            </div>
            <Tag
              :value="`Match ${matchScoreLabel(offer.fit_score)}`"
              :style="{
                background: matchScoreColor(offer.fit_score),
                color: '#fff',
              }"
            />
          </div>

          <p v-if="offer.verdict" class="text-body-2 compare-offer__verdict">{{ offer.verdict }}</p>

          <div v-if="offer.skills_match?.length" class="compare-offer__chips">
            <Tag
              v-for="skill in offer.skills_match.slice(0, 6)"
              :key="skill"
              :value="skill"
              severity="success"
              class="compare-offer__chip"
            />
            <Tag
              v-for="skill in offer.skills_gap?.slice(0, 4)"
              :key="`gap-${skill}`"
              :value="`− ${skill}`"
              severity="warn"
              class="compare-offer__chip"
            />
          </div>

          <div v-if="offer.salary_fit || offer.remote_fit" class="compare-offer__fits text-caption text-muted">
            <span v-if="offer.salary_fit">{{ offer.salary_fit }}</span>
            <span v-if="offer.salary_fit && offer.remote_fit"> · </span>
            <span v-if="offer.remote_fit">{{ offer.remote_fit }}</span>
          </div>

          <div v-if="offer.pros?.length" class="compare-offer__list">
            <div class="compare-offer__list-label">Pros</div>
            <ul>
              <li v-for="(item, i) in offer.pros" :key="`pro-${i}`">{{ item }}</li>
            </ul>
          </div>

          <div v-if="offer.cons?.length" class="compare-offer__list compare-offer__list--cons">
            <div class="compare-offer__list-label">Contras</div>
            <ul>
              <li v-for="(item, i) in offer.cons" :key="`con-${i}`">{{ item }}</li>
            </ul>
          </div>
        </div>
      </div>

      <details v-if="result.analysis" class="compare-details mt-4">
        <summary class="text-body-2 font-medium cursor-pointer">Ver análisis completo</summary>
        <pre class="compare-analysis__text mt-2">{{ result.analysis }}</pre>
      </details>
    </template>

    <Message v-else-if="error" severity="error">{{ error }}</Message>

    <template v-if="!loading" #footer>
      <Button label="Cerrar" @click="close" />
    </template>
  </Dialog>
</template>

<style scoped>
.compare-summary {
  line-height: 1.55;
}

.compare-offers {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.compare-offer {
  border: 1px solid var(--jt-border);
  border-radius: var(--jt-radius-md);
  padding: 1rem;
  background: var(--jt-surface);
}

.compare-offer__header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 0.75rem;
  margin-bottom: 0.5rem;
}

.compare-offer__title-block {
  min-width: 0;
}

.compare-offer__verdict {
  margin: 0 0 0.5rem;
  color: var(--jt-text-muted);
}

.compare-offer__chips {
  display: flex;
  flex-wrap: wrap;
  gap: 0.35rem;
  margin-bottom: 0.5rem;
}

.compare-offer__chip {
  font-size: 0.6875rem;
}

.compare-offer__fits {
  margin-bottom: 0.5rem;
  line-height: 1.4;
}

.compare-offer__list {
  margin-top: 0.5rem;
}

.compare-offer__list-label {
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  color: var(--jt-success);
  margin-bottom: 0.25rem;
}

.compare-offer__list--cons .compare-offer__list-label {
  color: var(--jt-warning);
}

.compare-offer__list ul {
  margin: 0;
  padding-left: 1.1rem;
  font-size: 0.875rem;
  line-height: 1.45;
}

.compare-details summary {
  color: var(--jt-text-muted);
}

.compare-analysis__text {
  white-space: pre-wrap;
  word-break: break-word;
  font-family: inherit;
  font-size: 0.875rem;
  line-height: 1.5;
  margin: 0;
  padding: 1rem;
  border-radius: var(--jt-radius-md);
  background: var(--jt-background);
  max-height: 16rem;
  overflow-y: auto;
}
</style>
