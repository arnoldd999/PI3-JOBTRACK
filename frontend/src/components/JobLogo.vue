<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue'
import logoDefault from '../assets/logo.svg'
import logoDark from '../assets/logo-dark.svg'
import logoMark from '../assets/logo-mark.svg'
import logoMarkDark from '../assets/logo-mark-dark.svg'

const props = defineProps({
  /** auto sigue el tema; default/dark fuerzan variante */
  variant: {
    type: String,
    default: 'auto',
    validator: (v) => ['auto', 'default', 'dark'].includes(v),
  },
  markOnly: { type: Boolean, default: false },
  height: { type: Number, default: 40 },
})

const isDark = ref(document.documentElement.classList.contains('dark'))
let themeObserver

onMounted(() => {
  themeObserver = new MutationObserver(() => {
    isDark.value = document.documentElement.classList.contains('dark')
  })
  themeObserver.observe(document.documentElement, {
    attributes: true,
    attributeFilter: ['class'],
  })
})

onUnmounted(() => {
  themeObserver?.disconnect()
})

const resolvedDark = computed(() => {
  if (props.variant === 'dark') return true
  if (props.variant === 'default') return false
  return isDark.value
})

const src = computed(() => {
  if (props.markOnly) {
    return resolvedDark.value ? logoMarkDark : logoMark
  }
  return resolvedDark.value ? logoDark : logoDefault
})

const style = computed(() => ({
  height: `${props.height}px`,
  width: 'auto',
}))
</script>

<template>
  <img
    :src="src"
    alt="JobTrack"
    class="jt-logo"
    :class="{ 'jt-logo--mark': markOnly }"
    :style="style"
    decoding="async"
  />
</template>
