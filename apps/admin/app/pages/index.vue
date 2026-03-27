<template>
  <div class="space-y-6">
    <!-- Page Header with Date Filter -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <UIPageHeader title="Irányítópult" subtitle="Üdvözöljük az Inki Admin felületen" />
      <UISelect v-model="selectedDateLabel" :options="dateOptions" class="w-48 pr-3" />
    </div>

    <!-- Key Metrics -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
      <UIStatsCard label="Új ingatlanok" :value="stats.newListings" color="blue">
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
            />
          </svg>
        </template>
      </UIStatsCard>

      <UIStatsCard label="Új cégek" :value="stats.newCompanies" color="green">
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
            />
          </svg>
        </template>
      </UIStatsCard>

      <UIStatsCard label="Új felhasználók" :value="stats.newUsers" color="purple">
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
            />
          </svg>
        </template>
      </UIStatsCard>

      <UIStatsCard label="Ellenőrzésre vár" :value="pendingAdminReviewCount" color="yellow">
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"
            />
          </svg>
        </template>
      </UIStatsCard>
    </div>

    <!-- Properties by Status -->
    <UICard title="Ingatlanok státusz szerint">
      <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
        <div class="rounded-lg bg-gray-50 p-4 text-center dark:bg-gray-700">
          <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-lg bg-gray-200 dark:bg-gray-600">
            <svg class="h-5 w-5 text-gray-600 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
              />
            </svg>
          </div>
          <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ propertiesByStatus.draft || 0 }}</p>
          <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">Piszkozat</p>
        </div>

        <div class="rounded-lg bg-green-50 p-4 text-center dark:bg-green-900/30">
          <div
            class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-lg bg-green-100 dark:bg-green-900/50"
          >
            <svg
              class="h-5 w-5 text-green-600 dark:text-green-400"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
          </div>
          <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ propertiesByStatus.approved || 0 }}</p>
          <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">Élő</p>
        </div>

        <div class="rounded-lg bg-amber-50 p-4 text-center dark:bg-amber-900/30">
          <div
            class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-lg bg-amber-100 dark:bg-amber-900/50"
          >
            <svg
              class="h-5 w-5 text-amber-600 dark:text-amber-400"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
          </div>
          <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ pendingAdminReviewCount }}</p>
          <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">Ellenőrzésre vár</p>
        </div>

        <div class="rounded-lg bg-gray-50 p-4 text-center dark:bg-gray-700">
          <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-lg bg-gray-200 dark:bg-gray-600">
            <svg class="h-5 w-5 text-gray-600 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"
              />
            </svg>
          </div>
          <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ archivedCount }}</p>
          <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">Archivált</p>
        </div>
      </div>
    </UICard>

    <!-- Pending Admin Review -->
    <UICard>
      <template #header>
        <div class="flex items-center justify-between relative w-full">
          <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Élő ingatlanok ellenőrzése</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">Ellenőrzésre váró ingatlanok</p>
          </div>
          <UIBadge v-if="pendingAdminReviewCount > 0" color="warning" size="lg" class="absolute right-0">
            {{ pendingAdminReviewCount }}
          </UIBadge>
        </div>
      </template>

      <!-- Loading -->
      <div v-if="loadingPendingReview" class="py-12 text-center">
        <div class="mx-auto h-8 w-8 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
        <p class="mt-4 text-gray-500 dark:text-gray-400">Betöltés...</p>
      </div>

      <!-- Empty -->
      <div v-else-if="pendingAdminReview.length === 0" class="py-12 text-center">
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
        <h4 class="text-lg font-semibold text-gray-900 dark:text-white">Minden ingatlan ellenőrizve!</h4>
        <p class="text-gray-500 dark:text-gray-400">Jelenleg nincs ellenőrzésre váró ingatlan.</p>
      </div>

      <!-- Estates List -->
      <div v-else class="-mx-6 -mb-6 divide-y divide-gray-200 dark:divide-gray-700">
        <div
          v-for="estate in pendingAdminReview.slice(0, 5)"
          :key="estate.id"
          class="flex gap-4 p-6 transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/30"
        >
          <!-- Image -->
          <div class="flex-shrink-0">
            <img
              v-if="estate.photos?.length"
              :src="estate.photos[0].url || estate.photos[0]"
              :alt="estate.name"
              class="h-20 w-24 cursor-pointer rounded-lg object-cover transition-opacity hover:opacity-80"
              @click="openDetailModal(estate)"
            />
            <div v-else class="flex h-20 w-24 items-center justify-center rounded-lg bg-gray-200 dark:bg-gray-700">
              <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                />
              </svg>
            </div>
          </div>

          <!-- Info -->
          <div class="min-w-0 flex-1">
            <h4
              class="cursor-pointer text-base font-semibold text-gray-900 transition-colors hover:text-blue-600 dark:text-white dark:hover:text-blue-400"
              @click="openDetailModal(estate)"
            >
              {{ estate.name }}
            </h4>
            <div class="mt-1 flex flex-wrap gap-3 text-sm text-gray-500 dark:text-gray-400">
              <span>{{ estate.location?.name || 'N/A' }}</span>
              <span>{{ formatPrice(estate.price) }}</span>
              <span>{{ estate.user?.name || 'N/A' }}</span>
            </div>

            <!-- Actions -->
            <div class="mt-3 flex flex-wrap gap-2">
              <UIButton size="sm" variant="outline" @click="openDetailModal(estate)"> Részletek </UIButton>
              <UIButton
                size="sm"
                variant="success"
                :loading="processingId === estate.id && action === 'approve'"
                @click="approveEstate(estate)"
              >
                Elfogadás
              </UIButton>
              <UIButton size="sm" variant="primary" @click="openSuggestionsModal(estate)">
                Elfogadás javaslattal
              </UIButton>
              <UIButton size="sm" variant="danger" @click="openReturnToDraftModal(estate)">
                Piszkozatba küldés
              </UIButton>
            </div>
          </div>
        </div>

        <!-- Show More -->
        <div v-if="pendingAdminReviewCount > 5" class="bg-gray-50 p-4 text-center dark:bg-gray-700/30">
          <NuxtLink
            to="/ingatlan?status=pending_admin_review"
            class="text-sm font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400"
          >
            További {{ pendingAdminReviewCount - 5 }} ingatlan megtekintése →
          </NuxtLink>
        </div>
      </div>
    </UICard>

    <!-- Charts -->
    <div class="grid gap-6 lg:grid-cols-2">
      <UICard title="Új ingatlanok">
        <UChartLine
          :labels="chartData.months"
          :datasets="[{ label: 'Ingatlanok', data: chartData.propertiesPerMonth, fill: true }]"
          variant="blue"
          height="300px"
        />
      </UICard>

      <UICard title="Kategóriák">
        <UChartPie :labels="chartData.categories" :data="chartData.categoryValues" variant="doughnut" height="300px" />
      </UICard>
    </div>

    <!-- Quick Actions & Recent Activity -->
    <div class="grid gap-6 lg:grid-cols-3">
      <!-- Quick Actions -->
      <UICard title="Gyors műveletek">
        <div class="space-y-2">
          <NuxtLink
            v-for="item in quickActions"
            :key="item.to"
            :to="item.to"
            class="flex items-center justify-between rounded-lg p-3 transition-colors hover:bg-gray-50 dark:hover:bg-gray-700"
          >
            <div class="flex items-center gap-3">
              <div :class="['flex h-8 w-8 items-center justify-center rounded-lg', item.bgClass]">
                <component :is="item.icon" :class="['h-4 w-4', item.iconClass]" />
              </div>
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ item.label }}</span>
            </div>
            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </NuxtLink>
        </div>
      </UICard>

      <!-- Recent Activity -->
      <UICard title="Legutóbbi aktivitás" class="lg:col-span-2">
        <div v-if="isLoading" class="flex justify-center py-8">
          <div class="h-8 w-8 animate-spin rounded-full border-4 border-blue-600 border-t-transparent"></div>
        </div>

        <div v-else-if="recentActivity.length === 0" class="py-8 text-center text-gray-500">
          Nincs megjeleníthető aktivitás
        </div>

        <div v-else class="space-y-3">
          <div
            v-for="(activity, index) in recentActivity"
            :key="index"
            class="flex items-start gap-3 rounded-lg p-3 transition-colors hover:bg-gray-50 dark:hover:bg-gray-700"
          >
            <div
              :class="[
                'flex h-8 w-8 items-center justify-center rounded-lg',
                activity.type === 'property_listed'
                  ? 'bg-green-100 dark:bg-green-900/30'
                  : 'bg-blue-100 dark:bg-blue-900/30',
              ]"
            >
              <svg
                :class="[
                  'h-4 w-4',
                  activity.type === 'property_listed'
                    ? 'text-green-600 dark:text-green-400'
                    : 'text-blue-600 dark:text-blue-400',
                ]"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
            </div>
            <div class="min-w-0 flex-1">
              <p class="text-sm font-medium text-gray-900 dark:text-white">{{ activity.title }}</p>
              <p class="text-sm text-gray-500 dark:text-gray-400">{{ activity.description }}</p>
              <p class="mt-1 text-xs text-gray-400">{{ activity.time }}</p>
            </div>
          </div>
        </div>
      </UICard>
    </div>

    <!-- System Status -->
    <UICard title="Rendszer állapot">
      <div class="grid gap-6 md:grid-cols-3">
        <div class="flex items-center gap-3">
          <div class="h-3 w-3 rounded-full bg-green-500"></div>
          <div>
            <p class="text-sm font-medium text-gray-900 dark:text-white">API státusz</p>
            <p class="text-xs text-gray-500 dark:text-gray-400">Minden rendszer működik</p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <div class="h-3 w-3 rounded-full bg-green-500"></div>
          <div>
            <p class="text-sm font-medium text-gray-900 dark:text-white">Adatbázis</p>
            <p class="text-xs text-gray-500 dark:text-gray-400">Válaszidő: 45ms</p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <div class="h-3 w-3 rounded-full bg-yellow-500"></div>
          <div>
            <p class="text-sm font-medium text-gray-900 dark:text-white">Tárhely</p>
            <p class="text-xs text-gray-500 dark:text-gray-400">85% használatban</p>
          </div>
        </div>
      </div>
    </UICard>

    <!-- Suggestions Modal -->
    <UIModal v-model="suggestionsModal" title="Javaslatok küldése" size="lg" show-close close-on-backdrop>
      <div class="space-y-4">
        <p class="text-sm text-gray-500 dark:text-gray-400">
          Adj meg javaslatokat a hirdetőnek. A hirdetés élő marad, de emailt kap a változtatási javaslatokról.
        </p>

        <div class="flex flex-wrap gap-2">
          <UIButton
            v-for="tpl in suggestionTemplates"
            :key="tpl.label"
            size="sm"
            variant="outline"
            @click="suggestions = tpl.text"
          >
            {{ tpl.label }}
          </UIButton>
        </div>

        <div>
          <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">Javaslatok</label>
          <textarea
            v-model="suggestions"
            rows="6"
            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
            placeholder="Írd le a javaslataidat..."
          ></textarea>
        </div>
      </div>

      <template #footer>
        <UIButton variant="outline" @click="suggestionsModal = false">Mégse</UIButton>
        <UIButton
          variant="primary"
          :loading="processingId === selectedEstate?.id && action === 'suggestions'"
          :disabled="!suggestions || suggestions.length < 10"
          @click="sendSuggestions"
        >
          Küldés
        </UIButton>
      </template>
    </UIModal>

    <!-- Return to Draft Modal -->
    <UIModal v-model="returnToDraftModal" title="Visszavonás piszkozatba" size="lg" show-close close-on-backdrop>
      <div class="space-y-4">
        <p class="text-sm text-red-600 dark:text-red-400">
          <strong>Figyelem!</strong> A hirdetés visszakerül piszkozatba és nem lesz látható.
        </p>

        <div class="flex flex-wrap gap-2">
          <UIButton
            v-for="tpl in returnTemplates"
            :key="tpl.label"
            size="sm"
            variant="outline"
            @click="returnReason = tpl.text"
          >
            {{ tpl.label }}
          </UIButton>
        </div>

        <div>
          <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">Indoklás</label>
          <textarea
            v-model="returnReason"
            rows="6"
            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
            placeholder="Írd le az indoklást..."
          ></textarea>
        </div>
      </div>

      <template #footer>
        <UIButton variant="outline" @click="returnToDraftModal = false">Mégse</UIButton>
        <UIButton
          variant="danger"
          :loading="processingId === selectedEstate?.id && action === 'return'"
          :disabled="!returnReason || returnReason.length < 10"
          @click="returnToDraft"
        >
          Visszavonás
        </UIButton>
      </template>
    </UIModal>

    <!-- Estate Detail Modal -->
    <EstateDetailModal
      v-model="showDetailModal"
      :estate="selectedEstateForDetail"
      :loading="detailModalLoading"
      @approve="handleDetailModalApprove"
      @suggestions="handleDetailModalSuggestions"
      @return="handleDetailModalReturn"
      @edit="handleDetailModalEdit"
    />
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  layout: 'default',
});

const { api } = useApi();

// Date filter
const dateOptions = ['Ma', 'Tegnap', 'Aktuális hét', 'Előző hét', 'Aktuális hónap', 'Előző 30 nap'];
const dateFilterValues: Record<string, string> = {
  Ma: 'today',
  Tegnap: 'yesterday',
  'Aktuális hét': 'this_week',
  'Előző hét': 'last_week',
  'Aktuális hónap': 'this_month',
  'Előző 30 nap': 'last_30_days',
};
const selectedDateLabel = ref('Aktuális hét');

// Quick actions
const quickActions = [
  {
    to: '/ingatlan',
    label: 'Ingatlanok',
    bgClass: 'bg-blue-100 dark:bg-blue-900/30',
    iconClass: 'text-blue-600 dark:text-blue-400',
    icon: 'svg',
  },
  {
    to: '/companies',
    label: 'Cégek kezelése',
    bgClass: 'bg-green-100 dark:bg-green-900/30',
    iconClass: 'text-green-600 dark:text-green-400',
    icon: 'svg',
  },
  {
    to: '/users',
    label: 'Felhasználók',
    bgClass: 'bg-purple-100 dark:bg-purple-900/30',
    iconClass: 'text-purple-600 dark:text-purple-400',
    icon: 'svg',
  },
  {
    to: '/listings/settings/categories',
    label: 'Beállítások',
    bgClass: 'bg-orange-100 dark:bg-orange-900/30',
    iconClass: 'text-orange-600 dark:text-orange-400',
    icon: 'svg',
  },
];

// Templates from settings
const { suggestionTemplates, rejectionTemplates: returnTemplates, loadTemplates } = useReviewTemplates();

// State
const stats = ref({ properties: 0, newListings: 0, companies: 0, newCompanies: 0, users: 0, newUsers: 0 });
const propertiesByStatus = ref({ draft: 0, approved: 0, pending_admin_review: 0, archived: 0 });
const chartData = ref({
  months: [],
  propertiesPerMonth: [],
  companiesPerMonth: [],
  usersPerMonth: [],
  categories: [],
  categoryValues: [],
});
interface RecentActivityItem {
  type: string;
  title: string;
  description: string;
  time: string;
}

interface PendingEstate {
  id: number;
  name: string;
  price: number;
  photos?: Array<{ url?: string; thumbnail?: string }>;
  location?: { name: string };
  user?: { name: string };
  deleted_at?: string | null;
}

const recentActivity = ref<RecentActivityItem[]>([]);
const isLoading = ref(true);

// Pending review
const pendingAdminReview = ref<PendingEstate[]>([]);
const pendingAdminReviewCount = ref(0);
const loadingPendingReview = ref(false);
const archivedCount = ref(0);
const processingId = ref<number | null>(null);
const action = ref<string | null>(null);

// Modals
const suggestionsModal = ref(false);
const returnToDraftModal = ref(false);
const selectedEstate = ref<PendingEstate | null>(null);
const suggestions = ref('');
const returnReason = ref('');

// Detail modal
const showDetailModal = ref(false);
const selectedEstateForDetail = ref<PendingEstate | null>(null);
const detailModalLoading = ref<string | null>(null);

// Helpers
function formatPrice(price: number) {
  if (!price) return 'N/A';
  return new Intl.NumberFormat('hu-HU', { style: 'currency', currency: 'HUF', maximumFractionDigits: 0 }).format(price);
}

// API calls
async function fetchDashboardData() {
  try {
    isLoading.value = true;
    const filterValue = dateFilterValues[selectedDateLabel.value] || 'this_month';
    const response = await api('/dashboard/statistics', {
      method: 'GET',
      query: { filter: filterValue },
    });

    if (response.success && response.data) {
      stats.value = response.data.stats || stats.value;
      // Merge chartData with defaults to ensure all properties exist
      if (response.data.chartData) {
        chartData.value = {
          months: response.data.chartData.months || [],
          propertiesPerMonth: response.data.chartData.propertiesPerMonth || [],
          companiesPerMonth: response.data.chartData.companiesPerMonth || [],
          usersPerMonth: response.data.chartData.usersPerMonth || [],
          categories: response.data.chartData.categories || [],
          categoryValues: response.data.chartData.categoryValues || [],
        };
      }
      recentActivity.value = response.data.recentActivity || [];
      if (response.data.propertiesByStatus) {
        const pbs = response.data.propertiesByStatus;
        propertiesByStatus.value = {
          draft: pbs.draft || 0,
          approved: pbs.approved || pbs.live || pbs.active || 0,
          pending_admin_review: pbs.pending_admin_review || pbs.pending_review || pbs.pending || 0,
          archived: pbs.archived || pbs.deleted || pbs.trashed || 0,
        };
        // Use the correct count from dashboard statistics (not from array length)
        pendingAdminReviewCount.value = propertiesByStatus.value.pending_admin_review;
        archivedCount.value = propertiesByStatus.value.archived;
      }
    }
  } catch (error) {
    console.error('Error fetching dashboard:', error);
  } finally {
    isLoading.value = false;
  }
}

async function fetchPendingAdminReview() {
  loadingPendingReview.value = true;
  try {
    const response = await api('/estates/pending-review');
    if (response.success) {
      // Filter out soft-deleted (archived) items - they have deleted_at set
      const nonDeletedData = (response.data || []).filter((estate: PendingEstate) => !estate.deleted_at);
      pendingAdminReview.value = nonDeletedData;
      // Note: pendingAdminReviewCount is set from dashboard statistics (not array length)
      // Only set as fallback if dashboard hasn't loaded yet
      if (pendingAdminReviewCount.value === 0 && nonDeletedData.length > 0) {
        pendingAdminReviewCount.value = nonDeletedData.length;
      }
    }
  } catch (error) {
    console.error('Failed to load pending review:', error);
  } finally {
    loadingPendingReview.value = false;
  }
}

async function approveEstate(estate: PendingEstate) {
  processingId.value = estate.id;
  action.value = 'approve';
  try {
    await api(`/estates/${estate.id}/admin-review/approve`, { method: 'POST' });
    pendingAdminReview.value = pendingAdminReview.value.filter((e) => e.id !== estate.id);
    if (pendingAdminReviewCount.value > 0) pendingAdminReviewCount.value--;
  } catch (error) {
    console.error('Failed to approve:', error);
  } finally {
    processingId.value = null;
    action.value = null;
  }
}

function openSuggestionsModal(estate: PendingEstate) {
  selectedEstate.value = estate;
  suggestions.value = '';
  suggestionsModal.value = true;
}

async function sendSuggestions() {
  if (!suggestions.value || suggestions.value.length < 10) return;
  processingId.value = selectedEstate.value.id;
  action.value = 'suggestions';
  try {
    await api(`/estates/${selectedEstate.value.id}/admin-review/suggestions`, {
      method: 'POST',
      body: { suggestions: suggestions.value },
    });
    pendingAdminReview.value = pendingAdminReview.value.filter((e) => e.id !== selectedEstate.value?.id);
    if (pendingAdminReviewCount.value > 0) pendingAdminReviewCount.value--;
    suggestionsModal.value = false;
  } catch (error) {
    console.error('Failed to send suggestions:', error);
  } finally {
    processingId.value = null;
    action.value = null;
  }
}

function openReturnToDraftModal(estate: PendingEstate) {
  selectedEstate.value = estate;
  returnReason.value = '';
  returnToDraftModal.value = true;
}

async function returnToDraft() {
  if (!returnReason.value || returnReason.value.length < 10) return;
  processingId.value = selectedEstate.value.id;
  action.value = 'return';
  try {
    await api(`/estates/${selectedEstate.value.id}/admin-review/return-to-draft`, {
      method: 'POST',
      body: { reason: returnReason.value },
    });
    pendingAdminReview.value = pendingAdminReview.value.filter((e) => e.id !== selectedEstate.value?.id);
    if (pendingAdminReviewCount.value > 0) pendingAdminReviewCount.value--;
    returnToDraftModal.value = false;
  } catch (error) {
    console.error('Failed to return to draft:', error);
  } finally {
    processingId.value = null;
    action.value = null;
  }
}

function openDetailModal(estate: PendingEstate) {
  selectedEstateForDetail.value = estate;
  showDetailModal.value = true;
}

async function handleDetailModalApprove(estate: PendingEstate) {
  detailModalLoading.value = 'approve';
  try {
    await api(`/estates/${estate.id}/admin-review/approve`, { method: 'POST' });
    pendingAdminReview.value = pendingAdminReview.value.filter((e) => e.id !== estate.id);
    if (pendingAdminReviewCount.value > 0) pendingAdminReviewCount.value--;
    showDetailModal.value = false;
  } catch (error) {
    console.error('Failed to approve:', error);
  } finally {
    detailModalLoading.value = null;
  }
}

function handleDetailModalSuggestions(estate: PendingEstate) {
  showDetailModal.value = false;
  openSuggestionsModal(estate);
}

function handleDetailModalReturn(estate: PendingEstate) {
  showDetailModal.value = false;
  openReturnToDraftModal(estate);
}

function handleDetailModalEdit(estate: PendingEstate) {
  showDetailModal.value = false;
  navigateTo(`/ingatlan/edit/${estate.id}`);
}

// Watchers
watch(selectedDateLabel, () => fetchDashboardData());

// Lifecycle
onMounted(() => {
  loadTemplates();
  fetchDashboardData();
  fetchPendingAdminReview();
});
</script>
