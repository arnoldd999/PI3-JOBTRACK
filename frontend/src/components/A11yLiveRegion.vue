<script setup>
import { liveMessage } from '../utils/a11yAnnounce'
</script>

<template>
  <div
    class="sr-only"
    role="status"
    aria-live="polite"
    aria-atomic="true"
  >
    {{ liveMessage }}
  </div>
</template>
