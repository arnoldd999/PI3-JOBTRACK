import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const authView = () => import('../views/AuthView.vue')

const APP_TITLE = 'JobTrack'

const router = createRouter({
  history: createWebHistory(),
  scrollBehavior() {
    return { top: 0 }
  },
  routes: [
    {
      path: '/welcome',
      name: 'welcome',
      component: () => import('../views/WelcomeView.vue'),
      meta: { guest: true, title: 'Inicio' },
    },
    {
      path: '/login',
      name: 'login',
      component: authView,
      meta: { guest: true, title: 'Iniciar sesión' },
    },
    {
      path: '/register',
      name: 'register',
      component: authView,
      meta: { guest: true, title: 'Registro' },
    },
    {
      path: '/legal/:slug',
      name: 'legal',
      component: () => import('../views/LegalView.vue'),
      meta: { title: 'Legal' },
    },
    {
      path: '/',
      component: () => import('../components/AppLayout.vue'),
      meta: { requiresAuth: true },
      children: [
        {
          path: '',
          name: 'home',
          component: () => import('../views/HomeView.vue'),
          meta: { title: 'Inicio' },
        },
        {
          path: 'kanban',
          name: 'kanban',
          component: () => import('../views/KanbanView.vue'),
          meta: { title: 'Kanban' },
        },
        {
          path: 'dashboard',
          name: 'dashboard',
          component: () => import('../views/DashboardView.vue'),
          meta: { title: 'Dashboard' },
        },
        {
          path: 'calendar',
          name: 'calendar',
          component: () => import('../views/CalendarView.vue'),
          meta: { title: 'Calendario' },
        },
        {
          path: 'inbox',
          name: 'inbox',
          component: () => import('../views/InboxView.vue'),
          meta: { title: 'Bandeja' },
        },
        {
          path: 'profile',
          name: 'profile',
          component: () => import('../views/ProfileView.vue'),
          meta: { title: 'Mi perfil' },
        },
        {
          path: 'settings',
          name: 'settings',
          component: () => import('../views/SettingsView.vue'),
          meta: { title: 'Ajustes' },
        },
      ],
    },
    {
      path: '/:pathMatch(.*)*',
      redirect: '/welcome',
    },
  ],
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()

  if (auth.token && !auth.user) {
    await auth.init()
  }

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return { name: 'login', query: { redirect: to.fullPath } }
  }

  if (to.meta.guest && auth.isAuthenticated) {
    return { name: 'home' }
  }

  return true
})

router.afterEach((to) => {
  const pageTitle = to.meta.title
  document.title = pageTitle ? `${pageTitle} — ${APP_TITLE}` : APP_TITLE
})

export default router
