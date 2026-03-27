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
            <li class="text-blue-600 dark:text-blue-400">Email sablonok</li>
          </ol>
        </nav>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Email sablonok</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kimenő emailek szerkesztése és kezelése</p>
      </div>
    </div>

    <!-- Info Banner -->
    <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20">
      <div class="flex gap-3">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </div>
        <div class="text-sm text-blue-900 dark:text-blue-100">
          <p class="mb-1 font-semibold">Email sablonok kezelése</p>
          <p class="text-blue-800 dark:text-blue-200">
            Az itt található email sablonok automatikusan kerülnek kiküldésre különböző események során (pl. ingatlan
            ellenőrzése, elutasítása). A változókat használd a dinamikus tartalom beillesztéséhez.
          </p>
        </div>
      </div>
    </div>

    <!-- Filters -->
    <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800 sm:p-6">
      <div class="relative">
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
          placeholder="Keresés név vagy kulcs alapján..."
          class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-10 pr-4 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:placeholder-gray-500 sm:max-w-md"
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
      v-else-if="displayedTemplates.length === 0"
      class="rounded-xl border border-gray-200 bg-white p-12 text-center dark:border-gray-700 dark:bg-gray-800"
    >
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
        />
      </svg>
      <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">Nincs email sablon</h3>
      <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Még nincsenek email sablonok a rendszerben.</p>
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
                Kulcs
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Státusz
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Változók
              </th>
              <th
                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400"
              >
                Módosítva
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
              v-for="template in displayedTemplates"
              :key="template.id"
              class="cursor-pointer transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/50"
              @click="editTemplate(template)"
            >
              <td class="px-6 py-4">
                <div class="font-medium text-gray-900 dark:text-white">{{ template.name }}</div>
                <div v-if="template.description" class="mt-1 text-sm text-gray-500 dark:text-gray-400 line-clamp-1">
                  {{ template.description }}
                </div>
              </td>
              <td class="px-6 py-4">
                <code class="rounded bg-gray-100 px-2 py-1 text-xs text-gray-700 dark:bg-gray-700 dark:text-gray-300">{{
                  template.key
                }}</code>
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                  <div
                    class="h-2 w-2 rounded-full"
                    :class="template.is_active ? 'bg-green-500' : 'bg-gray-300 dark:bg-gray-600'"
                  ></div>
                  <span class="text-sm text-gray-600 dark:text-gray-400">
                    {{ template.is_active ? 'Aktív' : 'Inaktív' }}
                  </span>
                </div>
              </td>
              <td class="px-6 py-4">
                <div v-if="template.variables && template.variables.length > 0" class="flex flex-wrap gap-1">
                  <span
                    v-for="variable in template.variables.slice(0, 3)"
                    :key="variable"
                    class="rounded bg-gray-100 px-2 py-0.5 text-xs text-gray-600 dark:bg-gray-700 dark:text-gray-400"
                    v-text="formatVariable(variable)"
                  />
                  <span v-if="template.variables.length > 3" class="text-xs text-gray-500 dark:text-gray-400">
                    +{{ template.variables.length - 3 }}
                  </span>
                </div>
                <span v-else class="text-sm text-gray-400">-</span>
              </td>
              <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                {{ formatDate(template.updated_at) }}
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center justify-end">
                  <button
                    class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-100 hover:text-blue-600 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-blue-400"
                    title="Szerkesztés"
                    @click.stop="editTemplate(template)"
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
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Mobile Cards -->
      <div class="divide-y divide-gray-200 dark:divide-gray-700 lg:hidden">
        <div
          v-for="template in displayedTemplates"
          :key="template.id"
          class="cursor-pointer p-4 transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/50"
          @click="editTemplate(template)"
        >
          <div class="flex items-start justify-between gap-4">
            <div class="min-w-0 flex-1">
              <h3 class="font-medium text-gray-900 dark:text-white">{{ template.name }}</h3>
              <code
                class="mt-1 inline-block rounded bg-gray-100 px-2 py-0.5 text-xs text-gray-700 dark:bg-gray-700 dark:text-gray-300"
                >{{ template.key }}</code
              >
            </div>
            <div class="flex items-center gap-2">
              <div
                class="h-2 w-2 rounded-full"
                :class="template.is_active ? 'bg-green-500' : 'bg-gray-300 dark:bg-gray-600'"
              ></div>
              <span class="text-xs text-gray-500 dark:text-gray-400">
                {{ template.is_active ? 'Aktív' : 'Inaktív' }}
              </span>
            </div>
          </div>

          <p v-if="template.description" class="mt-2 line-clamp-2 text-sm text-gray-500 dark:text-gray-400">
            {{ template.description }}
          </p>

          <div v-if="template.variables && template.variables.length > 0" class="mt-3 flex flex-wrap gap-1">
            <span
              v-for="variable in template.variables.slice(0, 3)"
              :key="variable"
              class="rounded bg-gray-100 px-2 py-0.5 text-xs text-gray-600 dark:bg-gray-700 dark:text-gray-400"
              v-text="formatVariable(variable)"
            />
            <span v-if="template.variables.length > 3" class="text-xs text-gray-500">
              +{{ template.variables.length - 3 }}
            </span>
          </div>

          <div class="mt-3 flex items-center justify-between border-t border-gray-100 pt-3 dark:border-gray-700">
            <span class="text-xs text-gray-500 dark:text-gray-400">{{ formatDate(template.updated_at) }}</span>
            <button
              class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700"
              @click.stop="editTemplate(template)"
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
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div
        v-if="templatesStore.hasPagination && templatesStore.totalPages > 1"
        class="flex items-center justify-between border-t border-gray-200 px-4 py-3 dark:border-gray-700 sm:px-6"
      >
        <div class="hidden sm:block">
          <p class="text-sm text-gray-700 dark:text-gray-300">
            <span class="font-medium">{{ templatesStore.totalItems }}</span>
            sablon
          </p>
        </div>
        <div class="flex flex-1 justify-between gap-2 sm:justify-end">
          <button
            :disabled="templatesStore.currentPage <= 1"
            class="relative inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="handlePageChange(templatesStore.currentPage - 1)"
          >
            Előző
          </button>
          <span class="flex items-center text-sm text-gray-600 dark:text-gray-400">
            {{ templatesStore.currentPage }} / {{ templatesStore.totalPages }}
          </span>
          <button
            :disabled="templatesStore.currentPage >= templatesStore.totalPages"
            class="relative inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="handlePageChange(templatesStore.currentPage + 1)"
          >
            Következő
          </button>
        </div>
      </div>
    </div>

    <!-- Edit Modal -->
    <ModalEmailTemplateEdit
      v-if="showEditModal"
      :template-id="templateToEditId"
      :show="showEditModal"
      @close="closeModal"
      @template-updated="onTemplateUpdated"
    />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { format } from 'date-fns';
import type { EmailTemplate } from '~/composables/useEmailTemplates';

const { t } = useI18n();

// Initialize the templates store
const templatesStore = useEmailTemplatesStore();

// State
const searchTerm = ref('');
const showEditModal = ref(false);
const templateToEditId = ref<number | null>(null);
const isLoading = ref(false);

// Computed properties
const displayedTemplates = computed(() => {
  let templates = templatesStore.templates || [];

  // Client-side search filter
  if (searchTerm.value) {
    const term = searchTerm.value.toLowerCase();
    templates = templates.filter(
      (template: EmailTemplate) =>
        template.name.toLowerCase().includes(term) ||
        template.key.toLowerCase().includes(term) ||
        (template.description && template.description.toLowerCase().includes(term)),
    );
  }

  return templates;
});

// Methods
const formatVariable = (variable: string) => {
  return `{{${variable}}}`;
};

const formatDate = (dateString?: string) => {
  if (!dateString) return '-';
  try {
    return format(new Date(dateString), 'yyyy. MMM dd.');
  } catch {
    return '-';
  }
};

const editTemplate = (template: EmailTemplate) => {
  templateToEditId.value = template.id;
  showEditModal.value = true;
};

const closeModal = () => {
  showEditModal.value = false;
  templateToEditId.value = null;
};

const onTemplateUpdated = () => {
  closeModal();
  templatesStore.fetchTemplates(false, templatesStore.currentPage);
};

const handlePageChange = async (page: number) => {
  isLoading.value = true;
  await templatesStore.goToPage(page);
  isLoading.value = false;
};

// Initialize
onMounted(async () => {
  isLoading.value = true;
  try {
    await templatesStore.fetchTemplates(false);
  } catch (err) {
    console.error('Error loading templates:', err);
    useToast().add({
      title: t('common.error'),
      description: 'Hiba az email sablonok betöltése során',
      color: 'error',
    });
  } finally {
    isLoading.value = false;
  }
});
</script>
