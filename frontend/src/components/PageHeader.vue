<script setup>
defineProps({
  title: { type: String, required: true },
  subtitle: { type: String, default: '' },
})
</script>

<template>
  <header class="page-header jt-page-header">
    <div class="jt-page-header__text">
      <h1 class="text-h4 jt-page-header__title jt-font-heading">{{ title }}</h1>
      <p v-if="subtitle" class="text-body-2 text-muted jt-page-header__subtitle">{{ subtitle }}</p>
      <slot name="subtitle" />
    </div>
    <div v-if="$slots.actions" class="page-header__actions jt-page-header__actions">
      <slot name="actions" />
    </div>
  </header>
</template>
