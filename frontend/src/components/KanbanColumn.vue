<script setup>
import draggable from 'vuedraggable'
import ApplicationCard from './ApplicationCard.vue'

defineProps({
  status: { type: Object, required: true },
  applications: { type: Array, required: true },
  selectedIds: { type: Array, default: () => [] },
  selectionMode: { type: Boolean, default: false },
  dragDisabled: { type: Boolean, default: false },
})

defineEmits(['edit', 'change', 'toggle-select', 'follow-up', 'detail', 'move'])

const headerId = `kanban-col-${Math.random().toString(36).slice(2, 9)}`
</script>

<template>
  <div
    class="kanban-column p-3 border-round-lg"
    :class="`kanban-column--${status.key}`"
    :style="{ '--kanban-accent': status.color }"
    role="region"
    :aria-labelledby="headerId"
  >
    <div class="kanban-column__header">
      <div class="kanban-column__title">
        <span class="kanban-column__icon" :style="{ background: status.color }" aria-hidden="true">
          <i :class="status.icon" />
        </span>
        <span :id="headerId" class="kanban-column__label">{{ status.label }}</span>
      </div>
      <span class="kanban-column__count" :aria-label="`${applications.length} candidaturas`">
        {{ applications.length }}
      </span>
    </div>

    <draggable
      :list="applications"
      class="kanban-column__body"
      :group="{ name: 'kanban' }"
      item-key="id"
      handle=".card-drag-handle"
      filter=".no-drag"
      :prevent-on-filter="true"
      :disabled="dragDisabled"
      ghost-class="card--ghost"
      drag-class="card--dragging"
      animation="180"
      @change="$emit('change')"
    >
      <template #item="{ element }">
        <ApplicationCard
          :application="element"
          :selected="selectedIds.includes(element.id)"
          :selection-mode="selectionMode"
          @edit="$emit('edit', element)"
          @toggle-select="$emit('toggle-select', $event)"
          @follow-up="$emit('follow-up', $event)"
          @detail="$emit('detail', $event)"
          @move="$emit('move', $event)"
        />
      </template>
      <template #footer>
        <p v-if="applications.length === 0" class="kanban-column__empty">
          Arrastra aquí o usa «Mover a…» en una tarjeta
        </p>
      </template>
    </draggable>
  </div>
</template>
