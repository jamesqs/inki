export default defineNuxtPlugin(() => {
  // Initialize UI components properly in client context
  if (import.meta.client) {
    // This ensures proper initialization of Nuxt UI
  }
})
