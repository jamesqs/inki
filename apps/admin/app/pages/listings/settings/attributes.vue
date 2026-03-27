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
            <li class="text-blue-600 dark:text-blue-400">Attribútumok</li>
          </ol>
        </nav>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Attribútumok</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Hirdetési attribútumok kezelése</p>
      </div>
      <button
        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
        @click="openCreateModal"
      >
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Új attribútum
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
          placeholder="Keresés attribútumok között..."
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
      v-else-if="displayedAttributes.length === 0"
      class="rounded-xl border border-gray-200 bg-white p-12 text-center dark:border-gray-700 dark:bg-gray-800"
    >
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
        />
      </svg>
      <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">Nincs attribútum</h3>
      <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Kezdd el az első attribútum létrehozásával</p>
      <button
        class="mt-6 inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700"
        @click="openCreateModal"
      >
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Új attribútum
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
                Típus
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Slug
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
              v-for="attribute in displayedAttributes"
              :key="attribute.id"
              class="cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50"
              @click="viewAttribute(attribute)"
            >
              <td class="px-6 py-4">
                <div class="font-medium text-gray-900 dark:text-white">{{ attribute.name }}</div>
              </td>
              <td class="px-6 py-4">
                <span :class="getTypeBadgeClasses(attribute.type)">
                  {{ getTypeLabel(attribute.type) }}
                </span>
              </td>
              <td class="px-6 py-4">
                <code class="rounded bg-gray-100 px-2 py-1 text-xs text-gray-700 dark:bg-gray-700 dark:text-gray-300">{{
                  attribute.slug
                }}</code>
              </td>
              <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                {{ formatDate(attribute.created_at) }}
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center justify-end gap-1">
                  <button
                    class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                    title="Szerkesztés"
                    @click.stop="editAttribute(attribute)"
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
                    @click.stop="deleteAttribute(attribute.id)"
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
          v-for="attribute in displayedAttributes"
          :key="attribute.id"
          class="cursor-pointer p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50"
          @click="viewAttribute(attribute)"
        >
          <div class="flex items-start justify-between gap-4">
            <div class="min-w-0 flex-1">
              <h3 class="font-medium text-gray-900 dark:text-white">{{ attribute.name }}</h3>
              <span :class="getTypeBadgeClasses(attribute.type)" class="mt-1">
                {{ getTypeLabel(attribute.type) }}
              </span>
            </div>
          </div>
          <code
            class="mt-2 inline-block rounded bg-gray-100 px-2 py-0.5 text-xs text-gray-700 dark:bg-gray-700 dark:text-gray-300"
            >{{ attribute.slug }}</code
          >
          <div class="mt-3 flex items-center justify-between border-t border-gray-100 pt-3 dark:border-gray-700">
            <span class="text-xs text-gray-500 dark:text-gray-400">{{ formatDate(attribute.created_at) }}</span>
            <div class="flex items-center gap-1">
              <button
                class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700"
                @click.stop="editAttribute(attribute)"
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
                @click.stop="deleteAttribute(attribute.id)"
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
        v-if="attributesStore.hasPagination && attributesStore.totalPages > 1"
        class="flex items-center justify-between border-t border-gray-200 px-4 py-3 dark:border-gray-700 sm:px-6"
      >
        <div class="hidden sm:block">
          <p class="text-sm text-gray-700 dark:text-gray-300">
            <span class="font-medium">{{ attributesStore.pagination?.from || 1 }}</span>
            -
            <span class="font-medium">{{ attributesStore.pagination?.to || displayedAttributes.length }}</span>
            /
            <span class="font-medium">{{ attributesStore.totalItems }}</span>
            attribútum
          </p>
        </div>
        <div class="flex flex-1 justify-between gap-2 sm:justify-end">
          <button
            :disabled="attributesStore.currentPage <= 1"
            class="relative inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="handlePageChange(attributesStore.currentPage - 1)"
          >
            Előző
          </button>
          <button
            :disabled="attributesStore.currentPage >= attributesStore.totalPages"
            class="relative inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="handlePageChange(attributesStore.currentPage + 1)"
          >
            Következő
          </button>
        </div>
      </div>
    </div>

    <!-- Create/Modify Attribute Modal -->
    <ModalAttributeCreate
      v-if="showCreateModal || showModifyModal"
      :attribute-id="attributeToModifyId"
      :show="showCreateModal || showModifyModal"
      @attribute-created="onAttributeCreated"
      @attribute-updated="onAttributeUpdated"
      @close="closeModals"
    />
  </div>
</template>

<script setup lang="ts">
import { useAuthStore } from '~/stores/auth';

definePageMeta({
  layout: 'default',
});

const _router = useRouter();
const authStore = useAuthStore();
const toast = useToast();

interface Attribute {
  id: number;
  name: string;
  type: string;
  slug: string;
  options: object;
  created_at?: string;
  updated_at?: string;
}

// Initialize the attributes store
const attributesStore = useAttributesStore();

// State
const searchTerm = ref('');
const showCreateModal = ref(false);
const showModifyModal = ref(false);
const attributeToModifyId = ref<number | null>(null);
const isLoading = ref(false);

// Computed properties
const displayedAttributes = computed(() => {
  let attributes = attributesStore.attributes || [];

  // Client-side search filter (only on current page data)
  if (searchTerm.value) {
    const term = searchTerm.value.toLowerCase();
    attributes = attributes.filter(
      (attribute: Attribute) =>
        attribute.name.toLowerCase().includes(term) ||
        attribute.type.toLowerCase().includes(term) ||
        attribute.slug.toLowerCase().includes(term),
    );
  }

  return attributes;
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

const getTypeLabel = (type: string): string => {
  const labels: Record<string, string> = {
    string: 'Szöveg',
    number: 'Szám',
    boolean: 'Igen/Nem',
    select: 'Választó',
    multiple: 'Többválasztós',
    checkbox: 'Jelölőnégyzet',
    textarea: 'Szövegdoboz',
  };
  return labels[type] || type;
};

const getTypeBadgeClasses = (type: string): string => {
  const baseClasses = 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium';
  const typeClasses: Record<string, string> = {
    string: 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
    number: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
    boolean: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400',
    select: 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400',
    multiple: 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-400',
    checkbox: 'bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400',
    textarea: 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
  };
  return `${baseClasses} ${typeClasses[type] || typeClasses['textarea']}`;
};

const deleteAttribute = async (id: number) => {
  if (!confirm('Biztosan törölni akarod ezt az attribútumot?')) {
    return;
  }

  const token = authStore.token;
  if (!token) {
    toast.add({ title: 'Hiba', description: 'Nincs authentikációs token', color: 'error' });
    return;
  }

  try {
    const response = await fetch(`/api/attributes/${id}`, {
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
    });

    if (!response.ok) {
      const errorData = await response.json().catch(() => ({}));
      toast.add({
        title: 'Hiba',
        description: errorData.message || 'Nem sikerült törölni az attribútumot',
        color: 'error',
      });
      return;
    }

    toast.add({
      title: 'Sikeres',
      description: 'Attribútum törölve',
      color: 'success',
    });

    await attributesStore.fetchAttributes(false, attributesStore.currentPage);
  } catch (err) {
    console.error('Error deleting attribute:', err);
    toast.add({
      title: 'Hiba',
      description: 'Hálózati hiba az attribútum törlésekor',
      color: 'error',
    });
  }
};

const viewAttribute = (attribute: Attribute) => {
  openModifyModal(attribute.id);
};

const editAttribute = (attribute: Attribute) => {
  openModifyModal(attribute.id);
};

const openCreateModal = () => {
  attributeToModifyId.value = null;
  showCreateModal.value = true;
};

const openModifyModal = (id: number) => {
  attributeToModifyId.value = id;
  showModifyModal.value = true;
};

const closeModals = () => {
  showCreateModal.value = false;
  showModifyModal.value = false;
  attributeToModifyId.value = null;
};

const onAttributeCreated = () => {
  closeModals();
  attributesStore.fetchAttributes(false, attributesStore.currentPage);
};

const onAttributeUpdated = () => {
  closeModals();
  attributesStore.fetchAttributes(false, attributesStore.currentPage);
};

const handlePageChange = async (page: number) => {
  isLoading.value = true;
  await attributesStore.goToPage(page);
  isLoading.value = false;
};

// Initialize
onMounted(async () => {
  isLoading.value = true;
  await attributesStore.fetchAttributes(false);
  isLoading.value = false;
});
</script>
