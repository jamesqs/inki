import { defineNuxtPlugin } from 'nuxt/app'

export default defineNuxtPlugin(async () => {
  // Preload categories when the app starts
  const { loadCategories } = useCategories()

  try {
    await loadCategories()
  } catch {
    // Silently ignore - categories will be loaded on demand
  }
})
