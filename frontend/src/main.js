import { createApp } from 'vue'
import { createPinia } from 'pinia'
import ToastService from 'primevue/toastservice'
import App from './App.vue'
import router from './router'
import primevue from './plugins/primevue'
import { initTheme } from './utils/theme'
import 'primeicons/primeicons.css'
import 'primeflex/primeflex.css'
import './style.css'
import './styles/motion.css'

initTheme()

const app = createApp(App)
app.use(createPinia())
app.use(router)
app.use(primevue)
app.use(ToastService)
app.mount('#app')
