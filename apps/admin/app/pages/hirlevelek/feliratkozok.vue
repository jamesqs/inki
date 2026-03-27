<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <UIPageHeader
      title="Hírlevelek"
      subtitle="Hírlevél feliratkozók és beállításaik"
      :breadcrumbs="[{ label: 'Hírlevelek', to: '/hirlevelek' }, { label: 'Feliratkozók' }]"
    >
      <template #actions>
        <UIButton variant="success" @click="exportSubscribers">
          <template #icon-left>
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
              />
            </svg>
          </template>
          Exportálás CSV
        </UIButton>
      </template>
    </UIPageHeader>

    <!-- Navigation Tabs -->
    <UINavTabs :tabs="newsletterTabs" />

    <!-- Stats Cards -->
    <div v-if="stats" class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-6">
      <UIStatsCard label="Összes felhasználó" :value="stats.total_users || 0" color="blue">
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
      <UIStatsCard label="Feliratkozott" :value="stats.subscribed_to_any || 0" color="green">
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
      <UIStatsCard label="Heti összefoglaló" :value="stats.subscribers_by_type?.weekly_digest || 0" color="blue">
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
            />
          </svg>
        </template>
      </UIStatsCard>
      <UIStatsCard label="Új hirdetések" :value="stats.subscribers_by_type?.new_listings || 0" color="purple">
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
      <UIStatsCard label="Ár értesítések" :value="stats.subscribers_by_type?.price_alerts || 0" color="yellow">
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </template>
      </UIStatsCard>
      <UIStatsCard label="Utolsó 30 nap" :value="`+${stats.recent_signups || 0}`" color="cyan">
        <template #icon>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
          </svg>
        </template>
      </UIStatsCard>
    </div>

    <!-- Filters -->
    <UICard>
      <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <UIInput v-model="filters.search" label="Keresés" placeholder="Név vagy email..." @input="debouncedSearch" />
        <UISelect v-model="filters.type" label="Típus" :options="typeOptions" @update:model-value="loadSubscribers" />
        <UISelect
          v-model="filters.perPage"
          label="Elemek/oldal"
          :options="perPageOptions"
          @update:model-value="loadSubscribers"
        />
      </div>
    </UICard>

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

    <!-- Subscribers Table -->
    <UIDataTable
      v-else
      :columns="columns"
      :data="subscribers"
      row-key="id"
      :pagination="tablePagination"
      empty-text="Nincs találat"
      @page-change="changePage"
    >
      <template #cell-user="{ row }">
        <div class="flex items-center">
          <div>
            <div class="font-medium text-gray-900 dark:text-white">{{ row.name }}</div>
            <div class="text-sm text-gray-500 dark:text-gray-400">{{ row.email }}</div>
          </div>
        </div>
      </template>

      <template #cell-weekly_digest="{ row }">
        <div class="text-center">
          <svg
            v-if="row.subscriptions.weekly_digest"
            class="mx-auto h-5 w-5 text-green-600"
            viewBox="0 0 20 20"
            fill="currentColor"
          >
            <path
              fill-rule="evenodd"
              d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
              clip-rule="evenodd"
            />
          </svg>
          <span v-else class="text-gray-300">-</span>
        </div>
      </template>

      <template #cell-featured_properties="{ row }">
        <div class="text-center">
          <svg
            v-if="row.subscriptions.featured_properties"
            class="mx-auto h-5 w-5 text-green-600"
            viewBox="0 0 20 20"
            fill="currentColor"
          >
            <path
              fill-rule="evenodd"
              d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
              clip-rule="evenodd"
            />
          </svg>
          <span v-else class="text-gray-300">-</span>
        </div>
      </template>

      <template #cell-price_alerts="{ row }">
        <div class="text-center">
          <svg
            v-if="row.subscriptions.price_alerts"
            class="mx-auto h-5 w-5 text-green-600"
            viewBox="0 0 20 20"
            fill="currentColor"
          >
            <path
              fill-rule="evenodd"
              d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
              clip-rule="evenodd"
            />
          </svg>
          <span v-else class="text-gray-300">-</span>
        </div>
      </template>

      <template #cell-new_listings="{ row }">
        <div class="text-center">
          <svg
            v-if="row.subscriptions.new_listings"
            class="mx-auto h-5 w-5 text-green-600"
            viewBox="0 0 20 20"
            fill="currentColor"
          >
            <path
              fill-rule="evenodd"
              d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
              clip-rule="evenodd"
            />
          </svg>
          <span v-else class="text-gray-300">-</span>
        </div>
      </template>

      <template #cell-marketing_emails="{ row }">
        <div class="text-center">
          <svg
            v-if="row.subscriptions.marketing_emails"
            class="mx-auto h-5 w-5 text-green-600"
            viewBox="0 0 20 20"
            fill="currentColor"
          >
            <path
              fill-rule="evenodd"
              d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
              clip-rule="evenodd"
            />
          </svg>
          <span v-else class="text-gray-300">-</span>
        </div>
      </template>

      <template #cell-created_at="{ row }">
        {{ formatDate(row.created_at) }}
      </template>
    </UIDataTable>
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  layout: 'default',
});

const _config = useRuntimeConfig();

interface SubscriberStats {
  total_users: number;
  subscribed_to_any: number;
  subscribers_by_type?: {
    weekly_digest?: number;
    new_listings?: number;
    price_alerts?: number;
    featured_properties?: number;
    marketing_emails?: number;
  };
  recent_signups: number;
}

interface Subscriber {
  id: number;
  name: string;
  email: string;
  subscriptions: {
    weekly_digest: boolean;
    featured_properties: boolean;
    price_alerts: boolean;
    new_listings: boolean;
    marketing_emails: boolean;
  };
  created_at: string;
}

interface PaginationData {
  total: number;
  current_page: number;
  last_page: number;
  from: number;
  to: number;
}

const loading = ref(true);
const stats = ref<SubscriberStats | null>(null);
const subscribers = ref<Subscriber[]>([]);
const pagination = ref<PaginationData>({} as PaginationData);

const filters = ref({
  search: '',
  type: '',
  perPage: 25,
  page: 1,
});

let searchTimeout: ReturnType<typeof setTimeout> | null = null;

const newsletterTabs = [
  { to: '/hirlevelek', label: 'Kampányok', exact: true },
  { to: '/hirlevelek/feliratkozok', label: 'Feliratkozók' },
  { to: '/hirlevelek/automatizaciok', label: 'Automatizációk' },
];

const typeOptions = [
  { value: '', label: 'Összes feliratkozó' },
  { value: 'weekly_digest', label: 'Heti összefoglaló' },
  { value: 'featured_properties', label: 'Kiemelt ingatlanok' },
  { value: 'price_alerts', label: 'Ár értesítések' },
  { value: 'new_listings', label: 'Új hirdetések' },
  { value: 'marketing_emails', label: 'Marketing' },
];

const perPageOptions = [
  { value: 25, label: '25' },
  { value: 50, label: '50' },
  { value: 100, label: '100' },
];

const columns = [
  { key: 'user', label: 'Felhasználó' },
  { key: 'weekly_digest', label: 'Heti', align: 'center' as const },
  { key: 'featured_properties', label: 'Kiemelt', align: 'center' as const },
  { key: 'price_alerts', label: 'Ár', align: 'center' as const },
  { key: 'new_listings', label: 'Új hird.', align: 'center' as const },
  { key: 'marketing_emails', label: 'Marketing', align: 'center' as const },
  { key: 'created_at', label: 'Feliratkozva' },
];

const tablePagination = computed(() => {
  if (!pagination.value?.total) return undefined;
  return {
    total: pagination.value.total,
    currentPage: pagination.value.current_page,
    lastPage: pagination.value.last_page,
    from: pagination.value.from,
    to: pagination.value.to,
  };
});

function getApiUrl(path: string) {
  return `/api${path.replace(/^\/newsletters/, '/newsletters')}`;
}

function getAuthHeaders() {
  const token = useCookie('admin_token');
  return {
    Authorization: `Bearer ${token.value}`,
    'Content-Type': 'application/json',
  };
}

async function loadStat() {
  try {
    const response = await fetch(getApiUrl('/newsletters/subscriber-stats'), {
      headers: getAuthHeaders(),
    });
    const data = await response.json();
    if (data.success) {
      stats.value = data.data;
    }
  } catch (e) {
    console.error('Failed to load stats:', e);
  }
}

async function loadSubscribers() {
  loading.value = true;
  try {
    const params = new URLSearchParams();
    if (filters.value.search) params.append('search', filters.value.search);
    if (filters.value.type) params.append('type', filters.value.type);
    params.append('per_page', filters.value.perPage.toString());
    params.append('page', filters.value.page.toString());

    const response = await fetch(getApiUrl(`/newsletters/subscribers?${params}`), {
      headers: getAuthHeaders(),
    });
    const data = await response.json();
    if (data.success) {
      subscribers.value = data.data.data;
      pagination.value = {
        total: data.data.total,
        current_page: data.data.current_page,
        last_page: data.data.last_page,
        from: data.data.from,
        to: data.data.to,
      };
    }
  } catch (e) {
    console.error('Failed to load subscribers:', e);
  } finally {
    loading.value = false;
  }
}

function debouncedSearch() {
  if (searchTimeout) clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => {
    filters.value.page = 1;
    loadSubscribers();
  }, 300);
}

function changePage(page: number) {
  filters.value.page = page;
  loadSubscribers();
}

async function exportSubscribers() {
  const params = new URLSearchParams();
  if (filters.value.type) params.append('type', filters.value.type);

  window.location.href = getApiUrl(`/newsletters/subscribers/export?${params}`);
}

function formatDate(dateStr: string) {
  if (!dateStr) return '-';
  return new Date(dateStr).toLocaleDateString('hu-HU', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  });
}

onMounted(async () => {
  await Promise.all([loadStat(), loadSubscribers()]);
});
</script>
