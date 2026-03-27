<script setup lang="ts">
import type { NuxtError } from '#app'

defineProps<{
  error: NuxtError
}>()

useHead({
  htmlAttrs: {
    lang: 'hu',
  },
})

const handleError = () => clearError({ redirect: '/' })
</script>

<template>
  <div class="flex min-h-screen items-center justify-center bg-gray-100 dark:bg-gray-900">
    <div class="text-center">
      <h1 class="text-6xl font-bold text-gray-900 dark:text-white">{{ error.statusCode }}</h1>
      <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">
        {{ error.statusMessage || 'Az oldal nem található.' }}
      </p>
      <button
        class="mt-8 inline-flex items-center rounded-lg bg-blue-600 px-6 py-3 text-white hover:bg-blue-700"
        @click="handleError"
      >
        Vissza a főoldalra
      </button>
    </div>
  </div>
</template>
