<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import Toolbar from 'primevue/toolbar'
import Avatar from 'primevue/avatar'
import Menu from 'primevue/menu'
import Badge from 'primevue/badge'
import { useAuthStore } from '../stores/auth'
import { useInboxStore } from '../stores/inbox'
import JobLogo from './JobLogo.vue'
import ApplicationSearchBar from './ApplicationSearchBar.vue'
import MobileNavDrawer from './MobileNavDrawer.vue'

const auth = useAuthStore()
const inbox = useInboxStore()
const router = useRouter()
const route = useRoute()
const userMenu = ref()
const mobileNavOpen = ref(false)

const inboxAriaLabel = computed(() => {
  const n = inbox.unreadCount
  return n > 0 ? `Bandeja, ${n} sin leer` : 'Bandeja'
})

const userInitials = computed(() => {
  const email = auth.user?.email || ''
  return email.slice(0, 2).toUpperCase() || 'JT'
})

const userMenuItems = [
  {
    label: 'Mi perfil',
    icon: 'pi pi-user',
    command: () => router.push({ name: 'profile' }),
  },
  {
    label: 'Ajustes',
    icon: 'pi pi-cog',
    command: () => router.push({ name: 'settings' }),
  },
  { separator: true },
  {
    label: 'Cerrar sesión',
    icon: 'pi pi-sign-out',
    command: () => logout(),
  },
]

onMounted(() => {
  inbox.refresh().catch(() => {})
})

function toggleUserMenu(event) {
  userMenu.value.toggle(event)
}

function logout() {
  auth.logout()
  router.push({ name: 'welcome' })
}
</script>

<template>
  <div class="app-shell">
    <a href="#main-content" class="skip-link">Saltar al contenido</a>
    <Toolbar class="app-toolbar">
      <template #start>
        <button
          type="button"
          class="app-menu-trigger sm:hidden"
          aria-label="Abrir menú"
          @click="mobileNavOpen = true"
        >
          <i class="pi pi-bars text-xl" />
        </button>
        <RouterLink :to="{ name: 'home' }" class="flex align-items-center text-decoration-none" style="color: inherit">
          <JobLogo :height="36" class="hidden sm:block" />
          <JobLogo mark-only :height="34" class="sm:hidden" />
        </RouterLink>
        <nav class="app-nav-desktop hidden sm:flex" aria-label="Navegación principal">
          <RouterLink
            :to="{ name: 'home' }"
            class="app-nav-link"
            exact-active-class="router-link-active"
            :aria-current="route.name === 'home' ? 'page' : undefined"
          >
            Inicio
          </RouterLink>
          <RouterLink
            :to="{ name: 'kanban' }"
            class="app-nav-link"
            :aria-current="route.name === 'kanban' ? 'page' : undefined"
          >
            Kanban
          </RouterLink>
          <RouterLink
            :to="{ name: 'calendar' }"
            class="app-nav-link"
            :aria-current="route.name === 'calendar' ? 'page' : undefined"
          >
            Calendario
          </RouterLink>
          <RouterLink
            :to="{ name: 'inbox' }"
            class="app-nav-link"
            :aria-current="route.name === 'inbox' ? 'page' : undefined"
          >
            Bandeja
          </RouterLink>
          <RouterLink
            :to="{ name: 'dashboard' }"
            class="app-nav-link"
            :aria-current="route.name === 'dashboard' ? 'page' : undefined"
          >
            Dashboard
          </RouterLink>
          <RouterLink
            :to="{ name: 'profile' }"
            class="app-nav-link"
            :aria-current="route.name === 'profile' ? 'page' : undefined"
          >
            Mi perfil
          </RouterLink>
        </nav>
      </template>
      <template #center>
        <div class="app-toolbar-search hidden sm:block">
          <ApplicationSearchBar />
        </div>
      </template>
      <template #end>
        <RouterLink :to="{ name: 'inbox' }" class="app-inbox-link" :aria-label="inboxAriaLabel">
          <i class="pi pi-inbox text-xl" aria-hidden="true" />
          <Badge v-if="inbox.unreadCount > 0" :value="inbox.unreadCount" severity="danger" />
        </RouterLink>
        <button
          type="button"
          class="app-user-trigger"
          aria-label="Menú de usuario"
          aria-haspopup="true"
          aria-controls="user_menu"
          @click="toggleUserMenu"
        >
          <Avatar :label="userInitials" class="jt-avatar jt-avatar--sm" shape="circle" />
          <span class="text-body-2 text-muted hidden md:inline">{{ auth.user?.email }}</span>
          <i class="pi pi-chevron-down text-muted hidden md:inline text-xs" />
        </button>
        <Menu id="user_menu" ref="userMenu" :model="userMenuItems" popup />
      </template>
    </Toolbar>

    <main id="main-content" class="app-main" tabindex="-1">
      <div class="app-container">
        <RouterView v-slot="{ Component, route }">
          <Transition name="jt-page" mode="out-in">
            <component :is="Component" :key="route.path" />
          </Transition>
        </RouterView>
      </div>
    </main>

    <nav class="app-bottom-nav sm:hidden" aria-label="Navegación móvil">
      <RouterLink
        :to="{ name: 'home' }"
        class="app-bottom-link"
        exact-active-class="router-link-active"
        :aria-current="route.name === 'home' ? 'page' : undefined"
      >
        <i class="pi pi-home" aria-hidden="true" />
        Inicio
      </RouterLink>
      <RouterLink
        :to="{ name: 'kanban' }"
        class="app-bottom-link"
        :aria-current="route.name === 'kanban' ? 'page' : undefined"
      >
        <i class="pi pi-th-large" aria-hidden="true" />
        Kanban
      </RouterLink>
      <RouterLink
        :to="{ name: 'inbox' }"
        class="app-bottom-link app-bottom-link--badge"
        :aria-current="route.name === 'inbox' ? 'page' : undefined"
        :aria-label="inboxAriaLabel"
      >
        <span class="app-bottom-badge-wrap">
          <i class="pi pi-inbox" aria-hidden="true" />
          <span v-if="inbox.unreadCount > 0" class="app-bottom-badge">{{ inbox.unreadCount }}</span>
        </span>
        Bandeja
      </RouterLink>
      <RouterLink
        :to="{ name: 'profile' }"
        class="app-bottom-link"
        :aria-current="route.name === 'profile' ? 'page' : undefined"
      >
        <i class="pi pi-user" aria-hidden="true" />
        Perfil
      </RouterLink>
    </nav>

    <MobileNavDrawer v-model:visible="mobileNavOpen" />
  </div>
</template>

<style scoped>
.app-menu-trigger {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 2.5rem;
  height: 2.5rem;
  margin-right: 0.25rem;
  border: none;
  border-radius: 8px;
  background: transparent;
  color: var(--jt-text-muted);
  cursor: pointer;
}

.app-menu-trigger:hover {
  background: var(--jt-primary-subtle);
  color: var(--jt-primary);
}

.app-toolbar-search {
  width: 100%;
  max-width: 280px;
}

.app-inbox-link {
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 2.25rem;
  height: 2.25rem;
  margin-right: 0.25rem;
  border-radius: 8px;
  color: var(--jt-text-muted);
  text-decoration: none;
}

.app-inbox-link:hover {
  background: var(--jt-primary-subtle);
  color: var(--jt-primary);
}

.app-inbox-link :deep(.p-badge) {
  position: absolute;
  top: -2px;
  right: -4px;
  min-width: 1rem;
  height: 1rem;
  line-height: 1rem;
  font-size: 0.625rem;
}

.app-bottom-badge-wrap {
  position: relative;
  display: inline-flex;
}

.app-bottom-badge {
  position: absolute;
  top: -4px;
  right: -8px;
  min-width: 1rem;
  height: 1rem;
  padding: 0 0.2rem;
  border-radius: 999px;
  background: var(--jt-error);
  color: #fff;
  font-size: 0.5625rem;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
}

.app-user-trigger {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.25rem 0.5rem;
  border: none;
  background: transparent;
  border-radius: 8px;
  cursor: pointer;
  color: inherit;
  font: inherit;
}

.app-user-trigger:hover {
  background: var(--jt-primary-subtle);
}

.jt-avatar--sm {
  width: 1.75rem !important;
  height: 1.75rem !important;
  font-size: 0.625rem !important;
}

@media (max-width: 575px) {
  .app-toolbar :deep(.p-toolbar) {
    padding: 0.5rem 0.75rem;
  }
}
</style>
