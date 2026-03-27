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
                to="/ingatlan"
                class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300"
              >
                Ingatlanok
              </NuxtLink>
            </li>
            <li class="text-gray-400 dark:text-gray-500">/</li>
            <li class="text-blue-600 dark:text-blue-400">Takarítás</li>
          </ol>
        </nav>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Ingatlan takarítás</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Régi, befejezetlen hirdetések törlése a rendszerből</p>
      </div>
    </div>

    <!-- Info Card -->
    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-800 dark:bg-amber-900/20">
      <div class="flex gap-3">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
            />
          </svg>
        </div>
        <div>
          <h3 class="text-sm font-medium text-amber-800 dark:text-amber-300">Figyelem!</h3>
          <p class="mt-1 text-sm text-amber-700 dark:text-amber-400">
            Ez az oldal a régi, befejezetlen hirdetések végleges törlésére szolgál. A törölt hirdetések nem állíthatók
            vissza, csak az 1 hónapnál régebbi piszkozat, elutasított és törölt státuszú hirdetések jelennek itt meg.
          </p>
        </div>
      </div>
    </div>

    <!-- Filters -->
    <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
      <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
        <!-- Date Filter -->
        <div class="flex-1 space-y-2">
          <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
              />
            </svg>
            Ennél régebbi hirdetések (minimum 1 hónap)
          </label>
          <input
            v-model="olderThanDate"
            type="date"
            :max="maxDate"
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 transition-colors focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
          />
        </div>

        <!-- Status Filter -->
        <div class="flex-1 space-y-2">
          <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
              />
            </svg>
            Státusz
          </label>
          <div class="relative">
            <select
              v-model="statusFilter"
              class="w-full appearance-none rounded-lg border border-gray-300 bg-white py-2.5 pl-4 pr-10 text-sm text-gray-900 transition-colors focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
            >
              <option value="all">Összes inaktív</option>
              <option value="draft">Csak piszkozat</option>
              <option value="returned_to_draft">Csak visszaküldött</option>
              <option value="rejected">Csak elutasított</option>
              <option value="archived">Csak törölt</option>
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

        <!-- Search Button -->
        <button
          :disabled="loading"
          class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:opacity-50"
          @click="loadEstates"
        >
          <svg v-if="!loading" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
            />
          </svg>
          <svg v-else class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path
              class="opacity-75"
              fill="currentColor"
              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
            ></path>
          </svg>
          Keresés
        </button>
      </div>
    </div>

    <!-- Results -->
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
      <!-- Header with actions -->
      <div
        class="flex flex-col gap-3 border-b border-gray-200 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-5 sm:py-4 dark:border-gray-700"
      >
        <div class="flex items-center gap-4">
          <label class="flex items-center gap-2">
            <input
              type="checkbox"
              :checked="allSelected"
              :indeterminate="someSelected && !allSelected"
              class="h-4 w-4 flex-shrink-0 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700"
              @change="toggleSelectAll"
            />
            <span class="text-sm text-gray-700 dark:text-gray-300">Összes</span>
          </label>
          <span v-if="selectedIds.length > 0" class="text-sm text-gray-500 dark:text-gray-400">
            {{ selectedIds.length }} kiválasztva
          </span>
        </div>

        <button
          v-if="selectedIds.length > 0"
          class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700 sm:w-auto"
          @click="showDeleteConfirm = true"
        >
          <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
            />
          </svg>
          Törlés ({{ selectedIds.length }})
        </button>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="p-12 text-center">
        <div class="mx-auto h-8 w-8 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
        <p class="mt-4 text-gray-500 dark:text-gray-400">Betöltés...</p>
      </div>

      <!-- Empty State -->
      <div v-else-if="estates.length === 0" class="p-12 text-center">
        <div
          class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-green-100 dark:bg-green-900/30"
        >
          <svg class="h-8 w-8 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Nincs törlendő hirdetés</h3>
        <p class="mt-1 text-gray-500 dark:text-gray-400">A megadott szűrőknek megfelelő hirdetés nem található.</p>
      </div>

      <!-- Estate List -->
      <div v-else class="divide-y divide-gray-200 dark:divide-gray-700">
        <div
          v-for="estate in estates"
          :key="estate.id"
          class="px-4 py-3 transition-colors hover:bg-gray-50 sm:px-5 sm:py-4 dark:hover:bg-gray-800/50"
          :class="{ 'bg-blue-50 dark:bg-blue-900/10': selectedIds.includes(estate.id) }"
        >
          <div class="flex items-start gap-3">
            <!-- Checkbox -->
            <input
              type="checkbox"
              :checked="selectedIds.includes(estate.id)"
              class="mt-1 h-4 w-4 flex-shrink-0 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700"
              @change="toggleSelect(estate.id)"
            />

            <!-- Image -->
            <img
              :src="getEstateImage(estate)"
              :alt="estate.name"
              class="h-12 w-16 flex-shrink-0 rounded-lg object-cover sm:h-14 sm:w-20"
            />

            <!-- Info -->
            <div class="min-w-0 flex-1">
              <div class="flex flex-wrap items-start justify-between gap-2">
                <div class="flex items-center gap-2">
                  <p class="text-sm font-medium text-gray-900 dark:text-white">
                    {{ estate.name || 'Névtelen hirdetés' }}
                  </p>
                  <span
                    class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold"
                    :class="getDaysAgoBadgeClass(getDaysAgo(estate.created_at))"
                  >
                    {{ getDaysAgo(estate.created_at) }} napja
                  </span>
                </div>
                <div class="flex flex-shrink-0 items-center gap-2">
                  <UIBadge :color="getListingTypeColor(estate.listing_type)" size="sm">
                    {{ getListingTypeLabel(estate.listing_type) }}
                  </UIBadge>
                  <UIBadge :color="getStatusColor(estate.status)" size="sm">
                    {{ getStatusLabel(estate.status) }}
                  </UIBadge>
                  <span class="hidden text-sm font-medium text-gray-900 sm:inline dark:text-white">
                    {{ formatPrice(estate.price) }}
                  </span>
                </div>
              </div>
              <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                <span v-if="estate.category || estate.subcategory">
                  {{ estate.category?.name
                  }}<span v-if="estate.subcategory"> &rsaquo; {{ estate.subcategory.name }}</span>
                  <span class="mx-1">·</span>
                </span>
                {{ estate.location?.name || '-' }}
                <span v-if="estate.user" class="hidden sm:inline"> · {{ estate.user.email }}</span>
              </p>
              <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">
                {{ formatDate(estate.created_at) }}
                <span class="sm:hidden"> · {{ formatPrice(estate.price) }}</span>
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Pagination info -->
      <div v-if="estates.length > 0" class="border-t border-gray-200 px-5 py-4 dark:border-gray-700">
        <p class="text-sm text-gray-500 dark:text-gray-400">Összesen {{ totalCount }} hirdetés található</p>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <UIModal v-model="showDeleteConfirm" title="Hirdetések végleges törlése" size="md" show-close>
      <div class="space-y-4">
        <div
          class="flex items-center gap-3 rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-800 dark:bg-red-900/20"
        >
          <svg
            class="h-6 w-6 flex-shrink-0 text-red-600 dark:text-red-400"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
            />
          </svg>
          <div>
            <p class="font-medium text-red-800 dark:text-red-300">Ez a művelet nem vonható vissza!</p>
            <p class="mt-1 text-sm text-red-700 dark:text-red-400">
              {{ selectedIds.length }} hirdetés véglegesen törlődik a rendszerből.
            </p>
          </div>
        </div>

        <p class="text-sm text-gray-600 dark:text-gray-400">
          A törölt hirdetések linkjét megnyitva a felhasználók egy "Hirdetés törölve" üzenetet fognak látni.
        </p>
      </div>

      <template #footer>
        <div class="flex justify-end gap-3">
          <UIButton variant="outline" @click="showDeleteConfirm = false"> Mégse </UIButton>
          <UIButton variant="danger" :loading="deleting" @click="deleteSelected">
            <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
              />
            </svg>
            Végleges törlés
          </UIButton>
        </div>
      </template>
    </UIModal>
  </div>
</template>

<script setup lang="ts">
import type { Estate } from '~/types/estate';

definePageMeta({
  layout: 'default',
  title: 'Ingatlan takarítás',
});

const { api } = useApi();
const toast = useToast();

// Calculate max date (1 month ago)
const getMaxDate = () => {
  const date = new Date();
  date.setMonth(date.getMonth() - 1);
  return date.toISOString().split('T')[0];
};

// State
const maxDate = getMaxDate();
const olderThanDate = ref(maxDate);
const statusFilter = ref('all');
const loading = ref(false);
const estates = ref<Estate[]>([]);
const totalCount = ref(0);
const selectedIds = ref<number[]>([]);
const showDeleteConfirm = ref(false);
const deleting = ref(false);

// Computed
const allSelected = computed(() => {
  return estates.value.length > 0 && selectedIds.value.length === estates.value.length;
});

const someSelected = computed(() => {
  return selectedIds.value.length > 0 && selectedIds.value.length < estates.value.length;
});

// Methods
const loadEstates = async () => {
  loading.value = true;
  selectedIds.value = [];

  try {
    const params: Record<string, string | number | string[]> = {
      older_than: olderThanDate.value,
      per_page: 100,
    };

    if (statusFilter.value === 'all') {
      params.statuses = ['draft', 'returned_to_draft', 'rejected', 'archived'];
    } else {
      params.status = statusFilter.value;
    }

    const response = await api('/estates/cleanup', {
      method: 'GET',
      query: params,
    });

    if (response.success) {
      estates.value = response.data;
      totalCount.value = response.meta?.total || response.data.length;
    }
  } catch (error) {
    console.error('Failed to load estates:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült betölteni a hirdetéseket',
      color: 'error',
    });
  } finally {
    loading.value = false;
  }
};

const toggleSelectAll = () => {
  if (allSelected.value) {
    selectedIds.value = [];
  } else {
    selectedIds.value = estates.value.map((e) => e.id);
  }
};

const toggleSelect = (id: number) => {
  const index = selectedIds.value.indexOf(id);
  if (index > -1) {
    selectedIds.value.splice(index, 1);
  } else {
    selectedIds.value.push(id);
  }
};

const deleteSelected = async () => {
  if (selectedIds.value.length === 0) return;

  deleting.value = true;

  try {
    await api('/estates/bulk-delete', {
      method: 'POST',
      body: {
        ids: selectedIds.value,
      },
    });

    toast.add({
      title: 'Sikeres törlés',
      description: `${selectedIds.value.length} hirdetés véglegesen törölve`,
      color: 'success',
    });

    showDeleteConfirm.value = false;
    selectedIds.value = [];
    await loadEstates();
  } catch (error) {
    console.error('Failed to delete estates:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült törölni a hirdetéseket',
      color: 'error',
    });
  } finally {
    deleting.value = false;
  }
};

const getEstateImage = (estate: Estate) => {
  if (estate.photos && estate.photos.length > 0) {
    return estate.photos[0]?.thumbnail || estate.photos[0]?.url;
  }
  if (estate.image) {
    return estate.image;
  }
  // SVG placeholder with house icon
  return `data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='300' viewBox='0 0 400 300'%3E%3Crect fill='%23e5e7eb' width='400' height='300'/%3E%3Cpath d='M200 80l-80 60v100h160V140l-80-60zm-40 140v-50h30v50h-30zm50 0v-50h30v50h-30z' fill='%239ca3af'/%3E%3C/svg%3E`;
};

const formatDate = (dateString: string) => {
  return new Intl.DateTimeFormat('hu-HU', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  }).format(new Date(dateString));
};

const formatPrice = (price: string | number) => {
  const numPrice = typeof price === 'string' ? parseFloat(price) : price;
  if (!numPrice) return '-';
  return new Intl.NumberFormat('hu-HU', {
    style: 'currency',
    currency: 'HUF',
    maximumFractionDigits: 0,
  }).format(numPrice);
};

const getStatusLabel = (status: string) => {
  const labels: Record<string, string> = {
    draft: 'Piszkozat',
    returned_to_draft: 'Visszaküldött',
    rejected: 'Elutasított',
    archived: 'Törölt',
  };
  return labels[status] || status;
};

const getStatusColor = (status: string): 'neutral' | 'warning' | 'danger' => {
  const colors: Record<string, 'neutral' | 'warning' | 'danger'> = {
    draft: 'neutral',
    returned_to_draft: 'warning',
    rejected: 'danger',
    archived: 'neutral',
  };
  return colors[status] || 'neutral';
};

const getListingTypeLabel = (type: string) => {
  const labels: Record<string, string> = {
    sale: 'Eladó',
    rent: 'Kiadó',
  };
  return labels[type] || type || '-';
};

const getListingTypeColor = (type: string): 'primary' | 'success' => {
  return type === 'sale' ? 'primary' : 'success';
};

const getDaysAgo = (dateString: string): number => {
  const date = new Date(dateString);
  const now = new Date();
  const diffTime = Math.abs(now.getTime() - date.getTime());
  return Math.floor(diffTime / (1000 * 60 * 60 * 24));
};

const getDaysAgoBadgeClass = (days: number): string => {
  if (days >= 180) {
    return 'bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-300';
  } else if (days >= 90) {
    return 'bg-orange-100 text-orange-700 dark:bg-orange-900/50 dark:text-orange-300';
  } else if (days >= 60) {
    return 'bg-amber-100 text-amber-700 dark:bg-amber-900/50 dark:text-amber-300';
  }
  return 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300';
};

// Load on mount
onMounted(() => {
  loadEstates();
});
</script>
