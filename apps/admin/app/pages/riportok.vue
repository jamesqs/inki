<template>
  <div class="space-y-6 min-w-0 overflow-hidden max-w-full w-full">
    <!-- Header -->
    <UIPageHeader title="Riportok és Statisztikák" subtitle="Átfogó elemzések és kimutatások">
      <template #actions>
        <div class="flex flex-wrap items-center gap-2 sm:gap-3">
          <UISelect
            v-model="period"
            class="text-sm !w-auto min-w-[140px]"
            :options="periodOptions"
            @update:model-value="onPeriodChange"
          />
          <template v-if="period === 'custom'">
            <input
              v-model="dateFrom"
              type="date"
              class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-1.5 text-sm text-gray-900 dark:text-white"
            />
            <span class="text-gray-400 text-sm">–</span>
            <input
              v-model="dateTo"
              type="date"
              class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-1.5 text-sm text-gray-900 dark:text-white"
            />
            <UIButton size="sm" :disabled="!dateFrom || !dateTo" @click="applyCustomRange"> Szűrés </UIButton>
          </template>
          <UIButton variant="outline" class="!px-2 sm:!px-3" @click="exportData(activeTab)">
            <Icon name="i-lucide-download" class="w-4 h-4 sm:mr-2" />
            <span class="hidden sm:inline">Export</span>
          </UIButton>
        </div>
      </template>
    </UIPageHeader>

    <!-- Loading -->
    <div v-if="loading" class="flex justify-center items-center p-12">
      <Icon name="i-lucide-loader-2" class="w-8 h-8 animate-spin text-blue-600" />
    </div>

    <template v-else>
      <!-- Overview Cards -->
      <RiportokOverviewCards :data="overview" />

      <!-- Tabs with Content -->
      <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800 overflow-hidden">
        <!-- Tabs Navigation -->
        <div class="border-b border-gray-200 dark:border-gray-700 overflow-x-auto">
          <nav class="flex min-w-max">
            <button
              v-for="tab in tabs"
              :key="tab.id"
              class="flex items-center gap-1.5 sm:gap-2 whitespace-nowrap border-b-2 px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm font-medium transition-colors"
              :class="[
                activeTab === tab.id
                  ? 'border-blue-600 text-blue-600 dark:border-blue-400 dark:text-blue-400'
                  : 'border-transparent text-gray-600 hover:border-gray-300 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white',
              ]"
              @click="activeTab = tab.id"
            >
              <Icon :name="tab.icon" class="h-5 w-5" />
              <span>{{ tab.name }}</span>
            </button>
          </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-4 sm:p-6 min-h-[400px] min-w-0 overflow-hidden">
          <RiportokEstatesTab v-if="activeTab === 'estates'" :data="estates" :daily-active-data="dailyActive" />
          <RiportokLocationsTab
            v-if="activeTab === 'locations'"
            v-model:avg-price-listing-type="avgPriceListingType"
            v-model:avg-price-category-id="avgPriceCategoryId"
            :data="locations"
          />
          <RiportokUsersTab v-if="activeTab === 'users'" :data="users" />
          <RiportokEngagementTab v-if="activeTab === 'engagement'" :data="engagement" />
          <RiportokRemovalsTab v-if="activeTab === 'removals'" :data="removals" />
        </div>
      </div>
    </template>
  </div>
</template>

<script setup lang="ts">
const {
  loading,
  period,
  dateFrom,
  dateTo,
  overview,
  estates,
  locations,
  users,
  engagement,
  removals,
  dailyActive,
  avgPriceListingType,
  avgPriceCategoryId,
  loadAllData,
  loadLocationsData,
  exportData,
} = useReports();

const activeTab = ref('estates');

const periodOptions = [
  { value: '7days', label: 'Utolsó 7 nap' },
  { value: '30days', label: 'Utolsó 30 nap' },
  { value: '90days', label: 'Utolsó 90 nap' },
  { value: 'year', label: 'Utolsó 1 év' },
  { value: 'all', label: 'Összes idő' },
  { value: 'custom', label: 'Egyedi időszak' },
];

const onPeriodChange = () => {
  if (period.value !== 'custom') {
    dateFrom.value = '';
    dateTo.value = '';
    loadAllData();
  }
};

const applyCustomRange = () => {
  if (dateFrom.value && dateTo.value) {
    loadAllData();
  }
};

const tabs = [
  { id: 'estates', name: 'Ingatlanok', icon: 'i-lucide-home' },
  { id: 'locations', name: 'Földrajz', icon: 'i-lucide-map-pin' },
  { id: 'users', name: 'Felhasználók', icon: 'i-lucide-users' },
  { id: 'engagement', name: 'Aktivitás', icon: 'i-lucide-bar-chart-3' },
  { id: 'removals', name: 'Eladások', icon: 'i-lucide-check-circle' },
];

watch([avgPriceListingType, avgPriceCategoryId], () => {
  loadLocationsData();
});

onMounted(async () => {
  await loadAllData();
});
</script>
