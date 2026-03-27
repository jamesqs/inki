<template>
  <div>
    <!-- Advanced Search Panel -->
    <Transition
      enter-active-class="transition ease-out duration-200"
      enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 -translate-y-2"
    >
      <div
        v-show="expanded"
        class="mt-4 rounded-xl border border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-900/50"
      >
        <!-- Sort Options (moved to top for better accessibility) -->
        <div class="border-b border-gray-200 dark:border-gray-700 p-5">
          <div class="space-y-2">
            <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
              <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"
                />
              </svg>
              Rendezés
            </label>
            <div class="flex flex-wrap gap-2">
              <button
                v-for="option in sortOptions"
                :key="option.value"
                class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-2 text-sm font-medium transition-colors"
                :class="
                  localFilters.sort_by === option.value
                    ? 'border-blue-500 bg-blue-50 text-blue-700 dark:border-blue-500 dark:bg-blue-900/30 dark:text-blue-400'
                    : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800'
                "
                @click="setSortBy(option.value)"
              >
                {{ option.label }}
                <svg
                  v-if="localFilters.sort_by === option.value"
                  class="h-4 w-4 transition-transform"
                  :class="{ 'rotate-180': localFilters.sort_order === 'asc' }"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Search Fields -->
        <div class="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-3">
          <!-- Search by Name -->
          <div class="space-y-2">
            <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
              <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                />
              </svg>
              Ingatlan neve
            </label>
            <input
              v-model="localFilters.name"
              type="text"
              placeholder="Keresés név alapján..."
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition-colors focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
            />
          </div>

          <!-- Category Filter -->
          <div class="space-y-2">
            <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
              <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                />
              </svg>
              Kategória
            </label>
            <div class="relative">
              <select
                v-model.number="localFilters.category_id"
                class="w-full appearance-none rounded-lg border border-gray-300 bg-white py-2.5 pl-4 pr-10 text-sm text-gray-900 transition-colors focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
              >
                <option :value="null">Összes kategória</option>
                <option v-for="category in categories" :key="category.id" :value="category.id">
                  {{ category.name }}
                </option>
              </select>
              <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                <svg
                  class="h-4 w-4 text-gray-500 dark:text-gray-400"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Listing Type Filter -->
          <div class="space-y-2">
            <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
              <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                />
              </svg>
              Típus
            </label>
            <div class="relative">
              <select
                v-model="localFilters.listing_type"
                class="w-full appearance-none rounded-lg border border-gray-300 bg-white py-2.5 pl-4 pr-10 text-sm text-gray-900 transition-colors focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
              >
                <option :value="null">Összes típus</option>
                <option value="sale">Eladó</option>
                <option value="rent">Kiadó</option>
              </select>
              <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                <svg
                  class="h-4 w-4 text-gray-500 dark:text-gray-400"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Location Filter -->
          <div class="space-y-2">
            <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
              <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                />
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                />
              </svg>
              Helyszín
            </label>
            <div class="relative">
              <select
                v-model.number="localFilters.location_id"
                class="w-full appearance-none rounded-lg border border-gray-300 bg-white py-2.5 pl-4 pr-10 text-sm text-gray-900 transition-colors focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
              >
                <option :value="null">Összes helyszín</option>
                <option v-for="location in locations" :key="location.id" :value="Number(location.id)">
                  {{ location.name }}
                </option>
              </select>
              <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                <svg
                  class="h-4 w-4 text-gray-500 dark:text-gray-400"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Price Range -->
          <div class="space-y-2 sm:col-span-2 lg:col-span-1">
            <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
              <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
              Ártartomány (millió Ft)
            </label>
            <div class="flex items-center gap-2">
              <input
                v-model.number="localFilters.price_min"
                type="number"
                placeholder="Min"
                min="0"
                step="100000"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition-colors focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
              />
              <span class="text-gray-400">-</span>
              <input
                v-model.number="localFilters.price_max"
                type="number"
                placeholder="Max"
                min="0"
                step="100000"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition-colors focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
              />
            </div>
          </div>

          <!-- User Filter -->
          <div class="space-y-2">
            <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
              <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                />
              </svg>
              Feltöltő email
            </label>
            <input
              v-model="localFilters.user_email"
              type="text"
              placeholder="email@example.com"
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition-colors focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
            />
          </div>

          <!-- Date Range -->
          <div class="space-y-2 sm:col-span-2 lg:col-span-1">
            <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
              <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                />
              </svg>
              Publikálás dátuma
            </label>
            <div class="flex items-center gap-2">
              <input
                v-model="localFilters.published_from"
                type="date"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 transition-colors focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
              />
              <span class="text-gray-400">-</span>
              <input
                v-model="localFilters.published_to"
                type="date"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 transition-colors focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
              />
            </div>
          </div>

          <!-- Highlighted Filter -->
          <div class="flex items-center space-x-3 sm:col-span-2 lg:col-span-1">
            <label class="flex cursor-pointer items-center gap-3">
              <input
                v-model="localFilters.is_highlighted"
                type="checkbox"
                class="h-5 w-5 rounded border-gray-300 text-amber-600 focus:ring-amber-500 dark:border-gray-600 dark:bg-gray-900"
              />
              <span class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                <svg class="h-4 w-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
                  />
                </svg>
                Csak kiemelt ingatlanok
              </span>
            </label>
          </div>
        </div>

        <!-- Action Buttons -->
        <div
          class="flex items-center justify-between border-t border-gray-200 bg-white/50 px-5 py-4 dark:border-gray-700 dark:bg-gray-800/50"
        >
          <button
            v-if="hasActiveFilters"
            class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
            @click="clearFilters"
          >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            Szűrők törlése
          </button>
          <div v-else></div>

          <button
            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
            @click="applyFilters"
          >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
              />
            </svg>
            Keresés
          </button>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
interface SearchCategory {
  id: number;
  name: string;
}

interface SearchLocation {
  id: string;
  name: string;
}

interface SearchFilters {
  name?: string | null;
  category_id?: number | null;
  listing_type?: string | null;
  location_id?: number | null;
  price_min?: number | null;
  price_max?: number | null;
  user_email?: string | null;
  published_from?: string | null;
  published_to?: string | null;
  is_highlighted?: boolean;
  sort_by?: string;
  sort_order?: string;
}

const props = withDefaults(
  defineProps<{
    categories: SearchCategory[];
    locations: SearchLocation[];
    expanded?: boolean;
  }>(),
  {
    expanded: false,
  },
);

const emit = defineEmits<{
  'update:filters': [filters: SearchFilters];
  'update:filterCount': [count: number];
}>();

// State
const localFilters = ref({
  name: null as string | null,
  category_id: null as number | null,
  listing_type: null as string | null,
  location_id: null as number | null,
  price_min: null as number | null,
  price_max: null as number | null,
  user_email: null as string | null,
  published_from: null as string | null,
  published_to: null as string | null,
  is_highlighted: false,
  sort_by: 'created_at',
  sort_order: 'desc',
});

// Sort options
const sortOptions = [
  { value: 'created_at', label: 'Létrehozás' },
  { value: 'published_at', label: 'Publikálás' },
  { value: 'price', label: 'Ár' },
  { value: 'name', label: 'Név' },
];

// Computed
const hasActiveFilters = computed(() => {
  return (
    localFilters.value.name ||
    localFilters.value.category_id ||
    localFilters.value.listing_type ||
    localFilters.value.location_id ||
    localFilters.value.price_min ||
    localFilters.value.price_max ||
    localFilters.value.user_email ||
    localFilters.value.published_from ||
    localFilters.value.published_to ||
    localFilters.value.is_highlighted
  );
});

const activeFilterCount = computed(() => {
  let count = 0;
  if (localFilters.value.name) count++;
  if (localFilters.value.category_id) count++;
  if (localFilters.value.listing_type) count++;
  if (localFilters.value.location_id) count++;
  if (localFilters.value.price_min || localFilters.value.price_max) count++;
  if (localFilters.value.user_email) count++;
  if (localFilters.value.published_from || localFilters.value.published_to) count++;
  if (localFilters.value.is_highlighted) count++;
  return count;
});

// Emit filterCount changes
watch(activeFilterCount, (count) => {
  emit('update:filterCount', count);
});

// Methods
const setSortBy = (value: string) => {
  if (localFilters.value.sort_by === value) {
    // Toggle order if same field
    localFilters.value.sort_order = localFilters.value.sort_order === 'desc' ? 'asc' : 'desc';
  } else {
    localFilters.value.sort_by = value;
    localFilters.value.sort_order = 'desc';
  }
  applyFilters();
};

const applyFilters = () => {
  // Remove null/empty/false values
  const filters = Object.fromEntries(
    Object.entries(localFilters.value).filter(([_, value]) => value !== null && value !== '' && value !== false),
  );
  emit('update:filters', filters);
};

const clearFilters = () => {
  localFilters.value = {
    name: null,
    category_id: null,
    listing_type: null,
    location_id: null,
    price_min: null,
    price_max: null,
    user_email: null,
    published_from: null,
    published_to: null,
    is_highlighted: false,
    sort_by: 'created_at',
    sort_order: 'desc',
  };
  applyFilters();
};

// Watch for Enter key
const handleKeydown = (e: KeyboardEvent) => {
  if (e.key === 'Enter' && props.expanded) {
    applyFilters();
  }
};

onMounted(() => {
  window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
  window.removeEventListener('keydown', handleKeydown);
});
</script>
