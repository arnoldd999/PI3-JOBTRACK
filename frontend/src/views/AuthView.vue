<script setup>
import { computed, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import Tabs from 'primevue/tabs'
import TabList from 'primevue/tablist'
import Tab from 'primevue/tab'
import TabPanels from 'primevue/tabpanels'
import TabPanel from 'primevue/tabpanel'
import InputText from 'primevue/inputtext'
import Password from 'primevue/password'
import Checkbox from 'primevue/checkbox'
import Button from 'primevue/button'
import Message from 'primevue/message'
import ProgressBar from 'primevue/progressbar'
import AuthLayout from '../layouts/AuthLayout.vue'
import AuthSocialSection from '../components/AuthSocialSection.vue'
import ForgotPasswordDialog from '../components/ForgotPasswordDialog.vue'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const route = useRoute()
const router = useRouter()

const tab = ref(route.name === 'login' ? 'login' : 'register')

const email = ref('')
const password = ref('')
const passwordConfirm = ref('')
const rememberMe = ref(true)
const localError = ref('')
const forgotOpen = ref(false)

const passwordStrength = computed(() => {
  const p = password.value
  if (!p) return { severity: 'secondary', value: 0 }
  if (p.length < 8) return { severity: 'danger', value: 25 }
  if (p.length < 12) return { severity: 'warn', value: 60 }
  return { severity: 'success', value: 100 }
})

watch(tab, (value) => {
  localError.value = ''
  const name = value === 'login' ? 'login' : 'register'
  if (route.name !== name) {
    router.replace({ name, query: route.query })
  }
})

watch(
  () => route.name,
  (name) => {
    if (name === 'login' || name === 'register') {
      tab.value = name === 'login' ? 'login' : 'register'
    }
  }
)

async function afterAuth() {
  const redirect = route.query.redirect || '/'
  await router.push(typeof redirect === 'string' ? redirect : '/')
}

async function submitLogin() {
  localError.value = ''
  if (!email.value.trim()) {
    localError.value = 'Introduce tu email'
    return
  }
  if (!password.value) {
    localError.value = 'Introduce tu contraseña'
    return
  }
  try {
    await auth.login(email.value, password.value, rememberMe.value)
    await afterAuth()
  } catch {
    localError.value = auth.error
  }
}

async function submitRegister() {
  localError.value = ''
  if (!email.value.trim()) {
    localError.value = 'Introduce tu email'
    return
  }
  if (password.value.length < 8) {
    localError.value = 'La contraseña debe tener al menos 8 caracteres'
    return
  }
  if (password.value !== passwordConfirm.value) {
    localError.value = 'Las contraseñas no coinciden'
    return
  }
  try {
    await auth.register(email.value, password.value, rememberMe.value)
    await afterAuth()
  } catch {
    localError.value = auth.error
  }
}

async function onGoogleCredential(credential) {
  localError.value = ''
  try {
    await auth.loginWithGoogle(credential, rememberMe.value)
    await afterAuth()
  } catch {
    localError.value = auth.error
  }
}

function onGoogleError(message) {
  localError.value = message
}
</script>

<template>
  <AuthLayout>
    <div class="auth-form">
      <Tabs v-model:value="tab" class="mb-4">
        <TabList>
          <Tab value="register">Registrarse</Tab>
          <Tab value="login">Iniciar sesión</Tab>
        </TabList>
        <TabPanels>
          <TabPanel value="register">
            <AuthSocialSection
              @google-credential="onGoogleCredential"
              @google-error="onGoogleError"
            />

            <div v-if="localError" role="alert" aria-live="assertive" class="mb-4">
              <Message severity="error">{{ localError }}</Message>
            </div>

            <form @submit.prevent="submitRegister">
              <div class="field-block">
                <label class="field-label" for="reg-email">Email</label>
                <InputText id="reg-email" v-model="email" type="email" autocomplete="email" class="w-full" required />
              </div>
              <div class="field-block">
                <label class="field-label" for="reg-pass">Contraseña</label>
                <Password
                  id="reg-pass"
                  v-model="password"
                  :feedback="false"
                  toggle-mask
                  autocomplete="new-password"
                  class="w-full"
                  input-class="w-full"
                  required
                />
                <p class="field-hint">Mínimo 8 caracteres</p>
                <ProgressBar
                  v-if="password"
                  :value="passwordStrength.value"
                  :show-value="false"
                  class="mt-2"
                  style="height: 4px"
                />
              </div>
              <div class="field-block">
                <label class="field-label" for="reg-pass2">Confirmar contraseña</label>
                <Password
                  id="reg-pass2"
                  v-model="passwordConfirm"
                  :feedback="false"
                  toggle-mask
                  autocomplete="new-password"
                  class="w-full"
                  input-class="w-full"
                  required
                />
              </div>
              <div class="flex align-items-center gap-2 mb-4">
                <Checkbox v-model="rememberMe" input-id="reg-remember" binary />
                <label for="reg-remember" class="text-body-2">Recordarme en este dispositivo</label>
              </div>
              <Button
                type="submit"
                label="Crear cuenta gratis"
                class="w-full"
                size="large"
                :loading="auth.loading"
              />
            </form>

            <p class="text-center text-caption text-muted mt-3 mb-0">
              Al registrarte usas JobTrack para gestionar tu búsqueda personal.
            </p>
          </TabPanel>

          <TabPanel value="login">
            <AuthSocialSection
              @google-credential="onGoogleCredential"
              @google-error="onGoogleError"
            />

            <div v-if="localError" role="alert" aria-live="assertive" class="mb-4">
              <Message severity="error">{{ localError }}</Message>
            </div>

            <form @submit.prevent="submitLogin">
              <div class="field-block">
                <label class="field-label" for="login-email">Email</label>
                <InputText id="login-email" v-model="email" type="email" autocomplete="email" class="w-full" required />
              </div>
              <div class="field-block">
                <label class="field-label" for="login-pass">Contraseña</label>
                <Password
                  id="login-pass"
                  v-model="password"
                  :feedback="false"
                  toggle-mask
                  autocomplete="current-password"
                  class="w-full"
                  input-class="w-full"
                  required
                />
              </div>
              <div class="flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                <div class="flex align-items-center gap-2">
                  <Checkbox v-model="rememberMe" input-id="login-remember" binary />
                  <label for="login-remember" class="text-body-2">Recordarme</label>
                </div>
                <button type="button" class="auth-form__link auth-form__link-btn" @click="forgotOpen = true">
                  ¿Olvidaste tu contraseña?
                </button>
              </div>
              <Button type="submit" label="Entrar" class="w-full" size="large" :loading="auth.loading" />
            </form>
          </TabPanel>
        </TabPanels>
      </Tabs>

      <p class="text-center text-body-2 mt-5 mb-0">
        <RouterLink to="/welcome" class="auth-form__link-muted">← Volver al inicio</RouterLink>
      </p>
    </div>

    <ForgotPasswordDialog :open="forgotOpen" @close="forgotOpen = false" />
  </AuthLayout>
</template>

<style scoped>
:deep(.p-tabpanels) {
  padding-top: 1rem;
}
</style>
