<template>
  <div class="w-full bg-gray-100 rounded-2xl p-4 lg:p-6 mb-6">
    <!-- Mobile Layout -->
    <div class="lg:hidden space-y-4">
      <!-- Listing Type Toggle -->
      <div class="flex bg-white rounded-xl p-1 shadow-sm">
        <button
          :class="[
            'flex-1 py-3 px-4 rounded-lg font-semibold text-sm transition-all',
            searchForm.listingType === 'sale' ? 'bg-primary text-white shadow-md' : 'text-gray-600 hover:text-gray-900',
          ]"
          @click="setListingType('sale')"
        >
          Eladó
        </button>
        <button
          :class="[
            'flex-1 py-3 px-4 rounded-lg font-semibold text-sm transition-all',
            searchForm.listingType === 'rent' ? 'bg-primary text-white shadow-md' : 'text-gray-600 hover:text-gray-900',
          ]"
          @click="setListingType('rent')"
        >
          Kiadó
        </button>
      </div>

      <!-- Property Type -->
      <CategorySelector
        v-model="selectedCategory"
        placeholder="Ingatlan típusa"
        custom-classes="bg-white border-0 shadow-sm"
      />

      <!-- Location -->
      <LocationSelector
        v-model="selectedLocationBadges"
        placeholder="Helyszín"
        selection="compact"
        custom-classes="bg-white border-0 shadow-sm text-black"
        @update:model-value="handleLocationSelection"
      />

      <!-- Price Range - One Row -->
      <div class="flex gap-2">
        <div class="flex-1 relative">
          <input
            v-model="searchForm.priceMin"
            type="number"
            inputmode="numeric"
            placeholder="Ár min"
            class="w-full pl-4 pr-12 py-3 rounded-xl bg-white shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 placeholder:text-gray-400"
          />
          <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 font-medium">{{
            priceUnit
          }}</span>
        </div>
        <div class="flex items-center text-gray-300">—</div>
        <div class="flex-1 relative">
          <input
            v-model="searchForm.priceMax"
            type="number"
            inputmode="numeric"
            placeholder="Ár max"
            class="w-full pl-4 pr-12 py-3 rounded-xl bg-white shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 placeholder:text-gray-400"
          />
          <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 font-medium">{{
            priceUnit
          }}</span>
        </div>
      </div>

      <!-- Search Buttons Row -->
      <div class="flex gap-2">
        <button
          class="flex-1 py-4 bg-gray-900 hover:bg-gray-800 text-white rounded-xl font-semibold text-base flex items-center justify-center gap-2 shadow-lg transition-all active:scale-[0.98]"
          @click="handleSearch"
        >
          <MagnifyingGlassIcon class="w-5 h-5" />
          Keresés
        </button>
        <button
          class="flex-shrink-0 py-4 px-5 bg-violet-600 hover:bg-violet-700 text-white rounded-xl font-semibold text-base flex items-center justify-center gap-2 shadow-lg transition-all active:scale-[0.98]"
          @click="showAISearch = true"
        >
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
            />
          </svg>
          AI
        </button>
      </div>

      <!-- Bottom row: Checkbox + Advanced -->
      <div class="flex items-center justify-between">
        <label class="flex items-center gap-2 cursor-pointer select-none">
          <input
            v-model="searchForm.isNewBuilding"
            type="checkbox"
            class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary/50"
          />
          <span class="text-sm text-gray-600">Csak újépítésű</span>
        </label>
        <button
          class="text-sm text-primary hover:text-primary/80 font-medium flex items-center gap-1.5 transition-colors"
          @click="showAdvancedSearch = true"
        >
          <AdjustmentsHorizontalIcon class="w-4 h-4" />
          Részletes
        </button>
      </div>
    </div>

    <!-- Desktop Layout -->
    <div class="hidden lg:block">
      <!-- Main Search Row -->
      <div class="flex items-center gap-3 bg-white rounded-2xl p-2 shadow-sm">
        <!-- Listing Type Toggle -->
        <div class="flex bg-gray-100 rounded-xl p-1 flex-shrink-0">
          <button
            :class="[
              'px-5 py-2.5 rounded-lg font-semibold text-sm transition-all whitespace-nowrap',
              searchForm.listingType === 'sale'
                ? 'bg-primary text-white shadow-md'
                : 'text-gray-600 hover:text-gray-900',
            ]"
            @click="setListingType('sale')"
          >
            Eladó
          </button>
          <button
            :class="[
              'px-5 py-2.5 rounded-lg font-semibold text-sm transition-all whitespace-nowrap',
              searchForm.listingType === 'rent'
                ? 'bg-primary text-white shadow-md'
                : 'text-gray-600 hover:text-gray-900',
            ]"
            @click="setListingType('rent')"
          >
            Kiadó
          </button>
        </div>

        <!-- Divider -->
        <div class="w-px h-8 bg-gray-200 flex-shrink-0" />

        <!-- Property Type -->
        <div class="flex-1 min-w-0">
          <CategorySelector
            v-model="selectedCategory"
            placeholder="Ingatlan típusa"
            custom-classes="bg-transparent border-0 shadow-none hover:bg-gray-50 rounded-xl"
          />
        </div>

        <!-- Divider -->
        <div class="w-px h-8 bg-gray-200 flex-shrink-0" />

        <!-- Location -->
        <div class="flex-1 min-w-0">
          <LocationSelector
            v-model="selectedLocationBadges"
            placeholder="Helyszín"
            selection="compact"
            custom-classes="bg-transparent border-0 shadow-none hover:bg-gray-50 rounded-xl text-black"
            @update:model-value="handleLocationSelection"
          />
        </div>

        <!-- Divider -->
        <div class="w-px h-8 bg-gray-200 flex-shrink-0" />

        <!-- Price Range -->
        <div class="flex items-center gap-2 flex-shrink-0">
          <div class="relative">
            <input
              v-model="searchForm.priceMin"
              type="number"
              inputmode="numeric"
              placeholder="Ár min"
              class="w-24 pl-3 pr-2 py-2.5 rounded-xl bg-transparent hover:bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 placeholder:text-gray-400 transition-colors"
            />
          </div>
          <span class="text-gray-300">—</span>
          <div class="relative">
            <input
              v-model="searchForm.priceMax"
              type="number"
              inputmode="numeric"
              placeholder="Ár max"
              class="w-24 pl-3 pr-2 py-2.5 rounded-xl bg-transparent hover:bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 placeholder:text-gray-400 transition-colors"
            />
          </div>
          <span class="text-xs text-gray-400 font-medium">{{ priceUnit }}</span>
        </div>

        <!-- Search Button -->
        <button
          class="flex-shrink-0 px-6 py-3 bg-gray-900 hover:bg-gray-800 text-white rounded-xl font-semibold text-sm flex items-center gap-2 shadow-lg transition-all active:scale-[0.98]"
          @click="handleSearch"
        >
          <MagnifyingGlassIcon class="w-5 h-5" />
          Keresés
        </button>

        <!-- AI Search Button -->
        <button
          class="flex-shrink-0 px-4 py-3 bg-violet-600 hover:bg-violet-700 text-white rounded-xl font-semibold text-sm flex items-center gap-1.5 shadow-lg transition-all active:scale-[0.98]"
          @click="showAISearch = true"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
            />
          </svg>
          AI
        </button>
      </div>

      <!-- Bottom Options Row -->
      <div class="flex items-center justify-between mt-3 px-2">
        <label class="flex items-center gap-2 cursor-pointer select-none">
          <input
            v-model="searchForm.isNewBuilding"
            type="checkbox"
            class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary/50"
          />
          <span class="text-sm text-gray-600">Csak újépítésű ingatlanok</span>
        </label>
        <button
          class="text-sm text-primary hover:text-primary/80 font-medium flex items-center gap-1.5 transition-colors"
          @click="showAdvancedSearch = true"
        >
          <AdjustmentsHorizontalIcon class="w-4 h-4" />
          Részletes keresés
        </button>
      </div>
    </div>

    <!-- Advanced Search Modal -->
    <AdvancedSearchModal
      v-model="showAdvancedSearch"
      :initial-filters="advancedSearchInitialFilters"
      @apply="handleAdvancedFilters"
    />

    <!-- AI Search Modal -->
    <AISearchModal v-model="showAISearch" />
  </div>
</template>

<script setup lang="ts">
import { MagnifyingGlassIcon, AdjustmentsHorizontalIcon } from '@heroicons/vue/24/outline'
import { usePropertySearch } from '~/composables/usePropertySearch'

// Use property search composable for URL building
const { buildSearchURL } = usePropertySearch()

// Search form state
const searchForm = ref({
  listingType: 'sale', // Default to "Eladó"
  priceMin: '',
  priceMax: '',
  isNewBuilding: false,
})

// Rental uses thousands, sale uses millions
const isRental = computed(() => searchForm.value.listingType === 'rent')
const priceMultiplier = computed(() => (isRental.value ? 1000 : 1000000))
const priceUnit = computed(() => (isRental.value ? 'E Ft' : 'M Ft'))

// Clear prices when switching listing type since units change
const setListingType = (type: string) => {
  if (searchForm.value.listingType !== type) {
    searchForm.value.priceMin = ''
    searchForm.value.priceMax = ''
  }
  searchForm.value.listingType = type
}

// Category selection (holds both category and subcategory)
const selectedCategory = ref<{ categorySlug: string | null; subcategorySlug: string | null }>({
  categorySlug: null,
  subcategorySlug: null,
})

interface LocationBadge {
  label: string
  value: string
}

type AttributeValue = string | number | boolean | string[] | { min: number | null; max: number | null } | null

const selectedLocationBadges = ref<LocationBadge[]>([])
const showAdvancedSearch = ref(false)
const showAISearch = ref(false)
const advancedFilters = ref<Record<string, AttributeValue>>({})

// Computed: initial filters for AdvancedSearchModal
const advancedSearchInitialFilters = computed(() => ({
  listing_type: searchForm.value.listingType,
  locations: selectedLocationBadges.value, // Pass full objects with label and value
  category_slug: selectedCategory.value.categorySlug,
  attributes: advancedFilters.value,
}))

const handleLocationSelection = (locations: LocationBadge[]) => {
  selectedLocationBadges.value = locations
}

// Handle advanced search filters from modal
const handleAdvancedFilters = (filters: {
  listing_type: string | null
  location_slugs: string[]
  locations?: LocationBadge[]
  category_slug: string | null
  subcategory_slug: string | null
  attributes: Record<string, AttributeValue>
}) => {
  // Update listing type if set
  if (filters.listing_type) {
    searchForm.value.listingType = filters.listing_type
  }

  // Update locations if set - use full objects for proper label display
  if (filters.locations && filters.locations.length > 0) {
    selectedLocationBadges.value = [...filters.locations]
  } else if (filters.location_slugs && filters.location_slugs.length > 0) {
    // Fallback to slugs if locations not provided
    selectedLocationBadges.value = filters.location_slugs.map((slug) => ({ label: slug, value: slug }))
  }

  // Update category and subcategory
  selectedCategory.value = {
    categorySlug: filters.category_slug,
    subcategorySlug: filters.subcategory_slug,
  }

  // Convert range objects to separate min/max parameters
  const flattenedAttributes: Record<string, string | number | boolean> = {}
  for (const [key, value] of Object.entries(filters.attributes)) {
    if (value && typeof value === 'object' && 'min' in value && 'max' in value) {
      // Range object - split into min/max
      if (value.min !== null && value.min !== undefined) {
        flattenedAttributes[`${key}_min`] = value.min
      }
      if (value.max !== null && value.max !== undefined) {
        flattenedAttributes[`${key}_max`] = value.max
      }
    } else if (Array.isArray(value)) {
      // Array (multiselect) - join with comma
      flattenedAttributes[key] = value.join(',')
    } else {
      // Other values as-is
      flattenedAttributes[key] = value
    }
  }

  // Store attribute filters
  advancedFilters.value = flattenedAttributes

  // Trigger search with new filters
  handleSearch()
}

// Handle search with new semantic URLs
const handleSearch = () => {
  // Convert display unit to Ft (millions for sale, thousands for rent)
  const priceMin = searchForm.value.priceMin
    ? String(parseFloat(searchForm.value.priceMin) * priceMultiplier.value)
    : undefined
  const priceMax = searchForm.value.priceMax
    ? String(parseFloat(searchForm.value.priceMax) * priceMultiplier.value)
    : undefined

  // Get all location slugs if multiple selected
  const locationSlugs =
    selectedLocationBadges.value.length > 0 ? selectedLocationBadges.value.map((loc) => loc.value) : undefined

  // Build SEO-friendly URL: /ingatlanok/elado+lakas+pecs+budapest
  const url = buildSearchURL({
    listing_type: searchForm.value.listingType,
    category_slug: selectedCategory.value.categorySlug,
    subcategory_slug: selectedCategory.value.subcategorySlug,
    location_slugs: locationSlugs,
    price_min: priceMin,
    price_max: priceMax,
    is_new_building: searchForm.value.isNewBuilding ? '1' : undefined,
    ...advancedFilters.value,
  })

  // Navigate to new URL
  navigateTo(url)
}
</script>
