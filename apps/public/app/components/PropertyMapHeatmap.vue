<template>
  <div ref="mapContainer" class="w-full h-full relative">
    <!-- Loading State -->
    <div v-if="loading" class="absolute inset-0 bg-gray-100 flex items-center justify-center z-10">
      <div class="flex flex-col items-center">
        <svg
          class="animate-spin h-10 w-10 text-blue-600 mb-3"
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
        <p class="text-gray-600">Heatmap betöltése...</p>
      </div>
    </div>

    <!-- Heatmap Mode Toggle -->
    <div class="absolute top-4 right-4 z-20">
      <div class="bg-white rounded-xl shadow-lg p-1 flex gap-1">
        <button
          class="px-3 py-1.5 text-sm font-medium rounded-lg transition-colors"
          :class="heatmapMode === 'per-property' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100'"
          @click="setHeatmapMode('per-property')"
        >
          Ingatlanonként
        </button>
        <button
          class="px-3 py-1.5 text-sm font-medium rounded-lg transition-colors"
          :class="heatmapMode === 'area-average' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100'"
          @click="setHeatmapMode('area-average')"
        >
          Terület átlag
        </button>
      </div>
    </div>

    <!-- Property Count Badge -->
    <div class="absolute top-4 left-4 z-20">
      <div class="bg-white rounded-full px-4 py-2 shadow-lg flex items-center gap-2">
        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
          />
        </svg>
        <span class="text-sm font-semibold text-gray-900">{{ validPropertiesCount }} ingatlan</span>
      </div>
    </div>

    <!-- Legend -->
    <HeatmapLegend
      v-if="!loading && priceStats.min > 0"
      :min-price="priceStats.min"
      :max-price="priceStats.max"
      class="absolute bottom-6 left-4 z-20"
    />

    <!-- Selected Property Popup -->
    <Transition name="fade">
      <div
        v-if="selectedProperty"
        class="absolute bottom-6 right-4 z-20 bg-white rounded-2xl shadow-xl overflow-hidden w-72"
      >
        <button
          class="absolute top-2 right-2 z-10 w-8 h-8 bg-white/90 rounded-full flex items-center justify-center hover:bg-white transition-colors"
          @click="selectedProperty = null"
        >
          <XMarkIcon class="w-5 h-5 text-gray-600" />
        </button>

        <!-- Property Image -->
        <div v-if="selectedProperty.photo" class="relative h-36 bg-gray-100">
          <img
            :src="selectedProperty.photo"
            :alt="`Ingatlan #${selectedProperty.id}`"
            class="w-full h-full object-cover"
          />
        </div>

        <div class="p-4">
          <p class="text-xl font-bold text-gray-900 mb-1">{{ formatPrice(selectedProperty.price) }} Ft</p>
          <p class="text-sm font-semibold text-blue-600 mb-3">
            {{ formatPrice(selectedProperty.pricePerSqm || 0) }} Ft/m²
          </p>

          <p class="text-sm text-gray-500 mb-4">{{ selectedProperty.area }} m²</p>

          <NuxtLink
            :to="`/ingatlan/${selectedProperty.slug || selectedProperty.id}`"
            class="block w-full text-center bg-blue-600 text-white py-2.5 rounded-xl font-semibold hover:bg-blue-700 transition-colors"
          >
            Részletek
          </NuxtLink>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted, watch } from 'vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'

// Mapbox types for CDN-loaded library
interface MapboxGL {
  accessToken: string
  Map: new (options: Record<string, unknown>) => MapboxMapInstance
  NavigationControl: new () => unknown
  LngLatBounds: new () => MapboxLngLatBounds
}

interface MapboxMapInstance {
  addControl: (control: unknown, position?: string) => void
  addSource: (id: string, source: Record<string, unknown>) => void
  addLayer: (layer: Record<string, unknown>) => void
  getSource: (id: string) => { setData: (data: unknown) => void } | undefined
  setLayoutProperty: (layer: string, name: string, value: string) => void
  setPaintProperty: (layer: string, name: string, value: unknown) => void
  getCanvas: () => HTMLCanvasElement
  fitBounds: (bounds: MapboxLngLatBounds, options?: Record<string, unknown>) => void
  on: (event: string, layerOrCallback: string | (() => void), callback?: (e: MapboxMapEvent) => void) => void
  remove: () => void
}

interface MapboxMapEvent {
  features?: Array<{
    properties: Record<string, unknown>
  }>
}

interface MapboxLngLatBounds {
  extend: (coords: [number, number]) => void
}

// Mapbox will be loaded dynamically
let mapboxgl: MapboxGL | null = null

interface HeatmapProperty {
  id: number
  slug?: string
  price: number
  coordinates: [number, number]
  area: number
  display_mode?: string
  photo?: string | null
}

interface Filters {
  listing_type?: string
  category_slug?: string
  subcategory_slug?: string
  location_slug?: string
  location_slugs?: string
  price_min?: string
  price_max?: string
  area_min?: string
  area_max?: string
  is_new_building?: boolean
}

const props = defineProps<{
  filters: Filters
  heatmapMode?: 'per-property' | 'area-average'
}>()

const emit = defineEmits<{
  (e: 'update:heatmapMode', mode: 'per-property' | 'area-average'): void
  (e: 'propertyClick', id: number): void
}>()

const config = useRuntimeConfig()
const mapContainer = ref<HTMLElement | null>(null)
const map = ref<MapboxMapInstance | null>(null)
const loading = ref(true)
const loadingData = ref(false)
const selectedProperty = ref<(HeatmapProperty & { pricePerSqm?: number }) | null>(null)
const heatmapMode = ref<'per-property' | 'area-average'>(props.heatmapMode || 'per-property')
const heatmapData = ref<HeatmapProperty[]>([])

// Fetch heatmap data from API
const fetchHeatmapData = async () => {
  loadingData.value = true

  try {
    const apiUrl = config.public.apiUrl
    const params: Record<string, string> = {}

    // Build query params from filters
    if (props.filters.listing_type) params.listing_type = props.filters.listing_type
    if (props.filters.category_slug) params.category_slug = props.filters.category_slug
    if (props.filters.subcategory_slug) params.subcategory_slug = props.filters.subcategory_slug
    if (props.filters.location_slugs) {
      params.location_slugs = props.filters.location_slugs
    } else if (props.filters.location_slug) {
      params.location_slug = props.filters.location_slug
    }
    if (props.filters.price_min) params.price_min = props.filters.price_min
    if (props.filters.price_max) params.price_max = props.filters.price_max
    if (props.filters.area_min) params.area_min = props.filters.area_min
    if (props.filters.area_max) params.area_max = props.filters.area_max
    if (props.filters.is_new_building) params.is_new_building = '1'

    const response = await $fetch<{ success: boolean; data: HeatmapProperty[]; total: number }>(
      `${apiUrl}/public/v1/estate/heatmap`,
      { query: params }
    )

    if (response.success) {
      heatmapData.value = response.data
    }
  } catch {
    heatmapData.value = []
  } finally {
    loadingData.value = false
  }
}

// Compute properties with price per sqm
const propertiesWithData = computed(() => {
  return heatmapData.value.map((p) => ({
    ...p,
    pricePerSqm: Math.round(p.price / p.area),
  }))
})

// Per-property mode: only show properties with exact display_mode
// These are properties where the user allows exact address/location to be shown
const propertiesForPerPropertyMode = computed(() => {
  return propertiesWithData.value.filter((p) => p.display_mode === 'exact')
})

// Get properties for the current mode
const propertiesForCurrentMode = computed(() => {
  if (heatmapMode.value === 'per-property') {
    return propertiesForPerPropertyMode.value
  }
  // Area-average mode: show all properties (location is anonymized in heatmap)
  return propertiesWithData.value
})

const validPropertiesCount = computed(() => propertiesForCurrentMode.value.length)

// Calculate price statistics for color scale (using percentiles to handle outliers)
// Use all properties for consistent color scale across modes
const priceStats = computed(() => {
  const prices = propertiesWithData.value.map((p) => p.pricePerSqm).sort((a, b) => a - b)
  if (prices.length === 0) return { min: 0, max: 0, avg: 0 }

  // Use 5th and 95th percentile to exclude outliers
  const p5Index = Math.floor(prices.length * 0.05)
  const p95Index = Math.floor(prices.length * 0.95)

  const min = prices[p5Index] || prices[0]
  const max = prices[p95Index] || prices[prices.length - 1]
  const avg = prices.reduce((a, b) => a + b, 0) / prices.length

  return { min, max, avg: Math.round(avg) }
})

// Generate GeoJSON for per-property mode (only exact display_mode)
const geoJsonDataPerProperty = computed(() => ({
  type: 'FeatureCollection' as const,
  features: propertiesForPerPropertyMode.value.map((p) => ({
    type: 'Feature' as const,
    properties: {
      id: p.id,
      price: p.price,
      pricePerSqm: p.pricePerSqm,
      area: p.area,
    },
    geometry: {
      type: 'Point' as const,
      coordinates: p.coordinates,
    },
  })),
}))

// Generate GeoJSON for area-average mode (all properties)
const geoJsonDataHeatmap = computed(() => ({
  type: 'FeatureCollection' as const,
  features: propertiesWithData.value.map((p) => ({
    type: 'Feature' as const,
    properties: {
      id: p.id,
      price: p.price,
      pricePerSqm: p.pricePerSqm,
      area: p.area,
    },
    geometry: {
      type: 'Point' as const,
      coordinates: p.coordinates,
    },
  })),
}))

const setHeatmapMode = (mode: 'per-property' | 'area-average') => {
  heatmapMode.value = mode
  emit('update:heatmapMode', mode)
  updateMapLayers()
  // Recalculate bounds based on visible properties
  fitBounds()
}

const formatPrice = (price: number) => {
  return new Intl.NumberFormat('hu-HU').format(price)
}

const loadMapboxFromCDN = (): Promise<MapboxGL> => {
  return new Promise((resolve, reject) => {
    // Check if already loaded
    const win = window as unknown as Record<string, unknown>
    if (win.mapboxgl) {
      resolve(win.mapboxgl as MapboxGL)
      return
    }

    // Load CSS
    if (!document.querySelector('link[href*="mapbox-gl"]')) {
      const link = document.createElement('link')
      link.rel = 'stylesheet'
      link.href = 'https://api.mapbox.com/mapbox-gl-js/v3.0.1/mapbox-gl.css'
      document.head.appendChild(link)
    }

    // Load JS
    const script = document.createElement('script')
    script.src = 'https://api.mapbox.com/mapbox-gl-js/v3.0.1/mapbox-gl.js'
    script.onload = () => resolve(win.mapboxgl as MapboxGL)
    script.onerror = reject
    document.head.appendChild(script)
  })
}

const initializeMap = async () => {
  if (!mapContainer.value) return

  try {
    // Fetch data first
    await fetchHeatmapData()

    // Load mapbox-gl from CDN
    mapboxgl = await loadMapboxFromCDN()

    if (!mapboxgl?.Map) {
      loading.value = false
      return
    }

    // Set access token
    mapboxgl.accessToken = config.public.mapboxToken

    // Calculate initial center from properties for current mode
    let center: [number, number] = [19.0402, 47.4979] // Budapest default
    const currentProperties = propertiesForCurrentMode.value
    if (currentProperties.length > 0) {
      const lngs = currentProperties.map((p) => p.coordinates[0])
      const lats = currentProperties.map((p) => p.coordinates[1])
      center = [lngs.reduce((a, b) => a + b, 0) / lngs.length, lats.reduce((a, b) => a + b, 0) / lats.length]
    }

    map.value = new mapboxgl.Map({
      container: mapContainer.value,
      style: 'mapbox://styles/mapbox/light-v11',
      center,
      zoom: 11,
    })

    map.value.addControl(new mapboxgl.NavigationControl(), 'bottom-right')

    map.value.on('load', () => {
      loading.value = false
      addMapSource()
      addMapLayers()
      fitBounds()
    })
  } catch {
    loading.value = false
  }
}

const addMapSource = () => {
  if (!map.value) return

  // Source for per-property mode (only exact display_mode properties)
  map.value.addSource('properties-exact', {
    type: 'geojson',
    data: geoJsonDataPerProperty.value,
  })

  // Source for heatmap mode (all properties)
  map.value.addSource('properties-all', {
    type: 'geojson',
    data: geoJsonDataHeatmap.value,
  })
}

const addMapLayers = () => {
  if (!map.value) return

  const { min, max, avg } = priceStats.value

  // Ensure values are strictly ascending for interpolate expressions
  // If no valid data, use fallback values
  const safeMin = min > 0 ? min : 100000
  const safeMax = max > safeMin ? max : safeMin + 1000000
  const safeAvg = avg > safeMin && avg < safeMax ? avg : (safeMin + safeMax) / 2

  // Per-property mode: colored circles (only exact display_mode properties)
  map.value.addLayer({
    id: 'price-circles',
    type: 'circle',
    source: 'properties-exact',
    paint: {
      'circle-radius': ['interpolate', ['linear'], ['zoom'], 8, 6, 12, 10, 16, 16],
      'circle-color': [
        'interpolate',
        ['linear'],
        ['get', 'pricePerSqm'],
        safeMin,
        '#22c55e',
        safeAvg,
        '#eab308',
        safeMax,
        '#ef4444',
      ],
      'circle-stroke-width': 2,
      'circle-stroke-color': '#ffffff',
      'circle-opacity': 0.85,
    },
    layout: {
      visibility: heatmapMode.value === 'per-property' ? 'visible' : 'none',
    },
  })

  // Area average mode: heatmap layer (all properties for anonymized visualization)
  map.value.addLayer({
    id: 'area-heatmap',
    type: 'heatmap',
    source: 'properties-all',
    paint: {
      'heatmap-weight': ['interpolate', ['linear'], ['get', 'pricePerSqm'], safeMin, 0, safeMax, 1],
      'heatmap-intensity': ['interpolate', ['linear'], ['zoom'], 8, 1, 14, 2],
      'heatmap-color': [
        'interpolate',
        ['linear'],
        ['heatmap-density'],
        0,
        'rgba(34, 197, 94, 0)',
        0.2,
        '#22c55e',
        0.4,
        '#84cc16',
        0.6,
        '#eab308',
        0.8,
        '#f97316',
        1,
        '#ef4444',
      ],
      'heatmap-radius': ['interpolate', ['linear'], ['zoom'], 8, 30, 12, 50, 16, 80],
      'heatmap-opacity': 0.8,
    },
    layout: {
      visibility: heatmapMode.value === 'area-average' ? 'visible' : 'none',
    },
  })

  // Click handler for circles (per-property mode only)
  map.value.on('click', 'price-circles', (e: MapboxMapEvent) => {
    if (e.features && e.features.length > 0) {
      const feature = e.features[0]
      const featureProps = feature.properties

      // Find the full property object from exact-only properties
      const property = propertiesForPerPropertyMode.value.find((p) => p.id === featureProps.id)
      if (property) {
        selectedProperty.value = property
        emit('propertyClick', property.id)
      }
    }
  })

  // Change cursor on hover
  map.value.on('mouseenter', 'price-circles', () => {
    if (map.value) map.value.getCanvas().style.cursor = 'pointer'
  })

  map.value.on('mouseleave', 'price-circles', () => {
    if (map.value) map.value.getCanvas().style.cursor = ''
  })
}

const updateMapLayers = () => {
  if (!map.value) return

  map.value.setLayoutProperty('price-circles', 'visibility', heatmapMode.value === 'per-property' ? 'visible' : 'none')

  map.value.setLayoutProperty('area-heatmap', 'visibility', heatmapMode.value === 'area-average' ? 'visible' : 'none')
}

const fitBounds = () => {
  // Use current mode's properties for bounds calculation
  const properties = propertiesForCurrentMode.value
  if (!map.value || !mapboxgl || properties.length === 0) return

  const bounds = new mapboxgl.LngLatBounds()
  properties.forEach((p) => {
    bounds.extend(p.coordinates)
  })

  map.value.fitBounds(bounds, {
    padding: 60,
    maxZoom: 14,
    duration: 1000,
  })
}

// Watch for filter changes - refetch data and update map
watch(
  () => props.filters,
  async () => {
    if (map.value && map.value.getSource('properties-exact')) {
      await fetchHeatmapData()
      // Update both sources with their respective data
      map.value.getSource('properties-exact').setData(geoJsonDataPerProperty.value)
      map.value.getSource('properties-all').setData(geoJsonDataHeatmap.value)

      // Update layer paint properties for new price range
      const { min, max, avg } = priceStats.value
      const safeMin = min > 0 ? min : 100000
      const safeMax = max > safeMin ? max : safeMin + 1000000
      const safeAvg = avg > safeMin && avg < safeMax ? avg : (safeMin + safeMax) / 2

      map.value.setPaintProperty('price-circles', 'circle-color', [
        'interpolate',
        ['linear'],
        ['get', 'pricePerSqm'],
        safeMin,
        '#22c55e',
        safeAvg,
        '#eab308',
        safeMax,
        '#ef4444',
      ])

      map.value.setPaintProperty('area-heatmap', 'heatmap-weight', [
        'interpolate',
        ['linear'],
        ['get', 'pricePerSqm'],
        safeMin,
        0,
        safeMax,
        1,
      ])

      fitBounds()
    }
  },
  { deep: true }
)

// Watch for heatmap mode prop changes
watch(
  () => props.heatmapMode,
  (newMode) => {
    if (newMode && newMode !== heatmapMode.value) {
      heatmapMode.value = newMode
      updateMapLayers()
    }
  }
)

onMounted(() => {
  if (import.meta.client) {
    initializeMap()
  }
})

onUnmounted(() => {
  if (map.value) {
    map.value.remove()
  }
})
</script>

<style scoped>
/* mapbox-gl CSS is loaded from CDN in loadMapboxFromCDN() */

.fade-enter-active,
.fade-leave-active {
  transition:
    opacity 0.2s ease,
    transform 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(10px);
}
</style>
