<script setup>
import GoogleSignInButton from './GoogleSignInButton.vue'

defineEmits(['google-credential', 'google-error'])
</script>

<template>
  <div class="auth-social mb-4">
    <GoogleSignInButton
      @credential="(c) => $emit('google-credential', c)"
      @error="(e) => $emit('google-error', e)"
    />

    <div class="auth-social__divider my-4">
      <span>o continúa con email</span>
    </div>
  </div>
</template>

<style scoped>
.auth-social__divider {
  display: flex;
  align-items: center;
  gap: 1rem;
  color: var(--jt-text-muted);
  font-size: 0.8125rem;
}

.auth-social__divider::before,
.auth-social__divider::after {
  content: '';
  flex: 1;
  height: 1px;
  background: var(--jt-border);
}
</style>
