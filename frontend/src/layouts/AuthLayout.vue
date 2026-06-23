<script setup>
import JobLogo from '../components/JobLogo.vue'
import AppFooter from '../components/AppFooter.vue'
import heroImage from '../assets/kanban.png'

const features = [
  { icon: 'pi pi-link', text: 'Importa ofertas de LinkedIn e Indeed' },
  { icon: 'pi pi-th-large', text: 'Kanban de 5 estados con drag & drop' },
  { icon: 'pi pi-sparkles', text: 'Comparador según tu perfil' },
]
</script>

<template>
  <div class="auth-split">
    <div class="auth-split__body">
      <div class="auth-split__marketing-mobile md:hidden">
        <RouterLink to="/welcome" class="auth-split__brand-mobile">
          <JobLogo :height="36" />
        </RouterLink>
        <p class="text-h6 font-bold mb-1 mt-3 jt-font-heading">Menos lío, más entrevistas</p>
        <p class="text-body-2 text-muted mb-0">
          Kanban + import URL + comparador para tu búsqueda de empleo.
        </p>
      </div>

      <aside class="auth-split__marketing hidden md:flex">
        <div class="auth-split__marketing-inner">
          <RouterLink to="/welcome" class="auth-split__brand text-decoration-none mb-5 inline-block">
            <JobLogo variant="dark" :height="44" />
          </RouterLink>

          <h1 class="text-h3 font-bold text-white mb-3 jt-font-heading">
            Menos lío,<br />más entrevistas
          </h1>
          <p class="text-body-1 text-white mb-5" style="opacity: 0.9">
            Centraliza candidaturas, importa ofertas en un clic y prioriza dónde aplicar.
          </p>

          <ul class="auth-split__bullets mb-5">
            <li v-for="(f, i) in features" :key="i" class="flex align-items-center gap-2 mb-2">
              <i :class="f.icon" class="text-white" />
              <span class="text-body-2 text-white">{{ f.text }}</span>
            </li>
          </ul>

          <div class="jt-hero-preview jt-hero-preview--compact">
            <div class="jt-hero-preview__ken">
              <img
                :src="heroImage"
                alt="Vista previa JobTrack"
                class="jt-hero-preview__img"
              />
            </div>
          </div>
          <p class="text-caption text-white mt-2 mb-0" style="opacity: 0.7">
            Organiza tu búsqueda como un CRM de candidaturas
          </p>
        </div>
      </aside>

      <main class="auth-split__form">
        <div class="auth-split__form-inner">
          <slot />
        </div>
      </main>
    </div>

    <AppFooter compact />
  </div>
</template>

<style scoped>
.text-white {
  color: #fff;
}
.text-decoration-none {
  text-decoration: none;
  color: inherit;
}
</style>
