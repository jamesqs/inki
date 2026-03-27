<template>
  <template v-if="isEnabled('favorites')">
    <div>
      <!-- Loading State -->
      <div v-if="loading" class="flex justify-center items-center py-16">
        <svg
          class="animate-spin h-12 w-12 text-blue-600"
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
        >
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          />
        </svg>
      </div>

      <!-- Empty State -->
      <div v-else-if="favoriteProperties.length === 0">
        <!-- No favorites message box -->
        <div
          class="bg-gray-50 rounded-2xl p-8 text-center min-h-[300px] flex flex-col items-center justify-center mb-8"
        >
          <div class="w-20 h-20 mx-auto mb-5 bg-white rounded-full flex items-center justify-center shadow-sm">
            <HeartIcon class="w-10 h-10 text-gray-400" />
          </div>
          <h2 class="text-xl font-bold text-gray-900 mb-2">Még nincsenek kedvenceid</h2>
          <p class="text-gray-600 mb-6 max-w-md">
            Kezdj el böngészni és add hozzá a kedvenc ingatlanaidat a szív ikonra kattintva!
          </p>
          <NuxtLink to="/ingatlanok">
            <InkiButton variant="primary"> Ingatlanok böngészése </InkiButton>
          </NuxtLink>
        </div>

        <!-- Suggested Properties -->
        <div v-if="suggestedProperties.length > 0">
          <h3 class="text-lg font-bold text-gray-900 mb-4">Ajánlott ingatlanok</h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <PropertyCard
              v-for="(property, index) in suggestedProperties"
              :key="property.id"
              :property="property"
              :position="index"
              context="suggestions"
            />
          </div>
        </div>
      </div>

      <!-- Favorites Grid/Table -->
      <div v-else>
        <!-- View Toggle -->
        <div class="flex items-center justify-between mb-6">
          <p class="text-gray-600">{{ favoriteProperties.length }} ingatlan</p>

          <div class="flex items-center gap-2 bg-gray-100 rounded-full p-1">
            <button
              :class="[
                'px-4 py-2 rounded-full text-sm font-medium transition-all',
                viewMode === 'grid' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900',
              ]"
              @click="viewMode = 'grid'"
            >
              <svg class="w-5 h-5 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"
                />
              </svg>
              Kártya nézet
            </button>
            <button
              :class="[
                'px-4 py-2 rounded-full text-sm font-medium transition-all',
                viewMode === 'compare' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900',
              ]"
              @click="viewMode = 'compare'"
            >
              <svg class="w-5 h-5 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"
                />
              </svg>
              Összehasonlítás
            </button>
          </div>
        </div>

        <!-- Grid View -->
        <div v-if="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <PropertyCard
            v-for="(property, index) in favoriteProperties"
            :key="property.id"
            :property="property"
            :position="index"
            context="favorites"
          />
        </div>

        <!-- Comparison Table View -->
        <PropertyComparisonTable v-else-if="viewMode === 'compare'" :properties="favoriteProperties" />
      </div>

      <!-- Error State -->
      <div v-if="error" class="bg-red-50 border-2 border-red-200 rounded-xl p-4 mb-6">
        <p class="text-sm text-red-700">{{ error }}</p>
      </div>
    </div>
  </template>
  <div v-else class="text-center py-20 text-gray-500">Ez a funkció jelenleg nem elérhető.</div>
</template>

<script setup lang="ts">
import { HeartIcon } from '@heroicons/vue/24/outline'
import PropertyComparisonTable from '~/components/Property/ComparisonTable.vue'

definePageMeta({
  layout: 'dashboard',
  middleware: 'auth',
})

const { isEnabled } = useFeatureFlags()

// Use favorites composable
const { getFavorites, removeFavorite } = useFavorites()

// Use API composable
const { fetchProperty, searchProperties } = useApi()

// State
const loading = ref(true)
const error = ref('')
interface FavoriteProperty {
  id: number
  slug?: string
  name: string
  price: number | string
  formatted_price?: string
  listing_type?: string
  photos?: Array<{ url: string; order?: number }>
  location?: { name: string }
  category?: { name: string }
  custom_attributes?: Record<string, string>
  attributes?: Array<{ id: string | number; name: string; pivot?: { value: string | number | boolean | null } }>
}

const favoriteProperties = ref<FavoriteProperty[]>([])
const suggestedProperties = ref<FavoriteProperty[]>([])
const viewMode = ref<'grid' | 'compare'>('grid')

// Load suggested properties
const loadSuggestions = async () => {
  try {
    const response = await searchProperties({ limit: 3 })
    if (response?.data) {
      suggestedProperties.value = response.data
    }
  } catch {
    // Suggestions failed to load - non-critical
  }
}

// Fetch favorite properties
const loadFavorites = async () => {
  loading.value = true
  error.value = ''

  try {
    const favoriteIds = getFavorites()

    if (favoriteIds.length === 0) {
      // Load suggestions when no favorites
      await loadSuggestions()
      loading.value = false
      return
    }

    // Fetch all favorite properties
    const propertyPromises = favoriteIds.map((id) => fetchProperty(id))
    const results = await Promise.allSettled(propertyPromises)

    // Filter out failed promises and extract successful property data
    const validProperties = results
      .filter((result, index) => {
        if (result.status === 'rejected') {
          // Remove this property ID from favorites since it no longer exists
          removeFavorite(favoriteIds[index])
          return false
        }
        return true
      })
      .map((result) => (result as PromiseFulfilledResult<FavoriteProperty>).value)
      .filter((p) => p !== null)

    // Transform custom_attributes to attributes format for comparison table
    for (const property of validProperties) {
      if (property.custom_attributes) {
        // Convert custom_attributes object to attributes array
        property.attributes = Object.entries(property.custom_attributes).map(([key, value]) => ({
          id: key,
          name: key,
          pivot: {
            value: value,
          },
        }))
      }
    }

    favoriteProperties.value = validProperties
  } catch (_err: unknown) {
    error.value = 'Nem sikerült betölteni a kedvenc ingatlanokat'
  } finally {
    loading.value = false
  }
}

// Load favorites on mount
onMounted(() => {
  loadFavorites()
})

// Watch for changes in favorites and reload
// This ensures the list updates when favorites are added/removed
const refreshInterval = setInterval(() => {
  const currentFavorites = getFavorites()
  const currentIds = favoriteProperties.value.map((p) => p.id)

  // Check if favorites have changed
  if (JSON.stringify(currentFavorites.sort()) !== JSON.stringify(currentIds.sort())) {
    loadFavorites()
  }
}, 2000)

// Clean up interval on unmount
onUnmounted(() => {
  clearInterval(refreshInterval)
})
</script>
