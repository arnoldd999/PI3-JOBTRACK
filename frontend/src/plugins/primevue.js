import PrimeVue from 'primevue/config'
import Aura from '@primevue/themes/aura'
import { definePreset } from '@primevue/themes'

const JobTrackPreset = definePreset(Aura, {
  semantic: {
    primary: {
      50: '#eef4f1',
      100: '#d5e6de',
      200: '#adcfc1',
      300: '#7fb09c',
      400: '#4f8f76',
      500: '#2d5a4a',
      600: '#1f4035',
      700: '#1a352c',
      800: '#152b24',
      900: '#11241e',
      950: '#0a1612',
    },
  },
})

export default {
  install(app) {
    app.use(PrimeVue, {
      theme: {
        preset: JobTrackPreset,
        options: {
          darkModeSelector: '.dark',
        },
      },
      ripple: true,
    })
  },
}
