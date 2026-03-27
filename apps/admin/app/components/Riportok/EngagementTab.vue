<template>
  <div class="space-y-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
      <RiportokGradientCard
        color="pink"
        label="Megtekintések"
        :value="formatNumber(data?.totals?.views || 0)"
        subtitle="Összes oldallátogatás"
        show-second-circle
      />
      <RiportokGradientCard
        color="emerald"
        label="Telefon kattintás"
        :value="String(data?.totals?.phone_reveals || 0)"
        subtitle="Telefonszám megtekintés"
      />
      <RiportokGradientCard
        color="violet"
        label="Üzenetek"
        :value="String(data?.totals?.messages_sent || 0)"
        subtitle="Küldött üzenetek"
      />
      <RiportokGradientCard
        color="amber"
        label="Kedvencek"
        :value="String(data?.totals?.favorites || 0)"
        subtitle="Mentett ingatlanok"
      />
    </div>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
      <!-- Conversion Rates -->
      <div
        class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
      >
        <RiportokSectionHeader
          icon="i-lucide-trending-up"
          color="pink"
          title="Konverziós ráták"
          subtitle="Felhasználói interakciók aránya"
        />
        <div class="space-y-5">
          <div v-for="rate in conversionRates" :key="rate.label">
            <div class="mb-2 flex items-center justify-between">
              <div class="flex items-center gap-2">
                <div class="h-3 w-3 rounded-full" :class="rate.dotClass"></div>
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ rate.label }}</span>
              </div>
              <span class="text-lg font-bold" :class="rate.textClass">{{ rate.value }}%</span>
            </div>
            <div class="h-3 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700">
              <div
                class="h-full rounded-full transition-all duration-500"
                :class="rate.barClass"
                :style="{ width: Math.min(rate.value, 100) + '%' }"
              ></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Events by Type -->
      <div
        class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
      >
        <RiportokSectionHeader
          icon="i-lucide-bar-chart-3"
          color="blue"
          title="Események típus szerint"
          subtitle="Felhasználói interakciók lebontása"
        />
        <div class="grid grid-cols-2 gap-3">
          <div
            v-for="(event, idx) in data?.by_event_type"
            :key="event.event_type"
            class="group relative overflow-hidden rounded-xl p-4 transition-all hover:scale-[1.02]"
            :class="getColorClasses(idx, 'event').bg"
          >
            <div class="relative z-10">
              <p class="text-2xl font-bold" :class="getColorClasses(idx, 'event').text">
                {{ formatNumber(event.count) }}
              </p>
              <p class="mt-1 text-sm font-medium" :class="getColorClasses(idx, 'event').label">
                {{ getEventTypeLabel(event.event_type) }}
              </p>
            </div>
            <div
              class="absolute -bottom-2 -right-2 h-12 w-12 rounded-full opacity-20"
              :class="getColorClasses(idx, 'event').circle"
            ></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Hourly Distribution -->
    <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
      <RiportokSectionHeader
        icon="i-lucide-clock"
        color="indigo"
        title="Napi aktivitás óránként"
        subtitle="Mikor a legaktívabbak a felhasználók"
      />
      <div class="flex items-end h-40 gap-1 px-2">
        <div
          v-for="(hour, idx) in data?.hourly_distribution"
          :key="hour.hour"
          class="group relative flex-1 rounded-t-lg transition-all duration-300 cursor-pointer hover:opacity-80"
          :class="getHourBarColor(idx)"
          :style="{ height: Math.max(getHourlyHeight(hour.count), 4) + '%' }"
        >
          <div
            class="absolute -top-8 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity bg-gray-900 dark:bg-gray-700 text-white text-xs px-2 py-1 rounded whitespace-nowrap z-10"
          >
            {{ hour.hour }}:00 - {{ hour.count }}
          </div>
        </div>
      </div>
      <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-3 px-2">
        <span>0:00</span>
        <span>6:00</span>
        <span>12:00</span>
        <span>18:00</span>
        <span>23:00</span>
      </div>
      <div class="mt-4 flex flex-wrap items-center justify-center gap-3 sm:gap-6 text-xs sm:text-sm">
        <div class="flex items-center gap-1.5 sm:gap-2">
          <div class="h-2.5 w-2.5 sm:h-3 sm:w-3 rounded-full bg-gradient-to-r from-indigo-400 to-indigo-500"></div>
          <span class="text-gray-600 dark:text-gray-400">Reggel</span>
        </div>
        <div class="flex items-center gap-1.5 sm:gap-2">
          <div class="h-2.5 w-2.5 sm:h-3 sm:w-3 rounded-full bg-gradient-to-r from-pink-400 to-rose-500"></div>
          <span class="text-gray-600 dark:text-gray-400">Délután</span>
        </div>
        <div class="flex items-center gap-1.5 sm:gap-2">
          <div class="h-2.5 w-2.5 sm:h-3 sm:w-3 rounded-full bg-gradient-to-r from-violet-400 to-purple-500"></div>
          <span class="text-gray-600 dark:text-gray-400">Este</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { EngagementData } from '~/composables/useReports';
import { formatNumber, getEventTypeLabel, getColorClasses, getHourBarColor } from '~/utils/reportHelpers';

const props = defineProps<{
  data: EngagementData | null;
}>();

const maxHourlyCount = computed(() => {
  if (!props.data?.hourly_distribution) return 1;
  return Math.max(...props.data.hourly_distribution.map((h) => h.count));
});

function getHourlyHeight(count: number): number {
  return maxHourlyCount.value > 0 ? (count / maxHourlyCount.value) * 100 : 0;
}

const conversionRates = computed(() => [
  {
    label: 'Megtekintés → Telefon',
    value: props.data?.conversion_rates?.view_to_phone || 0,
    dotClass: 'bg-emerald-500',
    textClass: 'text-emerald-600 dark:text-emerald-400',
    barClass: 'bg-gradient-to-r from-emerald-400 to-teal-500',
  },
  {
    label: 'Megtekintés → Üzenet',
    value: props.data?.conversion_rates?.view_to_message || 0,
    dotClass: 'bg-violet-500',
    textClass: 'text-violet-600 dark:text-violet-400',
    barClass: 'bg-gradient-to-r from-violet-400 to-purple-500',
  },
  {
    label: 'Megtekintés → Kedvenc',
    value: props.data?.conversion_rates?.view_to_favorite || 0,
    dotClass: 'bg-amber-500',
    textClass: 'text-amber-600 dark:text-amber-400',
    barClass: 'bg-gradient-to-r from-amber-400 to-orange-500',
  },
]);
</script>
