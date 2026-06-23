<script setup>
import Toolbar from 'primevue/toolbar'
import Button from 'primevue/button'
import Avatar from 'primevue/avatar'
import Tag from 'primevue/tag'
import Card from 'primevue/card'
import heroImage from '../assets/kanban.png'
import JobLogo from '../components/JobLogo.vue'
import AppFooter from '../components/AppFooter.vue'

const features = [
  { icon: 'pi pi-link', text: 'Importa ofertas con URL' },
  { icon: 'pi pi-th-large', text: 'Kanban de 5 estados' },
  { icon: 'pi pi-sparkles', text: 'Comparador IA personalizado' },
]

const steps = [
  { title: 'Regístrate', text: 'Cuenta en segundos. Configura tu perfil y objetivos.' },
  { title: 'Importa ofertas', text: 'Pega la URL de la oferta. JobTrack extrae título, empresa y skills.' },
  { title: 'Organiza y compara', text: 'Arrastra tarjetas en el kanban y usa el comparador IA.' },
]
</script>

<template>
  <div class="welcome-page flex flex-column min-h-screen">
    <Toolbar class="welcome-page__bar px-3">
      <template #start>
        <RouterLink to="/welcome" class="flex align-items-center text-decoration-none" style="color: inherit">
          <JobLogo :height="40" />
        </RouterLink>
      </template>
      <template #end>
        <RouterLink :to="{ name: 'login' }" class="mr-2">
          <Button label="Iniciar sesión" text />
        </RouterLink>
        <RouterLink :to="{ name: 'register' }">
          <Button label="Empezar gratis" />
        </RouterLink>
      </template>
    </Toolbar>

    <div class="px-4 py-6 md:py-8 max-w-screen-xl mx-auto">
      <div class="grid align-items-center">
        <div class="col-12 md:col-6 welcome-hero">
          <Tag value="Kanban + IA para candidatos" severity="info" class="mb-4" />
          <h1 class="text-h3 md:text-4xl font-bold mb-4 line-height-3 jt-font-heading">
            Menos caos,<br />más entrevistas
          </h1>
          <p class="text-h6 text-muted font-normal mb-5 line-height-3">
            Centraliza tu búsqueda de empleo, importa ofertas de LinkedIn e Indeed y prioriza
            dónde aplicar con ayuda de IA.
          </p>

          <div class="flex flex-wrap gap-3 mb-5">
            <RouterLink :to="{ name: 'register' }">
              <Button label="Crear cuenta gratis" size="large" />
            </RouterLink>
            <RouterLink :to="{ name: 'login' }">
              <Button label="Ya tengo cuenta" size="large" outlined />
            </RouterLink>
          </div>

          <div class="flex flex-column gap-2">
            <div
              v-for="(f, i) in features"
              :key="i"
              class="welcome-feature flex align-items-center gap-2 text-body-1 text-muted"
              :style="{ '--jt-stagger': i }"
            >
              <i :class="f.icon" style="color: var(--jt-primary)" />
              {{ f.text }}
            </div>
          </div>
        </div>
        <div class="col-12 md:col-6 mt-5 md:mt-0 welcome-hero__image">
          <div class="jt-hero-preview jt-hero-preview--welcome">
            <div class="jt-hero-preview__ken">
              <img
                :src="heroImage"
                alt="JobTrack preview"
                class="jt-hero-preview__img"
              />
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="px-4 pb-8 max-w-screen-xl mx-auto">
      <TransitionGroup name="jt-list" tag="div" class="grid" appear>
        <div v-for="(step, i) in steps" :key="step.title" class="col-12 md:col-4" :style="{ '--jt-stagger': i }">
          <Card class="h-full jt-card-interactive">
            <template #content>
              <Avatar :label="String(i + 1)" class="jt-avatar mb-3" shape="circle" />
              <h3 class="text-h6 mb-2 jt-font-heading">{{ step.title }}</h3>
              <p class="text-muted m-0">{{ step.text }}</p>
            </template>
          </Card>
        </div>
      </TransitionGroup>
    </div>

    <AppFooter />
  </div>
</template>

<style scoped>
.md\:text-4xl {
  font-size: 2.5rem;
}
.line-height-3 {
  line-height: 1.4;
}

.welcome-hero {
  animation: welcome-fade-up 0.5s var(--jt-ease, ease) both;
}

.welcome-feature {
  animation: welcome-fade-up 0.4s var(--jt-ease, ease) both;
  animation-delay: calc(0.2s + var(--jt-stagger, 0) * var(--jt-stagger-step, 40ms));
}

@keyframes welcome-fade-up {
  from {
    opacity: 0;
    transform: translateY(12px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@media (prefers-reduced-motion: reduce) {
  .welcome-hero,
  .welcome-feature {
    animation: none;
  }
}
</style>
