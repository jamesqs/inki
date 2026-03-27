<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <UIPageHeader
      title="Ingatlan felülvizsgálat"
      subtitle="Felhasználók által beküldött ingatlanok ellenőrzése vagy elutasítása"
      :breadcrumbs="[{ label: 'Ingatlanok', to: '/ingatlan' }, { label: 'Felülvizsgálat' }]"
    />

    <!-- Statistics Dashboard -->
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
      <UIStatsCard label="Felülvizsgálatra vár" :value="counts.pending_review" color="yellow">
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </template>
        <template #extra>
          <p
            v-if="counts.pending_review > 10"
            class="mt-1 flex items-center gap-1 text-sm text-amber-600 dark:text-amber-400"
          >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
            Magas várakozási szám
          </p>
        </template>
      </UIStatsCard>

      <UIStatsCard label="Ma ellenőrizve" :value="0" color="green">
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </template>
      </UIStatsCard>

      <UIStatsCard label="Ma elutasítva" :value="0" color="red">
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </template>
      </UIStatsCard>

      <UIStatsCard label="Összes aktív" :value="counts.approved" color="blue">
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
            />
          </svg>
        </template>
      </UIStatsCard>
    </div>

    <!-- Filter Tabs -->
    <UICard no-padding>
      <div class="border-b border-gray-200 dark:border-gray-700">
        <nav class="flex overflow-x-auto">
          <button
            v-for="tab in tabs"
            :key="tab.value"
            class="flex items-center gap-2 whitespace-nowrap border-b-2 px-6 py-4 text-sm font-medium transition-colors"
            :class="[
              activeTab === tab.value
                ? 'border-blue-600 text-blue-600 dark:border-blue-400 dark:text-blue-400'
                : 'border-transparent text-gray-600 hover:border-gray-300 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white',
            ]"
            @click="activeTab = tab.value"
          >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                v-if="tab.value === 'all'"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"
              />
              <path
                v-else-if="tab.value === 'pending_review'"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
              />
              <path
                v-else-if="tab.value === 'approved'"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
              <path
                v-else-if="tab.value === 'rejected'"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
              <path
                v-else-if="tab.value === 'draft'"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
              />
              <path
                v-else
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"
              />
            </svg>
            <span>{{ tab.label }}</span>
            <UIBadge
              v-if="getTabCount(tab.value) > 0"
              :color="tab.value === 'pending_review' ? 'yellow' : 'gray'"
              size="sm"
            >
              {{ getTabCount(tab.value) }}
            </UIBadge>
          </button>
        </nav>
      </div>

      <!-- Loading State -->
      <div v-if="pending" class="p-6">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
          <div v-for="n in 6" :key="n" class="animate-pulse">
            <div class="h-48 rounded-t-xl bg-gray-200 dark:bg-gray-700"></div>
            <div
              class="space-y-3 rounded-b-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800"
            >
              <div class="h-5 w-3/4 rounded bg-gray-200 dark:bg-gray-700"></div>
              <div class="h-4 w-1/2 rounded bg-gray-200 dark:bg-gray-700"></div>
              <div class="h-4 w-full rounded bg-gray-200 dark:bg-gray-700"></div>
              <div class="h-4 w-5/6 rounded bg-gray-200 dark:bg-gray-700"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Properties Grid -->
      <div v-else-if="filteredProperties.length > 0" class="p-6">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
          <PropertyReviewCard
            v-for="property in filteredProperties"
            :key="property.id"
            :estate="property"
            @view-details="viewPropertyDetails"
            @approve="handleApprove"
            @reject="openRejectDialog"
          />
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="p-12 text-center">
        <div class="flex flex-col items-center space-y-4">
          <div class="flex h-16 w-16 items-center justify-center rounded-xl bg-gray-100 dark:bg-gray-700">
            <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                v-if="activeTab === 'pending_review'"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
              />
              <path
                v-else-if="activeTab === 'approved'"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
              <path
                v-else-if="activeTab === 'rejected'"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
              <path
                v-else
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
              />
            </svg>
          </div>
          <div>
            <h3 class="mb-2 text-lg font-semibold text-gray-900 dark:text-white">
              {{ getEmptyTitle() }}
            </h3>
            <p class="text-gray-600 dark:text-gray-400">
              {{ getEmptyDescription() }}
            </p>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="apiResponse && apiResponse.meta.last_page > 1" class="px-6 pb-6">
        <UPagination
          :current-page="apiResponse.meta.current_page"
          :total-pages="apiResponse.meta.last_page"
          :page-size="apiResponse.meta.per_page"
          :total="apiResponse.meta.total"
          :show-page-size="false"
          @update:current-page="changePage"
        />
      </div>
    </UICard>

    <!-- Reject Reason Dialog -->
    <RejectReasonDialog
      ref="rejectDialogRef"
      v-model="showRejectDialog"
      :estate="selectedProperty"
      @reject="handleReject"
    />
  </div>
</template>

<script setup lang="ts">
import type { Estate, EstateApiResponse, EstateStatus } from '~/types/estate';
import { useAdminProperties } from '~/composables/useAdminProperties';

// Meta
definePageMeta({
  title: 'Ingatlan felülvizsgálat',
  layout: 'default',
});

// Composables
const {
  fetchAdminProperties,
  approveProperty,
  rejectProperty,
  getPropertyCounts: _getPropertyCounts,
} = useAdminProperties();
const toast = useToast();

// State
const activeTab = ref<EstateStatus | 'all'>('pending_review');
const currentPage = ref(1);
const apiResponse = ref<EstateApiResponse | null>(null);
const pending = ref(false);
const counts = ref({
  all: 0,
  draft: 0,
  pending_review: 0,
  approved: 0,
  rejected: 0,
  archived: 0,
});
const showRejectDialog = ref(false);
const selectedProperty = ref<Estate | null>(null);
const rejectDialogRef = ref<InstanceType<typeof HTMLElement> | null>(null);

// Tabs configuration
const tabs = [
  { value: 'all', label: 'Összes' },
  { value: 'pending_review', label: 'Felülvizsgálatra vár' },
  { value: 'approved', label: 'Ellenőrizve' },
  { value: 'rejected', label: 'Elutasítva' },
  { value: 'draft', label: 'Piszkozat' },
  { value: 'archived', label: 'Archivált' },
];

// Load properties
const loadProperties = async () => {
  pending.value = true;
  try {
    const status = activeTab.value === 'all' ? undefined : (activeTab.value as EstateStatus);
    const response = await fetchAdminProperties(status, currentPage.value);
    apiResponse.value = response;
  } catch (error) {
    console.error('Error loading properties:', error);
    toast.add({
      title: 'Hiba',
      description: 'Nem sikerült betölteni az ingatlanokat',
      color: 'error',
    });
  } finally {
    pending.value = false;
  }
};

// Load counts
const _loadCounts = async () => {
  try {
    counts.value = await getPropertyCount();
  } catch (error) {
    console.error('Error loading counts:', error);
  }
};

// Computed
const filteredProperties = computed(() => {
  return apiResponse.value?.data || [];
});

const getTabCount = (tab: string) => {
  return counts.value[tab as keyof typeof counts.value] || 0;
};

// Actions
const viewPropertyDetails = (estate: Estate) => {
  navigateTo(`/ingatlan/${estate.id}`);
};

const handleApprove = async (estate: Estate) => {
  try {
    await approveProperty(estate.id);

    await Promise.all([loadProperties(), loadCount()]);

    toast.add({
      title: 'Ellenőrizve!',
      description: 'A hirdetés most látható a weboldalon.',
      color: 'success',
    });
  } catch (error) {
    console.error('Error approving property:', error);
    toast.add({
      title: 'Hiba történt',
      description: 'Nem sikerült ellenőrizni az ingatlant',
      color: 'error',
    });
  }
};

const openRejectDialog = (estate: Estate) => {
  selectedProperty.value = estate;
  showRejectDialog.value = true;
};

const handleReject = async (estate: Estate, reason: string) => {
  try {
    await rejectProperty(estate.id, reason);

    showRejectDialog.value = false;
    if (rejectDialogRef.value) {
      rejectDialogRef.value.reset();
    }

    await Promise.all([loadProperties(), loadCount()]);

    toast.add({
      title: 'Elutasítva',
      description: 'A felhasználó értesítést kapott az elutasítás okáról.',
      color: 'success',
    });
  } catch (error) {
    console.error('Error rejecting property:', error);

    if (rejectDialogRef.value) {
      rejectDialogRef.value.reset();
    }

    toast.add({
      title: 'Hiba történt',
      description: 'Nem sikerült elutasítani az ingatlant',
      color: 'error',
    });
  }
};

const changePage = async (page: number) => {
  currentPage.value = page;
  await loadProperties();
};

// Empty states
const getEmptyTitle = () => {
  switch (activeTab.value) {
    case 'pending_review':
      return 'Nincs várakozó ingatlan';
    case 'approved':
      return 'Nincs ellenőrzött ingatlan';
    case 'rejected':
      return 'Nincs elutasított ingatlan';
    case 'draft':
      return 'Nincs piszkozat';
    case 'archived':
      return 'Nincs archivált ingatlan';
    default:
      return 'Nincs ingatlan';
  }
};

const getEmptyDescription = () => {
  switch (activeTab.value) {
    case 'pending_review':
      return 'Jelenleg nincs felülvizsgálatra váró ingatlan.';
    case 'approved':
      return 'Még nincs ellenőrzött ingatlan a rendszerben.';
    case 'rejected':
      return 'Még nincs elutasított ingatlan.';
    case 'draft':
      return 'Nincs piszkozat állapotú ingatlan.';
    case 'archived':
      return 'Nincs archivált ingatlan.';
    default:
      return 'Még nincs ingatlan a rendszerben.';
  }
};

// Watchers
watch(activeTab, () => {
  currentPage.value = 1;
  loadProperties();
});

// Load on mount
onMounted(async () => {
  await Promise.all([loadProperties(), loadCount()]);
});
</script>
