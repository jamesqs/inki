<template>
  <div class="space-y-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
      <RiportokGradientCard
        color="blue"
        label="Összes ingatlan"
        :value="String(totalEstates)"
        subtitle="Aktív hirdetések"
      />
      <RiportokGradientCard
        color="emerald"
        label="Eladó"
        :value="String(data?.by_listing_type?.sale || 0)"
        :subtitle="`${salePercentage}% az összesből`"
      />
      <RiportokGradientCard
        color="amber"
        label="Kiadó"
        :value="String(data?.by_listing_type?.rent || 0)"
        :subtitle="`${rentPercentage}% az összesből`"
      />
      <RiportokGradientCard
        color="violet"
        label="Átlagár"
        :value="formatPrice(data?.avg_price || 0)"
        subtitle="Eladó ingatlanoknál"
      />
    </div>

    <!-- Daily Active Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
      <div
        class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
      >
        <RiportokSectionHeader
          icon="i-lucide-trending-up"
          color="blue"
          title="Aktív ingatlanok"
          subtitle="Napi bontásban"
        />
        <UChartLine :labels="chartLabels" :datasets="activeCountDatasets" variant="blue" height="280px" />
      </div>
      <div
        class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
      >
        <RiportokSectionHeader
          icon="i-lucide-plus-minus"
          color="emerald"
          title="Napi változás"
          subtitle="Új hirdetések - eltávolítások"
        />
        <UChartBar :labels="chartLabels" :datasets="netChangeDatasets" variant="green" height="280px" />
      </div>
    </div>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
      <!-- Status Distribution -->
      <div
        class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
      >
        <RiportokSectionHeader
          icon="i-lucide-bar-chart-3"
          color="blue"
          title="Státusz megoszlás"
          subtitle="Hirdetések állapota"
        />
        <div class="space-y-4">
          <div v-for="(count, status) in data?.by_status" :key="status">
            <div class="mb-1.5 flex items-center justify-between">
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{
                getReportStatusLabel(String(status))
              }}</span>
              <span class="text-sm font-bold text-gray-900 dark:text-white">{{ count }}</span>
            </div>
            <div class="h-2.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700">
              <div
                class="h-full rounded-full transition-all duration-500"
                :class="getStatusBarColor(String(status))"
                :style="{ width: getStatusPercentage(Number(count)) + '%' }"
              ></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Category Distribution -->
      <div
        class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
      >
        <RiportokSectionHeader
          icon="i-lucide-layers"
          color="purple"
          title="Kategóriák"
          subtitle="Ingatlan típusok megoszlása"
        />
        <div class="grid grid-cols-2 gap-2 sm:gap-3">
          <div
            v-for="(cat, idx) in data?.by_category"
            :key="cat.id"
            class="group relative overflow-hidden rounded-xl p-4 transition-all hover:scale-[1.02]"
            :class="getColorClasses(idx, 'category').bg"
          >
            <div class="relative z-10">
              <p class="text-2xl font-bold" :class="getColorClasses(idx, 'category').text">{{ cat.count }}</p>
              <p class="mt-1 text-sm font-medium" :class="getColorClasses(idx, 'category').label">{{ cat.name }}</p>
            </div>
            <div
              class="absolute -bottom-2 -right-2 h-12 w-12 rounded-full opacity-20"
              :class="getColorClasses(idx, 'category').circle"
            ></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Price Distribution -->
    <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
      <RiportokSectionHeader
        icon="i-lucide-circle-dollar-sign"
        color="emerald"
        title="Árkategóriák"
        subtitle="Ingatlanok ár szerinti megoszlása"
      />
      <div class="flex items-end justify-between gap-1 h-32 sm:h-40">
        <div v-for="bracket in priceBrackets" :key="bracket.key" class="flex-1 flex flex-col items-center min-w-0">
          <div class="w-full flex justify-center mb-2">
            <div
              class="w-6 sm:w-12 rounded-t-lg transition-all duration-500"
              :class="bracket.barClass"
              :style="{ height: getPriceBarHeight(bracket.value) + 'px' }"
            ></div>
          </div>
          <p class="text-xs sm:text-lg font-bold text-gray-900 dark:text-white">{{ bracket.value }}</p>
          <p class="text-[8px] sm:text-xs text-gray-500 dark:text-gray-400" v-html="bracket.label"></p>
        </div>
      </div>
    </div>

    <!-- Top Viewed -->
    <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
      <div class="mb-5 flex items-center justify-between">
        <RiportokSectionHeader
          icon="i-lucide-eye"
          color="amber"
          title="Legnépszerűbb ingatlanok"
          subtitle="Legtöbbet megtekintett hirdetések"
        />
        <span
          class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700 dark:bg-amber-900/30 dark:text-amber-400"
        >
          Top {{ data?.top_viewed?.length || 0 }}
        </span>
      </div>
      <div class="space-y-3">
        <div
          v-for="(estate, idx) in data?.top_viewed"
          :key="estate.id"
          class="group flex items-center gap-2 sm:gap-4 rounded-xl border border-gray-100 bg-gray-50/50 p-2 sm:p-3 transition-all hover:border-amber-200 hover:bg-amber-50/50 dark:border-gray-700 dark:bg-gray-800/50 dark:hover:border-amber-800 dark:hover:bg-amber-900/10"
        >
          <div
            class="flex h-8 w-8 sm:h-10 sm:w-10 flex-shrink-0 items-center justify-center rounded-lg sm:rounded-xl font-bold text-sm sm:text-base"
            :class="
              idx < 3
                ? 'bg-gradient-to-br from-amber-400 to-amber-500 text-white'
                : 'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-400'
            "
          >
            {{ idx + 1 }}
          </div>
          <div class="hidden sm:block h-14 w-20 flex-shrink-0 overflow-hidden rounded-lg bg-gray-200 dark:bg-gray-700">
            <img
              v-if="estate.photo_url"
              :src="estate.photo_url"
              :alt="estate.name"
              class="h-full w-full object-cover"
            />
            <div v-else class="flex h-full w-full items-center justify-center">
              <Icon name="i-lucide-home" class="h-6 w-6 text-gray-400" />
            </div>
          </div>
          <div class="min-w-0 flex-1">
            <p class="truncate font-medium text-gray-900 dark:text-white text-sm sm:text-base">{{ estate.name }}</p>
            <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400">
              {{ estate.location_name || 'N/A' }}
              <span
                v-if="estate.price"
                class="sm:ml-2 block sm:inline font-medium text-emerald-600 dark:text-emerald-400"
              >
                {{ formatPrice(estate.price) }}
              </span>
            </p>
          </div>
          <div class="flex flex-col items-end flex-shrink-0">
            <div class="flex items-center gap-1 sm:gap-1.5 text-amber-600 dark:text-amber-400">
              <Icon name="i-lucide-eye" class="h-3 w-3 sm:h-4 sm:w-4" />
              <span class="text-sm sm:text-lg font-bold">{{ formatNumber(estate.views) }}</span>
            </div>
            <p class="text-[10px] sm:text-xs text-gray-500 dark:text-gray-400">megtekintés</p>
          </div>
        </div>
        <div v-if="!data?.top_viewed?.length" class="py-8 text-center text-gray-500 dark:text-gray-400">
          Nincs elegendő adat a megjelenítéshez
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { EstatesData, DailyActiveData } from '~/composables/useReports';
import {
  formatNumber,
  formatPrice,
  getReportStatusLabel,
  getStatusBarColor,
  getColorClasses,
} from '~/utils/reportHelpers';

const props = defineProps<{
  data: EstatesData | null;
  dailyActiveData: DailyActiveData | null;
}>();

const chartLabels = computed(() => {
  if (!props.dailyActiveData?.dates) return [];
  return props.dailyActiveData.dates.map((d) => {
    const date = new Date(d);
    return `${String(date.getMonth() + 1).padStart(2, '0')}.${String(date.getDate()).padStart(2, '0')}`;
  });
});

const activeCountDatasets = computed(() => [
  {
    label: 'Aktív ingatlanok',
    data: props.dailyActiveData?.active_count || [],
    fill: true,
  },
]);

const netChangeDatasets = computed(() => {
  const netChange = props.dailyActiveData?.net_change || [];
  return [
    {
      label: 'Napi változás',
      data: netChange,
      backgroundColor: netChange.map((v) => (v >= 0 ? 'rgba(34, 197, 94, 0.8)' : 'rgba(239, 68, 68, 0.8)')),
      borderColor: netChange.map((v) => (v >= 0 ? 'rgb(34, 197, 94)' : 'rgb(239, 68, 68)')),
      borderWidth: 1,
    },
  ];
});

const totalEstates = computed(() => {
  if (!props.data?.by_status) return 0;
  return Object.values(props.data.by_status).reduce((sum, count) => sum + (count || 0), 0);
});

const salePercentage = computed(() => {
  if (totalEstates.value === 0) return '0';
  return (((props.data?.by_listing_type?.sale || 0) / totalEstates.value) * 100).toFixed(0);
});

const rentPercentage = computed(() => {
  if (totalEstates.value === 0) return '0';
  return (((props.data?.by_listing_type?.rent || 0) / totalEstates.value) * 100).toFixed(0);
});

function getStatusPercentage(count: number): number {
  if (totalEstates.value === 0) return 0;
  return (count / totalEstates.value) * 100;
}

const priceBrackets = computed(() => {
  const dist = props.data?.price_distribution;
  return [
    {
      key: 'under_20m',
      value: dist?.under_20m || 0,
      label: '&lt;20M',
      barClass: 'bg-gradient-to-t from-green-500 to-green-400',
    },
    {
      key: '20m_50m',
      value: dist?.['20m_50m'] || 0,
      label: '20-50M',
      barClass: 'bg-gradient-to-t from-blue-500 to-blue-400',
    },
    {
      key: '50m_100m',
      value: dist?.['50m_100m'] || 0,
      label: '50-100M',
      barClass: 'bg-gradient-to-t from-purple-500 to-purple-400',
    },
    {
      key: '100m_200m',
      value: dist?.['100m_200m'] || 0,
      label: '100-200M',
      barClass: 'bg-gradient-to-t from-orange-500 to-orange-400',
    },
    {
      key: 'over_200m',
      value: dist?.over_200m || 0,
      label: '&gt;200M',
      barClass: 'bg-gradient-to-t from-red-500 to-red-400',
    },
  ];
});

function getPriceBarHeight(value: number): number {
  if (!value || !props.data?.price_distribution) return 10;
  const dist = props.data.price_distribution;
  const maxValue = Math.max(
    dist.under_20m || 0,
    dist['20m_50m'] || 0,
    dist['50m_100m'] || 0,
    dist['100m_200m'] || 0,
    dist.over_200m || 0,
  );
  if (maxValue === 0) return 10;
  return Math.max(10, (value / maxValue) * 100);
}
</script>
