<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 bg-orange-50 dark:bg-orange-900/30 rounded-xl flex items-center justify-center">
        <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
          />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
      </div>
      <div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Térkép pozíció</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Ingatlan pontos helyének beállítása</p>
      </div>
    </div>

    <!-- Info Banner -->
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-4">
      <div class="flex items-start gap-3">
        <svg
          class="w-5 h-5 text-blue-600 dark:text-blue-400 mt-0.5 flex-shrink-0"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
        <div class="flex-1">
          <h4 class="text-sm font-medium text-blue-900 dark:text-blue-300 mb-1">Helyszín beállítása</h4>
          <p class="text-sm text-blue-700 dark:text-blue-400">
            Az első fülön megadott cím alapján keressük meg a helyszínt. Kattints a "Keresés a térképen" gombra, majd
            húzd a jelölőt a pontos pozícióra.
          </p>
        </div>
      </div>
    </div>

    <!-- Address Display -->
    <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4">
      <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jelenlegi cím:</h4>
      <p class="text-gray-900 dark:text-white">
        <template v-if="fullAddress">
          {{ fullAddress }}
        </template>
        <span v-else class="text-gray-400 dark:text-gray-500 italic"
          >Még nincs cím megadva. Kérlek töltsd ki az első fülön.</span
        >
      </p>
    </div>

    <!-- Geocode Button -->
    <div class="flex items-center gap-3 flex-wrap">
      <button
        type="button"
        :disabled="!fullAddress || isGeocoding"
        class="inline-flex items-center px-5 py-2.5 rounded-lg text-sm font-medium transition-all disabled:opacity-50 disabled:cursor-not-allowed bg-blue-600 text-white hover:bg-blue-700 shadow-lg shadow-blue-500/25"
        @click="geocodeAddress"
      >
        <svg v-if="isGeocoding" class="w-4 h-4 mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          ></path>
        </svg>
        <svg v-else class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
          />
        </svg>
        Keresés a térképen
      </button>
      <p class="text-sm text-gray-500 dark:text-gray-400">Kattints a cím megkereséséhez</p>
    </div>

    <!-- Map Container -->
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
      <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 border-b border-gray-200 dark:border-gray-600">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
              />
            </svg>
            <span class="text-sm font-medium text-gray-900 dark:text-white">Húzd a jelölőt a pontos helyre</span>
          </div>
          <p v-if="localForm.latitude && localForm.longitude" class="text-xs text-gray-500 dark:text-gray-400">
            {{ localForm.latitude.toFixed(6) }}, {{ localForm.longitude.toFixed(6) }}
          </p>
        </div>
      </div>
      <div id="property-map" class="w-full h-[500px]"></div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted, onUnmounted, nextTick } from 'vue';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

interface PropertyForm {
  zip_code: string;
  address: string;
  house_number: string;
  latitude: number | null;
  longitude: number | null;
  location_id: number | null;
}

const props = defineProps<{
  form: PropertyForm;
}>();

const emit = defineEmits<{
  'update:coordinates': [coordinates: { latitude: number; longitude: number }];
}>();

// Local form state
const localForm = ref({
  zip_code: props.form.zip_code,
  address: props.form.address,
  house_number: props.form.house_number,
  latitude: props.form.latitude,
  longitude: props.form.longitude,
});

// Map state
let map: L.Map | null = null;
let marker: L.Marker | null = null;
const isGeocoding = ref(false);

// Default location (Budapest, Hungary)
const DEFAULT_LAT = 47.4979;
const DEFAULT_LNG = 19.0402;

// Computed full address
const fullAddress = computed(() => {
  const parts = [localForm.value.address, localForm.value.house_number, localForm.value.zip_code].filter(Boolean);
  return parts.length > 0 ? parts.join(', ') : '';
});

// Sync local form with parent form
watch(
  () => props.form,
  (newForm) => {
    localForm.value = {
      zip_code: newForm.zip_code,
      address: newForm.address,
      house_number: newForm.house_number,
      latitude: newForm.latitude,
      longitude: newForm.longitude,
    };
  },
  { deep: true },
);

// Watch for local form changes and emit to parent
watch(
  localForm,
  (newValue) => {
    if (newValue.latitude && newValue.longitude) {
      emit('update:coordinates', {
        latitude: newValue.latitude,
        longitude: newValue.longitude,
      });
    }
  },
  { deep: true },
);

const initMap = () => {
  nextTick(() => {
    const mapElement = document.getElementById('property-map');
    if (!mapElement || map) return;

    // Use existing coordinates or default location
    const lat = localForm.value.latitude || DEFAULT_LAT;
    const lng = localForm.value.longitude || DEFAULT_LNG;

    // Initialize map
    map = L.map('property-map').setView([lat, lng], 13);

    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
      maxZoom: 19,
    }).addTo(map);

    // Add draggable marker
    marker = L.marker([lat, lng], {
      draggable: true,
    }).addTo(map);

    // Update coordinates when marker is dragged
    marker.on('dragend', () => {
      if (!marker) return;
      const position = marker.getLatLng();
      localForm.value.latitude = position.lat;
      localForm.value.longitude = position.lng;
    });

    // Allow clicking on map to move marker
    map.on('click', (e: L.LeafletMouseEvent) => {
      if (!marker) return;
      marker.setLatLng(e.latlng);
      localForm.value.latitude = e.latlng.lat;
      localForm.value.longitude = e.latlng.lng;
    });

    // Set initial coordinates if they exist
    if (localForm.value.latitude && localForm.value.longitude) {
      marker.setLatLng([localForm.value.latitude, localForm.value.longitude]);
      map.setView([localForm.value.latitude, localForm.value.longitude], 15);
    }
  });
};

const geocodeAddress = async () => {
  if (!localForm.value.address) return;

  try {
    isGeocoding.value = true;

    // Build address string
    const addressParts = [
      localForm.value.address,
      localForm.value.house_number,
      localForm.value.zip_code,
      'Hungary', // Default to Hungary
    ]
      .filter(Boolean)
      .join(', ');

    // Use Nominatim API for geocoding
    const response = await fetch(
      `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(addressParts)}&limit=1`,
    );

    if (!response.ok) throw new Error('Geocoding failed');

    const data = await response.json();

    if (data && data.length > 0) {
      const { lat, lon } = data[0];
      localForm.value.latitude = parseFloat(lat);
      localForm.value.longitude = parseFloat(lon);

      // Update map and marker if initialized
      if (map && marker) {
        const latLng = L.latLng(parseFloat(lat), parseFloat(lon));
        marker.setLatLng(latLng);
        map.setView(latLng, 17); // Zoom closer when geocoding
      }
    } else {
      console.warn('No results found for address');
    }
  } catch (error) {
    console.error('Geocoding error:', error);
  } finally {
    isGeocoding.value = false;
  }
};

onMounted(() => {
  initMap();
});

onUnmounted(() => {
  if (map) {
    map.remove();
    map = null;
    marker = null;
  }
});
</script>
