<template>
  <div ref="mapContainer" class="w-full h-full relative">
    <div v-if="loading" class="absolute inset-0 bg-gray-100 flex items-center justify-center z-10">
      <div class="loading-spinner w-8 h-8" />
    </div>

    <!-- Property details popup (shown when clicking on a marker) -->
    <div v-if="selectedProperty" class="absolute top-4 left-4 bg-white rounded-lg shadow-lg p-4 z-20 max-w-sm">
      <div class="flex justify-between items-start mb-2">
        <h3 class="font-semibold text-lg">{{ selectedProperty.name }}</h3>
        <button class="text-gray-400 hover:text-gray-600" @click="selectedProperty = null">
          <XMarkIcon class="w-5 h-5" />
        </button>
      </div>

      <img
        :src="selectedProperty.photos?.[0]?.url || selectedProperty.images?.[0] || '/placeholder-property.jpg'"
        :alt="selectedProperty.name"
        class="w-full h-32 object-cover rounded-lg mb-2"
      />

      <div class="space-y-1">
        <p class="text-2xl font-bold text-blue-600">
          {{ new Intl.NumberFormat('hu-HU', { style: 'decimal' }).format(selectedProperty.price) }} Ft
        </p>
        <p class="text-sm text-gray-600 flex items-center">
          <MapPinIcon class="w-4 h-4 mr-1" />
          {{
            selectedProperty.location?.name || selectedProperty.address?.location?.label || selectedProperty.location
          }}
        </p>

        <div
          v-if="selectedProperty.bedrooms || selectedProperty.bathrooms || selectedProperty.area"
          class="flex items-center space-x-4 text-sm text-gray-600"
        >
          <span v-if="selectedProperty.bedrooms">{{ selectedProperty.bedrooms }} hálószoba</span>
          <span v-if="selectedProperty.bathrooms">{{ selectedProperty.bathrooms }} fürdő</span>
          <span v-if="selectedProperty.area">{{ selectedProperty.area }} m²</span>
        </div>

        <div class="pt-2">
          <NuxtLink
            :to="`/property/${selectedProperty.id}`"
            class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm"
          >
            Részletek
          </NuxtLink>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { XMarkIcon, MapPinIcon } from '@heroicons/vue/24/outline'
import { onMounted, onUnmounted, ref, watch } from 'vue'

interface MapProperty {
  id: number
  name: string
  price: number
  photos?: Array<{ url: string }>
  images?: string[]
  location?: { name: string } | string
  address?: { location?: { label: string }; coordinates?: [number, number] }
  coordinates?: [number, number]
  latitude?: number
  longitude?: number
  bedrooms?: number
  bathrooms?: number
  area?: number
}

interface MapboxGLModule {
  accessToken: string
  Map: new (options: Record<string, unknown>) => MapboxMapInst
  NavigationControl: new () => unknown
  Marker: new (options: Record<string, unknown>) => MapboxMarkerInst
  LngLatBounds: new () => MapboxLngLatBoundsInst
}

interface MapboxMapInst {
  addControl: (control: unknown) => void
  on: (event: string, callback: () => void) => void
  flyTo: (options: Record<string, unknown>) => void
  getZoom: () => number
  fitBounds: (bounds: MapboxLngLatBoundsInst, options?: Record<string, unknown>) => void
  remove: () => void
}

interface MapboxMarkerInst {
  setLngLat: (coords: [number, number]) => MapboxMarkerInst
  addTo: (map: MapboxMapInst) => MapboxMarkerInst
  getElement: () => HTMLElement
  remove: () => void
}

interface MapboxLngLatBoundsInst {
  extend: (coords: [number, number]) => void
}

const props = withDefaults(
  defineProps<{
    properties?: MapProperty[]
    center?: [number, number]
    zoom?: number
  }>(),
  {
    properties: () => [],
    center: () => [-89.6501, 39.8014] as [number, number],
    zoom: 12,
  }
)

const config = useRuntimeConfig()
const mapContainer = ref<HTMLElement | null>(null)
const map = ref<MapboxMapInst | null>(null)
const markers = ref<MapboxMarkerInst[]>([])
const selectedProperty = ref<(MapProperty & { coordinates: [number, number] }) | null>(null)
const loading = ref(true)
const mapboxgl = ref<MapboxGLModule | null>(null) // Store mapbox module

const _formatPrice = (price: number) => {
  return new Intl.NumberFormat('en-US').format(price)
}

onMounted(async () => {
  if (import.meta.client) {
    await initializeMap()
  }
})

// Debug function to check properties
const debugProperties = () => {}

// Watch for changes in properties
watch(
  () => props.properties,
  (_newProperties) => {
    debugProperties()
    if (map.value) {
      addMarkers()
    }
  },
  { immediate: true }
)

const initializeMap = async () => {
  try {
    // Dynamically import mapbox-gl only when needed (lazy load)
    const mapboxModule = await import('mapbox-gl')
    mapboxgl.value = mapboxModule.default
    mapboxgl.value.accessToken = config.public.mapboxToken

    // Create map
    map.value = new mapboxgl.value.Map({
      container: mapContainer.value,
      style: 'mapbox://styles/mapbox/streets-v12',
      center: props.center,
      zoom: props.zoom,
    })

    // Add navigation controls
    map.value.addControl(new mapboxgl.value.NavigationControl())

    // Add markers when map loads
    map.value.on('load', () => {
      loading.value = false
      addMarkers()
    })

    // Close property popup when clicking on map
    map.value.on('click', () => {
      selectedProperty.value = null
      // Remove selected class from all markers
      markers.value.forEach((marker) => {
        const element = marker.getElement()
        element.classList.remove('selected')
      })
    })
  } catch {
    loading.value = false

    // Fallback: show a simple placeholder
    if (mapContainer.value) {
      mapContainer.value.innerHTML = `
        <div class="w-full h-full bg-gray-200 flex items-center justify-center">
          <div class="text-center">
            <p class="text-gray-600 mb-2">Map view is not available</p>
            <p class="text-sm text-gray-500">Please check your internet connection</p>
          </div>
        </div>
      `
    }
  }
}

const addMarkers = async () => {
  if (!map.value || !mapboxgl.value) {
    return
  }

  // Clear existing markers
  markers.value.forEach((marker) => marker.remove())
  markers.value = []

  let _markersAdded = 0

  props.properties.forEach((property, _index) => {
    // Extract coordinates from address object or direct coordinates field
    const coordinates =
      property.address?.coordinates ||
      property.coordinates ||
      (property.latitude && property.longitude ? [property.longitude, property.latitude] : null)

    if (coordinates && coordinates.length === 2) {
      try {
        // Format price in HUF
        const priceFormatted = new Intl.NumberFormat('hu-HU', {
          style: 'decimal',
          maximumFractionDigits: 0,
        }).format(property.price)

        // Create custom marker element
        const markerElement = document.createElement('div')
        markerElement.className = 'property-marker'
        markerElement.innerHTML = `
          <div class="property-marker-pin">
            <div class="property-marker-content">
              <span class="property-price">${priceFormatted} Ft</span>
            </div>
            <div class="property-marker-arrow"></div>
          </div>
        `

        // Create marker
        const marker = new mapboxgl.value.Marker({
          element: markerElement,
          anchor: 'bottom',
        })
          .setLngLat(coordinates)
          .addTo(map.value)

        // Add click event
        markerElement.addEventListener('click', (e) => {
          e.stopPropagation()

          // Remove selected class from all markers
          markers.value.forEach((m) => {
            const element = m.getElement()
            element.classList.remove('selected')
          })

          // Add selected class to clicked marker
          markerElement.classList.add('selected')

          selectedProperty.value = {
            ...property,
            coordinates: coordinates,
          }

          // Center map on selected property
          map.value.flyTo({
            center: coordinates,
            zoom: Math.max(map.value.getZoom(), 14),
            duration: 1000,
          })
        })

        markers.value.push(marker)
        _markersAdded++
      } catch {
        // Failed to create marker for this property
      }
    }
  })

  // Fit map to show all markers if there are properties
  const validCoordinates = props.properties
    .map((p) => {
      const coords =
        p.address?.coordinates || p.coordinates || (p.latitude && p.longitude ? [p.longitude, p.latitude] : null)
      return coords && coords.length === 2 ? coords : null
    })
    .filter((c) => c !== null)

  if (validCoordinates.length > 0) {
    try {
      const bounds = new mapboxgl.value.LngLatBounds()
      validCoordinates.forEach((coord) => bounds.extend(coord))

      map.value.fitBounds(bounds, {
        padding: 50,
        maxZoom: 15,
        duration: 1000,
      })
    } catch {
      // Failed to fit bounds
    }
  }
}

// Watch for property changes
watch(
  () => props.properties,
  () => {
    if (map.value) {
      addMarkers()
    }
  },
  { deep: true }
)

// Cleanup
onUnmounted(() => {
  if (map.value) {
    map.value.remove()
  }
})
</script>

<style scoped>
/* Import Mapbox CSS */
@import '../../node_modules/mapbox-gl/dist/mapbox-gl.css';

.property-marker {
  cursor: pointer;
}

.property-marker-pin {
  position: relative;
  display: flex;
  flex-direction: column;
  align-items: center;
  filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
}

.property-marker-content {
  background: #2563eb;
  color: white;
  padding: 4px 8px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 600;
  white-space: nowrap;
  transition: all 0.2s ease;
  border: 2px solid white;
}

.property-marker-arrow {
  width: 0;
  height: 0;
  border-left: 6px solid transparent;
  border-right: 6px solid transparent;
  border-top: 8px solid #2563eb;
  margin-top: -1px;
}

.property-marker-arrow::before {
  content: '';
  position: absolute;
  top: -10px;
  left: -7px;
  width: 0;
  height: 0;
  border-left: 7px solid transparent;
  border-right: 7px solid transparent;
  border-top: 9px solid white;
}

.property-marker:hover .property-marker-content {
  background: #1d4ed8;
  transform: scale(1.05);
}

.property-marker:hover .property-marker-arrow {
  border-top-color: #1d4ed8;
}

/* Selected marker styling */
.property-marker.selected .property-marker-content {
  background: #dc2626;
  border-color: #fef2f2;
}

.property-marker.selected .property-marker-arrow {
  border-top-color: #dc2626;
}
</style>
