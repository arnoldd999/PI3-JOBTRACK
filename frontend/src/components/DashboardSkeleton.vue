<script setup>
import Skeleton from 'primevue/skeleton'
</script>

<template>
  <div aria-hidden="true">
    <div class="grid mb-5">
      <div v-for="n in 3" :key="n" class="col-12 sm:col-6 md:col-4">
        <Skeleton height="5.5rem" border-radius="var(--jt-radius-md)" />
      </div>
    </div>
    <div class="grid">
      <div class="col-12 md:col-7">
        <Skeleton height="16rem" border-radius="var(--jt-radius-md)" class="mb-4" />
      </div>
      <div class="col-12 md:col-5">
        <Skeleton height="10rem" border-radius="var(--jt-radius-md)" class="mb-4" />
        <Skeleton height="10rem" border-radius="var(--jt-radius-md)" />
      </div>
    </div>
  </div>
</template>
