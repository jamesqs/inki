<template>
  <div class="w-full pt-2 lg:pt-4">
    <!-- Search Results Header -->
    <div class="mb-6">
      <!-- Desktop: Title + Sort in one row | Mobile: Title on top -->
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-4 lg:mb-0">
        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">
          {{ pageTitle }}
        </h1>

        <!-- Sort Dropdown + View Toggle (right side on desktop) -->
        <div class="hidden lg:flex items-center gap-4">
          <!-- View Toggle -->
          <div class="flex items-center bg-gray-100 rounded-xl p-1">
            <button
              class="px-3 py-1.5 text-sm font-medium rounded-lg transition-colors"
              :class="viewMode === 'grid' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900'"
              @click="viewMode = 'grid'"
            >
              <span class="flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"
                  />
                </svg>
                Lista
              </span>
            </button>
            <button
              class="px-3 py-1.5 text-sm font-medium rounded-lg transition-colors"
              :class="viewMode === 'map' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900'"
              @click="viewMode = 'map'"
            >
              <span class="flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"
                  />
                </svg>
                Térkép
              </span>
            </button>
          </div>

          <!-- Sort Dropdown -->
          <div class="flex items-center gap-2">
            <span class="text-sm text-gray-500">Rendezés:</span>
            <div class="relative">
              <select
                v-model="filters.sort"
                class="appearance-none bg-gray-100 hover:bg-gray-200 transition-colors pl-4 pr-10 py-2.5 rounded-xl text-sm font-medium text-gray-700 cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary/50"
                @change="handleSortChange"
              >
                <option v-for="option in sortOptions" :key="option.value" :value="option.value">
                  {{ option.label }}
                </option>
              </select>
              <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Mobile only: Filters + View Toggle + Sort row -->
      <div class="flex lg:hidden items-center justify-between gap-2">
        <!-- Mobile Filter Button -->
        <button
          class="flex items-center gap-2 px-3 py-2 bg-primary hover:bg-primary/90 transition-colors rounded-full text-sm font-medium text-white shadow-sm"
          @click="openMobileFilters"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"
            />
          </svg>
          <span class="hidden sm:inline">Szűrők</span>
        </button>

        <!-- Mobile View Toggle -->
        <div class="flex items-center bg-gray-100 rounded-xl p-0.5">
          <button
            class="p-2 rounded-lg transition-colors"
            :class="viewMode === 'grid' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500'"
            @click="viewMode = 'grid'"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"
              />
            </svg>
          </button>
          <button
            class="p-2 rounded-lg transition-colors"
            :class="viewMode === 'map' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500'"
            @click="viewMode = 'map'"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"
              />
            </svg>
          </button>
        </div>

        <!-- Mobile Sort Dropdown -->
        <div class="flex items-center gap-2">
          <div class="relative">
            <select
              v-model="filters.sort"
              class="appearance-none bg-gray-100 hover:bg-gray-200 transition-colors pl-3 pr-8 py-2 rounded-xl text-sm font-medium text-gray-700 cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary/50"
              @change="handleSortChange"
            >
              <option v-for="option in sortOptions" :key="option.value" :value="option.value">
                {{ option.label }}
              </option>
            </select>
            <div class="absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none">
              <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- AI Search Banner -->
    <AISearchBanner />

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
      <!-- Filters Sidebar (hidden on mobile) -->
      <div class="hidden lg:block lg:col-span-1">
        <div class="bg-gray-100 rounded-2xl p-6 sticky top-4">
          <h3 class="font-semibold text-gray-800 mb-4">Szűrők</h3>

          <div class="space-y-4">
            <!-- Listing Type Filter -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Értékesítés módja</label>
              <InkiSelect
                v-model="filters.listing_type"
                :options="listingTypeOptions"
                placeholder="Minden"
                custom-classes="bg-white border-gray-200 shadow-sm"
                @update:model-value="handleListingTypeChange"
              />
            </div>

            <!-- Category Filter -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Ingatlan típusa</label>
              <CategorySelector
                v-model="selectedCategoryFilter"
                placeholder="Minden"
                custom-classes="bg-white border-gray-200 shadow-sm"
                @update:model-value="handleCategoryFilterChange"
              />
            </div>

            <!-- Location Filter -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Helyszín</label>
              <LocationSelector
                v-model="selectedLocationBadges"
                placeholder="Válasszon helyszínt"
                custom-classes="bg-white border-gray-200 shadow-sm"
                @update:model-value="handleLocationChange"
              />
            </div>

            <!-- Price Range -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ priceLabel }}</label>
              <div class="grid grid-cols-2 gap-2">
                <input
                  v-model="priceMinDisplay"
                  type="number"
                  placeholder="Min"
                  class="w-full px-4 py-2.5 rounded-xl border bg-white border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary placeholder:text-gray-400"
                  @input="handlePriceMinChange"
                />
                <input
                  v-model="priceMaxDisplay"
                  type="number"
                  placeholder="Max"
                  class="w-full px-4 py-2.5 rounded-xl border bg-white border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary placeholder:text-gray-400"
                  @input="handlePriceMaxChange"
                />
              </div>
            </div>

            <!-- Area Range -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Alapterület (m²)</label>
              <div class="grid grid-cols-2 gap-2">
                <input
                  v-model="filters.area_min"
                  type="number"
                  placeholder="Min"
                  class="w-full px-4 py-2.5 rounded-xl border bg-white border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary placeholder:text-gray-400"
                  @input="debouncedSearch"
                />
                <input
                  v-model="filters.area_max"
                  type="number"
                  placeholder="Max"
                  class="w-full px-4 py-2.5 rounded-xl border bg-white border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary placeholder:text-gray-400"
                  @input="debouncedSearch"
                />
              </div>
            </div>

            <!-- New Building Checkbox -->
            <div>
              <label class="flex items-center gap-2 cursor-pointer select-none">
                <input
                  v-model="filters.is_new_building"
                  type="checkbox"
                  class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary/50"
                  @change="updateSearch"
                />
                <span class="text-sm text-gray-700">Csak újépítésű ingatlanok</span>
              </label>
            </div>

            <!-- Dynamic Subcategory Attributes (only searchable ones) -->
            <div
              v-if="filters.subcategory_slug && subcategoryAttributes.length > 0"
              class="space-y-4 pt-2 border-t border-gray-200"
            >
              <div v-for="attribute in subcategoryAttributes" :key="attribute.id">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ attribute.name }}</label>

                <!-- Text Input -->
                <input
                  v-if="attribute.type === 'text'"
                  v-model="filters[`attr_${attribute.slug}`]"
                  type="text"
                  :placeholder="attribute.name"
                  class="w-full px-4 py-2.5 rounded-xl border bg-white border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary placeholder:text-gray-400"
                  @input="debouncedSearch"
                />

                <!-- Number Input -->
                <input
                  v-else-if="attribute.type === 'number'"
                  v-model="filters[`attr_${attribute.slug}`]"
                  type="number"
                  :placeholder="attribute.name"
                  class="w-full px-4 py-2.5 rounded-xl border bg-white border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary placeholder:text-gray-400"
                  @input="debouncedSearch"
                />

                <!-- Select -->
                <InkiSelect
                  v-else-if="attribute.type === 'select' && attribute.options"
                  v-model="filters[`attr_${attribute.slug}`]"
                  :options="[
                    { label: 'Bármely', value: '' },
                    ...attribute.options.map((opt) => ({ label: opt, value: opt })),
                  ]"
                  placeholder="Válasszon"
                  custom-classes="bg-white border-gray-200 shadow-sm"
                  @update:model-value="updateSearch"
                />

                <!-- Boolean/Checkbox -->
                <label
                  v-else-if="attribute.type === 'boolean'"
                  class="flex items-center gap-2 cursor-pointer select-none"
                >
                  <input
                    :id="`attr_${attribute.slug}`"
                    v-model="filters[`attr_${attribute.slug}`]"
                    type="checkbox"
                    class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary/50"
                    @change="updateSearch"
                  />
                  <span class="text-sm text-gray-700">{{ attribute.name }}</span>
                </label>
              </div>
            </div>

            <!-- Advanced Search Button -->
            <button
              class="w-full mt-4 flex items-center justify-center gap-2 px-4 py-3 bg-primary text-white rounded-xl font-semibold hover:bg-primary/90 transition-all shadow-md"
              @click="showAdvancedSearch = true"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"
                />
              </svg>
              Részletes keresés
            </button>

            <!-- Reset Filters -->
            <InkiButton variant="ghost" class="w-full mt-2" @click="resetFilters"> Szűrők törlése </InkiButton>
          </div>
        </div>
      </div>

      <!-- Search Results -->
      <div class="lg:col-span-3">
        <!-- Loading State -->
        <div v-if="loading" class="flex justify-center py-12">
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

        <!-- Results -->
        <div v-else>
          <!-- Grid View -->
          <div v-if="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            <PropertyCard
              v-for="(property, index) in properties"
              :key="property.id"
              :property="property"
              :position="index"
              context="search"
            />
          </div>

          <!-- Map View -->
          <div v-else class="h-[600px] lg:h-[700px] rounded-2xl overflow-hidden">
            <ClientOnly>
              <PropertyMapHeatmap
                :filters="filters"
                :heatmap-mode="heatmapMode"
                @update:heatmap-mode="heatmapMode = $event"
              />
              <template #fallback>
                <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                  <svg
                    class="animate-spin h-10 w-10 text-blue-600"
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
              </template>
            </ClientOnly>
          </div>

          <!-- No Results -->
          <div v-if="!loading && properties.length === 0 && viewMode === 'grid'" class="text-center py-12">
            <InkiBox class="p-12">
              <div class="w-24 h-24 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                <Icon name="heroicons:magnifying-glass" class="w-12 h-12 text-gray-400" />
              </div>
              <h3 class="text-lg font-semibold text-gray-900 mb-2">Nincs találat</h3>
              <p class="text-gray-600 mb-4">Próbálja meg módosítani a keresési feltételeket.</p>
              <InkiButton variant="primary" @click="resetFilters"> Szűrők törlése </InkiButton>
            </InkiBox>
          </div>
        </div>

        <!-- Pagination (only in grid view) -->
        <div v-if="totalPages > 1 && viewMode === 'grid'" class="mt-8 flex justify-center">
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

    <!-- Advanced Search Modal -->
    <AdvancedSearchModal
      v-model="showAdvancedSearch"
      :initial-filters="{
        listing_type: filters.listing_type,
        locations: selectedLocationBadges,
        category_slug: filters.category_slug,
        attributes: {},
      }"
      @apply="handleAdvancedFilters"
    />

    <!-- Mobile Filters Sheet -->
    <Teleport to="body">
      <Transition name="fade">
        <div
          v-if="showMobileFilters"
          class="fixed inset-0 bg-black/50 z-50 lg:hidden"
          @click="showMobileFilters = false"
        />
      </Transition>
      <Transition name="slide-up">
        <div
          v-if="showMobileFilters"
          class="fixed bottom-0 left-0 right-0 bg-white rounded-t-3xl z-50 lg:hidden max-h-[85vh] overflow-hidden flex flex-col"
        >
          <!-- Header -->
          <div class="flex items-center justify-between p-4 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-900">Szűrők</h3>
            <button class="p-2 hover:bg-gray-100 rounded-full transition-colors" @click="showMobileFilters = false">
              <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <!-- Filters Content -->
          <div class="flex-1 overflow-y-auto p-4 space-y-4">
            <!-- Listing Type Filter -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Értékesítés módja</label>
              <InkiSelect
                v-model="mobileFilters.listing_type"
                :options="listingTypeOptions"
                placeholder="Minden"
                custom-classes="bg-gray-50 border-gray-200"
              />
            </div>

            <!-- Category Filter -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Ingatlan típusa</label>
              <CategorySelector
                v-model="mobileSelectedCategory"
                placeholder="Minden"
                custom-classes="bg-gray-50 border-gray-200"
              />
            </div>

            <!-- Location Filter -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Helyszín</label>
              <LocationSelector
                v-model="mobileSelectedLocations"
                placeholder="Válasszon helyszínt"
                custom-classes="bg-gray-50 border-gray-200"
              />
            </div>

            <!-- Price Range -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ mobilePriceLabel }}</label>
              <div class="grid grid-cols-2 gap-2">
                <input
                  v-model="mobilePriceMinDisplay"
                  type="number"
                  placeholder="Min"
                  class="w-full px-4 py-2.5 rounded-xl border bg-gray-50 border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50"
                />
                <input
                  v-model="mobilePriceMaxDisplay"
                  type="number"
                  placeholder="Max"
                  class="w-full px-4 py-2.5 rounded-xl border bg-gray-50 border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50"
                />
              </div>
            </div>

            <!-- Area Range -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Alapterület (m²)</label>
              <div class="grid grid-cols-2 gap-2">
                <input
                  v-model="mobileFilters.area_min"
                  type="number"
                  placeholder="Min"
                  class="w-full px-4 py-2.5 rounded-xl border bg-gray-50 border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50"
                />
                <input
                  v-model="mobileFilters.area_max"
                  type="number"
                  placeholder="Max"
                  class="w-full px-4 py-2.5 rounded-xl border bg-gray-50 border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-primary/50"
                />
              </div>
            </div>

            <!-- New Building Checkbox -->
            <div>
              <label class="flex items-center gap-2 cursor-pointer select-none">
                <input
                  v-model="mobileFilters.is_new_building"
                  type="checkbox"
                  class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary/50"
                />
                <span class="text-sm text-gray-700">Csak újépítésű ingatlanok</span>
              </label>
            </div>
          </div>

          <!-- Footer Actions -->
          <div class="p-4 border-t border-gray-100 flex gap-3">
            <button
              class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium"
              @click="resetMobileFilters"
            >
              Törlés
            </button>
            <button class="flex-1 px-4 py-3 bg-primary text-white rounded-xl font-medium" @click="applyMobileFilters">
              Szűrés alkalmazása
            </button>
          </div>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useApi } from '~/composables/useApi'
import { useCategories } from '~/composables/useCategories'
import { useSubcategories } from '~/composables/useSubcategories'
import { useLocations } from '~/composables/useLocations'

// Hungarian to API value mappings
const LISTING_TYPE_MAP = {
  elado: 'sale',
  kiado: 'rent',
  osszes: null,
}

const LISTING_TYPE_REVERSE = {
  sale: 'elado',
  rent: 'kiado',
  null: 'osszes',
}

const route = useRoute()
const router = useRouter()
const { searchProperties } = useApi()
const { categories, loadCategories, getCategoryBySlug } = useCategories()
const { getSubcategoriesByCategory, getSubcategoryAttributes } = useSubcategories()
const { locations, loadLocations } = useLocations()

// Parse URL structure: /ingatlanok/elado+lakas+csaladi-haz+ujepitesu+30-70-milio-ft+50-100-nm+4-szoba+alapterulet-30-115+pecs+budapest
// All parameters are in the path, only sort (rendezes) and page (oldal) are query params
const parseURL = () => {
  const segments = Array.isArray(route.params.search) ? route.params.search : [route.params.search].filter(Boolean)

  const params: Record<string, string | boolean> = {
    listing_type: '',
    location_slug: '',
    location_slugs: '',
    category_slug: '',
    subcategory_slug: '',
    price_min: '',
    price_max: '',
    area_min: '',
    area_max: '',
    rooms: '',
    is_new_building: false,
  }

  // segments[0] should be 'ingatlanok'
  // segments[1] contains all the + separated values: "elado+lakas+ujepitesu+30-70-milio-ft+alapterulet-30-115+pecs"
  if (segments[0] === 'ingatlanok' && segments[1]) {
    // Split by + to get individual parts
    const parts = segments[1].split('+').filter(Boolean)
    const locationSlugs: string[] = []

    for (const part of parts) {
      // Check what type this part is
      if (part in LISTING_TYPE_MAP) {
        // It's a listing type (elado, kiado, osszes)
        params.listing_type = LISTING_TYPE_MAP[part] || ''
      }
      // Check for new building flag
      else if (part === 'ujepitesu') {
        params.is_new_building = true
      }
      // Check for price range: "30-70-milio-ft" or "120-150-ezer-ft" etc.
      else if (part.includes('milio-ft') || part.includes('ezer-ft')) {
        const isThousand = part.includes('ezer-ft')
        const multiplier = isThousand ? 1000 : 1000000
        const unit = isThousand ? 'ezer-ft' : 'milio-ft'

        const priceMatch = part.match(new RegExp(`^(\\d+)-(\\d+)-${unit}$`))
        const priceMinMatch = part.match(new RegExp(`^(\\d+)-${unit}-felett$`))
        const priceMaxMatch = part.match(new RegExp(`^(\\d+)-${unit}-alatt$`))

        if (priceMatch) {
          params.price_min = String(Number(priceMatch[1]) * multiplier)
          params.price_max = String(Number(priceMatch[2]) * multiplier)
        } else if (priceMinMatch) {
          params.price_min = String(Number(priceMinMatch[1]) * multiplier)
        } else if (priceMaxMatch) {
          params.price_max = String(Number(priceMaxMatch[1]) * multiplier)
        }
      }
      // Check for area range: "50-100-nm" or "50-nm-felett" or "100-nm-alatt"
      else if (part.match(/^\d+-\d+-nm$/) || part.match(/^\d+-nm-felett$/) || part.match(/^\d+-nm-alatt$/)) {
        const areaMatch = part.match(/^(\d+)-(\d+)-nm$/)
        const areaMinMatch = part.match(/^(\d+)-nm-felett$/)
        const areaMaxMatch = part.match(/^(\d+)-nm-alatt$/)

        if (areaMatch) {
          params.area_min = areaMatch[1]
          params.area_max = areaMatch[2]
        } else if (areaMinMatch) {
          params.area_min = areaMinMatch[1]
        } else if (areaMaxMatch) {
          params.area_max = areaMaxMatch[1]
        }
      }
      // Check for rooms: "4-szoba"
      else if (part.match(/^\d+-szoba$/)) {
        const roomsMatch = part.match(/^(\d+)-szoba$/)
        if (roomsMatch) {
          params.rooms = roomsMatch[1]
        }
      } else if (getCategoryBySlug(part)) {
        // It's a category
        params.category_slug = part
      } else if (isSubcategorySlug(part)) {
        // It's a subcategory
        params.subcategory_slug = part
      } else if (isLocationSlug(part)) {
        // It's a location
        locationSlugs.push(part)
      }
      // Check for dynamic attribute filters: "attributename-min-max" or "attributename-value-felett/alatt"
      else if (part.includes('-')) {
        // Try to parse as range: attributename-min-max
        const rangeMatch = part.match(/^([a-z-]+)-(\d+)-(\d+)$/)
        const minOnlyMatch = part.match(/^([a-z-]+)-(\d+)-felett$/)
        const maxOnlyMatch = part.match(/^([a-z-]+)-(\d+)-alatt$/)
        const singleValueMatch = part.match(/^([a-z-]+)-(.+)$/)

        if (rangeMatch) {
          const attrName = rangeMatch[1]
          // Map "alapterulet" to built-in area filter
          if (attrName === 'alapterulet') {
            params.area_min = rangeMatch[2]
            params.area_max = rangeMatch[3]
          } else {
            // Range: attributename-30-115 -> attributename_min=30, attributename_max=115
            params[`${attrName}_min`] = rangeMatch[2]
            params[`${attrName}_max`] = rangeMatch[3]
          }
        } else if (minOnlyMatch) {
          const attrName = minOnlyMatch[1]
          if (attrName === 'alapterulet') {
            params.area_min = minOnlyMatch[2]
          } else {
            // Min only: attributename-30-felett -> attributename_min=30
            params[`${attrName}_min`] = minOnlyMatch[2]
          }
        } else if (maxOnlyMatch) {
          const attrName = maxOnlyMatch[1]
          if (attrName === 'alapterulet') {
            params.area_max = maxOnlyMatch[2]
          } else {
            // Max only: attributename-115-alatt -> attributename_max=115
            params[`${attrName}_max`] = maxOnlyMatch[2]
          }
        } else if (singleValueMatch && !part.match(/^\d/)) {
          // Single value: attributename-value (but not starting with number to avoid confusion)
          params[singleValueMatch[1]] = singleValueMatch[2]
        }
      }
    }

    // Set locations
    if (locationSlugs.length > 0) {
      params.location_slug = locationSlugs[0]
      params.location_slugs = locationSlugs.join(',')
    }
  }

  // Also check old query param for subcategory (backward compatibility)
  if (route.query.subcategory && !params.subcategory_slug) {
    params.subcategory_slug = route.query.subcategory
  }

  // Backward compatibility for old query params
  if (route.query.ar_min && !params.price_min) params.price_min = route.query.ar_min
  if (route.query.ar_max && !params.price_max) params.price_max = route.query.ar_max
  if (route.query.price_min && !params.price_min) params.price_min = route.query.price_min
  if (route.query.price_max && !params.price_max) params.price_max = route.query.price_max
  if (route.query.terulet_min && !params.area_min) params.area_min = route.query.terulet_min
  if (route.query.terulet_max && !params.area_max) params.area_max = route.query.terulet_max
  if (route.query.area_min && !params.area_min) params.area_min = route.query.area_min
  if (route.query.area_max && !params.area_max) params.area_max = route.query.area_max
  if ((route.query.ujepitesu === '1' || route.query.is_new_building === '1') && !params.is_new_building) {
    params.is_new_building = true
  }

  // Debug: log parsed URL params

  return params
}

// Helper to check if slug could be a subcategory
// Note: We can't validate against loaded subcategories because they're not included in the category list
// Instead, we accept any slug that doesn't match other known patterns
const isSubcategorySlug = (slug: string): boolean => {
  // Known subcategory slugs (common ones for quick validation)
  const knownSubcategories = [
    'panel',
    'tegla',
    'csusztatott-zsalus',
    'valyog',
    'fa',
    'konnyuszerkezetes',
    'vegos',
    'egyeb-lakas',
    'csaladi-haz',
    'ikerhaz',
    'sorház',
    'hazresz',
    'kastely-kuria',
    'tanya',
    'egyeb-haz',
    'telek',
    'mezogazdasagi',
    'ipari',
    'egyeb-telek',
    'iroda',
    'uzlethelyiseg',
    'raktar',
    'mühely',
    'szalloda',
    'vendeglo',
    'egyeb-uzleti',
    'garázs',
    'tarolo',
    'parkolo',
  ]

  // Check if it's a known subcategory
  if (knownSubcategories.includes(slug)) {
    return true
  }

  // If not a known pattern, it might still be a subcategory added later
  // Don't validate strictly - let the API handle unknown slugs
  return false
}

// Helper to check if slug is a location
const isLocationSlug = (slug: string): boolean => {
  // Check in locations list
  if (locations.value.some((l) => l.slug === slug)) {
    return true
  }
  // Also accept county slugs (ending with -megye)
  if (slug.endsWith('-megye')) {
    return true
  }
  return false
}

// Filters - all parameters are stored here and converted to/from URL path
const filters = ref({
  listing_type: '',
  category_slug: '',
  subcategory_slug: '',
  location_slug: '',
  location_slugs: '',
  price_min: '',
  price_max: '',
  area_min: '',
  area_max: '',
  bedrooms: '',
  bathrooms: '',
  rooms: '',
  is_new_building: false,
  sort: 'newest',
})

// Subcategories state
const subcategories = ref([])
const loadingSubcategories = ref(false)
const subcategoryAttributes = ref([])
const loadingSubcategoryAttributes = ref(false)
const isInitializing = ref(true) // Flag to prevent watcher from clearing subcategory on initial load
const pendingSubcategorySlug = ref<string | null>(null) // Store subcategory to set after subcategories load

// Location selector - array of location objects
const selectedLocationBadges = ref([])

// Category selector - holds both category and subcategory
const selectedCategoryFilter = ref<{ categorySlug: string | null; subcategorySlug: string | null }>({
  categorySlug: null,
  subcategorySlug: null,
})

// Handle category filter change from CategorySelector
const handleCategoryFilterChange = (value: { categorySlug: string | null; subcategorySlug: string | null }) => {
  filters.value.category_slug = value.categorySlug || ''
  filters.value.subcategory_slug = value.subcategorySlug || ''
  updateSearch()
}

// Location badge type
interface LocationBadge {
  label: string
  value: string
}

// Handle location change from LocationSelector
const handleLocationChange = (locations: LocationBadge[]) => {
  selectedLocationBadges.value = locations

  if (locations.length === 0) {
    filters.value.location_slug = ''
    filters.value.location_slugs = ''
  } else if (locations.length === 1) {
    filters.value.location_slug = locations[0].value
    filters.value.location_slugs = ''
  } else {
    // Multiple locations: store comma-separated in location_slugs
    filters.value.location_slugs = locations.map((l) => l.value).join(',')
    filters.value.location_slug = locations[0].value // First one for compatibility
  }

  updateSearch()
}

// Results
const properties = ref([])
const totalResults = ref(0)
const totalPages = ref(0)
const currentPage = ref(1)
const loading = ref(false)

// View mode - grid (card view) or map (heatmap)
const viewMode = ref<'grid' | 'map'>('grid')
const heatmapMode = ref<'per-property' | 'area-average'>('per-property')

// Advanced search modal
const showAdvancedSearch = ref(false)

// Mobile filters sheet
const showMobileFilters = ref(false)

// Mobile filter local state (doesn't trigger search immediately)
const mobileFilters = ref({
  listing_type: '',
  price_min: '',
  price_max: '',
  area_min: '',
  area_max: '',
  is_new_building: false,
})
const mobileSelectedLocations = ref<LocationBadge[]>([])
const mobileSelectedCategory = ref<{ categorySlug: string | null; subcategorySlug: string | null }>({
  categorySlug: null,
  subcategorySlug: null,
})
const mobilePriceMinDisplay = ref('')
const mobilePriceMaxDisplay = ref('')
const mobileIsRental = computed(() => mobileFilters.value.listing_type === 'rent')
const mobilePriceLabel = computed(() => (mobileIsRental.value ? 'Ár (ezer Ft)' : 'Ár (millió Ft)'))

// Open mobile filters - copy current state
const openMobileFilters = () => {
  mobileFilters.value = {
    listing_type: filters.value.listing_type || '',
    price_min: filters.value.price_min || '',
    price_max: filters.value.price_max || '',
    area_min: filters.value.area_min || '',
    area_max: filters.value.area_max || '',
    is_new_building: filters.value.is_new_building || false,
  }
  mobileSelectedLocations.value = [...selectedLocationBadges.value]
  mobileSelectedCategory.value = { ...selectedCategoryFilter.value }
  mobilePriceMinDisplay.value = priceMinDisplay.value
  mobilePriceMaxDisplay.value = priceMaxDisplay.value
  showMobileFilters.value = true
}

// Apply mobile filters
const applyMobileFilters = () => {
  // Copy mobile state to main filters
  filters.value.listing_type = mobileFilters.value.listing_type
  filters.value.category_slug = mobileSelectedCategory.value.categorySlug || ''
  filters.value.subcategory_slug = mobileSelectedCategory.value.subcategorySlug || ''
  selectedCategoryFilter.value = { ...mobileSelectedCategory.value }
  filters.value.area_min = mobileFilters.value.area_min
  filters.value.area_max = mobileFilters.value.area_max
  filters.value.is_new_building = mobileFilters.value.is_new_building

  // Handle price (convert from display unit to Ft)
  const mobileMultiplier = mobileFilters.value.listing_type === 'rent' ? 1000 : 1000000
  filters.value.price_min = mobilePriceMinDisplay.value
    ? String(parseFloat(mobilePriceMinDisplay.value) * mobileMultiplier)
    : ''
  filters.value.price_max = mobilePriceMaxDisplay.value
    ? String(parseFloat(mobilePriceMaxDisplay.value) * mobileMultiplier)
    : ''
  priceMinDisplay.value = mobilePriceMinDisplay.value
  priceMaxDisplay.value = mobilePriceMaxDisplay.value

  // Handle locations
  selectedLocationBadges.value = [...mobileSelectedLocations.value]
  if (mobileSelectedLocations.value.length === 0) {
    filters.value.location_slug = ''
    filters.value.location_slugs = ''
  } else if (mobileSelectedLocations.value.length === 1) {
    filters.value.location_slug = mobileSelectedLocations.value[0].value
    filters.value.location_slugs = ''
  } else {
    filters.value.location_slugs = mobileSelectedLocations.value.map((l) => l.value).join(',')
    filters.value.location_slug = mobileSelectedLocations.value[0].value
  }

  showMobileFilters.value = false
  currentPage.value = 1
  buildURLAndNavigate()
}

// Reset mobile filters
const resetMobileFilters = () => {
  mobileFilters.value = {
    listing_type: '',
    price_min: '',
    price_max: '',
    area_min: '',
    area_max: '',
    is_new_building: false,
  }
  mobileSelectedLocations.value = []
  mobileSelectedCategory.value = { categorySlug: null, subcategorySlug: null }
  mobilePriceMinDisplay.value = ''
  mobilePriceMaxDisplay.value = ''
}

// Rental detection - rent uses thousands, sale uses millions
const isRental = computed(() => filters.value.listing_type === 'rent')
const priceMultiplier = computed(() => (isRental.value ? 1000 : 1000000))
const priceLabel = computed(() => (isRental.value ? 'Ár (ezer Ft)' : 'Ár (millió Ft)'))

// Price display values - ref for v-model binding
const priceMinDisplay = ref('')
const priceMaxDisplay = ref('')

// Handle price changes (convert from display unit to Ft)
const handlePriceMinChange = () => {
  filters.value.price_min = priceMinDisplay.value
    ? String(parseFloat(priceMinDisplay.value) * priceMultiplier.value)
    : ''
  debouncedSearch()
}

const handlePriceMaxChange = () => {
  filters.value.price_max = priceMaxDisplay.value
    ? String(parseFloat(priceMaxDisplay.value) * priceMultiplier.value)
    : ''
  debouncedSearch()
}

// When listing type changes, clear price fields since units change (million vs thousand)
const handleListingTypeChange = () => {
  priceMinDisplay.value = ''
  priceMaxDisplay.value = ''
  filters.value.price_min = ''
  filters.value.price_max = ''
  updateSearch()
}

// Options
const listingTypeOptions = [
  { label: 'Minden', value: '' },
  { label: 'Eladó', value: 'sale' },
  { label: 'Kiadó', value: 'rent' },
]

const _categoryOptions = computed(() => [
  { label: 'Minden kategória', value: '' },
  ...categories.value.map((cat) => ({
    label: cat.name,
    value: cat.slug,
  })),
])

const _subcategoryOptions = computed(() => [
  { label: 'Minden alkategória', value: '' },
  ...subcategories.value.map((sub) => ({
    label: sub.name,
    value: sub.slug,
  })),
])

const sortOptions = [
  { label: 'Legújabb', value: 'newest' },
  { label: 'Legrégebbi', value: 'oldest' },
  { label: 'Ár (növekvő)', value: 'price_asc' },
  { label: 'Ár (csökkenő)', value: 'price_desc' },
  { label: 'Alapterület (növekvő)', value: 'area_asc' },
  { label: 'Alapterület (csökkenő)', value: 'area_desc' },
]

// Page title
const pageTitle = computed(() => {
  const parts = []

  // Add listing type (Eladó/Kiadó)
  if (filters.value.listing_type) {
    parts.push(getListingTypeLabel(filters.value.listing_type))
  }

  // Get subcategory and category labels
  const subcategoryLabel = filters.value.subcategory_slug ? getSubcategoryLabel(filters.value.subcategory_slug) : ''
  const categoryLabel = filters.value.category_slug ? getCategoryLabel(filters.value.category_slug) : ''

  // Add subcategory (panel, tégla, családi ház, etc.)
  if (subcategoryLabel) {
    parts.push(subcategoryLabel)
  }

  // Add category only if subcategory doesn't already contain it
  // e.g., "családi ház" already contains "ház", so don't add "ház" again
  if (categoryLabel && !subcategoryLabel.toLowerCase().includes(categoryLabel.toLowerCase())) {
    parts.push(categoryLabel)
  }

  // Add location
  if (filters.value.location_slug) {
    parts.push(getLocationLabel(filters.value.location_slug))
  }

  return parts.length > 0 ? parts.join(' ') : 'Ingatlan keresés'
})

// Label getters
const getListingTypeLabel = (value: string) => {
  const option = listingTypeOptions.find((o) => o.value === value)
  return option?.label || 'Ingatlanok'
}

const getCategoryLabel = (slug: string) => {
  const category = getCategoryBySlug(slug)
  return category?.name || slug
}

const getSubcategoryLabel = (slug: string) => {
  // Try to find in loaded subcategories
  const subcategory = subcategories.value.find((s) => s.slug === slug)
  if (subcategory?.name) {
    return subcategory.name
  }
  // Fallback: format slug nicely (capitalize, replace dashes)
  return slug
    .split('-')
    .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
    .join(' ')
}

const getLocationLabel = (slug: string) => {
  const location = locations.value.find((l) => l.slug === slug)
  if (location) {
    return location.name
  }
  // Handle county slugs (e.g., "pest-megye" -> "Pest")
  if (slug.endsWith('-megye')) {
    return slug
      .replace('-megye', '')
      .split('-')
      .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
      .join('-')
  }
  return slug.charAt(0).toUpperCase() + slug.slice(1)
}

const _getPriceRangeLabel = () => {
  const min = filters.value.price_min ? `${parseInt(filters.value.price_min).toLocaleString()} Ft` : ''
  const max = filters.value.price_max ? `${parseInt(filters.value.price_max).toLocaleString()} Ft` : ''

  if (min && max) return `${min} - ${max}`
  if (min) return `${min}+`
  if (max) return `max ${max}`
  return ''
}

// Pagination - responsive: 3 pages on mobile, 5 on desktop
const visiblePages = computed(() => {
  const pages = []
  // Check if mobile (window width < 768px)
  const isMobile = import.meta.client && window.innerWidth < 768
  const maxVisible = isMobile ? 3 : 5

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

// Handle sort change - reset to first page and update URL
const handleSortChange = () => {
  currentPage.value = 1
  buildURLAndNavigate()
}

// Search functionality
const performSearch = async () => {
  loading.value = true

  // Debug: log current filters

  try {
    const params: Record<string, string | number | boolean> = {
      page: currentPage.value,
      per_page: 12,
      sort: filters.value.sort,
    }

    // Add slug-based filters (backend will handle these)
    if (filters.value.listing_type) params.listing_type = filters.value.listing_type
    if (filters.value.category_slug) params.category_slug = filters.value.category_slug
    if (filters.value.subcategory_slug) params.subcategory_slug = filters.value.subcategory_slug

    // Send multiple locations if available, otherwise single location
    if (filters.value.location_slugs) {
      params.location_slugs = filters.value.location_slugs
    } else if (filters.value.location_slug) {
      params.location_slug = filters.value.location_slug
    }
    if (filters.value.price_min) params.price_min = filters.value.price_min
    if (filters.value.price_max) params.price_max = filters.value.price_max
    if (filters.value.area_min) params.area_min = filters.value.area_min
    if (filters.value.area_max) params.area_max = filters.value.area_max
    if (filters.value.is_new_building) params.is_new_building = '1'

    // Add dynamic attribute filters (any key that's not a known filter)
    const knownKeys = new Set([
      'listing_type',
      'category_slug',
      'subcategory_slug',
      'location_slugs',
      'location_slug',
      'price_min',
      'price_max',
      'area_min',
      'area_max',
      'bedrooms',
      'bathrooms',
      'rooms',
      'is_new_building',
      'sort',
    ])
    Object.keys(filters.value).forEach((key) => {
      if (!knownKeys.has(key) && filters.value[key]) {
        params[key] = filters.value[key]
      }
    })

    // Debug: log API params

    const response = await searchProperties(params)

    // Laravel Resource collection returns pagination in meta
    const meta = response.meta || {}

    // Handle Laravel pagination response structure
    if (response.data && Array.isArray(response.data)) {
      // Paginated response
      properties.value = response.data
      const perPage = meta.per_page || 12
      const itemsOnCurrentPage = response.data.length
      const currentPageNum = meta.current_page || currentPage.value

      // Use API total for display
      totalResults.value = meta.total || 0

      // Calculate total pages - if current page has fewer items than perPage, this is the last page
      if (itemsOnCurrentPage < perPage && itemsOnCurrentPage > 0) {
        totalPages.value = currentPageNum
      } else if (itemsOnCurrentPage === 0 && currentPageNum > 1) {
        totalPages.value = currentPageNum - 1
      } else {
        totalPages.value = meta.last_page || Math.ceil(totalResults.value / perPage)
      }
    } else if (Array.isArray(response)) {
      // Direct array response
      properties.value = response
      totalResults.value = response.length
      totalPages.value = 1
    } else {
      // Unknown structure
      properties.value = []
      totalResults.value = 0
      totalPages.value = 0
    }
  } catch (_error) {
    properties.value = []
    totalResults.value = 0
    totalPages.value = 0
  } finally {
    loading.value = false
  }
}

// Update URL and search
const updateSearch = () => {
  currentPage.value = 1
  buildURLAndNavigate()
}

// Build SEO-friendly URL: /ingatlanok/elado+lakas+csaladi-haz+ujepitesu+30-70-milio-ft+50-100-nm+4-szoba+alapterulet-30-115+pecs+budapest
// All parameters are in the path with + separator, only sort (rendezes) and page (oldal) are query params
const buildURLAndNavigate = () => {
  const parts: string[] = []

  // Add listing type
  if (filters.value.listing_type) {
    const listingTypeSlug = LISTING_TYPE_REVERSE[filters.value.listing_type]
    if (listingTypeSlug && listingTypeSlug !== 'osszes') {
      parts.push(listingTypeSlug)
    }
  }

  // Add category slug
  if (filters.value.category_slug) {
    parts.push(filters.value.category_slug)
  }

  // Add subcategory slug
  if (filters.value.subcategory_slug) {
    parts.push(filters.value.subcategory_slug)
  }

  // Add new building flag
  if (filters.value.is_new_building) {
    parts.push('ujepitesu')
  }

  // Add price range - use ezer-ft for rentals, milio-ft for sales
  if (filters.value.price_min || filters.value.price_max) {
    const isRent = filters.value.listing_type === 'rent'
    const divisor = isRent ? 1000 : 1000000
    const unit = isRent ? 'ezer-ft' : 'milio-ft'
    const minDisplay = filters.value.price_min ? Math.round(Number(filters.value.price_min) / divisor) : ''
    const maxDisplay = filters.value.price_max ? Math.round(Number(filters.value.price_max) / divisor) : ''
    if (minDisplay && maxDisplay) {
      parts.push(`${minDisplay}-${maxDisplay}-${unit}`)
    } else if (minDisplay) {
      parts.push(`${minDisplay}-${unit}-felett`)
    } else if (maxDisplay) {
      parts.push(`${maxDisplay}-${unit}-alatt`)
    }
  }

  // Add area range
  if (filters.value.area_min || filters.value.area_max) {
    const minArea = filters.value.area_min ? Number(filters.value.area_min) : ''
    const maxArea = filters.value.area_max ? Number(filters.value.area_max) : ''
    if (minArea && maxArea) {
      parts.push(`${minArea}-${maxArea}-nm`)
    } else if (minArea) {
      parts.push(`${minArea}-nm-felett`)
    } else if (maxArea) {
      parts.push(`${maxArea}-nm-alatt`)
    }
  }

  // Add rooms
  if (filters.value.rooms) {
    parts.push(`${filters.value.rooms}-szoba`)
  }

  // Known filter keys to exclude from additional attribute path segments
  const knownKeys = new Set([
    'listing_type',
    'category_slug',
    'subcategory_slug',
    'location_slugs',
    'location_slug',
    'price_min',
    'price_max',
    'area_min',
    'area_max',
    'bedrooms',
    'bathrooms',
    'rooms',
    'is_new_building',
    'sort',
  ])

  // Add additional attribute filters as path segments
  // Format: attributename-min-max or attributename-value
  const processedBaseKeys = new Set<string>()

  for (const [key, value] of Object.entries(filters.value)) {
    if (knownKeys.has(key) || value === undefined || value === null || value === '' || value === false) {
      continue
    }

    // Check if this is a _min or _max suffix (range filter)
    if (key.endsWith('_min')) {
      const baseKey = key.replace('_min', '')
      if (processedBaseKeys.has(baseKey)) continue
      processedBaseKeys.add(baseKey)

      const maxKey = `${baseKey}_max`
      const maxValue = filters.value[maxKey]

      if (maxValue !== undefined && maxValue !== null && maxValue !== '') {
        // Both min and max: attributename-min-max
        parts.push(`${baseKey}-${value}-${maxValue}`)
      } else {
        // Only min: attributename-min-felett
        parts.push(`${baseKey}-${value}-felett`)
      }
    } else if (key.endsWith('_max')) {
      const baseKey = key.replace('_max', '')
      if (processedBaseKeys.has(baseKey)) continue
      processedBaseKeys.add(baseKey)

      const minKey = `${baseKey}_min`
      const minValue = filters.value[minKey]

      // Only add if min doesn't exist (otherwise already processed above)
      if (minValue === undefined || minValue === null || minValue === '') {
        // Only max: attributename-max-alatt
        parts.push(`${baseKey}-${value}-alatt`)
      }
    } else if (Array.isArray(value)) {
      // Array values: attributename-val1-val2-val3
      parts.push(`${key}-${value.join('-')}`)
    } else {
      // Single value: attributename-value
      parts.push(`${key}-${value}`)
    }
  }

  // Add location slug(s) - locations should be last in the URL
  if (filters.value.location_slugs) {
    // Multiple locations - add each one
    const locationSlugs = filters.value.location_slugs.split(',')
    parts.push(...locationSlugs)
  } else if (filters.value.location_slug) {
    parts.push(filters.value.location_slug)
  }

  // Only sort, page and view mode remain as query params
  const query: Record<string, string | number> = {}

  if (filters.value.sort && filters.value.sort !== 'newest') query.rendezes = filters.value.sort
  if (currentPage.value > 1) query.oldal = currentPage.value
  if (viewMode.value === 'map') query.nezet = 'terkep'

  // Build the path with + separator
  const path = parts.length > 0 ? '/ingatlanok/' + parts.join('+') : '/ingatlanok'

  router.push({ path, query })
}

// Debounced search for inputs
let searchTimeout: NodeJS.Timeout
const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    currentPage.value = 1
    buildURLAndNavigate()
  }, 500)
}

// Reset filters
const resetFilters = () => {
  // Clear all attribute filters (attr_*)
  Object.keys(filters.value).forEach((key) => {
    if (key.startsWith('attr_')) {
      Reflect.deleteProperty(filters.value, key)
    }
  })

  filters.value = {
    listing_type: '',
    category_slug: '',
    subcategory_slug: '',
    location_slug: '',
    location_slugs: '',
    price_min: '',
    price_max: '',
    area_min: '',
    area_max: '',
    bedrooms: '',
    bathrooms: '',
    rooms: '',
    is_new_building: false,
    sort: 'newest',
  }

  // Reset price display fields
  priceMinDisplay.value = ''
  priceMaxDisplay.value = ''

  // Reset category selector
  selectedCategoryFilter.value = { categorySlug: null, subcategorySlug: null }

  subcategories.value = []
  subcategoryAttributes.value = []
  selectedLocationBadges.value = []
  currentPage.value = 1
  buildURLAndNavigate()
}

// Handle advanced search filters from modal
const handleAdvancedFilters = (advancedData: {
  subcategory_slug?: string
  category_slug?: string
  listing_type?: string
  location_slugs?: string[]
  attributes?: Record<string, string | number | boolean>
}) => {
  // Apply category if provided
  if (advancedData.category_slug) {
    filters.value.category_slug = advancedData.category_slug
  }

  // Apply subcategory if provided
  if (advancedData.subcategory_slug) {
    filters.value.subcategory_slug = advancedData.subcategory_slug
  }

  // Sync selectedCategoryFilter
  selectedCategoryFilter.value = {
    categorySlug: advancedData.category_slug || null,
    subcategorySlug: advancedData.subcategory_slug || null,
  }

  // Apply listing type if provided
  if (advancedData.listing_type) {
    filters.value.listing_type = advancedData.listing_type
  }

  // Apply locations if provided
  if (advancedData.location_slugs && advancedData.location_slugs.length > 0) {
    filters.value.location_slugs = advancedData.location_slugs.join(',')
    filters.value.location_slug = advancedData.location_slugs[0]
    // Update location badges
    selectedLocationBadges.value = advancedData.location_slugs.map((slug) => {
      const location = locations.value.find((l) => l.slug === slug)
      return location ? { label: location.name, value: slug } : { label: slug, value: slug }
    })
  }

  // Apply attribute filters
  if (advancedData.attributes) {
    for (const [key, value] of Object.entries(advancedData.attributes)) {
      if (value !== null && value !== undefined && value !== '') {
        filters.value[`attr_${key}`] = value
      }
    }
  }

  currentPage.value = 1
  buildURLAndNavigate()
}

// Pagination
const goToPage = (page: number) => {
  currentPage.value = page
  buildURLAndNavigate()
  // Scroll to top only when changing pages, not on initial load
  nextTick(() => {
    window.scrollTo({ top: 0, behavior: 'smooth' })
  })
}

// Watch for category changes to load subcategories (only for user-initiated changes)
watch(
  () => filters.value.category_slug,
  async (newCategorySlug, _oldCategorySlug) => {
    // Skip during initialization - onMounted handles initial load
    if (isInitializing.value) {
      return
    }

    subcategories.value = []
    subcategoryAttributes.value = []
    filters.value.subcategory_slug = ''

    if (newCategorySlug) {
      const category = getCategoryBySlug(newCategorySlug)
      if (category?.id) {
        loadingSubcategories.value = true
        try {
          subcategories.value = await getSubcategoriesByCategory(category.id)
        } catch {
          // Error loading subcategories
        } finally {
          loadingSubcategories.value = false
        }
      }
    }
  }
)

// Watch for subcategory changes to load attributes
watch(
  () => filters.value.subcategory_slug,
  async (newSubcategorySlug) => {
    subcategoryAttributes.value = []

    if (newSubcategorySlug) {
      const subcategory = subcategories.value.find((s) => s.slug === newSubcategorySlug)
      if (subcategory?.id) {
        loadingSubcategoryAttributes.value = true
        try {
          const allAttributes = await getSubcategoryAttributes(subcategory.id)
          // Filter to only searchable attributes
          subcategoryAttributes.value = allAttributes.filter((attr) => attr.is_searchable)
        } catch {
          // Error loading subcategory attributes
        } finally {
          loadingSubcategoryAttributes.value = false
        }
      }
    }
  }
)

// Watch for route changes - parse all parameters from URL path
watch(
  () => route.params.search,
  () => {
    const parsed = parseURL()

    // Known keys that are handled separately
    const knownKeys = new Set([
      'listing_type',
      'category_slug',
      'subcategory_slug',
      'location_slugs',
      'location_slug',
      'price_min',
      'price_max',
      'area_min',
      'area_max',
      'bedrooms',
      'bathrooms',
      'rooms',
      'is_new_building',
    ])

    // Clear old dynamic attribute filters
    Object.keys(filters.value).forEach((key) => {
      if (
        !knownKeys.has(key) &&
        key !== 'sort' &&
        (key.endsWith('_min') || key.endsWith('_max') || !key.includes('_'))
      ) {
        Reflect.deleteProperty(filters.value, key)
      }
    })

    filters.value.listing_type = parsed.listing_type || ''
    filters.value.location_slug = parsed.location_slug || ''
    filters.value.location_slugs = parsed.location_slugs || ''
    filters.value.category_slug = parsed.category_slug || ''
    filters.value.subcategory_slug = parsed.subcategory_slug || ''
    filters.value.price_min = parsed.price_min || ''
    filters.value.price_max = parsed.price_max || ''
    filters.value.area_min = parsed.area_min || ''
    filters.value.area_max = parsed.area_max || ''
    filters.value.rooms = parsed.rooms || ''
    filters.value.is_new_building = parsed.is_new_building || false

    // Copy dynamic attribute filters from parsed URL
    Object.keys(parsed).forEach((key) => {
      if (!knownKeys.has(key) && parsed[key]) {
        filters.value[key] = parsed[key]
      }
    })

    // Convert price from Ft to millions for display
    priceMinDisplay.value = filters.value.price_min
      ? String(parseFloat(filters.value.price_min) / priceMultiplier.value)
      : ''
    priceMaxDisplay.value = filters.value.price_max
      ? String(parseFloat(filters.value.price_max) / priceMultiplier.value)
      : ''

    // Update selectedCategoryFilter when route changes
    selectedCategoryFilter.value = {
      categorySlug: parsed.category_slug || null,
      subcategorySlug: parsed.subcategory_slug || null,
    }

    // Update selectedLocationBadges when route changes
    const locationSlugsStr = filters.value.location_slugs || filters.value.location_slug
    if (locationSlugsStr) {
      const locationSlugs = locationSlugsStr.split(',').map((s) => s.trim())
      selectedLocationBadges.value = locationSlugs
        .map((slug) => {
          const location = locations.value.find((l) => l.slug === slug)
          if (location) {
            return { label: location.name, value: location.slug }
          } else if (slug.endsWith('-megye')) {
            // Handle county slugs (e.g., "pest-megye" -> "Pest")
            const countyName = slug
              .replace('-megye', '')
              .split('-')
              .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
              .join('-')
            return { label: countyName, value: slug }
          }
          return { label: slug, value: slug }
        })
        .filter(Boolean)
    } else {
      selectedLocationBadges.value = []
    }

    performSearch()
  },
  { immediate: false }
)

watch(
  () => route.query,
  () => {
    // Only sort, page and view mode come from query params now
    currentPage.value = parseInt((route.query.oldal || route.query.page) as string) || 1
    if (route.query.rendezes) filters.value.sort = route.query.rendezes as string
    if (route.query.sort) filters.value.sort = route.query.sort as string
    // Restore view mode from URL
    if (route.query.nezet === 'terkep') {
      viewMode.value = 'map'
    }
  },
  { immediate: false, deep: true }
)

// SEO
useSeoMeta({
  title: pageTitle.value,
  description: `Böngéssz ingatlanok között - ${pageTitle.value}`,
  ogTitle: pageTitle.value,
  ogDescription: `Böngéssz ${totalResults.value} ingatlan között - ${pageTitle.value}`,
  ogImage: 'https://inki.hu/og-image.jpg',
  ogUrl: `https://inki.hu${route.fullPath}`,
  ogType: 'website',
  twitterCard: 'summary_large_image',
  twitterTitle: pageTitle.value,
  twitterDescription: `Böngéssz ${totalResults.value} ingatlan között - ${pageTitle.value}`,
  twitterImage: 'https://inki.hu/og-image.jpg',
})

// Initialize
onMounted(async () => {
  await loadCategories()
  await loadLocations()

  // Parse URL and set initial filters - all parameters come from URL path now
  const parsed = parseURL()

  // Known keys that are handled separately
  const knownKeys = new Set([
    'listing_type',
    'category_slug',
    'subcategory_slug',
    'location_slugs',
    'location_slug',
    'price_min',
    'price_max',
    'area_min',
    'area_max',
    'bedrooms',
    'bathrooms',
    'rooms',
    'is_new_building',
  ])

  // Store subcategory slug to restore after category watcher runs
  pendingSubcategorySlug.value = parsed.subcategory_slug || null

  filters.value.listing_type = parsed.listing_type || ''
  filters.value.location_slug = parsed.location_slug || ''
  filters.value.location_slugs = parsed.location_slugs || ''
  filters.value.price_min = parsed.price_min || ''
  filters.value.price_max = parsed.price_max || ''
  filters.value.area_min = parsed.area_min || ''
  filters.value.area_max = parsed.area_max || ''
  filters.value.rooms = parsed.rooms || ''
  filters.value.is_new_building = parsed.is_new_building || false

  // Copy dynamic attribute filters from parsed URL (e.g., alapterulet_min, alapterulet_max)
  Object.keys(parsed).forEach((key) => {
    if (!knownKeys.has(key) && parsed[key]) {
      filters.value[key] = parsed[key]
    }
  })

  // Set category_slug LAST (this triggers the watcher which will use pendingSubcategorySlug)
  filters.value.category_slug = parsed.category_slug || ''

  // Only sort, page and view mode come from query params
  if (route.query.rendezes) filters.value.sort = route.query.rendezes as string
  if (route.query.sort) filters.value.sort = route.query.sort as string
  currentPage.value = parseInt((route.query.oldal || route.query.page) as string) || 1
  if (route.query.nezet === 'terkep') viewMode.value = 'map'

  // Convert price from Ft to display units (thousands for rent, millions for sale)
  priceMinDisplay.value = filters.value.price_min
    ? String(parseFloat(filters.value.price_min) / priceMultiplier.value)
    : ''
  priceMaxDisplay.value = filters.value.price_max
    ? String(parseFloat(filters.value.price_max) / priceMultiplier.value)
    : ''

  // Set selectedCategoryFilter from parsed category/subcategory
  selectedCategoryFilter.value = {
    categorySlug: parsed.category_slug || null,
    subcategorySlug: parsed.subcategory_slug || null,
  }

  // Set selectedLocationBadges from parsed location_slug(s)
  const locationSlugsStr = filters.value.location_slugs || filters.value.location_slug
  if (locationSlugsStr) {
    const locationSlugs = locationSlugsStr.split(',').map((s) => s.trim())
    selectedLocationBadges.value = locationSlugs
      .map((slug) => {
        const location = locations.value.find((l) => l.slug === slug)
        if (location) {
          return { label: location.name, value: location.slug }
        } else if (slug.endsWith('-megye')) {
          const countyName = slug
            .replace('-megye', '')
            .split('-')
            .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
            .join('-')
          return { label: countyName, value: slug }
        }
        return { label: slug, value: slug }
      })
      .filter(Boolean)
  }

  // Load subcategories if category is selected (before watcher runs)
  if (filters.value.category_slug) {
    const category = getCategoryBySlug(filters.value.category_slug)
    if (category?.id) {
      loadingSubcategories.value = true
      try {
        subcategories.value = await getSubcategoriesByCategory(category.id)

        // Set subcategory from URL (using pendingSubcategorySlug)
        if (pendingSubcategorySlug.value) {
          const subcategoryExists = subcategories.value.some((s) => s.slug === pendingSubcategorySlug.value)
          if (subcategoryExists) {
            filters.value.subcategory_slug = pendingSubcategorySlug.value

            // Load subcategory attributes
            const subcategory = subcategories.value.find((s) => s.slug === pendingSubcategorySlug.value)
            if (subcategory?.id) {
              const allAttributes = await getSubcategoryAttributes(subcategory.id)
              subcategoryAttributes.value = allAttributes.filter((attr) => attr.is_searchable)
            }
          }
          pendingSubcategorySlug.value = null // Clear after use
        }
      } catch {
        // Error loading subcategories
      } finally {
        loadingSubcategories.value = false
      }
    }
  }

  // Mark initialization as complete - watcher will handle user changes from now on
  isInitializing.value = false

  performSearch()
})
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.slide-up-enter-active,
.slide-up-leave-active {
  transition: transform 0.3s ease;
}
.slide-up-enter-from,
.slide-up-leave-to {
  transform: translateY(100%);
}
</style>
