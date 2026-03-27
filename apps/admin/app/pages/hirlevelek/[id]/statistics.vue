<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <UIPageHeader
      title="Hírlevél statisztikák"
      subtitle="Részletes elemzés a kampány teljesítményéről"
      :breadcrumbs="[{ label: 'Hírlevelek', to: '/hirlevelek' }, { label: 'Statisztika' }]"
    />

    <!-- Loading State -->
    <UICard v-if="loading" class="py-12 text-center">
      <div class="flex items-center justify-center gap-2 text-gray-500">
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
    </UICard>

    <template v-else-if="newsletter">
      <!-- Newsletter Info -->
      <UICard>
        <div class="flex items-start justify-between">
          <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ newsletter.title }}</h2>
            <p class="mt-1 text-gray-600 dark:text-gray-400">{{ newsletter.subject }}</p>
          </div>
          <UIBadge :color="getStatusColor(newsletter.status)">
            {{ getStatusLabel(newsletter.status) }}
          </UIBadge>
        </div>
      </UICard>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <UIStatsCard label="Címzettek" :value="stats.recipients_count" color="blue">
          <template #icon>
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
              />
            </svg>
          </template>
        </UIStatsCard>
        <UIStatsCard label="Elküldve" :value="stats.sent_count" color="green">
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
        <UIStatsCard label="Megnyitva" :value="`${stats.opened_count} (${stats.open_rate}%)`" color="yellow">
          <template #icon>
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
          </template>
        </UIStatsCard>
        <UIStatsCard label="Kattintva" :value="`${stats.clicked_count} (${stats.click_rate}%)`" color="purple">
          <template #icon>
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"
              />
            </svg>
          </template>
        </UIStatsCard>
      </div>

      <!-- Engagement Chart -->
      <UICard title="Engagement">
        <div class="space-y-6">
          <!-- Open Rate Bar -->
          <div>
            <div class="mb-2 flex items-center justify-between">
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Megnyitási arány</span>
              <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ stats.open_rate }}%</span>
            </div>
            <div class="h-4 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
              <div
                class="h-4 rounded-full bg-gradient-to-r from-yellow-400 to-yellow-500 transition-all duration-500"
                :style="{ width: `${stats.open_rate}%` }"
              />
            </div>
          </div>

          <!-- Click Rate Bar -->
          <div>
            <div class="mb-2 flex items-center justify-between">
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Kattintási arány</span>
              <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ stats.click_rate }}%</span>
            </div>
            <div class="h-4 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
              <div
                class="h-4 rounded-full bg-gradient-to-r from-purple-400 to-purple-500 transition-all duration-500"
                :style="{ width: `${stats.click_rate}%` }"
              />
            </div>
          </div>

          <!-- Click-to-Open Rate -->
          <div>
            <div class="mb-2 flex items-center justify-between">
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Kattintás/Megnyitás arány (CTOR)</span>
              <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ ctorRate }}%</span>
            </div>
            <div class="h-4 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
              <div
                class="h-4 rounded-full bg-gradient-to-r from-blue-400 to-blue-500 transition-all duration-500"
                :style="{ width: `${ctorRate}%` }"
              />
            </div>
          </div>
        </div>
      </UICard>

      <!-- Back Button -->
      <div class="flex justify-start">
        <UIButton variant="outline" to="/hirlevelek">
          <template #icon-left>
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
          </template>
          Vissza a listához
        </UIButton>
      </div>
    </template>
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  layout: 'default',
});

const route = useRoute();
const authStore = useAuthStore();
const _config = useRuntimeConfig();

const loading = ref(true);
interface Newsletter {
  id: number;
  title: string;
  subject: string;
  status: string;
}

const newsletter = ref<Newsletter | null>(null);
const stats = ref({
  recipients_count: 0,
  sent_count: 0,
  opened_count: 0,
  clicked_count: 0,
  open_rate: 0,
  click_rate: 0,
});

const ctorRate = computed(() => {
  if (!stats.value.opened_count) return 0;
  return Math.round((stats.value.clicked_count / stats.value.opened_count) * 100);
});

function getStatusLabel(status: string) {
  const labels: Record<string, string> = {
    draft: 'Tervezet',
    scheduled: 'Ütemezett',
    sending: 'Küldés alatt',
    sent: 'Elküldve',
    failed: 'Sikertelen',
  };
  return labels[status] || status;
}

function getStatusColor(status: string): 'gray' | 'yellow' | 'blue' | 'green' | 'red' {
  const colors: Record<string, 'gray' | 'yellow' | 'blue' | 'green' | 'red'> = {
    draft: 'gray',
    scheduled: 'yellow',
    sending: 'blue',
    sent: 'green',
    failed: 'red',
  };
  return colors[status] || 'gray';
}

async function loadData() {
  loading.value = true;
  try {
    const id = route.params.id;

    // Load newsletter and stats in parallel
    const [nlResponse, statsResponse] = await Promise.all([
      fetch(`/api/newsletters/${id}`, {
        headers: {
          Authorization: `Bearer ${authStore.token}`,
          'Content-Type': 'application/json',
        },
      }),
      fetch(`/api/newsletters/${id}/statistics`, {
        headers: {
          Authorization: `Bearer ${authStore.token}`,
          'Content-Type': 'application/json',
        },
      }),
    ]);

    const nlData = await nlResponse.json();
    newsletter.value = nlData.data;

    const statsData = await statsResponse.json();
    stats.value = statsData.data;
  } catch (error: unknown) {
    console.error('Error loading data:', error);
  } finally {
    loading.value = false;
  }
}

onMounted(() => {
  loadData();
});
</script>
