<template>
  <div
    class="min-h-screen bg-gradient-to-br from-green-50 via-white to-blue-50 flex items-center justify-center px-4 py-16"
  >
    <div class="max-w-2xl w-full">
      <!-- Success Card -->
      <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12 text-center space-y-8">
        <!-- Success Icon -->
        <div class="flex justify-center">
          <div class="w-24 h-24 rounded-full bg-green-100 flex items-center justify-center">
            <CheckCircleIcon class="w-16 h-16 text-green-600" />
          </div>
        </div>

        <!-- Main Message -->
        <div class="space-y-4">
          <h1 class="text-3xl md:text-4xl lg:text-5xl font-black urbanist text-gray-900">Sikeres közzététel!</h1>
          <p class="text-xl text-gray-600 leading-relaxed">
            A hirdetésed már élőben van és látható az INKI.hu oldalon!
          </p>
        </div>

        <!-- Property Preview -->
        <div v-if="!loading && property" class="relative overflow-hidden rounded-2xl shadow-lg group">
          <img
            :src="propertyImage"
            :alt="property.name"
            class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-105"
          />
          <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent" />
          <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
            <h2 class="text-2xl font-bold mb-2">{{ property.name }}</h2>
            <p class="text-lg font-semibold">{{ formatPrice(property.price) }}</p>
          </div>
        </div>

        <!-- Loading skeleton -->
        <div v-else-if="loading" class="bg-gray-200 animate-pulse rounded-2xl h-64" />

        <!-- View Property Button -->
        <NuxtLink v-if="propertyId" :to="`/ingatlan/${propertyId}`" target="_blank">
          <InkiButton variant="primary" class="w-full text-lg px-8 py-4 flex items-center justify-center gap-2">
            <EyeIcon class="w-6 h-6" />
            Hirdetés megtekintése
          </InkiButton>
        </NuxtLink>

        <!-- Share Box -->
        <div class="bg-blue-50 rounded-2xl p-6 space-y-4 text-left">
          <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
            <ShareIcon class="w-5 h-5 text-primary" />
            Oszd meg a hirdetésed!
          </h2>

          <p class="text-gray-700">Növeld a hirdetésed elérését azzal, hogy megosztod közösségi oldalakon!</p>

          <!-- Social Share Buttons -->
          <div class="flex flex-wrap gap-3 pt-2">
            <SocialShare
              v-if="propertyUrl"
              network="facebook"
              :url="propertyUrl"
              label="Facebook"
              :icon="true"
              styled
              class="!bg-[#1877F2] hover:!bg-[#0C63D4] !px-4 !py-3 !rounded-xl !font-semibold !transition-all hover:!scale-105 !shadow-md !text-white"
            />

            <button
              class="flex items-center gap-2 px-4 py-3 bg-gray-700 hover:bg-gray-800 text-white rounded-xl font-semibold transition-all hover:scale-105 shadow-md"
              @click="copyLink"
            >
              <svg v-if="!linkCopied" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"
                />
              </svg>
              <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              {{ linkCopied ? 'Másolva!' : 'Link másolása' }}
            </button>
          </div>
        </div>

        <!-- Seller Notifications Box -->
        <div
          class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-6 space-y-4 text-left border-2 border-amber-100"
        >
          <div class="flex items-start justify-between">
            <div>
              <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <BellIcon class="w-5 h-5 text-amber-600" />
                Hirdetés értesítések
              </h2>
              <p class="text-sm text-gray-600 mt-1">Kapj értesítéseket a hirdetésed teljesítményéről</p>
            </div>
          </div>

          <div class="space-y-3 pt-2">
            <!-- Statistics -->
            <label
              class="flex items-center justify-between p-3 bg-white rounded-xl cursor-pointer hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                  <ChartBarIcon class="w-5 h-5 text-blue-600" />
                </div>
                <div>
                  <div class="font-medium text-gray-900">Statisztikák</div>
                  <div class="text-xs text-gray-500">Heti összesítő a megtekintésekről</div>
                </div>
              </div>
              <div class="relative">
                <input
                  v-model="sellerNotifications.seller_statistics"
                  type="checkbox"
                  class="sr-only peer"
                  @change="updateSellerNotifications"
                />
                <div class="w-11 h-6 bg-gray-200 rounded-full peer-checked:bg-green-500 transition-colors" />
                <div
                  class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-5"
                />
              </div>
            </label>

            <!-- Listing Alerts -->
            <label
              class="flex items-center justify-between p-3 bg-white rounded-xl cursor-pointer hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                  <EyeIcon class="w-5 h-5 text-purple-600" />
                </div>
                <div>
                  <div class="font-medium text-gray-900">Hirdetésfigyelő</div>
                  <div class="text-xs text-gray-500">Értesítés kiugró érdeklődésről</div>
                </div>
              </div>
              <div class="relative">
                <input
                  v-model="sellerNotifications.seller_listing_alerts"
                  type="checkbox"
                  class="sr-only peer"
                  @change="updateSellerNotifications"
                />
                <div class="w-11 h-6 bg-gray-200 rounded-full peer-checked:bg-green-500 transition-colors" />
                <div
                  class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-5"
                />
              </div>
            </label>

            <!-- Price Suggestions -->
            <label
              class="flex items-center justify-between p-3 bg-white rounded-xl cursor-pointer hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                  <CurrencyDollarIcon class="w-5 h-5 text-green-600" />
                </div>
                <div>
                  <div class="font-medium text-gray-900">Intelligens árfigyelő</div>
                  <div class="text-xs text-gray-500">Piaci árak és javaslatok</div>
                </div>
              </div>
              <div class="relative">
                <input
                  v-model="sellerNotifications.seller_price_suggestions"
                  type="checkbox"
                  class="sr-only peer"
                  @change="updateSellerNotifications"
                />
                <div class="w-11 h-6 bg-gray-200 rounded-full peer-checked:bg-green-500 transition-colors" />
                <div
                  class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-5"
                />
              </div>
            </label>

            <!-- Reminders -->
            <label
              class="flex items-center justify-between p-3 bg-white rounded-xl cursor-pointer hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                  <ClockIcon class="w-5 h-5 text-amber-600" />
                </div>
                <div>
                  <div class="font-medium text-gray-900">Emlékeztetők</div>
                  <div class="text-xs text-gray-500">Hirdetés frissítés, aktivitás</div>
                </div>
              </div>
              <div class="relative">
                <input
                  v-model="sellerNotifications.seller_reminders"
                  type="checkbox"
                  class="sr-only peer"
                  @change="updateSellerNotifications"
                />
                <div class="w-11 h-6 bg-gray-200 rounded-full peer-checked:bg-green-500 transition-colors" />
                <div
                  class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full shadow-md transition-transform peer-checked:translate-x-5"
                />
              </div>
            </label>
          </div>

          <!-- Save feedback -->
          <div v-if="notificationsSaved" class="flex items-center gap-2 text-sm text-green-600 pt-2">
            <CheckCircleIcon class="w-4 h-4" />
            Beállítások mentve!
          </div>
        </div>

        <!-- Tips Box -->
        <div class="bg-gradient-to-br from-primary/5 to-primary/10 rounded-2xl p-6 space-y-4 text-left">
          <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
            <LightBulbIcon class="w-5 h-5 text-primary" />
            Tippek az eladáshoz
          </h2>

          <ul class="space-y-2 text-gray-700">
            <li class="flex items-start gap-2">
              <span class="text-primary mt-1">✓</span>
              <span>Válaszolj gyorsan az érdeklődőknek</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-primary mt-1">✓</span>
              <span>Készíts minél több minőségi fotót</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-primary mt-1">✓</span>
              <span>Frissítsd rendszeresen a hirdetésedet</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-primary mt-1">✓</span>
              <span>Légy őszinte a leírásban</span>
            </li>
          </ul>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 pt-4">
          <NuxtLink to="/dashboard/properties" class="flex-1">
            <InkiButton variant="primary" class="w-full text-lg px-8 py-4"> Vissza a hirdetéseimhez </InkiButton>
          </NuxtLink>

          <NuxtLink to="/" class="flex-1">
            <InkiButton variant="secondary" class="w-full text-lg px-8 py-4"> Főoldal </InkiButton>
          </NuxtLink>
        </div>

        <!-- Additional Info -->
        <div class="pt-6 border-t border-gray-100">
          <p class="text-sm text-gray-500">
            Kérdésed van? Írj nekünk:
            <a href="mailto:hello@inki.hu" class="text-primary hover:underline font-semibold">hello@inki.hu</a>
          </p>
        </div>
      </div>

      <!-- Decorative Elements -->
      <div class="absolute top-20 left-20 w-32 h-32 bg-green-200/30 rounded-full blur-3xl -z-10" />
      <div class="absolute bottom-20 right-20 w-40 h-40 bg-blue-200/30 rounded-full blur-3xl -z-10" />
    </div>
  </div>
</template>

<script setup lang="ts">
import {
  CheckCircleIcon,
  LightBulbIcon,
  ShareIcon,
  EyeIcon,
  BellIcon,
  ChartBarIcon,
  CurrencyDollarIcon,
  ClockIcon,
} from '@heroicons/vue/24/outline'
import { ref, onMounted } from 'vue'

definePageMeta({
  layout: 'selling',
  middleware: 'success-page-guard',
})

const route = useRoute()
const config = useRuntimeConfig()
const { token } = useAuth()
const linkCopied = ref(false)
const property = ref(null)
const loading = ref(true)

// Seller notification preferences
const sellerNotifications = ref({
  seller_statistics: true,
  seller_listing_alerts: true,
  seller_price_suggestions: true,
  seller_reminders: true,
})
const notificationsSaved = ref(false)
const loadingNotifications = ref(false)

// Get property ID from query params
const propertyId = route.query.id

// Construct property URL - use current origin for correct environment
const propertyUrl = computed(() => {
  if (!propertyId) return ''
  // Use window.location.origin on client-side for correct staging/production URL
  const baseUrl = import.meta.client ? window.location.origin : config.public.siteUrl || 'https://inki.hu'
  return `${baseUrl}/ingatlan/${propertyId}`
})

// Fetch property data
const fetchProperty = async () => {
  if (!propertyId || !token.value) {
    loading.value = false
    return
  }

  try {
    loading.value = true

    const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate/${propertyId}`, {
      headers: {
        Authorization: `Bearer ${token.value}`,
        Accept: 'application/json',
      },
    })

    if (response.success) {
      property.value = response.estate
    }
  } catch {
    // Failed to fetch property
  } finally {
    loading.value = false
  }
}

// Get first property photo
const propertyImage = computed(() => {
  if (!property.value?.photos || property.value.photos.length === 0) {
    return '/images/placeholder-property.jpg'
  }
  return property.value.photos[0].url
})

// Copy link to clipboard
const copyLink = async () => {
  try {
    await navigator.clipboard.writeText(propertyUrl.value)
    linkCopied.value = true
    setTimeout(() => {
      linkCopied.value = false
    }, 2000)
  } catch {
    // Failed to copy link
  }
}

// Format price
const formatPrice = (price: number) => {
  if (!price) return 'Ár nincs megadva'
  return new Intl.NumberFormat('hu-HU', {
    style: 'currency',
    currency: 'HUF',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(price)
}

// Fetch seller notification preferences
const fetchSellerNotifications = async () => {
  if (!token.value) return

  try {
    loadingNotifications.value = true
    const response = await $fetch('/api/newsletter-preferences', {
      headers: {
        Authorization: `Bearer ${token.value}`,
      },
    })

    if (response.success && response.data) {
      sellerNotifications.value = {
        seller_statistics: response.data.seller_statistics ?? true,
        seller_listing_alerts: response.data.seller_listing_alerts ?? true,
        seller_price_suggestions: response.data.seller_price_suggestions ?? true,
        seller_reminders: response.data.seller_reminders ?? true,
      }
    }
  } catch {
    // Failed to fetch seller notifications
  } finally {
    loadingNotifications.value = false
  }
}

// Update seller notification preferences
const updateSellerNotifications = async () => {
  if (!token.value) return

  try {
    const response = await $fetch('/api/newsletter-preferences', {
      method: 'PUT',
      headers: {
        Authorization: `Bearer ${token.value}`,
      },
      body: sellerNotifications.value,
    })

    if (response.success) {
      notificationsSaved.value = true
      setTimeout(() => {
        notificationsSaved.value = false
      }, 2000)
    }
  } catch {
    // Failed to update seller notifications
  }
}

onMounted(() => {
  fetchProperty()
  fetchSellerNotifications()
})

// SEO Meta Tags
useHead({
  title: 'Sikeres közzététel – INKI.hu',
  meta: [
    {
      name: 'description',
      content: 'A hirdetésed már élőben van és látható az INKI.hu oldalon!',
    },
    {
      name: 'robots',
      content: 'noindex, nofollow',
    },
  ],
})
</script>

<style scoped>
/* Additional animations */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.bg-white {
  animation: fadeIn 0.6s ease-out;
}
</style>
