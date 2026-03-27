<template>
  <NuxtLink
    :to="`/ingatlan/${property.slug || property.id}`"
    target="_blank"
    class="group block transition-all hover:scale-[1.02]"
    @click="handleCardClick"
  >
    <InkiBox class="overflow-hidden h-full flex flex-col bg-gray-50">
      <!-- Image -->
      <div
        class="relative group/images"
        @touchstart="handleTouchStart"
        @touchmove="handleTouchMove"
        @touchend="handleTouchEnd"
      >
        <img
          :src="currentPhoto"
          :alt="property.name"
          class="w-full h-72 object-cover transition-opacity duration-300"
          loading="lazy"
          width="400"
          height="288"
        />
        <!-- Watermarks -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
          <div class="absolute top-8 left-4 opacity-25 -rotate-12">
            <LogoNewWide class="h-5 w-auto" />
          </div>
          <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-20 rotate-[-20deg]">
            <LogoNewWide class="h-8 w-auto" />
          </div>
          <div class="absolute bottom-20 right-4 opacity-25 rotate-12">
            <LogoNewWide class="h-5 w-auto" />
          </div>
        </div>

        <!-- Navigation Arrows (csak ha több kép van) -->
        <template v-if="photoCount > 1">
          <button
            aria-label="Előző kép"
            class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-black/50 hover:bg-black/70 rounded-full flex items-center justify-center transition-all opacity-100 lg:opacity-0 lg:group-hover/images:opacity-100"
            @click.prevent="prevImage"
          >
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
          </button>
          <button
            aria-label="Következő kép"
            class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-black/50 hover:bg-black/70 rounded-full flex items-center justify-center transition-all opacity-100 lg:opacity-0 lg:group-hover/images:opacity-100"
            @click.prevent="nextImage"
          >
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </button>

          <!-- Image Indicators -->
          <div
            class="absolute bottom-14 left-1/2 -translate-x-1/2 flex items-center gap-1 opacity-100 lg:opacity-0 lg:group-hover/images:opacity-100 transition-opacity"
            role="group"
            aria-label="Kép navigáció"
          >
            <span
              v-for="(photo, index) in sortedPhotos.slice(0, 5)"
              :key="index"
              :class="[
                'rounded-full transition-all cursor-pointer',
                currentImageIndex === index ? 'bg-white w-4 h-1.5' : 'bg-white/60 w-1.5 h-1.5',
              ]"
              @click.prevent="currentImageIndex = index"
            />
            <span
              v-if="sortedPhotos.length > 5"
              class="text-white text-xs font-medium bg-black/50 px-1.5 py-0.5 rounded-full ml-0.5"
              >{{ currentImageIndex + 1 }}/{{ sortedPhotos.length }}</span
            >
          </div>
        </template>

        <div v-if="property.listing_type" class="absolute top-4 left-4">
          <span class="bg-black text-white px-3 py-1.5 rounded-full text-sm font-medium">
            {{ property.listing_type === 'sale' ? 'Eladó' : 'Kiadó' }}
          </span>
        </div>

        <div class="absolute top-4 right-4">
          <button
            :aria-label="isFavorite ? 'Eltávolítás a kedvencek közül' : 'Hozzáadás a kedvencekhez'"
            class="w-9 h-9 bg-white hover:bg-gray-50 rounded-full flex items-center justify-center transition-colors shadow-sm"
            @click.prevent="toggleFavorite"
          >
            <HeartIcon
              :class="['w-5 h-5', isFavorite ? 'text-red-500 fill-current' : 'text-gray-600']"
              aria-hidden="true"
            />
          </button>
        </div>

        <div v-if="property.sold" class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
          <span class="bg-red-600 text-white px-4 py-2 rounded-lg font-semibold">ELADVA</span>
        </div>

        <!-- Seller Profile Image -->
        <div v-if="property.user" class="absolute bottom-4 left-4">
          <div
            class="w-12 h-12 rounded-full overflow-hidden bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg border-2 border-white"
          >
            <img
              v-if="property.user.profile_picture?.url"
              :src="property.user.profile_picture.url"
              :alt="property.user.name"
              class="w-full h-full object-cover"
            />
            <span v-else class="text-lg font-bold text-white">
              {{ property.user.name?.charAt(0).toUpperCase() || 'U' }}
            </span>
          </div>
        </div>

        <!-- Photo count badge & Property ID -->
        <div class="absolute bottom-4 right-4 flex flex-col items-end gap-1">
          <span class="bg-black bg-opacity-60 text-white px-2 py-1 rounded-lg text-xs font-medium">
            #{{ property.id }}
          </span>
          <span
            v-if="photoCount > 1"
            class="bg-black bg-opacity-60 text-white px-2 py-1 rounded-lg text-xs font-medium flex items-center gap-1"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
              />
            </svg>
            {{ currentImageIndex + 1 }} / {{ photoCount }}
          </span>
        </div>
      </div>

      <!-- Content -->
      <div class="p-5 flex flex-col flex-1">
        <!-- Price -->
        <div class="mb-3">
          <div class="text-2xl font-bold text-gray-900">
            {{ property.formatted_price }}
          </div>
          <div v-if="pricePerSqm" class="text-sm text-gray-500 mt-1">{{ pricePerSqm }} / m²</div>
        </div>

        <!-- Title & Location -->
        <h3 class="text-lg font-semibold mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
          {{ property.name }}
        </h3>

        <div class="flex items-center text-sm text-gray-600 mb-4">
          <MapPinIcon class="w-4 h-4 mr-1" />
          <span>{{ fullAddress }}</span>
        </div>

        <!-- Features -->
        <div class="flex items-center gap-4 text-sm text-gray-600 mt-auto pt-4 border-t border-gray-100 flex-wrap">
          <div v-if="area" class="flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"
              />
            </svg>
            <span class="font-medium">{{ area }} m²</span>
          </div>

          <div v-if="rooms" class="flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
              />
            </svg>
            <span class="font-medium">{{ rooms }} szoba</span>
          </div>

          <!-- Category-specific extra features -->
          <div v-for="feature in extraFeatures" :key="feature.slug" class="flex items-center gap-1">
            <!-- Land/Plot icon -->
            <svg v-if="feature.icon === 'land'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"
              />
            </svg>
            <!-- Floor icon -->
            <svg
              v-else-if="feature.icon === 'floor'"
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
              />
            </svg>
            <!-- Car/Garage icon -->
            <svg
              v-else-if="feature.icon === 'car'"
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M8 7h8m-8 5h8m-4-9l-4 4h8l-4-4zM6 21h12a2 2 0 002-2v-5a2 2 0 00-2-2H6a2 2 0 00-2 2v5a2 2 0 002 2z"
              />
            </svg>
            <!-- Utility icon -->
            <svg
              v-else-if="feature.icon === 'utility'"
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            <!-- Default icon -->
            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
            <span class="font-medium">{{ feature.value }}</span>
          </div>
        </div>
      </div>
    </InkiBox>
  </NuxtLink>
</template>

<script setup lang="ts">
import { HeartIcon, MapPinIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
  property: {
    type: Object,
    required: true,
  },
  position: {
    type: Number,
    default: 0,
  },
  context: {
    type: String,
    default: 'search', // 'search' | 'homepage' | 'similar' | 'favorites'
  },
})

const { user } = useAuth()
const { trackPropertyCardClick, trackPropertyCardSwipe, trackFavoriteAction } = useAnalytics()

// Use favorites composable
const { isFavorite: checkIsFavorite, toggleFavorite: toggleFavoriteState } = useFavorites()

// Check if this property is favorited
const isFavorite = computed(() => checkIsFavorite(props.property.id))

// Image carousel state
const currentImageIndex = ref(0)

// Get sorted photos - force reactivity by using property.id
const sortedPhotos = computed(() => {
  // Force dependency on property.id to ensure reactivity
  const _propertyId = props.property.id
  if (props.property.photos && props.property.photos.length > 0) {
    return [...props.property.photos].sort((a, b) => (a.order || 0) - (b.order || 0))
  }
  return []
})

// Reset image index when property changes
watch(
  () => props.property.id,
  () => {
    currentImageIndex.value = 0
  },
  { immediate: true }
)

// Get current photo URL
const currentPhoto = computed(() => {
  if (sortedPhotos.value.length > 0) {
    const index = Math.min(currentImageIndex.value, sortedPhotos.value.length - 1)
    return sortedPhotos.value[index]?.url || '/placeholder-property.jpg'
  }
  return '/placeholder-property.jpg'
})

// Get photo count
const photoCount = computed(() => {
  return sortedPhotos.value.length || 0
})

// Navigate to next image
const nextImage = () => {
  if (sortedPhotos.value.length > 0) {
    currentImageIndex.value = (currentImageIndex.value + 1) % sortedPhotos.value.length
    // Track swipe
    trackPropertyCardSwipe(props.property.id, 'right', user.value?.id)
  }
}

// Navigate to previous image
const prevImage = () => {
  if (sortedPhotos.value.length > 0) {
    currentImageIndex.value = (currentImageIndex.value - 1 + sortedPhotos.value.length) % sortedPhotos.value.length
    // Track swipe
    trackPropertyCardSwipe(props.property.id, 'left', user.value?.id)
  }
}

// Touch/swipe handling for mobile
const touchStartX = ref(0)
const touchEndX = ref(0)
const touchStartY = ref(0)
const touchEndY = ref(0)
const minSwipeDistance = 50

const handleTouchStart = (e: TouchEvent) => {
  touchStartX.value = e.touches[0].clientX
  touchStartY.value = e.touches[0].clientY
}

const handleTouchMove = (e: TouchEvent) => {
  touchEndX.value = e.touches[0].clientX
  touchEndY.value = e.touches[0].clientY
}

const handleTouchEnd = (e: TouchEvent) => {
  // Only process swipe if we have multiple photos
  if (photoCount.value <= 1) return

  const deltaX = touchStartX.value - touchEndX.value
  const deltaY = Math.abs(touchStartY.value - touchEndY.value)
  const absDeltaX = Math.abs(deltaX)

  // Process horizontal swipe if horizontal movement is dominant
  // Allow swipe even with some vertical movement, as long as horizontal is greater
  if (absDeltaX > minSwipeDistance && absDeltaX > deltaY * 1.5) {
    // Prevent default link navigation
    e.preventDefault()

    if (deltaX > 0) {
      // Swipe left - next image
      nextImage()
    } else {
      // Swipe right - previous image
      prevImage()
    }
  }
}

// Get area from custom_attributes
const area = computed(() => {
  return props.property.custom_attributes?.alapterulet
})

// Calculate price per square meter
const pricePerSqm = computed(() => {
  if (props.property.price && area.value) {
    const price = parseFloat(props.property.price)
    const sqm = parseFloat(area.value)
    if (!isNaN(price) && !isNaN(sqm) && sqm > 0) {
      const perSqm = price / sqm
      return new Intl.NumberFormat('hu-HU').format(Math.round(perSqm)) + ' Ft'
    }
  }
  return null
})

// Get total room count from custom_attributes
const rooms = computed(() => {
  const attrs = props.property.custom_attributes
  if (!attrs) return null

  const wholeRooms = parseInt(attrs['egesz-szobak-szama']) || 0
  const halfRooms = parseInt(attrs['fel-szobak-szama']) || 0

  if (wholeRooms > 0 || halfRooms > 0) {
    if (halfRooms > 0) {
      return `${wholeRooms}+${halfRooms}`
    }
    return wholeRooms
  }
  return null
})

// Category-specific extra features configuration
// Maps category/subcategory slugs to additional attributes to display
const CATEGORY_EXTRA_FEATURES = {
  // Családi ház - show plot size
  'csaladi-haz': [{ slug: 'telek-alapterulete', label: 'Telek', suffix: 'm²', icon: 'land' }],
  // Ház általában
  haz: [{ slug: 'telek-alapterulete', label: 'Telek', suffix: 'm²', icon: 'land' }],
  // Lakás - show floor
  lakas: [{ slug: 'emelet', label: 'Emelet', icon: 'floor' }],
  // Telek - show utilities
  telek: [{ slug: 'kozmu', label: 'Közmű', icon: 'utility' }],
  // Iroda
  iroda: [{ slug: 'emelet', label: 'Emelet', icon: 'floor' }],
  // Garázs
  garazs: [{ slug: 'garazs-meret', label: 'Férőhely', suffix: 'autó', icon: 'car' }],
}

// Get category-specific extra features
const extraFeatures = computed(() => {
  const attrs = props.property.custom_attributes
  if (!attrs) return []

  const categorySlug = props.property.category?.slug
  const subcategorySlug = props.property.subcategory?.slug

  // Check subcategory first, then category
  const config = CATEGORY_EXTRA_FEATURES[subcategorySlug] || CATEGORY_EXTRA_FEATURES[categorySlug] || []

  return config
    .map((feature) => {
      const value = attrs[feature.slug]
      if (!value) return null
      return {
        ...feature,
        value: feature.suffix ? `${value} ${feature.suffix}` : value,
      }
    })
    .filter(Boolean)
})

// Get full address based on display_mode
const fullAddress = computed(() => {
  const parts = []
  const addressData = props.property.address_data
  const displayMode = addressData?.display_mode || 'street'

  // Add city/location name (always shown)
  if (props.property.location?.name) {
    parts.push(props.property.location.name)
  }

  // Add address parts based on display_mode
  if (displayMode === 'exact') {
    // Show: City, Street, House Number
    if (addressData?.street) {
      let streetPart = addressData.street
      if (addressData.house_number) {
        streetPart += ` ${addressData.house_number}.`
      }
      parts.push(streetPart)
    }
  } else if (displayMode === 'street' || displayMode === 'street_only') {
    // Show: City, Street (no house number)
    if (addressData?.street) {
      parts.push(addressData.street)
    }
  }
  // For 'city_only' mode, only show the city (location name)

  return parts.join(', ') || 'Hely nem megadva'
})

const toggleFavorite = () => {
  const wasFavorite = isFavorite.value
  toggleFavoriteState(props.property.id)

  // Track favorite action
  trackFavoriteAction(props.property.id, wasFavorite ? 'remove' : 'add', user.value?.id)
}

// Track card click when component is visible
const handleCardClick = () => {
  trackPropertyCardClick(props.property.id, props.position, props.context, user.value?.id)
}
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
