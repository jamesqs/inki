<template>
  <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
    <div class="md:flex">
      <!-- Image -->
      <div class="md:flex-shrink-0 relative">
        <img
          :src="property.images?.[0]?.url || property.image || '/placeholder-property.jpg'"
          :alt="property.title || property.name"
          class="h-48 w-full md:h-full md:w-48 object-cover"
        />
        <div class="absolute top-4 left-4">
          <span class="bg-blue-600 text-white px-2 py-1 rounded-full text-sm font-medium">
            {{ property.category?.name || property.type || property.property_type }}
          </span>
        </div>
        <div class="absolute top-4 right-4">
          <button
            class="bg-white bg-opacity-80 hover:bg-opacity-100 rounded-full p-2 transition-colors"
            @click="toggleFavorite"
          >
            <HeartIcon :class="['w-5 h-5', isFavorite ? 'text-red-500 fill-current' : 'text-gray-600']" />
          </button>
        </div>
      </div>

      <!-- Content -->
      <div class="p-6 flex-1">
        <div class="flex justify-between items-start">
          <div class="flex-1">
            <!-- Price -->
            <div class="flex items-center justify-between mb-2">
              <div class="text-3xl font-bold text-blue-600">{{ formatPrice(property.price) }} Ft</div>
              <div v-if="property.price_per_sqft" class="text-sm text-gray-500">
                {{ property.price_per_sqft }} Ft/m²
              </div>
            </div>

            <!-- Title -->
            <h3 class="font-semibold text-xl mb-2">
              <NuxtLink :to="`/property/${property.id}`" class="hover:text-blue-600 transition-colors">
                {{ property.title || property.name }}
              </NuxtLink>
            </h3>

            <!-- Location -->
            <div class="flex items-center text-gray-600 mb-4">
              <MapPinIcon class="w-5 h-5 mr-2" />
              <span>{{ displayAddress }}</span>
            </div>

            <!-- Features -->
            <div class="grid grid-cols-3 gap-4 text-sm text-gray-600 mb-4">
              <div v-if="property.bedrooms || property.bedroom_count" class="flex items-center">
                <span class="font-medium text-lg">{{ property.bedrooms || property.bedroom_count }}</span>
                <span class="ml-1">szoba</span>
              </div>
              <div v-if="property.bathrooms || property.bathroom_count" class="flex items-center">
                <span class="font-medium text-lg">{{ property.bathrooms || property.bathroom_count }}</span>
                <span class="ml-1">fürdő</span>
              </div>
              <div v-if="property.area || property.floor_area" class="flex items-center">
                <span class="font-medium text-lg">{{ property.area || property.floor_area }}</span>
                <span class="ml-1">m²</span>
              </div>
            </div>

            <!-- Property Features -->
            <div v-if="property.features && property.features.length > 0" class="mb-4">
              <div class="flex flex-wrap gap-2">
                <span
                  v-for="feature in property.features.slice(0, 4)"
                  :key="feature"
                  class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-xs"
                >
                  {{ feature }}
                </span>
                <span
                  v-if="property.features.length > 4"
                  class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-xs"
                >
                  +{{ property.features.length - 4 }} több
                </span>
              </div>
            </div>

            <!-- Agent -->
            <div v-if="property.agent || property.user" class="flex items-center justify-between">
              <div class="flex items-center">
                <img
                  :src="property.agent?.avatar || property.user?.avatar || '/placeholder-avatar.jpg'"
                  :alt="property.agent?.name || property.user?.name"
                  class="w-10 h-10 rounded-full mr-3"
                />
                <div>
                  <p class="font-medium text-sm">{{ property.agent?.name || property.user?.name }}</p>
                  <p class="text-xs text-gray-500">Ingatlanértékesítő</p>
                </div>
              </div>

              <div class="flex space-x-3">
                <button class="text-blue-600 hover:text-blue-700 text-sm font-medium">Hívás</button>
                <button class="text-blue-600 hover:text-blue-700 text-sm font-medium">Email</button>
                <NuxtLink :to="`/property/${property.id}`" class="btn-primary text-sm"> Részletek </NuxtLink>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { HeartIcon, MapPinIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
  property: {
    type: Object,
    required: true,
  },
})

// Use favorites composable
const { isFavorite: checkIsFavorite, toggleFavorite: toggleFavoriteState } = useFavorites()

// Check if this property is favorited
const isFavorite = computed(() => checkIsFavorite(props.property.id))

// Get privacy-aware address display
const displayAddress = computed(() => {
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

  return parts.join(', ') || props.property.location || props.property.address || 'Hely nem megadva'
})

const formatPrice = (price) => {
  return new Intl.NumberFormat('en-US').format(price)
}

const toggleFavorite = () => {
  toggleFavoriteState(props.property.id)
}
</script>
