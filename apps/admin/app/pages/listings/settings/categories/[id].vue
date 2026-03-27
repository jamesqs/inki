<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div class="flex items-center gap-3">
        <button
          class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
          @click="$router.back()"
        >
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
        </button>
        <div>
          <nav class="mb-1">
            <ol class="flex items-center gap-2 text-sm">
              <li>
                <NuxtLink
                  to="/listings/settings/categories"
                  class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300"
                >
                  Kategóriák
                </NuxtLink>
              </li>
              <li class="text-gray-400 dark:text-gray-500">/</li>
              <li class="text-blue-600 dark:text-blue-400">{{ categoryData.name || 'Részletek' }}</li>
            </ol>
          </nav>
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ categoryData.name || 'Kategória' }}</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kategória adatainak és alkategóriáinak kezelése</p>
        </div>
      </div>
      <button
        :disabled="saving"
        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
        @click="saveCategory"
      >
        <svg v-if="saving" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          />
        </svg>
        <svg v-else class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        {{ saving ? 'Mentés...' : 'Változások mentése' }}
      </button>
    </div>

    <!-- Category Details -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
      <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Kategória adatok</h3>

      <!-- Loading State -->
      <div v-if="loading" class="flex items-center justify-center py-12">
        <svg class="h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          />
        </svg>
        <span class="ml-3 text-gray-500 dark:text-gray-400">Betöltés...</span>
      </div>

      <div v-else class="space-y-4">
        <!-- Category Name -->
        <div>
          <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            Kategória neve <span class="text-red-500">*</span>
          </label>
          <input
            v-model="categoryData.name"
            type="text"
            placeholder="Add meg a kategória nevét"
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
          />
        </div>

        <!-- Category Slug -->
        <div>
          <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Slug </label>
          <input
            v-model="categoryData.slug"
            type="text"
            placeholder="kategoria-slug"
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
          />
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">URL-barát változata a névnek</p>
        </div>

        <!-- Category Description -->
        <div>
          <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Leírás </label>
          <textarea
            v-model="categoryData.description"
            rows="3"
            placeholder="Rövid leírás (opcionális)"
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500"
          ></textarea>
        </div>
      </div>
    </div>

    <!-- Subcategories Section -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
      <div class="mb-4 flex items-center justify-between">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
          Alkategóriák
          <span class="ml-2 text-sm font-normal text-gray-500 dark:text-gray-400">({{ subcategories.length }})</span>
        </h3>
        <button
          class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
          @click="openCreateSubcategoryModal"
        >
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Alkategória hozzáadása
        </button>
      </div>

      <!-- Loading Subcategories -->
      <div v-if="loadingSubcategories" class="flex items-center justify-center py-12">
        <svg class="h-8 w-8 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          />
        </svg>
        <span class="ml-3 text-gray-500 dark:text-gray-400">Alkategóriák betöltése...</span>
      </div>

      <!-- Empty Subcategories -->
      <div v-else-if="subcategories.length === 0" class="py-12 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"
          />
        </svg>
        <p class="mt-3 text-gray-500 dark:text-gray-400">Még nincsenek alkategóriák</p>
        <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">
          Adj hozzá alkategóriákat az attribútumok rendszerezéséhez
        </p>
      </div>

      <!-- Subcategories Grid -->
      <div v-else class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        <div
          v-for="subcategory in subcategories"
          :key="subcategory.id"
          class="group cursor-pointer rounded-xl border border-gray-200 bg-gray-50 p-4 transition-all hover:border-blue-300 hover:bg-blue-50 dark:border-gray-700 dark:bg-gray-900 dark:hover:border-blue-600 dark:hover:bg-blue-900/20"
          @click="navigateToSubcategory(subcategory.id)"
        >
          <div class="mb-2 flex items-start justify-between">
            <div class="flex items-center gap-2">
              <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"
                />
              </svg>
              <h4
                class="font-semibold text-gray-900 group-hover:text-blue-600 dark:text-white dark:group-hover:text-blue-400"
              >
                {{ subcategory.name }}
              </h4>
            </div>
            <button
              class="rounded-lg p-1 text-gray-400 transition-colors hover:bg-red-100 hover:text-red-500 dark:hover:bg-red-900/30"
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

          <p v-if="subcategory.description" class="mb-3 line-clamp-2 text-sm text-gray-600 dark:text-gray-400">
            {{ subcategory.description }}
          </p>

          <div class="mt-3 flex items-center justify-between border-t border-gray-200 pt-3 dark:border-gray-700">
            <code class="rounded bg-white px-2 py-1 text-xs text-gray-600 dark:bg-gray-800 dark:text-gray-400">{{
              subcategory.slug
            }}</code>
            <svg
              class="h-4 w-4 text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-400"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Info Box -->
    <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20">
      <div class="flex items-start gap-3">
        <svg
          class="mt-0.5 h-5 w-5 flex-shrink-0 text-blue-600 dark:text-blue-400"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
        <div>
          <h4 class="mb-1 font-semibold text-blue-900 dark:text-blue-300">Attribútumokról</h4>
          <p class="text-sm text-blue-700 dark:text-blue-400">
            Az attribútumok <strong>alkategória szinten</strong> kezelhetők. Hozz létre alkategóriákat és rendelj
            hozzájuk attribútumokat a fenti alkategóriákra kattintva.
          </p>
        </div>
      </div>
    </div>

    <!-- Create Subcategory Modal -->
    <Modal-Subcategory-Create
      v-if="showCreateSubcategoryModal"
      :category-id="categoryId"
      @subcategory-created="onSubcategoryCreated"
      @close="showCreateSubcategoryModal = false"
    />
  </div>
</template>

<script setup lang="ts">
import { useAuthStore } from '~/stores/auth';
import type { Subcategory } from '~/composables/useCategories';

definePageMeta({
  layout: 'default',
});

const route = useRoute();
const router = useRouter();
const authStore = useAuthStore();
const toast = useToast();

const categoryId = computed(() => route.params.id as string);

// State
const loading = ref(true);
const saving = ref(false);
const loadingSubcategories = ref(true);
const showCreateSubcategoryModal = ref(false);

const categoryData = ref({
  name: '',
  slug: '',
  description: '',
});

const subcategories = ref<Subcategory[]>([]);

// Fetch category details
const fetchCategoryDetails = async () => {
  try {
    loading.value = true;
    const response = await fetch(`/api/categories/${categoryId.value}`);

    if (!response.ok) {
      throw new Error(`HTTP hiba: ${response.status}`);
    }

    const data = await response.json();

    categoryData.value = {
      name: data.data?.name || data.name || '',
      slug: data.data?.slug || data.slug || '',
      description: data.data?.description || data.description || '',
    };
  } catch (err) {
    console.error('Error fetching category:', err);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült betölteni a kategória adatait',
      color: 'error',
    });
  } finally {
    loading.value = false;
  }
};

// Fetch subcategories
const fetchSubcategories = async () => {
  try {
    loadingSubcategories.value = true;
    const response = await fetch(`/api/categories/${categoryId.value}/subcategories`);

    if (!response.ok) {
      throw new Error(`HTTP hiba: ${response.status}`);
    }

    const data = await response.json();
    subcategories.value = data.data || data || [];
  } catch (err) {
    console.error('Error fetching subcategories:', err);
    subcategories.value = [];
  } finally {
    loadingSubcategories.value = false;
  }
};

// Save category
const saveCategory = async () => {
  try {
    saving.value = true;

    const token = authStore.token;
    if (!token) throw new Error('Nincs authentikációs token');

    const response = await fetch(`/api/categories/${categoryId.value}`, {
      method: 'PUT',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(categoryData.value),
    });

    if (!response.ok) {
      const errorData = await response.json();
      throw new Error(errorData.message || 'Nem sikerült frissíteni a kategóriát');
    }

    toast.add({
      title: 'Sikeres',
      description: 'Kategória frissítve',
      color: 'success',
    });
  } catch (error) {
    console.error('Error saving category:', error);
    toast.add({
      title: 'Hiba',
      description: error instanceof Error ? error.message : 'Nem sikerült menteni a kategóriát',
      color: 'error',
    });
  } finally {
    saving.value = false;
  }
};

// Navigate to subcategory
const navigateToSubcategory = (subcategoryId: number) => {
  router.push(`/listings/settings/subcategories/${subcategoryId}`);
};

// Delete subcategory
const deleteSubcategory = async (subcategoryId: number) => {
  if (!confirm('Biztosan törölni akarod ezt az alkategóriát?')) {
    return;
  }

  const token = authStore.token;
  if (!token) {
    toast.add({ title: 'Hiba', description: 'Nincs authentikációs token', color: 'error' });
    return;
  }

  try {
    const response = await fetch(`/api/subcategories/${subcategoryId}`, {
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
      },
    });

    if (!response.ok) {
      const errorData = await response.json().catch(() => ({}));
      toast.add({
        title: 'Hiba',
        description: errorData.message || 'Nem sikerült törölni az alkategóriát',
        color: 'error',
      });
      return;
    }

    toast.add({
      title: 'Sikeres',
      description: 'Alkategória törölve',
      color: 'success',
    });

    await fetchSubcategories();
  } catch (err) {
    console.error('Error deleting subcategory:', err);
    toast.add({
      title: 'Hiba',
      description: 'Hálózati hiba az alkategória törlésekor',
      color: 'error',
    });
  }
};

// Open create subcategory modal
const openCreateSubcategoryModal = () => {
  showCreateSubcategoryModal.value = true;
};

// Handle subcategory created
const onSubcategoryCreated = () => {
  showCreateSubcategoryModal.value = false;
  fetchSubcategories();
};

// Initialize
onMounted(async () => {
  await Promise.all([fetchCategoryDetails(), fetchSubcategories()]);
});
</script>
