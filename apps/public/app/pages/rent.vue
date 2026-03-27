<template>
  <div class="w-full py-8">
    <!-- Search Header -->
    <div class="mb-8">
      <h1 class="text-4xl urbanist font-black text-gray-900 mb-4">Kiadó ingatlanok</h1>
      <p class="text-gray-600">
        {{ loading ? 'Keresés...' : `${totalResults} ingatlan találat` }}
      </p>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
      <!-- Filters Sidebar -->
      <div class="lg:col-span-1">
        <InkiBox class="p-6 sticky top-4">
          <h3 class="text-lg font-bold text-gray-900 mb-6">Szűrők</h3>

          <div class="space-y-6">
            <!-- Listing Type Filter (Disabled, showing current filter) -->
            <div>
              <label class="text-black text-sm mb-1 block">Hirdetés típusa</label>
              <InkiSelect
                :model-value="{ label: 'Kiadó', value: 'rent' }"
                :options="[{ label: 'Kiadó', value: 'rent' }]"
                disabled
              />
            </div>

            <!-- Category Filter -->
            <div>
              <label class="text-black text-sm mb-1 block">Kategória</label>
              <InkiSelect
                v-model="filters.category_id"
                :options="categoryOptions"
                placeholder="Minden kategória"
                @update:model-value="performSearch"
              />
            </div>

            <!-- Location Filter -->
            <div>
              <label class="text-black text-sm mb-1 block">Helyszín</label>
              <LocationSelector
                v-model="filters.location_id"
                placeholder="Válassz helyszínt"
                @update:model-value="performSearch"
              />
            </div>

            <!-- Price Range -->
            <div>
              <label class="text-black text-sm mb-1 block">Ár (Ft)</label>
              <div class="grid grid-cols-2 gap-2">
                <InkiInput v-model="filters.price_min" type="number" placeholder="Min" @input="debouncedSearch" />
                <InkiInput v-model="filters.price_max" type="number" placeholder="Max" @input="debouncedSearch" />
              </div>
            </div>

            <!-- Area Range -->
            <div>
              <label class="text-black text-sm mb-1 block">Alapterület (m²)</label>
              <div class="grid grid-cols-2 gap-2">
                <InkiInput v-model="filters.area_min" type="number" placeholder="Min" @input="debouncedSearch" />
                <InkiInput v-model="filters.area_max" type="number" placeholder="Max" @input="debouncedSearch" />
              </div>
            </div>

            <!-- Reset Filters -->
            <InkiButton variant="ghost" class="w-full" @click="resetFilters"> Szűrők törlése </InkiButton>
          </div>
        </InkiBox>
      </div>

      <!-- Results -->
      <div class="lg:col-span-3">
        <!-- View Mode Toggle -->
        <div class="flex justify-between items-center mb-6">
          <div class="flex items-center gap-2">
            <InkiButton :variant="viewMode === 'grid' ? 'primary' : 'ghost'" size="sm" @click="viewMode = 'grid'">
              Grid
            </InkiButton>
            <InkiButton :variant="viewMode === 'list' ? 'primary' : 'ghost'" size="sm" @click="viewMode = 'list'">
              List
            </InkiButton>
          </div>

          <!-- Sort -->
          <InkiSelect
            v-model="filters.sort"
            :options="sortOptions"
            placeholder="Rendezés"
            class="w-48"
            @update:model-value="performSearch"
          />
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="flex justify-center items-center py-20">
          <svg
            class="animate-spin h-12 w-12 text-gray-400"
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

        <!-- Results Grid View -->
        <div v-else-if="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
          <PropertyCard
            v-for="(property, index) in properties"
            :key="property.id"
            :property="property"
            :position="index"
            context="search"
          />
        </div>

        <!-- Results List View -->
        <div v-else-if="viewMode === 'list'" class="space-y-4">
          <PropertyListItem v-for="property in properties" :key="property.id" :property="property" />
        </div>

        <!-- Empty State -->
        <div v-if="!loading && properties.length === 0" class="text-center py-20">
          <InkiBox class="p-12">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Nincs találat</h3>
            <p class="text-gray-600 mb-6">Próbáld meg módosítani a keresési feltételeket.</p>
            <InkiButton variant="primary" @click="resetFilters"> Szűrők törlése </InkiButton>
          </InkiBox>
        </div>

        <!-- Pagination -->
        <div v-if="totalPages > 1" class="mt-8 flex justify-center">
          <div class="flex items-center gap-2">
            <InkiButton variant="ghost" size="sm" :disabled="currentPage === 1" @click="goToPage(currentPage - 1)">
              Előző
            </InkiButton>

            <div class="flex items-center gap-1">
              <InkiButton
                v-for="page in visiblePages"
                :key="page"
                :variant="currentPage === page ? 'primary' : 'ghost'"
                size="sm"
                @click="goToPage(page)"
              >
                {{ page }}
              </InkiButton>
            </div>

            <InkiButton
              variant="ghost"
              size="sm"
              :disabled="currentPage === totalPages"
              @click="goToPage(currentPage + 1)"
            >
              Következő
            </InkiButton>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useApi } from '~/composables/useApi'
import { useCategories } from '~/composables/useCategories'

const { searchProperties } = useApi()
const { categories } = useCategories()

// Filters - preset with listing_type = 'rent'
const filters = ref({
  listing_type: 'rent',
  category_id: '',
  location_id: '',
  price_min: '',
  price_max: '',
  area_min: '',
  area_max: '',
  sort: 'newest',
})

// Results
const properties = ref([])
const totalResults = ref(0)
const totalPages = ref(0)
const currentPage = ref(1)
const loading = ref(false)
const viewMode = ref<'grid' | 'list'>('grid')

// Options
const categoryOptions = computed(() =>
  categories.value.map((cat) => ({
    label: cat.name,
    value: cat.id,
  }))
)

const sortOptions = [
  { label: 'Legújabb', value: 'newest' },
  { label: 'Legrégebbi', value: 'oldest' },
  { label: 'Ár (növekvő)', value: 'price_asc' },
  { label: 'Ár (csökkenő)', value: 'price_desc' },
  { label: 'Alapterület (növekvő)', value: 'area_asc' },
  { label: 'Alapterület (csökkenő)', value: 'area_desc' },
]

// Visible pagination pages
const visiblePages = computed(() => {
  const pages = []
  const maxVisible = 5
  let start = Math.max(1, currentPage.value - Math.floor(maxVisible / 2))
  const end = Math.min(totalPages.value, start + maxVisible - 1)

  if (end - start < maxVisible - 1) {
    start = Math.max(1, end - maxVisible + 1)
  }

  for (let i = start; i <= end; i++) {
    pages.push(i)
  }

  return pages
})

// Search functionality
const performSearch = async () => {
  loading.value = true

  try {
    const params: Record<string, string | number> = {
      listing_type: 'rent', // Always filter by rent
      page: currentPage.value,
      limit: 12,
      sort: filters.value.sort,
    }

    // Add other filters
    if (filters.value.category_id) params.category_id = filters.value.category_id
    if (filters.value.location_id) params.location_id = filters.value.location_id
    if (filters.value.price_min) params.price_min = filters.value.price_min
    if (filters.value.price_max) params.price_max = filters.value.price_max
    if (filters.value.area_min) params.area_min = filters.value.area_min
    if (filters.value.area_max) params.area_max = filters.value.area_max

    const response = await searchProperties(params)

    properties.value = response.data || []
    totalResults.value = response.total || 0
    totalPages.value = Math.ceil(totalResults.value / 12)
  } catch (_error) {
    properties.value = []
    totalResults.value = 0
    totalPages.value = 0
  } finally {
    loading.value = false
  }
}

// Debounced search for inputs
let searchTimeout: NodeJS.Timeout
const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    currentPage.value = 1
    performSearch()
  }, 500)
}

// Reset filters
const resetFilters = () => {
  filters.value = {
    listing_type: 'rent',
    category_id: '',
    location_id: '',
    price_min: '',
    price_max: '',
    area_min: '',
    area_max: '',
    sort: 'newest',
  }
  currentPage.value = 1
  performSearch()
}

// Pagination
const goToPage = (page: number) => {
  currentPage.value = page
  performSearch()
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

// SEO
useSeoMeta({
  title: 'Kiadó ingatlanok',
  description: 'Böngéssz kiadó ingatlanok között',
})

// Initialize search on mount
onMounted(() => {
  performSearch()
})
</script>
