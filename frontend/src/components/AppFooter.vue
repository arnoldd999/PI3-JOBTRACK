<script setup>
import JobLogo from './JobLogo.vue'

defineProps({
  compact: { type: Boolean, default: false },
})

const year = new Date().getFullYear()

const columns = [
  {
    title: 'Producto',
    links: [
      { label: 'Cómo funciona', to: '/welcome' },
      { label: 'Crear cuenta', to: { name: 'register' } },
      { label: 'Iniciar sesión', to: { name: 'login' } },
    ],
  },
  {
    title: 'Legal',
    links: [
      { label: 'Privacidad', to: { name: 'legal', params: { slug: 'privacidad' } } },
      { label: 'Términos de uso', to: { name: 'legal', params: { slug: 'terminos' } } },
      { label: 'Cookies', to: { name: 'legal', params: { slug: 'cookies' } } },
      { label: 'Aviso legal', to: { name: 'legal', params: { slug: 'aviso-legal' } } },
    ],
  },
  {
    title: 'Contacto',
    links: [
      { label: 'hola@jobtrack.app', href: 'mailto:hola@jobtrack.app' },
      { label: 'Madrid, España', href: null },
    ],
  },
]
</script>

<template>
  <footer class="app-footer" :class="{ 'app-footer--compact': compact }">
    <div class="app-footer__inner">
      <div class="app-footer__top">
        <div class="app-footer__brand-block">
          <div class="app-footer__brand">
            <JobLogo :height="34" />
            <span class="app-footer__tagline">Tu búsqueda de empleo, en un solo sitio</span>
          </div>
          <p class="app-footer__blurb">
            Importa ofertas, organízalas en kanban y prioriza con ayuda de IA.
            Hecho para candidatos que quieren menos caos y más entrevistas.
          </p>
        </div>

        <div class="app-footer__columns">
          <div v-for="col in columns" :key="col.title" class="app-footer__col">
            <h3 class="app-footer__col-title">{{ col.title }}</h3>
            <ul class="app-footer__col-list">
              <li v-for="(link, i) in col.links" :key="i">
                <RouterLink
                  v-if="link.to"
                  :to="link.to"
                  class="app-footer__link"
                >
                  {{ link.label }}
                </RouterLink>
                <a
                  v-else-if="link.href"
                  :href="link.href"
                  class="app-footer__link"
                >
                  {{ link.label }}
                </a>
                <span v-else class="app-footer__text">{{ link.label }}</span>
              </li>
            </ul>
          </div>
        </div>
      </div>

      <div class="app-footer__bottom">
        <p class="app-footer__copy">
          © {{ year }} JobTrack. Proyecto académico DAW — uso demostrativo.
        </p>
        <p class="app-footer__meta">
          Los datos de tu cuenta son tuyos: exporta o elimínalos cuando quieras desde Ajustes.
        </p>
      </div>
    </div>
  </footer>
</template>

<style scoped>
.app-footer {
  border-top: 1px solid var(--jt-border);
  background: var(--jt-surface);
  margin-top: auto;
}

.app-footer--compact {
  flex-shrink: 0;
  margin-top: 0;
}

.app-footer__inner {
  max-width: 72rem;
  margin: 0 auto;
  padding: 2.5rem 1.5rem 1.5rem;
}

.app-footer__top {
  display: grid;
  gap: 2rem;
  margin-bottom: 2rem;
}

@media (min-width: 768px) {
  .app-footer__top {
    grid-template-columns: 1fr 1.4fr;
    gap: 3rem;
  }
}

.app-footer__brand-block {
  max-width: 22rem;
}

.app-footer__logo {
  font-size: 1.25rem;
  font-weight: 600;
  color: var(--jt-text);
  display: block;
}

.app-footer__tagline {
  display: block;
  font-size: 0.8125rem;
  color: var(--jt-primary);
  font-weight: 600;
  margin-top: 0.25rem;
}

.app-footer__blurb {
  margin: 0.75rem 0 0;
  font-size: 0.875rem;
  line-height: 1.55;
  color: var(--jt-text-muted);
}

.app-footer__columns {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.5rem 2rem;
}

@media (min-width: 576px) {
  .app-footer__columns {
    grid-template-columns: repeat(3, 1fr);
  }
}

.app-footer__col-title {
  font-size: 0.6875rem;
  font-weight: 600;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: var(--jt-text);
  margin: 0 0 0.75rem;
}

.app-footer__col-list {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.app-footer__link {
  font-size: 0.875rem;
  color: var(--jt-text-muted);
  text-decoration: none;
  transition: color 0.15s ease;
}

.app-footer__link:hover {
  color: var(--jt-primary);
}

.app-footer__text {
  font-size: 0.875rem;
  color: var(--jt-text-muted);
}

.app-footer__bottom {
  padding-top: 1.25rem;
  border-top: 1px solid var(--jt-border);
  text-align: center;
}

.app-footer__copy {
  margin: 0 0 0.35rem;
  font-size: 0.75rem;
  color: var(--jt-text-muted);
}

.app-footer__meta {
  margin: 0;
  font-size: 0.6875rem;
  color: var(--jt-text-muted);
  opacity: 0.85;
}
</style>
