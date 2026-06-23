<script setup>
import Toast from 'primevue/toast'
import A11yLiveRegion from './components/A11yLiveRegion.vue'
</script>

<template>
  <div class="app-root">
    <A11yLiveRegion />
    <Toast position="top-right" />
    <RouterView />
  </div>
</template>

<style>
.app-root {
  min-height: 100vh;
  background: var(--jt-background);
  color: var(--jt-text);
}
</style>
