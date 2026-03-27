<script setup lang="ts">
definePageMeta({
  layout: 'login',
})
</script>

<template>
  <div class="w-full max-w-md text-center">
    <div class="rounded-2xl border border-gray-100 bg-white p-8 shadow-xl">
      <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-amber-100">
        <svg class="h-8 w-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div>

      <h2 class="mb-2 text-xl font-bold text-gray-900">Jóváhagyásra vár</h2>
      <p class="mb-6 text-sm text-gray-500">
        Az irodád regisztrációja sikeresen beérkezett. A csapatunk hamarosan átnézi
        és jóváhagyja. Emailben értesítünk, amint aktiváltuk a fiókod.
      </p>

      <NuxtLink
        to="/login"
        class="inline-block rounded-lg bg-gray-100 px-6 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200"
      >
        Vissza a bejelentkezéshez
      </NuxtLink>
    </div>
  </div>
</template>
