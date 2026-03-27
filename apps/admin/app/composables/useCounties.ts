// composables/useCounties.ts
import { ref, computed } from 'vue'
import { useApi } from './useApi'
import { z } from 'zod'

// Define the County type
export const CountySchema = z.object({
  id: z.number(),
  name: z.string(),
  code: z.string().nullable().optional(),
  country_code: z.string(),
  //country_id: z.string(),
  //created_at: z.null().optional(),
  //updated_at: z.null().optional()
})

export type County = z.infer<typeof CountySchema>

export const useCounties = () => {
  const { api } = useApi()

  // State
  const counties = ref<County[]>([])
  const isLoading = ref(false)
  const error = ref<Error | null>(null)

  // Get all counties with option to force refresh
  const fetchCounties = async (forceRefresh = false) => {
    // Return cached data if available and no force refresh
    if (counties.value.length > 0 && !forceRefresh) {
      return counties.value
    }

    isLoading.value = true
    error.value = null

    try {
      const response = await api('/counties?raw')
      const data = response.data as County[]

      // Validate the response data
      data.forEach((county) => {
        CountySchema.parse(county)
      })

      counties.value = data
      return data
    } catch (err) {
      error.value = err instanceof Error ? err : new Error(String(err))
      return []
    } finally {
      isLoading.value = false
    }
  }

  // Search counties by name (case-insensitive partial match)
  const searchCountiesByName = (searchTerm: string) => {
    if (!searchTerm) return counties.value

    const normalizedSearchTerm = searchTerm.toLowerCase().trim()
    return counties.value.filter((county) => county.name.toLowerCase().includes(normalizedSearchTerm))
  }

  // Get a county by ID
  const getCountyById = (id: number) => {
    return counties.value.find((county) => county.id === id) || null
  }

  // Get all counties as a computed property
  const allCounties = computed(() => counties.value)

  return {
    counties: allCounties,
    isLoading,
    error,
    fetchCounties,
    searchCountiesByName,
    getCountyById,
  }
}
