<script setup>
import { onMounted, ref } from 'vue'
import Message from 'primevue/message'

const emit = defineEmits(['credential', 'error'])

const buttonHost = ref(null)
const clientId = import.meta.env.VITE_GOOGLE_CLIENT_ID
const configured = Boolean(clientId)

function onCredential(response) {
  if (response?.credential) {
    emit('credential', response.credential)
  } else {
    emit('error', 'No se pudo obtener el token de Google')
  }
}

function renderButton() {
  const host = buttonHost.value
  if (!configured || !host || !window.google?.accounts?.id) return

  host.innerHTML = ''

  window.google.accounts.id.initialize({
    client_id: clientId,
    callback: onCredential,
    auto_select: false,
  })

  const width = Math.min(Math.max(host.offsetWidth || 360, 280), 400)

  window.google.accounts.id.renderButton(host, {
    theme: 'outline',
    size: 'large',
    width,
    text: 'continue_with',
    locale: 'es',
    shape: 'rectangular',
  })
}

onMounted(() => {
  if (!configured) return

  if (window.google?.accounts?.id) {
    renderButton()
    return
  }

  const interval = setInterval(() => {
    if (window.google?.accounts?.id) {
      clearInterval(interval)
      renderButton()
    }
  }, 100)

  setTimeout(() => clearInterval(interval), 15000)
})
</script>

<template>
  <div v-if="configured" class="auth-google">
    <div ref="buttonHost" class="auth-google__button-host" />
  </div>
  <Message v-else severity="info" class="mb-0">
    Google OAuth: configura <code>VITE_GOOGLE_CLIENT_ID</code> en <code>frontend/.env</code>
  </Message>
</template>

<style scoped>
.auth-google__button-host {
  display: flex;
  justify-content: center;
  min-height: 44px;
  width: 100%;
}
</style>
