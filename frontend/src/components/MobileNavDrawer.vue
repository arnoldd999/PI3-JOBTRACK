<script setup>
import { useRouter } from 'vue-router'
import Drawer from 'primevue/drawer'
import ApplicationSearchBar from './ApplicationSearchBar.vue'

defineProps({
  visible: { type: Boolean, default: false },
})

const emit = defineEmits(['update:visible'])

const router = useRouter()

const navItems = [
  { name: 'calendar', label: 'Calendario', icon: 'pi pi-calendar', to: { name: 'calendar' } },
  { name: 'dashboard', label: 'Dashboard', icon: 'pi pi-chart-bar', to: { name: 'dashboard' } },
  { name: 'settings', label: 'Ajustes', icon: 'pi pi-cog', to: { name: 'settings' } },
]

function close() {
  emit('update:visible', false)
}

function go(to) {
  close()
  router.push(to)
}

function onSearched() {
  close()
}
</script>

<template>
  <Drawer
    :visible="visible"
    position="left"
    header="Menú"
    class="mobile-nav-drawer"
    @update:visible="emit('update:visible', $event)"
  >
    <div class="mobile-nav-drawer__search">
      <p class="mobile-nav-drawer__label">Buscar candidaturas</p>
      <ApplicationSearchBar full-width @searched="onSearched" />
    </div>

    <nav class="mobile-nav-drawer__links" aria-label="Navegación adicional">
      <button
        v-for="item in navItems"
        :key="item.name"
        type="button"
        class="mobile-nav-drawer__link"
        @click="go(item.to)"
      >
        <i :class="item.icon" />
        <span>{{ item.label }}</span>
        <i class="pi pi-chevron-right mobile-nav-drawer__chevron" />
      </button>
    </nav>
  </Drawer>
</template>

<style scoped>
.mobile-nav-drawer__search {
  margin-bottom: 1.25rem;
}

.mobile-nav-drawer__label {
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  color: var(--jt-text-muted);
  margin: 0 0 0.5rem;
}

.mobile-nav-drawer__links {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.mobile-nav-drawer__link {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  width: 100%;
  padding: 0.875rem 0.75rem;
  border: none;
  border-radius: var(--jt-radius-md);
  background: transparent;
  color: var(--jt-text);
  font: inherit;
  font-size: 1rem;
  font-weight: 500;
  text-align: left;
  cursor: pointer;
  min-height: 3rem;
}

.mobile-nav-drawer__link:hover {
  background: var(--jt-primary-subtle);
  color: var(--jt-primary);
}

.mobile-nav-drawer__link i:first-child {
  font-size: 1.125rem;
  width: 1.5rem;
  text-align: center;
  color: var(--jt-primary);
}

.mobile-nav-drawer__chevron {
  margin-left: auto;
  font-size: 0.75rem;
  color: var(--jt-text-muted);
}
</style>
