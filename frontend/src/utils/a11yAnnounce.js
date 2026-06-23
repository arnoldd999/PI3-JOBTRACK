import { ref } from 'vue'

/** Mensaje para región aria-live global (lectores de pantalla). */
export const liveMessage = ref('')

let clearTimer = null

export function announce(message, { clearMs = 4000 } = {}) {
  if (!message) return
  liveMessage.value = message
  if (clearTimer) clearTimeout(clearTimer)
  clearTimer = setTimeout(() => {
    liveMessage.value = ''
    clearTimer = null
  }, clearMs)
}
