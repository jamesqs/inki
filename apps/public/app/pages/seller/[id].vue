<template>
  <div class="w-full">
    <div v-if="seller" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Seller Info Sidebar -->
      <div class="lg:col-span-1">
        <div class="sticky top-8">
          <InkiBox class="p-8">
            <!-- Seller Avatar & Basic Info -->
            <div class="text-center mb-6">
              <div
                class="w-48 h-48 rounded-full overflow-hidden bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mx-auto mb-4 shadow-lg"
              >
                <img
                  v-if="seller.profile_picture?.url"
                  :src="seller.profile_picture.url"
                  :alt="seller.name"
                  class="w-full h-full object-cover"
                />
                <span v-else class="text-7xl font-bold text-white">
                  {{ seller.name?.charAt(0).toUpperCase() || 'U' }}
                </span>
              </div>

              <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ seller.name }}</h1>
              <p class="text-gray-600 mb-4">{{ seller.type || 'Magánszemély' }}</p>

              <!-- Rating -->
              <div class="flex items-center justify-center gap-2 mb-6">
                <div class="flex items-center">
                  <svg class="w-5 h-5 text-yellow-400 fill-current" viewBox="0 0 20 20">
                    <path
                      d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"
                    />
                  </svg>
                  <span class="ml-1 text-sm text-gray-600">Aktív tag</span>
                </div>
              </div>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-2 gap-4 mb-6 pb-6 border-b border-gray-200">
              <div class="text-center">
                <p class="text-3xl font-bold text-primary">{{ sellerProperties.length }}</p>
                <p class="text-sm text-gray-600">Aktív hirdetés</p>
              </div>
              <div class="text-center">
                <p class="text-3xl font-bold text-primary">{{ formatMemberSince(seller.created_at) }}</p>
                <p class="text-sm text-gray-600">Tag</p>
              </div>
            </div>

            <!-- Contact Info -->
            <div class="space-y-3">
              <h3 class="font-bold text-gray-900 mb-4">Kapcsolat</h3>

              <!-- Phone -->
              <button
                v-if="seller.phone"
                class="w-full flex items-center justify-between p-4 bg-green-50 hover:bg-green-100 rounded-xl transition-colors"
                @click="togglePhoneInfo"
              >
                <div class="flex items-center">
                  <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                      />
                    </svg>
                  </div>
                  <span class="font-medium text-gray-900">
                    {{ showPhoneInfo ? seller.phone : 'Telefonszám megjelenítése' }}
                  </span>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </button>

              <!-- Email -->
              <div v-if="seller.email" class="flex items-center p-4 bg-blue-50 rounded-xl">
                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                    />
                  </svg>
                </div>
                <span class="text-sm text-gray-700 truncate">{{ seller.email }}</span>
              </div>
            </div>

            <!-- Description -->
            <div v-if="seller.bio" class="mt-6 pt-6 border-t border-gray-200">
              <h3 class="font-bold text-gray-900 mb-3">Bemutatkozás</h3>
              <p class="text-gray-700 text-sm leading-relaxed">{{ seller.bio }}</p>
            </div>
          </InkiBox>
        </div>
      </div>

      <!-- Properties Grid -->
      <div class="lg:col-span-2">
        <div class="mb-8">
          <div class="flex items-center mb-6">
            <LogoArrow class="h-6 rotate-270 mr-5 mt-1" />
            <h2 class="text-3xl urbanist font-black">{{ seller.name }} hirdetései</h2>
          </div>

          <!-- Filters -->
          <div class="flex gap-3 mb-6 flex-wrap">
            <InkiBadge
              label="Összes"
              :variant="selectedFilter === 'all' ? 'primary' : 'default'"
              clickable
              @click="selectedFilter = 'all'"
            />
            <InkiBadge
              label="Eladó"
              :variant="selectedFilter === 'sale' ? 'primary' : 'default'"
              clickable
              @click="selectedFilter = 'sale'"
            />
            <InkiBadge
              label="Kiadó"
              :variant="selectedFilter === 'rent' ? 'primary' : 'default'"
              clickable
              @click="selectedFilter = 'rent'"
            />
          </div>

          <!-- Properties Grid -->
          <div v-if="filteredProperties.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <PropertyCard v-for="property in filteredProperties" :key="property.id" :property="property" />
          </div>

          <!-- No Properties -->
          <div v-else class="text-center py-12">
            <InkiBox class="p-12">
              <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                />
              </svg>
              <p class="text-gray-600 text-lg mb-2">Nincs megjeleníthető hirdetés</p>
              <p class="text-gray-500 text-sm">
                {{
                  selectedFilter === 'all'
                    ? 'Ez a felhasználó jelenleg nem rendelkezik aktív hirdetéssel.'
                    : `Ez a felhasználó jelenleg nem rendelkezik ${selectedFilter === 'sale' ? 'eladó' : 'kiadó'} hirdetéssel.`
                }}
              </p>
            </InkiBox>
          </div>
        </div>
      </div>
    </div>

    <!-- Not Found State -->
    <div v-else class="text-center py-16">
      <InkiBox class="p-12 max-w-2xl mx-auto">
        <svg class="w-20 h-20 text-gray-400 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
          />
        </svg>
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Eladó nem található</h1>
        <p class="text-gray-600 mb-8">A keresett eladó nem létezik vagy profil adatai nem elérhetőek.</p>
        <NuxtLink to="/property/search">
          <InkiButton variant="primary"> Vissza az ingatlanokhoz </InkiButton>
        </NuxtLink>
      </InkiBox>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRoute } from '#app'
import { useSeoMeta } from '#imports'
import { useApi } from '~/composables/useApi'

const route = useRoute()
const sellerId = route.params.id

// Fetch seller data from API
const { fetchSeller } = useApi()

let seller = null
let sellerProperties = []

try {
  const response = await fetchSeller(sellerId)
  seller = response.seller || response
  sellerProperties = response.properties || []
} catch {
  // Failed to fetch seller
}

// SEO
if (seller) {
  useSeoMeta({
    title: `${seller.name} - Eladó profil`,
    description: `Tekintse meg ${seller.name} összes hirdetését és lépjen kapcsolatba az eladóval.`,
  })
}

// Reactive state
const showPhoneInfo = ref(false)
const selectedFilter = ref<'all' | 'sale' | 'rent'>('all')

// Computed
const filteredProperties = computed(() => {
  if (selectedFilter.value === 'all') {
    return sellerProperties
  }
  return sellerProperties.filter((p) => p.listing_type === selectedFilter.value)
})

// Methods
const togglePhoneInfo = () => {
  showPhoneInfo.value = !showPhoneInfo.value
}

const formatMemberSince = (date: string) => {
  if (!date) return 'N/A'

  const createdDate = new Date(date)
  const now = new Date()
  const diffYears = now.getFullYear() - createdDate.getFullYear()

  if (diffYears > 0) {
    return `${diffYears} éve`
  }

  const diffMonths = now.getMonth() - createdDate.getMonth() + 12 * diffYears
  if (diffMonths > 0) {
    return `${diffMonths} hónapja`
  }

  return 'Új tag'
}
</script>
