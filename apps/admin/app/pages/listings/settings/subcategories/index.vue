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
            <li class="text-blue-600 dark:text-blue-400">Alkategóriák</li>
          </ol>
        </nav>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Alkategóriák</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Hirdetési alkategóriák kezelése</p>
      </div>
      <button
        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
        @click="openCreateModal"
      >
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Új alkategória
      </button>
    </div>

    <!-- Filters -->
    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
      <div class="flex flex-col gap-3 sm:flex-row">
        <!-- Search -->
        <div class="relative flex-1">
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
            placeholder="Keresés alkategóriák között..."
            class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-10 pr-4 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
          />
        </div>
        <!-- Category Filter -->
        <div class="relative w-full sm:w-64">
          <select
            v-model="filterCategoryId"
            class="w-full appearance-none rounded-lg border border-gray-300 bg-white py-2.5 pl-4 pr-10 text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
          >
            <option value="">Összes kategória</option>
            <option v-for="cat in categoriesStore.categories" :key="cat.id" :value="cat.id">
              {{ cat.name }}
            </option>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </div>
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
      v-else-if="displayedSubcategories.length === 0"
      class="rounded-xl border border-gray-200 bg-white p-12 text-center dark:border-gray-700 dark:bg-gray-800"
    >
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"
        />
      </svg>
      <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">Nincs alkategória</h3>
      <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Kezdd el az első alkategória létrehozásával</p>
      <button
        class="mt-6 inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700"
        @click="openCreateModal"
      >
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Új alkategória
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
                Kategória
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Slug
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Leírás
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Létrehozva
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
              v-for="subcategory in displayedSubcategories"
              :key="subcategory.id"
              class="cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50"
              @click="viewSubcategory(subcategory)"
            >
              <td class="px-6 py-4">
                <div class="font-medium text-gray-900 dark:text-white">{{ subcategory.name }}</div>
              </td>
              <td class="px-6 py-4">
                <span
                  class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 dark:bg-blue-900/30 dark:text-blue-400"
                >
                  {{ subcategory.category?.name || 'Ismeretlen' }}
                </span>
              </td>
              <td class="px-6 py-4">
                <code class="rounded bg-gray-100 px-2 py-1 text-xs text-gray-700 dark:bg-gray-700 dark:text-gray-300">{{
                  subcategory.slug
                }}</code>
              </td>
              <td class="px-6 py-4">
                <span class="text-sm text-gray-500 dark:text-gray-400">{{
                  subcategory.description || 'Nincs leírás'
                }}</span>
              </td>
              <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                {{ formatDate(subcategory.created_at) }}
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center justify-end gap-1">
                  <button
                    class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                    title="Szerkesztés"
                    @click.stop="editSubcategory(subcategory)"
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
                    @click.stop="deleteSubcategory(subcategory.id)"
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
          v-for="subcategory in displayedSubcategories"
          :key="subcategory.id"
          class="cursor-pointer p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50"
          @click="viewSubcategory(subcategory)"
        >
          <div class="flex items-start justify-between gap-4">
            <div class="min-w-0 flex-1">
              <h3 class="font-medium text-gray-900 dark:text-white">{{ subcategory.name }}</h3>
              <span
                class="mt-1 inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 dark:bg-blue-900/30 dark:text-blue-400"
              >
                {{ subcategory.category?.name || 'Ismeretlen' }}
              </span>
            </div>
          </div>
          <code
            class="mt-2 inline-block rounded bg-gray-100 px-2 py-0.5 text-xs text-gray-700 dark:bg-gray-700 dark:text-gray-300"
            >{{ subcategory.slug }}</code
          >
          <p v-if="subcategory.description" class="mt-2 text-sm text-gray-500 dark:text-gray-400">
            {{ subcategory.description }}
          </p>
          <div class="mt-3 flex items-center justify-between border-t border-gray-100 pt-3 dark:border-gray-700">
            <span class="text-xs text-gray-500 dark:text-gray-400">{{ formatDate(subcategory.created_at) }}</span>
            <div class="flex items-center gap-1">
              <button
                class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700"
                @click.stop="editSubcategory(subcategory)"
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
                @click.stop="deleteSubcategory(subcategory.id)"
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
      </div>

      <!-- Pagination -->
      <div
        v-if="subcategoriesStore.hasPagination && subcategoriesStore.totalPages > 1"
        class="flex items-center justify-between border-t border-gray-200 px-4 py-3 dark:border-gray-700 sm:px-6"
      >
        <div class="hidden sm:block">
          <p class="text-sm text-gray-700 dark:text-gray-300">
            <span class="font-medium">{{ subcategoriesStore.pagination?.from || 1 }}</span>
            -
            <span class="font-medium">{{ subcategoriesStore.pagination?.to || displayedSubcategories.length }}</span>
            /
            <span class="font-medium">{{ subcategoriesStore.totalItems }}</span>
            alkategória
          </p>
        </div>
        <div class="flex flex-1 justify-between gap-2 sm:justify-end">
          <button
            :disabled="subcategoriesStore.currentPage <= 1"
            class="relative inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="handlePageChange(subcategoriesStore.currentPage - 1)"
          >
            Előző
          </button>
          <button
            :disabled="subcategoriesStore.currentPage >= subcategoriesStore.totalPages"
            class="relative inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="handlePageChange(subcategoriesStore.currentPage + 1)"
          >
            Következő
          </button>
        </div>
      </div>
    </div>

    <!-- Create Subcategory Modal -->
    <Modal-Subcategory-Create
      v-if="showCreateModal"
      @subcategory-created="onSubcategoryCreated"
      @close="showCreateModal = false"
    />

    <!-- Edit Subcategory Modal -->
    <Modal-Subcategory-Edit
      v-if="showEditModal && editingSubcategory"
      :subcategory="editingSubcategory"
      @subcategory-updated="onSubcategoryUpdated"
      @close="showEditModal = false"
    />
  </div>
</template>

<script setup lang="ts">
import { useAuthStore } from '~/stores/auth';
import type { Subcategory } from '~/composables/useCategories';

definePageMeta({
  layout: 'default',
});

const router = useRouter();
const _authStore = useAuthStore();
const toast = useToast();

// Initialize stores
const subcategoriesStore = useSubcategoriesStore();
const categoriesStore = useCategoriesStore();

// State
const searchTerm = ref('');
const filterCategoryId = ref<string | number>('');
const showCreateModal = ref(false);
const showEditModal = ref(false);
const editingSubcategory = ref<Subcategory | null>(null);
const isLoading = ref(false);

// Computed properties
const displayedSubcategories = computed(() => {
  let subcategories = subcategoriesStore.subcategories || [];

  // Client-side search filter
  if (searchTerm.value) {
    const term = searchTerm.value.toLowerCase();
    subcategories = subcategories.filter(
      (subcategory: Subcategory) =>
        subcategory.name.toLowerCase().includes(term) ||
        subcategory.slug.toLowerCase().includes(term) ||
        subcategory.description?.toLowerCase().includes(term) ||
        subcategory.category?.name.toLowerCase().includes(term),
    );
  }

  // Filter by category
  if (filterCategoryId.value) {
    const categoryId =
      typeof filterCategoryId.value === 'string' ? parseInt(filterCategoryId.value) : filterCategoryId.value;
    subcategories = subcategories.filter((subcategory: Subcategory) => subcategory.category_id === categoryId);
  }

  return subcategories;
});

// Methods
const formatDate = (dateString?: string) => {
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

const deleteSubcategory = async (id: number) => {
  if (!confirm('Biztosan törölni akarod ezt az alkategóriát?')) {
    return;
  }

  try {
    await subcategoriesStore.deleteSubcategory(id);

    toast.add({
      title: 'Sikeres',
      description: 'Alkategória törölve',
      color: 'success',
    });

    // Refresh current page
    await subcategoriesStore.fetchSubcategories(false, subcategoriesStore.currentPage);
  } catch (err) {
    console.error('Error deleting subcategory:', err);
    toast.add({
      title: 'Hiba',
      description: err instanceof Error ? err.message : 'Nem sikerült törölni az alkategóriát',
      color: 'error',
    });
  }
};

const viewSubcategory = (subcategory: Subcategory) => {
  router.push(`/listings/settings/subcategories/${subcategory.id}`);
};

const editSubcategory = (subcategory: Subcategory) => {
  editingSubcategory.value = subcategory;
  showEditModal.value = true;
};

const openCreateModal = () => {
  showCreateModal.value = true;
};

const onSubcategoryCreated = () => {
  showCreateModal.value = false;
  subcategoriesStore.fetchSubcategories(false, subcategoriesStore.currentPage);
};

const onSubcategoryUpdated = () => {
  showEditModal.value = false;
  editingSubcategory.value = null;
  subcategoriesStore.fetchSubcategories(false, subcategoriesStore.currentPage);
};

const handlePageChange = async (page: number) => {
  isLoading.value = true;
  await subcategoriesStore.goToPage(page);
  isLoading.value = false;
};

// Initialize
onMounted(async () => {
  isLoading.value = true;
  await Promise.all([
    categoriesStore.fetchCategories(true), // Fetch all categories for filter
    subcategoriesStore.fetchSubcategories(false),
  ]);
  isLoading.value = false;
});
</script>
