<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import Button from 'primevue/button'
import Message from 'primevue/message'
import InputText from 'primevue/inputtext'
import Select from 'primevue/select'
import IconField from 'primevue/iconfield'
import InputIcon from 'primevue/inputicon'
import PageHeader from '../components/PageHeader.vue'
import KanbanSkeleton from '../components/KanbanSkeleton.vue'
import { STATUSES, STATUS_MAP } from '../constants/statuses'
import { useApplicationsStore } from '../stores/applications'
import { useProfileStore } from '../stores/profile'
import { announce } from '../utils/a11yAnnounce'
import { isProfileCompleteForCompare, isOnboardingNeeded } from '../utils/profile'
import { filterApplications, groupApplicationsByStatus } from '../utils/kanbanFilter'
import KanbanColumn from '../components/KanbanColumn.vue'
import ApplicationModal from '../components/ApplicationModal.vue'
import ImportJobModal from '../components/ImportJobModal.vue'
import CompareModal from '../components/CompareModal.vue'
import ProfileIncompleteModal from '../components/ProfileIncompleteModal.vue'
import FollowUpModal from '../components/FollowUpModal.vue'
import ApplicationDetailModal from '../components/ApplicationDetailModal.vue'
import CoverLetterModal from '../components/CoverLetterModal.vue'
import KanbanEmptyState from '../components/KanbanEmptyState.vue'
import OnboardingWizard from '../components/OnboardingWizard.vue'

const appsStore = useApplicationsStore()
const profileStore = useProfileStore()
const route = useRoute()
const router = useRouter()

const columns = reactive(Object.fromEntries(STATUSES.map((s) => [s.key, []])))

const modalOpen = ref(false)
const importOpen = ref(false)
const compareOpen = ref(false)
const profileIncompleteOpen = ref(false)
const followUpOpen = ref(false)
const detailOpen = ref(false)
const coverLetterOpen = ref(false)
const editingApp = ref(null)
const followUpApp = ref(null)
const detailApp = ref(null)
const coverLetterApp = ref(null)
const selectionMode = ref(false)
const selectedIds = ref([])
const onboardingOpen = ref(false)
const searchQuery = ref('')
const statusFilter = ref('')

const statusFilterOptions = [
  { label: 'Todos los estados', value: '' },
  ...STATUSES.map((s) => ({ label: s.label, value: s.key })),
]

const isEmpty = computed(() => !appsStore.loading && appsStore.items.length === 0)
const isFiltering = computed(
  () => Boolean(searchQuery.value.trim()) || Boolean(statusFilter.value),
)
const filteredCount = computed(() => {
  if (!isFiltering.value) return appsStore.items.length
  return filterApplications(appsStore.items, searchQuery.value, statusFilter.value).length
})
const hasFilterResults = computed(() => !isFiltering.value || filteredCount.value > 0)

const displayColumns = computed(() => {
  if (!isFiltering.value) {
    return columns
  }
  const filtered = filterApplications(
    appsStore.items,
    searchQuery.value,
    statusFilter.value,
  )
  return groupApplicationsByStatus(filtered)
})
const profileIncomplete = computed(() => !isProfileCompleteForCompare(profileStore.profile))

const canCompare = computed(() => selectedIds.value.length >= 2 && selectedIds.value.length <= 4)

onMounted(async () => {
  searchQuery.value = typeof route.query.q === 'string' ? route.query.q : ''
  await appsStore.fetchAll()
  syncColumnsFromStore()
  try {
    await profileStore.fetch()
    if (isOnboardingNeeded(profileStore.profile)) {
      onboardingOpen.value = true
    } else if (route.query.import === '1') {
      importOpen.value = true
      const query = { ...route.query }
      delete query.import
      router.replace({ query })
    } else {
      openDetailFromQuery()
    }
  } catch {
    openDetailFromQuery()
  }
})

watch(
  () => route.query.q,
  (q) => {
    const val = typeof q === 'string' ? q : ''
    if (val !== searchQuery.value) {
      searchQuery.value = val
    }
  },
)

watch(searchQuery, (val) => {
  const q = val.trim()
  const routeQ = typeof route.query.q === 'string' ? route.query.q : ''
  if (q === routeQ) return
  const query = { ...route.query }
  if (q) {
    query.q = q
  } else {
    delete query.q
  }
  router.replace({ query })
})

watch(
  () => route.query.detail,
  () => {
    openDetailFromQuery()
  },
)

function openDetailFromQuery() {
  const id = Number(route.query.detail)
  if (!id) return
  const app = appsStore.items.find((a) => a.id === id)
  if (app) {
    detailApp.value = app
    detailOpen.value = true
  }
  const query = { ...route.query }
  delete query.detail
  router.replace({ query })
}

watch(
  () => appsStore.items,
  () => {
    if (!appsStore.savingOrder) {
      syncColumnsFromStore()
    }
  },
  { deep: true }
)

function syncColumnsFromStore() {
  const grouped = appsStore.byStatus
  for (const status of STATUSES) {
    columns[status.key] = [...grouped[status.key]]
  }
}

let persistTimer = null
function onDragChange() {
  clearTimeout(persistTimer)
  persistTimer = setTimeout(async () => {
    try {
      await appsStore.persistFromColumns(columns)
    } catch {
      syncColumnsFromStore()
    }
  }, 150)
}

async function onMoveStatus({ application, status }) {
  const label = STATUS_MAP[status]?.label ?? status
  try {
    await appsStore.update(application.id, { status })
    syncColumnsFromStore()
    announce(`${application.title || 'Candidatura'} movida a ${label}`)
  } catch {
    syncColumnsFromStore()
    announce('No se pudo mover la candidatura')
  }
}

function toggleSelectionMode() {
  selectionMode.value = !selectionMode.value
  if (!selectionMode.value) {
    selectedIds.value = []
  }
}

function toggleSelect(id) {
  const index = selectedIds.value.indexOf(id)
  if (index !== -1) {
    selectedIds.value.splice(index, 1)
    return
  }
  if (selectedIds.value.length >= 4) return
  selectedIds.value.push(id)
}

function openCompare() {
  if (!canCompare.value) return
  if (!isProfileCompleteForCompare(profileStore.profile)) {
    profileIncompleteOpen.value = true
    return
  }
  compareOpen.value = true
}

function openCreate() {
  editingApp.value = null
  modalOpen.value = true
}

function openEdit(app) {
  editingApp.value = app
  modalOpen.value = true
}

function openFollowUp(app) {
  followUpApp.value = app
  followUpOpen.value = true
}

function openDetail(app) {
  detailApp.value = app
  detailOpen.value = true
}

function openCoverLetter(app) {
  coverLetterApp.value = app
  coverLetterOpen.value = true
  detailOpen.value = false
}

function closeModal() {
  modalOpen.value = false
  editingApp.value = null
}

async function onSave(payload) {
  if (editingApp.value) {
    await appsStore.update(editingApp.value.id, payload)
  } else {
    await appsStore.create(payload)
  }
  syncColumnsFromStore()
  closeModal()
}

function onImported() {
  syncColumnsFromStore()
}

function onOnboardingImport() {
  importOpen.value = true
}

function onOnboardingComplete() {
  onboardingOpen.value = false
}

function clearFilters() {
  searchQuery.value = ''
  statusFilter.value = ''
}

function onCompareClose() {
  compareOpen.value = false
  selectionMode.value = false
  selectedIds.value = []
}
</script>

<template>
  <div>
    <PageHeader title="Kanban">
      <template #subtitle>
        <span class="text-body-2 text-muted">
          Arrastra tarjetas entre columnas
          <span v-if="appsStore.savingOrder"> · guardando…</span>
        </span>
      </template>
      <template #actions>
        <Button
          :label="selectionMode ? 'Cancelar selección' : 'Comparar'"
          icon="pi pi-clone"
          :outlined="!selectionMode"
          @click="toggleSelectionMode"
        />
        <Button
          v-if="selectionMode"
          :label="`Comparar (${selectedIds.length}/4)`"
          :disabled="!canCompare"
          @click="openCompare"
        />
        <Button label="Importar URL" icon="pi pi-link" outlined @click="importOpen = true" />
        <Button label="Nueva tarjeta" icon="pi pi-plus" @click="openCreate" />
      </template>
    </PageHeader>

    <Message v-if="selectionMode" severity="info" class="mb-4">
      Selecciona entre 2 y 4 tarjetas para comparar con IA.
    </Message>

    <KanbanSkeleton v-if="appsStore.loading" />
    <Message v-else-if="appsStore.error" severity="error" class="mb-4">{{ appsStore.error }}</Message>

    <Transition v-else name="jt-fade" appear>
      <div :key="isEmpty ? 'empty' : 'board'">
        <KanbanEmptyState
          v-if="isEmpty"
          :profile-incomplete="profileIncomplete"
          @import="importOpen = true"
          @create-manual="openCreate"
        />

        <template v-else>
          <div class="kanban-toolbar mb-4">
        <IconField class="kanban-toolbar__search">
          <InputIcon class="pi pi-search" />
          <label for="kanban-search" class="sr-only">Buscar candidaturas</label>
          <InputText
            id="kanban-search"
            v-model="searchQuery"
            placeholder="Buscar por título, empresa, skills…"
            class="w-full"
          />
        </IconField>
        <Select
          v-model="statusFilter"
          :options="statusFilterOptions"
          option-label="label"
          option-value="value"
          placeholder="Estado"
          class="kanban-toolbar__status"
          aria-label="Filtrar por estado"
        />
        <Button
          v-if="isFiltering"
          label="Limpiar"
          icon="pi pi-filter-slash"
          text
          @click="clearFilters"
        />
      </div>

      <p
        v-if="isFiltering"
        class="sr-only"
        aria-live="polite"
        aria-atomic="true"
      >
        Mostrando {{ filteredCount }} de {{ appsStore.items.length }} candidaturas.
      </p>

      <Message v-if="isFiltering" severity="info" class="mb-3" :closable="false">
        Mostrando {{ filteredCount }} de {{ appsStore.items.length }} candidaturas.
        El arrastre está desactivado mientras hay filtro activo.
      </Message>

      <Message v-if="isFiltering && !hasFilterResults" severity="warn" class="mb-3">
        No hay candidaturas que coincidan.
        <Button label="Limpiar búsqueda" link class="ml-1 p-0" @click="clearFilters" />
      </Message>

      <TransitionGroup
        v-if="hasFilterResults"
        name="jt-list"
        tag="div"
        class="kanban-board"
        appear
      >
        <KanbanColumn
          v-for="(status, i) in STATUSES"
          :key="status.key"
          :status="status"
          :applications="displayColumns[status.key]"
          :selected-ids="selectedIds"
          :selection-mode="selectionMode"
          :drag-disabled="isFiltering"
          :style="{ '--jt-stagger': i }"
          @edit="openEdit"
          @change="onDragChange"
          @toggle-select="toggleSelect"
          @follow-up="openFollowUp"
          @detail="openDetail"
          @move="onMoveStatus"
        />
      </TransitionGroup>
        </template>
      </div>
    </Transition>

    <ApplicationModal
      :open="modalOpen"
      :application="editingApp"
      @close="closeModal"
      @save="onSave"
    />
    <ImportJobModal :open="importOpen" @close="importOpen = false" @imported="onImported" />
    <CompareModal
      :open="compareOpen"
      :application-ids="selectedIds"
      @close="onCompareClose"
      @profile-incomplete="profileIncompleteOpen = true"
    />
    <ProfileIncompleteModal
      :open="profileIncompleteOpen"
      @close="profileIncompleteOpen = false"
    />
    <FollowUpModal :open="followUpOpen" :application="followUpApp" @close="followUpOpen = false" />
    <ApplicationDetailModal
      :open="detailOpen"
      :application="detailApp"
      @close="detailOpen = false"
      @cover-letter="openCoverLetter"
    />
    <CoverLetterModal
      :open="coverLetterOpen"
      :application="coverLetterApp"
      @close="coverLetterOpen = false"
    />
    <OnboardingWizard
      :open="onboardingOpen"
      @close="onboardingOpen = false"
      @complete="onOnboardingComplete"
      @import="onOnboardingImport"
    />
  </div>
</template>

<style scoped>
.kanban-toolbar {
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem;
  align-items: center;
}

.kanban-toolbar__search {
  flex: 1 1 220px;
  min-width: 0;
}

.kanban-toolbar__status {
  flex: 0 1 200px;
  min-width: 160px;
}

@media (max-width: 575px) {
  .kanban-toolbar__search {
    flex: 1 1 100%;
  }

  .kanban-toolbar__status {
    flex: 1 1 100%;
    min-width: 0;
  }
}
</style>
