<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <UIPageHeader :title="$t('companies.title')" :description="$t('companies.description')">
      <template #actions>
        <UIButton variant="primary" @click="openCreateModal">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
            />
          </svg>
          {{ $t('companies.add_company') }}
        </UIButton>
      </template>
    </UIPageHeader>

    <!-- Filters -->
    <UICard>
      <div class="p-4">
        <UIInput v-model="searchTerm" :placeholder="$t('companies.search_companies')" class="max-w-md">
          <template #prefix>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
              />
            </svg>
          </template>
        </UIInput>
      </div>
    </UICard>

    <!-- Table -->
    <UICard>
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="border-b border-gray-200 dark:border-gray-700">
              <th
                v-for="column in tableColumns"
                :key="column.key"
                class="px-4 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white"
                :class="{ 'text-right': column.align === 'right' }"
              >
                <button
                  v-if="column.sortable"
                  class="flex items-center gap-1 hover:text-blue-600 dark:hover:text-blue-400"
                  @click="toggleSort(column.key)"
                >
                  {{ column.label }}
                  <svg
                    v-if="sortBy === column.key"
                    class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      v-if="sortOrder === 'asc'"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M5 15l7-7 7 7"
                    />
                    <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                  </svg>
                </button>
                <span v-else>{{ column.label }}</span>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="company in displayedCompanies"
              :key="company.id"
              class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 cursor-pointer transition-colors"
              @click="viewCompany(company)"
            >
              <td class="px-4 py-3 text-sm text-gray-900 dark:text-white font-medium">{{ company.name }}</td>
              <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ company.email }}</td>
              <td class="px-4 py-3">
                <code class="text-xs bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-2 py-1 rounded">{{
                  company.county
                }}</code>
              </td>
              <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ company.city }}</td>
              <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">
                {{ formatDate(company.created_at) }}
              </td>
              <td class="px-4 py-3">
                <div class="flex gap-2 justify-end">
                  <UIButton size="sm" variant="outline" @click.stop="viewCompany(company)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                      />
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                      />
                    </svg>
                  </UIButton>
                  <UIButton size="sm" variant="danger" @click.stop="deleteCompany(company.id)">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                      />
                    </svg>
                  </UIButton>
                </div>
              </td>
            </tr>
            <tr v-if="displayedCompanies.length === 0">
              <td colspan="6" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                {{ $t('companies.no_companies_found') }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="companiesStore.hasPagination" class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <p class="text-sm text-gray-600 dark:text-gray-400">
            {{ $t('common.showing') }}
            {{ (companiesStore.currentPage - 1) * (companiesStore.pagination?.per_page || 15) + 1 }} -
            {{
              Math.min(
                companiesStore.currentPage * (companiesStore.pagination?.per_page || 15),
                companiesStore.totalItems,
              )
            }}
            {{ $t('common.of') }} {{ companiesStore.totalItems }}
          </p>
          <div class="flex gap-2">
            <UIButton
              size="sm"
              variant="outline"
              :disabled="companiesStore.currentPage === 1"
              @click="handlePageChange(companiesStore.currentPage - 1)"
            >
              {{ $t('common.previous') }}
            </UIButton>
            <UIButton
              size="sm"
              variant="outline"
              :disabled="companiesStore.currentPage === companiesStore.totalPages"
              @click="handlePageChange(companiesStore.currentPage + 1)"
            >
              {{ $t('common.next') }}
            </UIButton>
          </div>
        </div>
      </div>
    </UICard>

    <!-- Create Company Modal -->
    <ModalCompanyCreate v-if="showCreateModal" @company-created="onCompanyCreated" @close="showCreateModal = false" />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { format } from 'date-fns';
import type { Company } from '~/composables/useCompanies';

const { t } = useI18n();
const router = useRouter();
const companiesStore = useCompaniesStore();

// State
const searchTerm = ref('');
const sortBy = ref('name');
const sortOrder = ref<'asc' | 'desc'>('asc');
const showCreateModal = ref(false);
const isLoading = ref(false);

// Table configuration
const tableColumns = computed(() => [
  { key: 'name', label: t('companies.company_name'), sortable: true },
  { key: 'email', label: t('companies.email'), sortable: true },
  { key: 'county', label: t('companies.county'), sortable: true },
  { key: 'city', label: t('companies.city'), sortable: true },
  { key: 'created_at', label: t('companies.created'), sortable: true },
  { key: 'actions', label: '', align: 'right' as const },
]);

// Computed properties
const displayedCompanies = computed(() => {
  let companies = companiesStore.companies || [];

  // Client-side search filter (only on current page data)
  if (searchTerm.value) {
    const term = searchTerm.value.toLowerCase();
    companies = companies.filter(
      (company: Company) =>
        company.name.toLowerCase().includes(term) ||
        company.email.toLowerCase().includes(term) ||
        company.county.toLowerCase().includes(term),
    );
  }

  return companies;
});

// Methods
const formatDate = (dateString?: string) => {
  if (!dateString) return '-';
  try {
    return format(new Date(dateString), 'MMM dd, yyyy');
  } catch {
    return '-';
  }
};

const toggleSort = (key: string) => {
  if (sortBy.value === key) {
    sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc';
  } else {
    sortBy.value = key;
    sortOrder.value = 'asc';
  }
};

const deleteCompany = async (id: number) => {
  if (!confirm(t('companies.confirm_delete'))) {
    return;
  }

  try {
    await companiesStore.deleteCompany(id);

    useToast().add({
      title: t('common.success'),
      description: t('companies.company_deleted_successfully'),
      color: 'success',
    });
  } catch (err) {
    console.error('Error deleting company:', err);
    useToast().add({
      title: t('common.error'),
      description: err instanceof Error ? err.message : t('companies.failed_to_delete_company'),
      color: 'error',
    });
  }
};

const viewCompany = (company: Company) => {
  router.push(`/companies/${company.id}`);
};

const openCreateModal = () => {
  showCreateModal.value = true;
};

const onCompanyCreated = () => {
  showCreateModal.value = false;
  companiesStore.fetchCompanies(false, companiesStore.currentPage); // Refresh current page
};

const handlePageChange = async (page: number) => {
  isLoading.value = true;
  await companiesStore.goToPage(page);
  isLoading.value = false;
};

// Initialize
onMounted(async () => {
  isLoading.value = true;
  await companiesStore.fetchCompanies(false);
  isLoading.value = false;
});
</script>
