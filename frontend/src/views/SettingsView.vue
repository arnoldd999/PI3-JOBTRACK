<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import Card from 'primevue/card'
import Button from 'primevue/button'
import Password from 'primevue/password'
import Message from 'primevue/message'
import ToggleSwitch from 'primevue/toggleswitch'
import Dialog from 'primevue/dialog'
import Checkbox from 'primevue/checkbox'
import InputText from 'primevue/inputtext'
import ForgotPasswordDialog from '../components/ForgotPasswordDialog.vue'
import PageHeader from '../components/PageHeader.vue'
import { useAuthStore } from '../stores/auth'
import { ApiError } from '../api/client'
import { getTheme, applyTheme } from '../utils/theme'
import { fluidDialogWidth } from '../utils/dialogStyle'

const auth = useAuthStore()
const router = useRouter()

const loading = ref(true)
const passwordLoading = ref(false)
const exportLoading = ref(false)
const deleteLoading = ref(false)
const forgotOpen = ref(false)
const deleteDialogOpen = ref(false)
const deleteConfirmEmail = ref('')
const deleteAcknowledged = ref(false)

const passwordMsg = ref({ type: '', text: '' })
const exportMsg = ref({ type: '', text: '' })
const deleteError = ref('')

const passwordForm = reactive({
  current: '',
  newPassword: '',
  confirm: '',
})

const darkMode = ref(getTheme() === 'dark')

const isGoogleAccount = computed(() => auth.user?.auth_provider === 'google')

const providerLabel = computed(() =>
  isGoogleAccount.value ? 'Google' : 'Email y contraseña',
)

const memberSince = computed(() => {
  const raw = auth.user?.created_at
  if (!raw) return '—'
  return new Date(raw).toLocaleDateString('es-ES', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
})

const rememberMeInfo = computed(() => {
  const inLocal = Boolean(localStorage.getItem('jobtrack_token'))
  if (inLocal) {
    return 'Tu sesión se guarda en este dispositivo (Recordarme activo en el último inicio de sesión).'
  }
  return 'Tu sesión es temporal: se borrará al cerrar el navegador (Recordarme desactivado en el último inicio de sesión).'
})

const canDelete = computed(() => {
  if (!auth.user?.email) return false
  if (deleteAcknowledged.value) return true
  return deleteConfirmEmail.value.trim().toLowerCase() === auth.user.email.toLowerCase()
})

onMounted(async () => {
  loading.value = true
  try {
    await auth.refreshUser()
  } finally {
    loading.value = false
  }
})

function onThemeChange(value) {
  applyTheme(value ? 'dark' : 'light')
}

async function submitPassword() {
  passwordMsg.value = { type: '', text: '' }

  if (passwordForm.newPassword.length < 8) {
    passwordMsg.value = { type: 'error', text: 'La nueva contraseña debe tener al menos 8 caracteres' }
    return
  }
  if (passwordForm.newPassword !== passwordForm.confirm) {
    passwordMsg.value = { type: 'error', text: 'Las contraseñas nuevas no coinciden' }
    return
  }

  passwordLoading.value = true
  try {
    await auth.changePassword(passwordForm.current, passwordForm.newPassword)
    passwordMsg.value = { type: 'success', text: 'Contraseña actualizada correctamente' }
    passwordForm.current = ''
    passwordForm.newPassword = ''
    passwordForm.confirm = ''
  } catch (err) {
    passwordMsg.value = {
      type: 'error',
      text: err instanceof ApiError ? err.message : 'No se pudo cambiar la contraseña',
    }
  } finally {
    passwordLoading.value = false
  }
}

async function exportData() {
  exportMsg.value = { type: '', text: '' }
  exportLoading.value = true
  try {
    await auth.exportAccount()
    exportMsg.value = { type: 'success', text: 'Descarga iniciada' }
  } catch (err) {
    exportMsg.value = {
      type: 'error',
      text: err instanceof ApiError ? err.message : 'No se pudo exportar los datos',
    }
  } finally {
    exportLoading.value = false
  }
}

function openDeleteDialog() {
  deleteConfirmEmail.value = ''
  deleteAcknowledged.value = false
  deleteError.value = ''
  deleteDialogOpen.value = true
}

async function confirmDelete() {
  if (!canDelete.value) return

  deleteLoading.value = true
  deleteError.value = ''
  try {
    await auth.deleteAccount()
    deleteDialogOpen.value = false
    router.push({ name: 'welcome' })
  } catch (err) {
    deleteError.value =
      err instanceof ApiError ? err.message : 'No se pudo eliminar la cuenta'
  } finally {
    deleteLoading.value = false
  }
}

function logout() {
  auth.logout()
  router.push({ name: 'welcome' })
}
</script>

<template>
  <div>
    <PageHeader
      title="Ajustes"
      subtitle="Cuenta, seguridad y preferencias de la aplicación"
    />

    <div v-if="loading" class="flex justify-content-center py-6">
      <i class="pi pi-spin pi-spinner text-2xl text-muted" />
    </div>

    <div v-else class="flex flex-column gap-4 settings-sections">
      <!-- §1 Tu cuenta -->
      <Card>
        <template #title>Tu cuenta</template>
        <template #content>
          <dl class="settings-dl">
            <div class="settings-dl__row">
              <dt>Email</dt>
              <dd>{{ auth.user?.email }}</dd>
            </div>
            <div class="settings-dl__row">
              <dt>Método de acceso</dt>
              <dd>{{ providerLabel }}</dd>
            </div>
            <div class="settings-dl__row">
              <dt>Miembro desde</dt>
              <dd>{{ memberSince }}</dd>
            </div>
          </dl>
          <div class="flex flex-wrap gap-2 mt-3">
            <Button
              label="Mi perfil"
              icon="pi pi-user"
              outlined
              size="small"
              @click="router.push({ name: 'profile' })"
            />
            <Button
              label="Dashboard"
              icon="pi pi-chart-bar"
              outlined
              size="small"
              @click="router.push({ name: 'dashboard' })"
            />
          </div>
        </template>
      </Card>

      <!-- §2 Seguridad -->
      <Card>
        <template #title>Seguridad</template>
        <template #content>
          <Message v-if="isGoogleAccount" severity="info" :closable="false" class="mb-3">
            La contraseña se gestiona en Google. Inicia sesión con «Continuar con Google».
          </Message>

          <template v-else>
            <p class="text-body-2 text-muted m-0 mb-3">
              Cambia tu contraseña de acceso con email.
            </p>

            <Message
              v-if="passwordMsg.text"
              :severity="passwordMsg.type === 'success' ? 'success' : 'error'"
              :closable="false"
              class="mb-3"
            >
              {{ passwordMsg.text }}
            </Message>

            <form class="settings-form" @submit.prevent="submitPassword">
              <div class="field-block">
                <label class="field-label" for="current-pwd">Contraseña actual</label>
                <Password
                  id="current-pwd"
                  v-model="passwordForm.current"
                  :feedback="false"
                  toggle-mask
                  class="w-full"
                  input-class="w-full"
                />
              </div>
              <div class="field-block">
                <label class="field-label" for="new-pwd">Nueva contraseña</label>
                <Password
                  id="new-pwd"
                  v-model="passwordForm.newPassword"
                  toggle-mask
                  class="w-full"
                  input-class="w-full"
                />
              </div>
              <div class="field-block">
                <label class="field-label" for="confirm-pwd">Confirmar nueva contraseña</label>
                <Password
                  id="confirm-pwd"
                  v-model="passwordForm.confirm"
                  :feedback="false"
                  toggle-mask
                  class="w-full"
                  input-class="w-full"
                />
              </div>
              <div class="flex flex-wrap align-items-center gap-3">
                <Button
                  type="submit"
                  label="Actualizar contraseña"
                  icon="pi pi-lock"
                  :loading="passwordLoading"
                />
                <button type="button" class="auth-form__link auth-form__link-btn" @click="forgotOpen = true">
                  ¿Olvidaste tu contraseña?
                </button>
              </div>
            </form>
          </template>
        </template>
      </Card>

      <!-- §3 Preferencias -->
      <Card>
        <template #title>Preferencias</template>
        <template #content>
          <div class="settings-pref-row">
            <div>
              <p class="font-medium m-0 mb-1">Tema oscuro</p>
              <p class="text-body-2 text-muted m-0">
                Alterna entre modo claro y oscuro. Se guarda en este dispositivo.
              </p>
            </div>
            <ToggleSwitch v-model="darkMode" @update:model-value="onThemeChange" />
          </div>
          <hr class="settings-divider" />
          <div>
            <p class="font-medium m-0 mb-1">Sesión</p>
            <p class="text-body-2 text-muted m-0">{{ rememberMeInfo }}</p>
            <p class="text-caption text-muted m-0 mt-2">
              El interruptor «Recordarme» está en la pantalla de inicio de sesión.
            </p>
          </div>
        </template>
      </Card>

      <!-- §4 Datos y privacidad -->
      <Card>
        <template #title>Datos y privacidad</template>
        <template #content>
          <p class="text-body-2 m-0 mb-3">
            JobTrack guarda tu perfil profesional, candidaturas del kanban y, si lo subes, una copia
            de tu CV en el servidor. No vendemos tus datos ni los compartimos con terceros.
          </p>
          <Message
            v-if="exportMsg.text"
            :severity="exportMsg.type === 'success' ? 'success' : 'error'"
            :closable="false"
            class="mb-3"
          >
            {{ exportMsg.text }}
          </Message>
          <Button
            label="Exportar mis datos"
            icon="pi pi-download"
            outlined
            :loading="exportLoading"
            @click="exportData"
          />
        </template>
      </Card>

      <!-- §5 Zona peligrosa -->
      <Card class="settings-card--danger">
        <template #title>Zona peligrosa</template>
        <template #content>
          <p class="text-body-2 text-muted m-0 mb-3">
            Acciones irreversibles sobre tu cuenta.
          </p>
          <div class="flex flex-wrap gap-2">
            <Button label="Cerrar sesión" icon="pi pi-sign-out" severity="secondary" outlined @click="logout" />
            <Button
              label="Eliminar cuenta"
              icon="pi pi-trash"
              severity="danger"
              outlined
              @click="openDeleteDialog"
            />
          </div>
        </template>
      </Card>
    </div>

    <ForgotPasswordDialog :open="forgotOpen" @close="forgotOpen = false" />

    <Dialog
      v-model:visible="deleteDialogOpen"
      modal
      header="Eliminar cuenta"
      :style="fluidDialogWidth(440)"
    >
      <p class="text-body-2 m-0 mb-3">
        Se borrarán tu perfil, candidaturas y CV del servidor. Esta acción no se puede deshacer.
      </p>
      <Message v-if="deleteError" severity="error" :closable="false" class="mb-3">
        {{ deleteError }}
      </Message>
      <div class="field-block">
        <label class="field-label" for="delete-email">
          Escribe tu email para confirmar: <strong>{{ auth.user?.email }}</strong>
        </label>
        <InputText id="delete-email" v-model="deleteConfirmEmail" class="w-full" autocomplete="off" />
      </div>
      <div class="flex align-items-center gap-2 mb-3">
        <Checkbox v-model="deleteAcknowledged" input-id="delete-ack" binary />
        <label for="delete-ack" class="text-body-2 cursor-pointer">
          Entiendo que se eliminarán todos mis datos
        </label>
      </div>
      <template #footer>
        <Button label="Cancelar" text @click="deleteDialogOpen = false" />
        <Button
          label="Eliminar definitivamente"
          severity="danger"
          :loading="deleteLoading"
          :disabled="!canDelete"
          @click="confirmDelete"
        />
      </template>
    </Dialog>
  </div>
</template>

<style scoped>
.settings-sections {
  max-width: 720px;
}

.settings-dl {
  margin: 0;
}

.settings-dl__row {
  display: flex;
  flex-wrap: wrap;
  gap: 0.25rem 1rem;
  padding: 0.5rem 0;
  border-bottom: 1px solid var(--jt-border);
}

.settings-dl__row:last-child {
  border-bottom: none;
}

.settings-dl dt {
  width: 10rem;
  flex-shrink: 0;
  font-size: 0.875rem;
  color: var(--jt-text-muted);
  margin: 0;
}

.settings-dl dd {
  margin: 0;
  font-size: 0.875rem;
  font-weight: 500;
}

.settings-pref-row {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 1rem;
}

.settings-divider {
  border: none;
  border-top: 1px solid var(--jt-border);
  margin: 1.25rem 0;
}

.settings-card--danger :deep(.p-card-title) {
  color: var(--jt-error);
}
</style>
