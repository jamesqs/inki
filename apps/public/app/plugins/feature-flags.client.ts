import { defineNuxtPlugin } from 'nuxt/app'

export default defineNuxtPlugin(async () => {
  const { loadFlags } = useFeatureFlags()

  try {
    await loadFlags()
  } catch {
    // Silently ignore — flags default to disabled
  }
})
