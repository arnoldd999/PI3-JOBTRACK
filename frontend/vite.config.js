import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
  plugins: [vue()],
  server: {
    allowedHosts: ['jailhouse-tightwad-ravine.ngrok-free.app'],
  },
})

