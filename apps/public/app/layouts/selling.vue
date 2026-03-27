<template>
  <main>
    <slot />
  </main>

  <!-- Mobile Menu - Outside of any z-index context -->
  <MobileMenu />
</template>

<script setup>
import { onMounted } from 'vue'

onMounted(async () => {})
</script>
