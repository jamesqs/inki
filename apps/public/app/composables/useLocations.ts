import { ref, computed, readonly } from 'vue'
import type { Location } from '~/types'
import { useApi } from './useApi'

export const useLocations = () => {
  const locations = ref<Location[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)
  const searchQuery = ref('')
  const searchTimeout = ref<NodeJS.Timeout | null>(null)

  const { fetchLocations, searchLocations } = useApi()

  const locationOptions = computed(() =>
    locations.value
      .sort((a, b) => b.importance - a.importance)
      .map((location) => ({
        label: location.name,
        value: location.slug,
        id: location.id,
        importance: location.importance,
      }))
  )

  const loadLocations = async () => {
    if (locations.value.length > 0) return

    loading.value = true
    error.value = null

    try {
      const response = await fetchLocations()
      locations.value = Array.isArray(response) ? response : response.data || []
    } catch (_err) {
      error.value = 'Failed to load locations'
    } finally {
      loading.value = false
    }
  }

  const searchLocationsImmediate = async (query: string) => {
    searchQuery.value = query

    if (!query || query.length < 2) {
      locations.value = []
      return
    }

    loading.value = true
    error.value = null

    try {
      const response = await searchLocations(query)
      locations.value = Array.isArray(response) ? response : response.data || []
    } catch (_err) {
      error.value = 'Failed to search locations'
      locations.value = []
    } finally {
      loading.value = false
    }
  }

  const searchLocationsDebounced = async (query: string) => {
    if (searchTimeout.value) {
      clearTimeout(searchTimeout.value)
    }

    searchQuery.value = query

    if (!query || query.length < 2) {
      locations.value = []
      return
    }

    searchTimeout.value = setTimeout(async () => {
      await searchLocationsImmediate(query)
    }, 300)
  }

  return {
    locations: readonly(locations),
    locationOptions: readonly(locationOptions),
    loading: readonly(loading),
    error: readonly(error),
    searchQuery: readonly(searchQuery),
    loadLocations,
    searchLocationsDebounced,
    searchLocationsImmediate,
  }
}
