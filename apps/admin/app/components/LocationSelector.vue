<template>
  <div class="relative">
    <!-- Search Input -->
    <div class="relative">
      <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
        <svg v-if="!isLoading" class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
          />
        </svg>
        <svg v-else class="w-5 h-5 text-gray-400 animate-spin" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          ></path>
        </svg>
      </div>
      <input
        v-model="searchQuery"
        type="text"
        :placeholder="placeholder"
        class="w-full pl-10 pr-4 py-2.5 rounded-lg border bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors"
        :class="error ? 'border-red-500' : 'border-gray-300 dark:border-gray-600'"
        @focus="showDropdown = true"
        @input="handleSearch"
      />
      <button
        v-if="searchQuery && selectedLocation"
        type="button"
        class="absolute inset-y-0 right-0 pr-3 flex items-center"
        @click="clearSelection"
      >
        <svg
          class="w-4 h-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Dropdown -->
    <Transition
      enter-active-class="transition ease-out duration-100"
      enter-from-class="transform opacity-0 scale-95"
      enter-to-class="transform opacity-100 scale-100"
      leave-active-class="transition ease-in duration-75"
      leave-from-class="transform opacity-100 scale-100"
      leave-to-class="transform opacity-0 scale-95"
    >
      <div
        v-if="showDropdown && (filteredLocations.length > 0 || isLoading)"
        class="absolute z-50 w-full mt-1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg max-h-80 overflow-hidden"
      >
        <!-- Loading state -->
        <div v-if="isLoading" class="p-4 text-center text-gray-500 dark:text-gray-400">
          <svg class="w-5 h-5 animate-spin inline mr-2" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path
              class="opacity-75"
              fill="currentColor"
              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
            ></path>
          </svg>
          Keresés...
        </div>

        <!-- No results -->
        <div
          v-else-if="filteredLocations.length === 0 && searchQuery.length >= 2"
          class="p-4 text-center text-gray-500 dark:text-gray-400"
        >
          Nincs találat
        </div>

        <!-- Location list -->
        <div v-else class="max-h-60 overflow-y-auto">
          <button
            v-for="location in filteredLocations"
            :key="location.id"
            type="button"
            class="w-full p-3 text-left hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700 last:border-b-0 transition-colors"
            :class="{ 'bg-blue-50 dark:bg-blue-900/30': selectedLocation?.id === location.id }"
            @click="selectLocation(location)"
          >
            <div class="font-medium text-gray-900 dark:text-white">{{ location.name }}</div>
            <div v-if="location.county" class="text-sm text-gray-500 dark:text-gray-400">{{ location.county }}</div>
          </button>
        </div>

        <!-- Pagination -->
        <div
          v-if="pagination.last_page > 1"
          class="border-t border-gray-200 dark:border-gray-700 p-2 bg-gray-50 dark:bg-gray-900"
        >
          <div class="flex items-center justify-between text-sm">
            <span class="text-gray-500 dark:text-gray-400">
              {{ pagination.current_page }} / {{ pagination.last_page }} oldal
            </span>
            <div class="flex gap-1">
              <button
                type="button"
                :disabled="pagination.current_page <= 1"
                class="p-1.5 rounded border border-gray-300 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed"
                @click.stop="goToPage(pagination.current_page - 1)"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
              </button>
              <button
                type="button"
                :disabled="pagination.current_page >= pagination.last_page"
                class="p-1.5 rounded border border-gray-300 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed"
                @click.stop="goToPage(pagination.current_page + 1)"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </Transition>

    <!-- Overlay to close dropdown -->
    <div v-if="showDropdown" class="fixed inset-0 z-40" @click="showDropdown = false"></div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue';

interface Location {
  id: number;
  name: string;
  county?: string;
}

interface LocationResponse {
  data: Location[];
  meta: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
}

interface Location {
  id: number;
  name: string;
  county?: string;
}

const props = withDefaults(
  defineProps<{
    modelValue?: number | null;
    placeholder?: string;
    error?: string;
    initialLocation?: Location | null;
  }>(),
  {
    modelValue: undefined,
    placeholder: undefined,
    error: undefined,
    initialLocation: undefined,
  },
);

const emit = defineEmits<{
  'update:modelValue': [value: number | null];
  'location-selected': [location: Location | null];
}>();

// State
const searchQuery = ref('');
const showDropdown = ref(false);
const isLoading = ref(false);
const locations = ref<Location[]>([]);
const selectedLocation = ref<Location | null>(null);
const currentPage = ref(1);
const searchTimeout = ref<NodeJS.Timeout | null>(null);

const pagination = ref({
  current_page: 1,
  last_page: 1,
  per_page: 15,
  total: 0,
});

// Computed
const filteredLocations = computed(() => {
  return locations.value;
});

// Methods
const fetchLocations = async (page: number = 1, search: string = '') => {
  try {
    isLoading.value = true;

    const params = new URLSearchParams({
      page: page.toString(),
    });

    if (search) {
      params.append('search', search);
    }

    const response = await fetch(`/api/locations?${params}`);
    if (!response.ok) {
      console.error('Failed to fetch locations:', response.status);
      return;
    }

    const data: LocationResponse = await response.json();

    // Always replace the data (pagination, not infinite scroll)
    locations.value = data.data || [];
    pagination.value = data.meta;
    currentPage.value = page;
  } catch (error) {
    console.error('Error fetching locations:', error);
  } finally {
    isLoading.value = false;
  }
};

const handleSearch = () => {
  if (searchTimeout.value) {
    clearTimeout(searchTimeout.value);
  }

  // If user is typing and there's a selected location, clear the selection
  // so the user can search freely
  if (selectedLocation.value) {
    selectedLocation.value = null;
    emit('update:modelValue', null);
    emit('location-selected', null);
  }

  // Ensure dropdown is visible while typing
  showDropdown.value = true;

  const searchTerm = searchQuery.value.trim();
  searchTimeout.value = setTimeout(() => {
    if (searchTerm.length >= 2) {
      fetchLocations(1, searchTerm);
    } else if (searchTerm.length === 0) {
      fetchLocations(1, '');
    }
  }, 300);
};

const goToPage = (page: number) => {
  if (page >= 1 && page <= pagination.value.last_page) {
    // Only include search term if there's no selected location
    const searchTerm = selectedLocation.value ? '' : searchQuery.value.trim();
    fetchLocations(page, searchTerm);
  }
};

const selectLocation = (location: Location) => {
  selectedLocation.value = location;
  searchQuery.value = location.name + (location.county ? ` (${location.county})` : '');
  showDropdown.value = false;

  emit('update:modelValue', location.id);
  emit('location-selected', location);
};

const clearSelection = () => {
  selectedLocation.value = null;
  searchQuery.value = '';
  emit('update:modelValue', null);
  emit('location-selected', null);
};

const loadSelectedLocation = async () => {
  // First, check if we have an initialLocation prop - use it directly without API call
  if (props.initialLocation && props.initialLocation.id === props.modelValue) {
    selectedLocation.value = props.initialLocation;
    searchQuery.value =
      props.initialLocation.name + (props.initialLocation.county ? ` (${props.initialLocation.county})` : '');
    return;
  }

  if (props.modelValue) {
    try {
      const url = `/api/locations/${props.modelValue}`;
      const response = await fetch(url);
      if (response.ok) {
        const data = await response.json();
        const location = data.data || data;
        selectedLocation.value = location;
        searchQuery.value = location.name + (location.county ? ` (${location.county})` : '');
      } else {
        console.error('📍 Failed to load location, status:', response.status);
      }
    } catch (error) {
      console.error('📍 Error loading selected location:', error);
    }
  }
};

// Watch for external value changes
watch(
  () => props.modelValue,
  (newValue, _oldValue) => {
    if (newValue !== selectedLocation.value?.id) {
      if (newValue) {
        loadSelectedLocation();
      } else {
        selectedLocation.value = null;
        searchQuery.value = '';
      }
    }
  },
  { immediate: true },
);

// Watch for initialLocation changes (e.g., when parent loads data async)
watch(
  () => props.initialLocation,
  (newLocation) => {
    if (newLocation && newLocation.id === props.modelValue && !selectedLocation.value) {
      selectedLocation.value = newLocation;
      searchQuery.value = newLocation.name + (newLocation.county ? ` (${newLocation.county})` : '');
    }
  },
  { immediate: true },
);

// Lifecycle
onMounted(() => {
  fetchLocations();
});

onBeforeUnmount(() => {
  if (searchTimeout.value) {
    clearTimeout(searchTimeout.value);
  }
});
</script>
