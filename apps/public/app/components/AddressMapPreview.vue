<template>
  <!-- Hidden mode - show placeholder -->
  <div
    v-if="displayMode === 'hidden'"
    class="w-full h-96 lg:h-128 relative rounded-2xl overflow-hidden border-2 border-gray-200 bg-gray-50 flex items-center justify-center"
  >
    <div class="text-center text-gray-400">
      <MapPinIcon class="w-16 h-16 mx-auto mb-3 opacity-50" />
      <p class="text-lg font-semibold">Térkép nem jelenik meg</p>
      <p class="text-sm mt-1">A helyszín nem lesz megjelenítve a hirdetésben</p>
    </div>
  </div>

  <!-- Show map for 'exact' or 'street' modes -->
  <div v-else class="w-full h-full relative rounded-2xl overflow-hidden border-2 border-gray-200">
    <!-- Loading State -->
    <div v-if="loading" class="absolute inset-0 bg-gray-100 flex items-center justify-center z-10">
      <div class="text-center">
        <svg
          class="animate-spin h-8 w-8 text-gray-400 mx-auto mb-2"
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
        <p class="text-sm text-gray-500">Térkép betöltése...</p>
      </div>
    </div>

    <!-- Error State  -->
    <div v-else-if="error" class="absolute inset-0 bg-gray-100 flex items-center justify-center">
      <div class="text-center text-gray-500">
        <MapPinIcon class="w-12 h-12 mx-auto mb-2 text-gray-400" />
        <p class="text-sm">{{ error }}</p>
      </div>
    </div>

    <!-- Map Container -->
    <div ref="mapContainer" class="w-full h-full" />

    <!-- Drag hint (only show if not readOnly) -->
    <div
      v-if="displayMode === 'exact' && marker && !loading && !readOnly"
      class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-white/90 backdrop-blur-sm px-3 py-1.5 rounded-full shadow-lg text-xs text-gray-700 pointer-events-none"
    >
      Húzd a jelölőt a pontos helyre
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, watch, onMounted, onBeforeUnmount } from 'vue'
import { MapPinIcon } from '@heroicons/vue/24/outline'

interface Props {
  locationName?: string
  address?: string
  zip?: string
  houseNumber?: string
  displayMode?: 'exact' | 'street' | 'hidden'
  initialCoordinates?: [number, number] | null
  readOnly?: boolean
  markerImageUrl?: string
  propertyId?: number | null
}

const props = withDefaults(defineProps<Props>(), {
  locationName: undefined,
  address: undefined,
  zip: undefined,
  houseNumber: undefined,
  displayMode: 'street',
  initialCoordinates: null,
  readOnly: false,
  markerImageUrl: undefined,
  propertyId: null,
})

const emit = defineEmits<{
  'update:coordinates': [coordinates: [number, number]]
  mapInteraction: [{ action: string }]
}>()

const config = useRuntimeConfig()
interface MapboxGL {
  Map: new (options: Record<string, unknown>) => MapboxMap
  NavigationControl: new () => unknown
  Marker: new (options?: Record<string, unknown>) => MapboxMarker
  accessToken: string
}

interface MapboxMap {
  addControl: (control: unknown) => void
  on: (event: string, callback: (...args: unknown[]) => void) => void
  resize: () => void
  setCenter: (center: [number, number]) => void
  setZoom: (zoom: number) => void
  addSource: (id: string, source: Record<string, unknown>) => void
  addLayer: (layer: Record<string, unknown>) => void
  getLayer: (id: string) => unknown
  removeLayer: (id: string) => void
  getSource: (id: string) => unknown
  removeSource: (id: string) => void
  remove: () => void
}

interface MapboxMarker {
  setLngLat: (lngLat: [number, number]) => MapboxMarker
  setDraggable: (draggable: boolean) => MapboxMarker
  addTo: (map: MapboxMap) => MapboxMarker
  remove: () => void
  on: (event: string, callback: () => void) => void
  getLngLat: () => { lng: number; lat: number }
}

const mapContainer = ref<HTMLElement | null>(null)
const map = ref<MapboxMap | null>(null)
const marker = ref<MapboxMarker | null>(null)
const streetCircle = ref<string | null>(null) // Layer ID for street circle
const loading = ref(true)
const error = ref<string | null>(null)
const currentCoordinates = ref<[number, number] | null>(null)
let mapboxgl: MapboxGL | null = null // Module loaded from CDN

// Load Mapbox GL from CDN (more reliable than dynamic import)
const loadMapboxFromCDN = (): Promise<MapboxGL> => {
  return new Promise((resolve, reject) => {
    // Check if already loaded
    if ((window as unknown as Record<string, unknown>).mapboxgl) {
      resolve((window as unknown as Record<string, unknown>).mapboxgl as MapboxGL)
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
    script.onload = () => resolve((window as unknown as Record<string, unknown>).mapboxgl as MapboxGL)
    script.onerror = reject
    document.head.appendChild(script)
  })
}

onMounted(async () => {
  // Don't initialize map if display mode is hidden
  if (props.displayMode === 'hidden') {
    loading.value = false
    return
  }

  if (import.meta.client) {
    await initializeMap()
  }
})

const initializeMap = async () => {
  if (!mapContainer.value) {
    return
  }

  try {
    loading.value = true
    error.value = null

    // Load mapbox-gl from CDN (more reliable than dynamic import)
    mapboxgl = await loadMapboxFromCDN()

    if (!mapboxgl?.Map) {
      error.value = 'Térkép betöltése sikertelen'
      loading.value = false
      return
    }

    mapboxgl.accessToken = config.public.mapboxToken

    // Create map instance centered on Hungary (Budapest)
    map.value = new mapboxgl.Map({
      container: mapContainer.value,
      style: 'mapbox://styles/mapbox/streets-v12',
      center: [19.0402, 47.4979], // Budapest [lng, lat]
      zoom: 11,
    })

    // Add navigation controls
    map.value.addControl(new mapboxgl.NavigationControl())

    // Add map interaction tracking (only for read-only mode / property viewing)
    if (props.readOnly && props.propertyId) {
      let hasTrackedOpen = false

      // Track map open when it loads
      map.value.on('load', () => {
        if (!hasTrackedOpen) {
          emit('mapInteraction', { action: 'open' })
          hasTrackedOpen = true
        }
      })

      // Track zoom interactions
      map.value.on('zoom', () => {
        emit('mapInteraction', { action: 'zoom' })
      })
    }

    // Wait for map to be loaded
    map.value.on('load', async () => {
      // Force resize to ensure map fills container
      setTimeout(() => {
        if (map.value) {
          map.value.resize()
        }
      }, 100)

      loading.value = false

      // If we have a location, geocode and show it
      if (props.locationName || props.address) {
        await geocodeAndShowLocation()
      }
    })
  } catch (_err) {
    error.value = 'Térkép inicializálása sikertelen'
    loading.value = false
  }
}

const geocodeAndShowLocation = async () => {
  if (!map.value) {
    return
  }

  loading.value = true
  error.value = null

  try {
    let lng: number
    let lat: number

    // If we have initial coordinates, use them instead of geocoding
    // NOTE: initialCoordinates are in [lng, lat] format (GeoJSON standard)
    if (props.initialCoordinates && props.initialCoordinates.length === 2) {
      ;[lng, lat] = props.initialCoordinates
    } else {
      // Build address string for geocoding (Hungarian format)
      let searchQuery = ''

      // Format: ZIP City, Street Number, Hungary (most precise for Hungarian addresses)
      if (props.zip && props.locationName && props.address) {
        const streetPart =
          props.displayMode === 'exact' && props.houseNumber ? `${props.address} ${props.houseNumber}` : props.address
        searchQuery = `${props.zip} ${props.locationName}, ${streetPart}, Hungary`
      }
      // Format: City, Street Number, Hungary
      else if (props.locationName && props.address) {
        const streetPart =
          props.displayMode === 'exact' && props.houseNumber ? `${props.address} ${props.houseNumber}` : props.address
        searchQuery = `${props.locationName}, ${streetPart}, Hungary`
      }
      // Format: Just city
      else if (props.locationName) {
        searchQuery = `${props.locationName}, Hungary`
      }
      // Fallback
      else {
        const parts = []
        if (props.address) parts.push(props.address)
        if (props.zip) parts.push(props.zip)
        parts.push('Hungary')
        searchQuery = parts.join(', ')
      }

      // Use Mapbox Geocoding API
      const config = useRuntimeConfig()
      const mapboxToken = config.public.mapboxToken

      const geocodeUrl = `https://api.mapbox.com/geocoding/v5/mapbox.places/${encodeURIComponent(searchQuery)}.json?access_token=${mapboxToken}&country=HU&limit=1`

      const response = await fetch(geocodeUrl)

      if (!response.ok) {
        throw new Error('Geocoding failed')
      }

      const data = await response.json()

      if (data.features && data.features.length > 0) {
        ;[lng, lat] = data.features[0].center
      } else {
        throw new Error('A cím nem található')
      }
    }

    // Safety check: Verify coordinates are in Hungary (roughly)
    // Hungary bounds: lng: 16-23, lat: 45.75-48.6
    if (lng < 16 || lng > 23 || lat < 45.5 || lat > 48.7) {
      error.value = `Érvénytelen koordináták: [${lng.toFixed(2)}, ${lat.toFixed(2)}]. Ez nem Magyarország területén van!`
      loading.value = false
      return
    }

    currentCoordinates.value = [lng, lat]

    // Clear existing markers and layers
    clearMapElements()

    if (props.displayMode === 'exact') {
      // Show marker for exact address
      showExactMarker([lng, lat])
    } else if (props.displayMode === 'street' || props.displayMode === 'street_only') {
      // Highlight the street area by drawing the actual street
      await highlightStreet([lng, lat])
    } else if (props.displayMode === 'city_only') {
      // For city only, just show a marker without street highlight
      showExactMarker([lng, lat])
    }

    // Center map on location
    map.value.setCenter([lng, lat])
    map.value.setZoom(props.displayMode === 'street' ? 16 : 18)

    loading.value = false
  } catch (_err) {
    error.value = 'Helyszín nem található'
    loading.value = false
  }
}

// Clear existing map elements (markers and layers)
const clearMapElements = () => {
  // Remove marker
  if (marker.value) {
    marker.value.remove()
    marker.value = null
  }

  // Remove street circle layer AND inner layers
  if (map.value && streetCircle.value) {
    // Remove main layer
    if (map.value.getLayer(streetCircle.value)) {
      map.value.removeLayer(streetCircle.value)
    }
    // Remove inner layer
    if (map.value.getLayer(streetCircle.value + '-inner')) {
      map.value.removeLayer(streetCircle.value + '-inner')
    }
    // Remove center line layer
    if (map.value.getLayer(streetCircle.value + '-center')) {
      map.value.removeLayer(streetCircle.value + '-center')
    }
    // Remove source
    if (map.value.getSource(streetCircle.value)) {
      map.value.removeSource(streetCircle.value)
    }
    streetCircle.value = null
  }
}

// Show exact marker (draggable or not based on readOnly prop)
const showExactMarker = (coordinates: [number, number]) => {
  if (!map.value) {
    return
  }

  // NAGY PIROS KÖR - BIZTOSAN LÁTSZIK!!!
  const layerId = 'exact-marker-' + Date.now()
  streetCircle.value = layerId

  map.value.addSource(layerId, {
    type: 'geojson',
    data: {
      type: 'Feature',
      properties: {},
      geometry: {
        type: 'Point',
        coordinates: coordinates,
      },
    },
  })

  // Külső piros kör (nagy)
  map.value.addLayer({
    id: layerId,
    type: 'circle',
    source: layerId,
    paint: {
      'circle-radius': 20,
      'circle-color': '#dc2626',
      'circle-opacity': 0.8,
      'circle-stroke-width': 4,
      'circle-stroke-color': '#ffffff',
      'circle-stroke-opacity': 1,
    },
  })

  // Belső fehér kör
  map.value.addLayer({
    id: layerId + '-inner',
    type: 'circle',
    source: layerId,
    paint: {
      'circle-radius': 8,
      'circle-color': '#ffffff',
      'circle-opacity': 1,
    },
  })
}

// Highlight the street area using OpenStreetMap Overpass API to get actual street geometry
const highlightStreet = async (center: [number, number]) => {
  if (!map.value) return

  const streetName = props.address
  const city = props.locationName
  // zip is available via props.zip if needed for geocoding

  if (!streetName || !city) {
    drawSimpleCircle(center)
    return
  }

  try {
    // Use OpenStreetMap Overpass API to get actual street geometry
    const [centerLng, centerLat] = center

    // Overpass query to find the street by name and location
    // Több változatot próbálunk: eredeti név, ékezetek nélkül, utca/út nélkül
    const streetNameVariants = [
      streetName,
      streetName.replace('utca', '').replace('út', '').trim(),
      streetName.normalize('NFD').replace(/[\u0300-\u036f]/g, ''), // ékezetek nélkül
    ]

    // Overpass query több névváltozattal
    const nameQueries = streetNameVariants
      .map((name) => `way["highway"]["name"~"${name}",i](around:2000,${centerLat},${centerLng});`)
      .join('\n        ')

    const overpassQuery = `
      [out:json][timeout:15];
      (
        ${nameQueries}
      );
      out geom;
    `

    const overpassUrl = 'https://overpass-api.de/api/interpreter'
    const response = await fetch(overpassUrl, {
      method: 'POST',
      body: overpassQuery,
    })

    if (!response.ok) {
      throw new Error('Overpass API request failed')
    }

    const data = await response.json()

    if (data.elements && data.elements.length > 0) {
      // Collect ALL streets with geometry
      interface OverpassElement {
        type: string
        geometry: Array<{ lat: number; lon: number }>
      }

      const streets = data.elements.filter(
        (el: OverpassElement) => el.type === 'way' && el.geometry && el.geometry.length > 0
      )

      if (streets.length > 0) {
        // Válasszuk ki a legközelebbi utcát a középponthoz
        let closestStreet = streets[0]
        let minDistance = Infinity

        streets.forEach((street: OverpassElement) => {
          // Számítsuk ki az első pont távolságát a központtól
          const firstPoint = street.geometry[0]
          const distance = Math.sqrt(Math.pow(firstPoint.lat - centerLat, 2) + Math.pow(firstPoint.lon - centerLng, 2))
          if (distance < minDistance) {
            minDistance = distance
            closestStreet = street
          }
        })

        // Convert OSM geometry to GeoJSON coordinates [lng, lat]
        const streetPoints = closestStreet.geometry.map((node: { lon: number; lat: number }) => [node.lon, node.lat])

        // Create polyline layer
        const layerId = 'street-highlight-' + Date.now()
        streetCircle.value = layerId

        map.value.addSource(layerId, {
          type: 'geojson',
          data: {
            type: 'Feature',
            properties: {},
            geometry: {
              type: 'LineString',
              coordinates: streetPoints,
            },
          },
        })

        // VASTAG PIROS CSÍK AZ UTCÁN!
        map.value.addLayer({
          id: layerId,
          type: 'line',
          source: layerId,
          paint: {
            'line-color': '#dc2626',
            'line-width': 10,
            'line-opacity': 0.9,
            'line-blur': 1,
          },
        })

        // Fehér vonal a közepén, hogy jobban látszódjon
        map.value.addLayer({
          id: layerId + '-center',
          type: 'line',
          source: layerId,
          paint: {
            'line-color': '#ffffff',
            'line-width': 3,
            'line-opacity': 0.7,
          },
        })

        return
      }
    }

    // Próbálj Mapbox-szal utca geometriát lekérni
    await drawStreetFromMapbox(center, streetName, city)
  } catch (_err) {
    drawSimpleCircle(center)
  }
}

// Try to get street geometry from Mapbox as fallback
const drawStreetFromMapbox = async (center: [number, number], streetName: string, city: string) => {
  if (!map.value) return

  try {
    const config = useRuntimeConfig()
    const mapboxToken = config.public.mapboxToken
    const searchQuery = `${streetName}, ${city}, Hungary`

    const geocodeUrl = `https://api.mapbox.com/geocoding/v5/mapbox.places/${encodeURIComponent(searchQuery)}.json?access_token=${mapboxToken}&country=HU&types=address&limit=10`

    const response = await fetch(geocodeUrl)
    const data = await response.json()

    if (data.features && data.features.length > 1) {
      // Ha van több találat ugyanazon az utcán, vegyük az összeset
      interface GeocodingFeature {
        place_name: string
        center: [number, number]
      }

      const streetPoints = data.features
        .filter((f: GeocodingFeature) => f.place_name.includes(streetName))
        .map((f: GeocodingFeature) => f.center)

      if (streetPoints.length > 1) {
        const layerId = 'street-highlight-' + Date.now()
        streetCircle.value = layerId

        map.value.addSource(layerId, {
          type: 'geojson',
          data: {
            type: 'Feature',
            properties: {},
            geometry: {
              type: 'LineString',
              coordinates: streetPoints,
            },
          },
        })

        map.value.addLayer({
          id: layerId,
          type: 'line',
          source: layerId,
          paint: {
            'line-color': '#dc2626',
            'line-width': 10,
            'line-opacity': 0.9,
            'line-blur': 1,
          },
        })

        map.value.addLayer({
          id: layerId + '-center',
          type: 'line',
          source: layerId,
          paint: {
            'line-color': '#ffffff',
            'line-width': 3,
            'line-opacity': 0.7,
          },
        })

        return
      }
    }
  } catch {
    // Mapbox street geometry lookup failed, fall back to circle
  }

  // Ha Mapbox sem működött, rajzolj kört
  drawSimpleCircle(center)
}

// Fallback: draw a BIG RED CIRCLE if street geocoding fails
const drawSimpleCircle = (center: [number, number]) => {
  if (!map.value) return

  const layerId = 'street-highlight-' + Date.now()
  streetCircle.value = layerId

  map.value.addSource(layerId, {
    type: 'geojson',
    data: {
      type: 'Feature',
      properties: {},
      geometry: {
        type: 'Point',
        coordinates: center,
      },
    },
  })

  // NAGY PIROS KÖR - utca közelében
  map.value.addLayer({
    id: layerId,
    type: 'circle',
    source: layerId,
    paint: {
      'circle-radius': 50,
      'circle-color': '#dc2626',
      'circle-opacity': 0.4,
      'circle-stroke-width': 4,
      'circle-stroke-color': '#dc2626',
      'circle-stroke-opacity': 0.9,
    },
  })
}

// Watch for address changes and re-geocode
watch(
  () => [props.locationName, props.address, props.zip, props.houseNumber, props.displayMode],
  async (newValues, oldValues) => {
    const [newLocation, newAddress, newZip, newHouseNumber, newMode] = newValues
    const [oldLocation, oldAddress, oldZip, oldHouseNumber, oldMode] = oldValues || []

    // Skip if map not initialized or in hidden mode
    if (!map.value || newMode === 'hidden') {
      return
    }

    // Check if address-related props changed (not just display mode)
    const addressChanged =
      newLocation !== oldLocation || newAddress !== oldAddress || newZip !== oldZip || newHouseNumber !== oldHouseNumber

    const displayModeChanged = newMode !== oldMode

    if (addressChanged) {
      await geocodeAndShowLocation()
    } else if (displayModeChanged && currentCoordinates.value) {
      // Only display mode changed, just update marker/circle
      clearMapElements()

      const [lng, lat] = currentCoordinates.value

      if (newMode === 'exact') {
        showExactMarker([lng, lat])
        map.value.setZoom(18)
      } else if (newMode === 'street') {
        await highlightStreet([lng, lat])
        map.value.setZoom(16)
      }
    }
  },
  { deep: true }
)

// Resize map to fit container and re-center
const resizeMap = () => {
  if (map.value) {
    map.value.resize()

    // Re-center on the current coordinates after resize
    if (currentCoordinates.value) {
      const [lng, lat] = currentCoordinates.value
      map.value.setCenter([lng, lat])
    }
  }
}

// Expose methods to allow parent to trigger updates manually
defineExpose({
  updateLocation: geocodeAndShowLocation,
  resizeMap,
})

// Cleanup
onBeforeUnmount(() => {
  clearMapElements()
  if (map.value) {
    map.value.remove()
    map.value = null
  }
})
</script>

<style scoped>
/* Mapbox CSS is loaded from CDN in loadMapboxFromCDN() */

.custom-marker {
  cursor: pointer;
}

.custom-marker svg {
  display: block;
  filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
}
</style>
