<template>
  <div v-if="centralFeaturedProperty" class="mb-16">
    <!-- Mobile: Image above, info box below -->
    <NuxtLink
      :to="`/ingatlan/${centralFeaturedProperty.slug || centralFeaturedProperty.id}`"
      class="block md:hidden group"
    >
      <!-- Mobile Image -->
      <div class="relative rounded-t-3xl overflow-hidden aspect-[4/3]">
        <img
          class="w-full h-full object-cover"
          :src="heroBackgroundImage"
          :alt="heroImageAlt"
          fetchpriority="high"
          loading="eager"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent" />
        <span
          class="absolute top-4 left-4 text-xs uppercase tracking-wider font-semibold text-white bg-primary px-3 py-1.5 rounded-full"
        >
          Kiemelt ajánlat
        </span>
      </div>
      <!-- Mobile Info Box -->
      <div class="bg-primary rounded-b-3xl px-5 py-5 text-white">
        <h2 class="text-lg font-semibold leading-tight line-clamp-2">{{ centralFeaturedProperty.name }}</h2>
        <div class="flex items-center gap-2 text-sm text-white/70 mt-1.5">
          <MapPinIcon class="w-4 h-4 flex-shrink-0" />
          <span>{{ propertyLocation }}</span>
        </div>
        <div class="text-2xl font-black text-black mt-3">{{ centralFeaturedProperty.formatted_price }}</div>
        <div v-if="pricePerSqm" class="text-sm text-white/60">{{ pricePerSqm }} / m²</div>
        <!-- Quick stats -->
        <div class="flex items-center gap-3 mt-3 text-sm">
          <span v-if="propertyArea" class="bg-white/10 px-3 py-1.5 rounded-lg font-medium">{{ propertyArea }} m²</span>
          <span v-if="propertyRooms" class="bg-white/10 px-3 py-1.5 rounded-lg font-medium"
            >{{ propertyRooms }} szoba</span
          >
        </div>
        <div class="mt-4">
          <span
            class="inline-flex items-center justify-center gap-2 w-full bg-black text-white font-medium px-5 py-3 rounded-full"
          >
            Részletek megtekintése
            <ArrowRightIcon class="w-4 h-4" />
          </span>
        </div>
      </div>
    </NuxtLink>

    <!-- Desktop: Original overlay layout -->
    <div class="hidden md:block w-full rounded-3xl bg-primary relative min-h-[700px]">
      <h1 class="sr-only">Eladó és kiadó ingatlanok Magyarországon - Inki.hu</h1>
      <img
        class="absolute w-full h-full object-cover rounded-3xl"
        style="image-rendering: -webkit-optimize-contrast"
        :src="heroBackgroundImage"
        :alt="heroImageAlt"
        fetchpriority="high"
        loading="eager"
        decoding="async"
        width="1920"
        height="700"
      />
      <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/20 rounded-3xl" />

      <div class="flex p-8 lg:p-12 relative h-full min-h-[700px]">
        <div class="grow flex flex-col justify-end text-white w-full">
          <div class="flex justify-end">
            <NuxtLink
              :to="`/ingatlan/${centralFeaturedProperty.slug || centralFeaturedProperty.id}`"
              class="rounded-2xl bg-primary px-6 py-5 lg:px-8 lg:py-6 hover:bg-primary/95 transition-all cursor-pointer group block shadow-2xl max-w-md lg:max-w-lg"
            >
              <!-- Badge + Agent -->
              <div class="flex items-center justify-between mb-4">
                <span
                  class="text-xs uppercase tracking-wider font-semibold text-white/80 bg-white/20 px-3 py-1.5 rounded-full"
                >
                  Kiemelt ajánlat
                </span>
                <div
                  v-if="centralFeaturedProperty.user"
                  class="flex items-center gap-2 bg-white/10 rounded-full pl-1 pr-3 py-1"
                >
                  <div
                    class="w-8 h-8 rounded-full overflow-hidden bg-gradient-to-br from-secondary to-secondary/80 flex items-center justify-center border-2 border-white"
                  >
                    <img
                      v-if="centralFeaturedProperty.user.profile_picture?.url"
                      :src="centralFeaturedProperty.user.profile_picture.url"
                      :alt="centralFeaturedProperty.user.name"
                      class="w-full h-full object-cover"
                    />
                    <span v-else class="text-xs font-bold text-white">
                      {{ centralFeaturedProperty.user.name?.charAt(0).toUpperCase() || 'U' }}
                    </span>
                  </div>
                  <span class="text-xs font-medium text-white">{{ centralFeaturedProperty.user.name }}</span>
                </div>
              </div>

              <h2
                class="text-xl lg:text-2xl font-semibold text-white group-hover:text-white/90 transition-colors leading-tight line-clamp-2"
              >
                {{ centralFeaturedProperty.name }}
              </h2>

              <div class="flex items-center gap-2 text-sm text-white/70 mt-2">
                <MapPinIcon class="w-4 h-4 flex-shrink-0" />
                <span>{{ propertyLocation }}</span>
              </div>

              <div class="mt-4 p-4 bg-black/20 rounded-xl">
                <div class="text-2xl lg:text-3xl font-black text-white">
                  {{ centralFeaturedProperty.formatted_price }}
                </div>
                <div v-if="pricePerSqm" class="text-sm text-white/60 mt-1">{{ pricePerSqm }} / m²</div>
              </div>

              <div class="grid grid-cols-2 gap-3 mt-4">
                <div v-if="propertyArea" class="bg-white/10 rounded-lg p-3 text-center">
                  <div class="text-lg lg:text-xl font-bold text-white">{{ propertyArea }} m²</div>
                  <div class="text-xs text-white/60">Alapterület</div>
                </div>
                <div v-if="propertyRooms" class="bg-white/10 rounded-lg p-3 text-center">
                  <div class="text-lg lg:text-xl font-bold text-white">{{ propertyRooms }}</div>
                  <div class="text-xs text-white/60">Szoba</div>
                </div>
                <div v-if="propertyBathrooms" class="bg-white/10 rounded-lg p-3 text-center">
                  <div class="text-lg lg:text-xl font-bold text-white">{{ propertyBathrooms }}</div>
                  <div class="text-xs text-white/60">Fürdőszoba</div>
                </div>
                <div v-if="propertyFloor" class="bg-white/10 rounded-lg p-3 text-center">
                  <div class="text-lg lg:text-xl font-bold text-white">{{ propertyFloor }}.</div>
                  <div class="text-xs text-white/60">Emelet</div>
                </div>
                <div v-if="propertyPlotSize" class="bg-white/10 rounded-lg p-3 text-center">
                  <div class="text-lg lg:text-xl font-bold text-white">{{ propertyPlotSize }} m²</div>
                  <div class="text-xs text-white/60">Telekméret</div>
                </div>
                <div v-if="propertyBuildingYear" class="bg-white/10 rounded-lg p-3 text-center">
                  <div class="text-lg lg:text-xl font-bold text-white">{{ propertyBuildingYear }}</div>
                  <div class="text-xs text-white/60">Építés éve</div>
                </div>
              </div>

              <div class="flex items-center gap-2 mt-4 flex-wrap">
                <span class="text-xs bg-white/20 text-white px-2.5 py-1 rounded-full">{{ listingTypeLabel }}</span>
                <span
                  v-if="centralFeaturedProperty.category?.name"
                  class="text-xs bg-white/20 text-white px-2.5 py-1 rounded-full"
                  >{{ centralFeaturedProperty.category.name }}</span
                >
                <span
                  v-if="centralFeaturedProperty.subcategory?.name"
                  class="text-xs bg-white/20 text-white px-2.5 py-1 rounded-full"
                  >{{ centralFeaturedProperty.subcategory.name }}</span
                >
              </div>

              <div class="mt-5">
                <span
                  class="inline-flex items-center justify-center gap-2 w-full bg-black text-white font-medium px-5 py-3 rounded-full group-hover:bg-gray-800 transition-all"
                >
                  Részletek megtekintése
                  <ArrowRightIcon class="w-4 h-4" />
                </span>
              </div>
            </NuxtLink>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Fallback when no featured property -->
  <div v-else class="w-full rounded-3xl bg-primary relative mb-16 min-h-[550px] lg:min-h-[700px]">
    <h1 class="sr-only">Eladó és kiadó ingatlanok Magyarországon - Inki.hu</h1>
    <img
      class="absolute w-full h-full object-cover rounded-3xl"
      :src="heroBackgroundImage"
      alt="Ingatlan háttérkép"
      fetchpriority="high"
      loading="eager"
    />
    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/20 rounded-3xl" />
    <div class="flex p-6 lg:p-12 relative h-full min-h-[550px] lg:min-h-[700px]">
      <div class="grow flex flex-col justify-end text-white w-full">
        <div class="rounded-2xl bg-primary px-8 py-6 shadow-2xl max-w-md">
          <h2 class="text-2xl lg:text-5xl font-black text-white">{{ title }}</h2>
          <p class="text-sm lg:text-md mt-4 text-white/80">{{ subtitle }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { MapPinIcon, ArrowRightIcon } from '@heroicons/vue/24/outline'
import { useApi } from '~/composables/useApi'

interface HeroSearchSettings {
  title?: string
  subtitle?: string
}

const props = defineProps<{
  settings?: HeroSearchSettings
}>()

// Default values
const title = computed(() => props.settings?.title || 'Álmaid otthona egy kattintásra')
const subtitle = computed(
  () =>
    props.settings?.subtitle ||
    'Akár egy meleg családi otthont, akár egy modern lakást keresel, mi segítünk megtalálni álmaid ingatlanát.'
)

// Load central featured property for hero background
const { fetchFeaturedProperties } = useApi()
interface FeaturedPropertyUser {
  name: string
  profile_picture?: { url: string }
}

interface FeaturedPropertyPhoto {
  url: string
  order: number
}

interface FeaturedProperty {
  id: number
  slug?: string
  name: string
  price: string
  formatted_price: string
  listing_type: 'sale' | 'rent'
  photos?: FeaturedPropertyPhoto[]
  location?: { name: string }
  address_data?: { street?: string; display_mode?: string }
  user?: FeaturedPropertyUser
  category?: { name: string }
  subcategory?: { name: string }
  custom_attributes?: Record<string, string>
}

const centralFeaturedProperty = ref<FeaturedProperty | null>(null)

try {
  const response = await fetchFeaturedProperties({
    type: 'central',
    limit: 1,
    scope: 'full', // Need full quality for hero background image
  })

  // Response is a ResourceCollection, check data property
  if (response.data && response.data.length > 0) {
    centralFeaturedProperty.value = response.data[0]
  }
} catch {
  // Failed to load featured property, will use default background
}

// Compute hero background image
const heroBackgroundImage = computed(() => {
  if (centralFeaturedProperty.value?.photos && centralFeaturedProperty.value.photos.length > 0) {
    // Use first photo from central featured property
    const sortedPhotos = [...centralFeaturedProperty.value.photos].sort((a, b) => a.order - b.order)
    return sortedPhotos[0]?.url
  }
  // Fallback to default Unsplash image
  return 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=2370&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'
})

const heroImageAlt = computed(() => {
  return centralFeaturedProperty.value?.name || 'Ingatlan háttérkép'
})

// Compute property details
const propertyLocation = computed(() => {
  const prop = centralFeaturedProperty.value
  if (!prop) return ''

  const parts = []
  if (prop.location?.name) parts.push(prop.location.name)

  // Add street if available
  const addressData = prop.address_data
  if (addressData?.street && addressData?.display_mode !== 'city_only') {
    parts.push(addressData.street)
  }

  return parts.join(', ') || 'Helyszín nem elérhető'
})

// Listing type label
const listingTypeLabel = computed(() => {
  const prop = centralFeaturedProperty.value
  if (!prop) return ''
  return prop.listing_type === 'sale' ? 'Eladó' : 'Kiadó'
})

// Property area from custom_attributes
const propertyArea = computed(() => {
  return centralFeaturedProperty.value?.custom_attributes?.alapterulet
})

// Price per square meter
const pricePerSqm = computed(() => {
  const prop = centralFeaturedProperty.value
  if (prop?.price && propertyArea.value) {
    const price = parseFloat(prop.price)
    const sqm = parseFloat(propertyArea.value)
    if (!isNaN(price) && !isNaN(sqm) && sqm > 0) {
      const perSqm = price / sqm
      return new Intl.NumberFormat('hu-HU').format(Math.round(perSqm)) + ' Ft'
    }
  }
  return null
})

// Room count from custom_attributes
const propertyRooms = computed(() => {
  const attrs = centralFeaturedProperty.value?.custom_attributes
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

// Bathroom count
const propertyBathrooms = computed(() => {
  return centralFeaturedProperty.value?.custom_attributes?.['furdoszobak-szama']
})

// Floor (for apartments)
const propertyFloor = computed(() => {
  return centralFeaturedProperty.value?.custom_attributes?.emelet
})

// Plot size (for houses)
const propertyPlotSize = computed(() => {
  return centralFeaturedProperty.value?.custom_attributes?.['telek-alapterulete']
})

// Building year
const propertyBuildingYear = computed(() => {
  return centralFeaturedProperty.value?.custom_attributes?.['epites-eve']
})
</script>
