<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <nav class="mb-2">
          <ol class="flex items-center gap-2 text-sm">
            <li>
              <NuxtLink to="/" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                Kezdőlap
              </NuxtLink>
            </li>
            <li class="text-gray-400 dark:text-gray-500">/</li>
            <li>
              <NuxtLink
                to="/listings/settings/categories"
                class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300"
              >
                Beállítások
              </NuxtLink>
            </li>
            <li class="text-gray-400 dark:text-gray-500">/</li>
            <li class="text-blue-600 dark:text-blue-400">Települések</li>
          </ol>
        </nav>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Települések</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Városok és települések kezelése</p>
      </div>
      <button
        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
        @click="openCreateModal"
      >
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Új település
      </button>
    </div>

    <!-- Search -->
    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
      <div class="relative max-w-md">
        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
          <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
            />
          </svg>
        </div>
        <input
          v-model="searchTerm"
          type="text"
          placeholder="Keresés települések között..."
          class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-10 pr-4 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
        />
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="isLoading" class="rounded-xl border border-gray-200 bg-white p-12 dark:border-gray-700 dark:bg-gray-800">
      <div class="flex items-center justify-center gap-3 text-gray-500 dark:text-gray-400">
        <svg class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          />
        </svg>
        <span>Betöltés...</span>
      </div>
    </div>

    <!-- Empty State -->
    <div
      v-else-if="displayedLocations.length === 0"
      class="rounded-xl border border-gray-200 bg-white p-12 text-center dark:border-gray-700 dark:bg-gray-800"
    >
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
        />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
      </svg>
      <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">Nincs település</h3>
      <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Kezdd el az első település létrehozásával</p>
      <button
        class="mt-6 inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700"
        @click="openCreateModal"
      >
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Új település
      </button>
    </div>

    <!-- Data Table -->
    <div v-else class="rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
      <!-- Desktop Table -->
      <div class="hidden overflow-x-auto lg:block">
        <table class="w-full">
          <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-900">
            <tr>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Név
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Megye
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Típus
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Koordináták
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Fontosság
              </th>
              <th
                class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Műveletek
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            <tr
              v-for="location in displayedLocations"
              :key="location.id"
              class="cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50"
              @click="viewLocation(location)"
            >
              <td class="px-6 py-4">
                <div class="font-medium text-gray-900 dark:text-white">{{ location.name }}</div>
                <div v-if="location.slug" class="text-xs text-gray-500 dark:text-gray-400">{{ location.slug }}</div>
              </td>
              <td class="px-6 py-4">
                <span
                  v-if="location.county"
                  class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 dark:bg-blue-900/30 dark:text-blue-400"
                >
                  {{ location.county.name }}
                </span>
                <span v-else class="text-gray-400 dark:text-gray-500">-</span>
              </td>
              <td class="px-6 py-4">
                <span v-if="location.type" :class="getTypeBadgeClass(location.type)">
                  {{ getTypeLabel(location.type) }}
                </span>
                <span v-else class="text-gray-400 dark:text-gray-500">-</span>
              </td>
              <td class="px-6 py-4">
                <div
                  v-if="location.lat && location.lng"
                  class="flex items-center gap-1 text-sm text-gray-600 dark:text-gray-400"
                >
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
                  <span>{{ location.lat?.toFixed(4) }}, {{ location.lng?.toFixed(4) }}</span>
                </div>
                <span v-else class="text-gray-400 dark:text-gray-500">-</span>
              </td>
              <td class="px-6 py-4">
                <span
                  v-if="location.importance"
                  class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-900/30 dark:text-amber-400"
                >
                  {{ location.importance }}
                </span>
                <span v-else class="text-gray-400 dark:text-gray-500">-</span>
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center justify-end gap-1">
                  <button
                    class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                    title="Szerkesztés"
                    @click.stop="editLocation(location)"
                  >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                      />
                    </svg>
                  </button>
                  <button
                    class="rounded-lg p-2 text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                    title="Törlés"
                    @click.stop="deleteLocation(location)"
                  >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                      />
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Mobile Cards -->
      <div class="divide-y divide-gray-200 dark:divide-gray-700 lg:hidden">
        <div
          v-for="location in displayedLocations"
          :key="location.id"
          class="cursor-pointer p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50"
          @click="viewLocation(location)"
        >
          <div class="flex items-start justify-between gap-4">
            <div class="min-w-0 flex-1">
              <h3 class="font-medium text-gray-900 dark:text-white">{{ location.name }}</h3>
              <p v-if="location.slug" class="text-xs text-gray-500 dark:text-gray-400">{{ location.slug }}</p>
            </div>
            <div v-if="location.importance" class="flex-shrink-0">
              <span
                class="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-900/30 dark:text-amber-400"
              >
                {{ location.importance }}
              </span>
            </div>
          </div>
          <div class="mt-2 flex flex-wrap items-center gap-2">
            <span
              v-if="location.county"
              class="inline-flex items-center rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800 dark:bg-blue-900/30 dark:text-blue-400"
            >
              {{ location.county.name }}
            </span>
            <span v-if="location.type" :class="getTypeBadgeClass(location.type)">
              {{ getTypeLabel(location.type) }}
            </span>
            <div
              v-if="location.lat && location.lng"
              class="flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400"
            >
              <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                />
              </svg>
              <span>{{ location.lat?.toFixed(2) }}, {{ location.lng?.toFixed(2) }}</span>
            </div>
          </div>
          <div class="mt-3 flex items-center justify-end gap-1 border-t border-gray-100 pt-3 dark:border-gray-700">
            <button
              class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700"
              @click.stop="editLocation(location)"
            >
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                />
              </svg>
            </button>
            <button
              class="rounded-lg p-1.5 text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
              @click.stop="deleteLocation(location)"
            >
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div
        v-if="locationsStore.hasPagination && locationsStore.totalPages > 1"
        class="flex items-center justify-between border-t border-gray-200 px-4 py-3 dark:border-gray-700 sm:px-6"
      >
        <div class="hidden sm:block">
          <p class="text-sm text-gray-700 dark:text-gray-300">
            <span class="font-medium">{{ locationsStore.pagination?.from || 1 }}</span>
            -
            <span class="font-medium">{{ locationsStore.pagination?.to || displayedLocations.length }}</span>
            /
            <span class="font-medium">{{ locationsStore.totalItems }}</span>
            település
          </p>
        </div>
        <div class="flex flex-1 justify-between gap-2 sm:justify-end">
          <button
            :disabled="locationsStore.currentPage <= 1"
            class="relative inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="handlePageChange(locationsStore.currentPage - 1)"
          >
            Előző
          </button>
          <button
            :disabled="locationsStore.currentPage >= locationsStore.totalPages"
            class="relative inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="handlePageChange(locationsStore.currentPage + 1)"
          >
            Következő
          </button>
        </div>
      </div>
    </div>

    <!-- Create Location Modal -->
    <Modal-Location-Create
      v-if="showCreateModal"
      @location-created="onLocationCreated"
      @close="showCreateModal = false"
    />

    <!-- Edit Location Modal -->
    <Modal-Location-Edit
      v-if="showEditModal && editingLocation"
      :location="editingLocation"
      @location-updated="onLocationUpdated"
      @close="showEditModal = false"
    />
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  layout: 'default',
});

const _router = useRouter();
const toast = useToast();

interface Location {
  id: string;
  name: string;
  slug?: string;
  importance?: number;
  county_id?: number | null;
  county?: {
    id: number;
    name: string;
    country_code?: string;
  };
  type?: string;
  lat?: number | null;
  lng?: number | null;
  zip_codes?: { id: number; code: string }[];
  created_at?: string;
  updated_at?: string;
}

// Initialize the locations store
const locationsStore = useLocationsStore();

// State
const searchTerm = ref('');
const showCreateModal = ref(false);
const showEditModal = ref(false);
const editingLocation = ref<Location | null>(null);
const isLoading = ref(false);

// Computed properties
const displayedLocations = computed(() => {
  let locations = locationsStore.locations || [];

  // Client-side search filter (only on current page data)
  if (searchTerm.value) {
    const term = searchTerm.value.toLowerCase();
    locations = locations.filter((location: Location) => location.name.toLowerCase().includes(term));
  }

  return locations;
});

// Methods
const _formatDate = (dateString?: string) => {
  if (!dateString) return '-';
  try {
    return new Date(dateString).toLocaleDateString('hu-HU', {
      year: 'numeric',
      month: 'short',
      day: 'numeric',
    });
  } catch {
    return '-';
  }
};

const getTypeLabel = (type: string): string => {
  const labels: Record<string, string> = {
    city: 'Város',
    town: 'Nagyközség',
    village: 'Község',
    district: 'Kerület',
    capital: 'Főváros',
  };
  return labels[type] || type;
};

const getTypeBadgeClass = (type: string): string => {
  const baseClasses = 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium';
  const typeClasses: Record<string, string> = {
    city: 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400',
    town: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
    village: 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
    district: 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-400',
    capital: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
  };
  return `${baseClasses} ${typeClasses[type] || typeClasses['village']}`;
};

const viewLocation = (location: Location) => {
  editLocation(location);
};

const editLocation = (location: Location) => {
  editingLocation.value = location;
  showEditModal.value = true;
};

const deleteLocation = async (location: Location) => {
  if (!confirm(`Biztosan törölni akarod "${location.name}" települést?`)) {
    return;
  }

  const authStore = useAuthStore();
  const token = authStore.token;
  if (!token) {
    toast.add({
      title: 'Hiba',
      description: 'Nincs authentikációs token',
      color: 'error',
    });
    return;
  }

  try {
    const response = await fetch(`/api/locations/${location.id}`, {
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
    });

    if (!response.ok) {
      const errorData = await response.json().catch(() => ({}));
      throw new Error(errorData.message || `HTTP hiba: ${response.status}`);
    }

    toast.add({
      title: 'Sikeres',
      description: 'Település törölve',
      color: 'success',
    });
    await locationsStore.fetchLocations(false, locationsStore.currentPage);
  } catch (err) {
    console.error('Error deleting location:', err);
    toast.add({
      title: 'Hiba',
      description: err instanceof Error ? err.message : 'Nem sikerült törölni a települést',
      color: 'error',
    });
  }
};

const openCreateModal = () => {
  showCreateModal.value = true;
};

const onLocationCreated = () => {
  showCreateModal.value = false;
  locationsStore.fetchLocations(false, locationsStore.currentPage);
};

const onLocationUpdated = () => {
  showEditModal.value = false;
  editingLocation.value = null;
  locationsStore.fetchLocations(false, locationsStore.currentPage);
};

const handlePageChange = async (page: number) => {
  isLoading.value = true;
  await locationsStore.goToPage(page);
  isLoading.value = false;
};

// Initialize
onMounted(async () => {
  isLoading.value = true;
  await locationsStore.fetchLocations(false);
  isLoading.value = false;
});
</script>
