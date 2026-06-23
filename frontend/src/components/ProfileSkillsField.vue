<script setup>
import { ref } from 'vue'
import AutoComplete from 'primevue/autocomplete'
import { SKILL_SUGGESTIONS } from '../constants/profileSuggestions'
import { filterSuggestions } from '../utils/suggestionFilter'

defineProps({
  inputId: { type: String, default: 'skills' },
  placeholder: { type: String, default: 'Escribe y elige: Vue.js, React, AWS…' },
})

const model = defineModel({ type: Array, default: () => [] })
const suggestions = ref([])

function onComplete(event) {
  const selected = new Set(model.value || [])
  suggestions.value = filterSuggestions(SKILL_SUGGESTIONS, event.query, 15).filter(
    (item) => !selected.has(item),
  )
}
</script>

<template>
  <AutoComplete
    :id="inputId"
    v-model="model"
    :suggestions="suggestions"
    multiple
    class="w-full"
    input-class="w-full"
    :placeholder="placeholder"
    :min-length="1"
    :complete-on-focus="true"
    @complete="onComplete"
  />
</template>
