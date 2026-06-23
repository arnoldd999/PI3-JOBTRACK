<script setup>
import { ref } from 'vue'
import AutoComplete from 'primevue/autocomplete'
import { ROLE_SUGGESTIONS } from '../constants/profileSuggestions'
import { filterSuggestions } from '../utils/suggestionFilter'

defineProps({
  inputId: { type: String, default: 'target_role' },
  placeholder: { type: String, default: 'Ej. Full Stack Developer' },
})

const model = defineModel({ type: String, default: '' })
const suggestions = ref([])

function onComplete(event) {
  suggestions.value = filterSuggestions(ROLE_SUGGESTIONS, event.query, 15)
}
</script>

<template>
  <AutoComplete
    :id="inputId"
    v-model="model"
    :suggestions="suggestions"
    class="w-full"
    input-class="w-full"
    :placeholder="placeholder"
    :min-length="1"
    :complete-on-focus="true"
    @complete="onComplete"
  />
</template>
