import ToastEventBus from 'primevue/toasteventbus'

function show({ severity = 'info', summary, detail = '', life = 3000 }) {
  ToastEventBus.emit('add', { severity, summary, detail, life })
}

export const jtToast = {
  success: (summary, detail) => show({ severity: 'success', summary, detail }),
  info: (summary, detail) => show({ severity: 'info', summary, detail }),
  warn: (summary, detail) => show({ severity: 'warn', summary, detail }),
  error: (summary, detail) => show({ severity: 'error', summary, detail, life: 5000 }),
}
