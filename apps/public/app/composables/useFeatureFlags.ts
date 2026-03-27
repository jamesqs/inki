/**
 * Feature Flags Composable
 * Fetches enabled feature flags from the API and provides a simple isEnabled() check.
 * Flags are cached in memory after the first load.
 */

const flags = ref<string[]>([])
const flagsLoading = ref(false)
const flagsLoaded = ref(false)

export function useFeatureFlags() {
  const config = useRuntimeConfig()
  const apiUrl = config.public.apiUrl as string

  const loadFlags = async () => {
    if (flagsLoaded.value || flagsLoading.value) return flags.value
    flagsLoading.value = true
    try {
      const response = await $fetch<{ data: string[] }>(`${apiUrl}/public/v1/feature-flags`)
      flags.value = Array.isArray(response) ? response : response.data || []
      flagsLoaded.value = true
    } catch {
      // Silently fail — flags default to disabled
    } finally {
      flagsLoading.value = false
    }
    return flags.value
  }

  const isEnabled = (key: string): boolean => {
    return flags.value.includes(key)
  }

  return {
    flags: readonly(flags),
    flagsLoading: readonly(flagsLoading),
    loadFlags,
    isEnabled,
  }
}
