<script setup>
import { computed } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import JobLogo from '../components/JobLogo.vue'
import AppFooter from '../components/AppFooter.vue'
import { LEGAL_PAGES } from '../content/legalPages'

const route = useRoute()

const page = computed(() => LEGAL_PAGES[route.params.slug] ?? null)
</script>

<template>
  <div class="legal-page flex flex-column min-h-screen">
    <header class="legal-page__bar px-3 py-3">
      <RouterLink to="/welcome" class="legal-page__brand">
        <JobLogo :height="36" />
      </RouterLink>
    </header>

    <main class="legal-page__main flex-1">
      <template v-if="page">
        <p class="text-overline text-muted legal-page__updated">Actualizado: {{ page.updated }}</p>
        <h1 class="text-h3 jt-font-heading legal-page__title">{{ page.title }}</h1>

        <section
          v-for="(section, i) in page.sections"
          :key="i"
          class="legal-section"
        >
          <h2 class="legal-section__heading">{{ section.heading }}</h2>
          <p class="legal-section__body">{{ section.body }}</p>
        </section>
      </template>

      <div v-else class="legal-page__missing">
        <h1 class="text-h5 jt-font-heading">Página no encontrada</h1>
        <p class="text-muted">El documento legal que buscas no existe.</p>
        <RouterLink to="/welcome" class="auth-form__link">Volver al inicio</RouterLink>
      </div>
    </main>

    <AppFooter compact />
  </div>
</template>

<style scoped>
.legal-page {
  background: var(--jt-background);
  color: var(--jt-text);
}

.legal-page__bar {
  border-bottom: 1px solid var(--jt-border);
  background: var(--jt-surface);
}

.legal-page__brand {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  text-decoration: none;
  color: inherit;
}

.legal-page__main {
  max-width: 42rem;
  margin: 0 auto;
  padding: 2rem 1.5rem 3rem;
  width: 100%;
}

.legal-page__updated {
  margin: 0 0 0.5rem;
}

.legal-page__title {
  margin: 0 0 2rem;
  line-height: 1.25;
}

.legal-section {
  margin-bottom: 1.75rem;
}

.legal-section__heading {
  font-size: 1rem;
  font-weight: 600;
  margin: 0 0 0.5rem;
  color: var(--jt-text);
}

.legal-section__body {
  margin: 0;
  font-size: 0.9375rem;
  line-height: 1.65;
  color: var(--jt-text-muted);
}

.legal-page__missing {
  text-align: center;
  padding: 2rem 0;
}
</style>
