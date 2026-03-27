<template>
  <div class="px-2 md:px-4 lg:px-6 xl:px-8 bg-white">
    <AppHeader />

    <main class="">
      <slot />
    </main>
  </div>

  <AppFooter />

  <!-- Mobile Menu - Outside of any z-index context -->
  <MobileMenu />

  <!-- Toast Notifications -->
  <Toast />

  <!-- Bug Report Floating Button -->
  <button
    class="fixed bottom-6 right-6 z-40 w-12 h-12 bg-gray-800 hover:bg-gray-900 text-white rounded-full shadow-lg hover:shadow-xl transition-all duration-200 flex items-center justify-center group"
    title="Hiba bejelentése"
    @click="showBugReportModal = true"
  >
    <BugAntIcon class="w-5 h-5 group-hover:scale-110 transition-transform" />
  </button>

  <!-- Bug Report Modal -->
  <BugReportModal v-model="showBugReportModal" />
</template>

<script setup>
import { ref } from 'vue'
import { BugAntIcon } from '@heroicons/vue/24/outline'

const showBugReportModal = ref(false)
</script>
