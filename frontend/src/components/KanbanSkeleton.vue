<script setup>
import Skeleton from 'primevue/skeleton'
import { STATUSES } from '../constants/statuses'
</script>

<template>
  <div class="kanban-board" aria-hidden="true">
    <div
      v-for="status in STATUSES"
      :key="status.key"
      class="kanban-column kanban-column--skeleton p-3 border-round-lg"
      :class="`kanban-column--${status.key}`"
    >
      <div class="flex align-items-center justify-content-between mb-3">
        <Skeleton width="6rem" height="1rem" />
        <Skeleton width="1.5rem" height="1.25rem" border-radius="999px" />
      </div>
      <div class="flex flex-column gap-2">
        <Skeleton v-for="n in 2" :key="n" height="7.5rem" border-radius="var(--jt-radius-md)" />
      </div>
    </div>
  </div>
</template>
