<template>
  <div class="space-y-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <RiportokGradientCard
        color="emerald"
        label="Összes eltávolított"
        :value="String(totalRemovals)"
        subtitle="Befejezett hirdetések"
        show-second-circle
      />
      <RiportokGradientCard
        color="blue"
        label="Átlag hirdetési idő"
        :value="String(data?.avg_days_listed || 0)"
        subtitle="nap"
      />
      <RiportokGradientCard
        color="rose"
        label="Árcsökkentéssel"
        :value="String(data?.price_stats?.price_dropped || 0)"
        subtitle="ingatlan eladva"
      />
      <RiportokGradientCard
        color="teal"
        label="Áremelkedéssel"
        :value="String(data?.price_stats?.price_increased || 0)"
        subtitle="ingatlan eladva"
      />
    </div>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Removal Reasons -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <RiportokSectionHeader
          icon="i-lucide-check-circle"
          color="emerald"
          title="Eltávolítási okok"
          subtitle="Miért kerültek le a hirdetések"
        />
        <div class="space-y-4">
          <div v-for="(count, reason) in data?.by_reason" :key="reason">
            <div class="mb-1.5 flex items-center justify-between">
              <div class="flex items-center gap-2">
                <div class="h-3 w-3 rounded-full" :class="getRemovalReasonDotClass(String(reason))"></div>
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{
                  getRemovalReasonLabel(String(reason))
                }}</span>
              </div>
              <span class="text-sm font-bold text-gray-900 dark:text-white">{{ count }}</span>
            </div>
            <div class="h-2.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700">
              <div
                class="h-full rounded-full transition-all duration-500"
                :class="getRemovalReasonBarClass(String(reason))"
                :style="{ width: getRemovalPercentage(Number(count)) + '%' }"
              ></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Price Changes -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <RiportokSectionHeader
          icon="i-lucide-circle-dollar-sign"
          color="blue"
          title="Ár változások"
          subtitle="Eladás előtti árváltozások"
        />
        <div class="grid grid-cols-2 gap-4">
          <div
            class="relative overflow-hidden rounded-xl bg-gradient-to-br from-rose-50 to-red-50 p-5 dark:from-rose-900/20 dark:to-red-900/20"
          >
            <div class="relative z-10">
              <div class="flex items-center gap-2 mb-2">
                <Icon name="i-lucide-trending-down" class="h-5 w-5 text-rose-500" />
                <span class="text-sm font-medium text-rose-700 dark:text-rose-400">Árcsökkentés</span>
              </div>
              <p class="text-3xl font-bold text-rose-600 dark:text-rose-400">
                {{ data?.price_stats?.price_dropped || 0 }}
              </p>
              <p class="text-xs text-rose-600/70 dark:text-rose-400/70 mt-1">ingatlan</p>
            </div>
            <div class="absolute -bottom-3 -right-3 h-16 w-16 rounded-full bg-rose-500/10"></div>
          </div>

          <div
            class="relative overflow-hidden rounded-xl bg-gradient-to-br from-teal-50 to-emerald-50 p-5 dark:from-teal-900/20 dark:to-emerald-900/20"
          >
            <div class="relative z-10">
              <div class="flex items-center gap-2 mb-2">
                <Icon name="i-lucide-trending-up" class="h-5 w-5 text-teal-500" />
                <span class="text-sm font-medium text-teal-700 dark:text-teal-400">Áremelkedés</span>
              </div>
              <p class="text-3xl font-bold text-teal-600 dark:text-teal-400">
                {{ data?.price_stats?.price_increased || 0 }}
              </p>
              <p class="text-xs text-teal-600/70 dark:text-teal-400/70 mt-1">ingatlan</p>
            </div>
            <div class="absolute -bottom-3 -right-3 h-16 w-16 rounded-full bg-teal-500/10"></div>
          </div>

          <div
            class="relative overflow-hidden rounded-xl bg-gradient-to-br from-gray-50 to-slate-50 p-5 dark:from-gray-800 dark:to-slate-800 col-span-2"
          >
            <div class="relative z-10 flex items-center justify-between">
              <div>
                <div class="flex items-center gap-2 mb-2">
                  <Icon name="i-lucide-minus" class="h-5 w-5 text-gray-500" />
                  <span class="text-sm font-medium text-gray-700 dark:text-gray-400">Változatlan áron</span>
                </div>
                <p class="text-2xl font-bold text-gray-600 dark:text-gray-300">
                  {{ data?.price_stats?.no_change || 0 }}
                </p>
              </div>
              <div class="text-right">
                <p class="text-xs text-gray-500 dark:text-gray-500">Átlagos csökkentés</p>
                <p class="text-lg font-bold text-rose-600 dark:text-rose-400">
                  {{ formatPrice(data?.price_stats?.avg_price_drop || 0) }}
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Listing Duration Stats -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
      <RiportokSectionHeader
        icon="i-lucide-clock"
        color="indigo"
        title="Hirdetési időtartam"
        subtitle="Mennyi ideig voltak aktívak a hirdetések"
      />
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div v-for="stat in durationStats" :key="stat.label" class="text-center p-4 rounded-xl" :class="stat.bgClass">
          <p class="text-sm font-medium" :class="stat.labelClass">{{ stat.label }}</p>
          <p class="text-2xl font-bold mt-1" :class="stat.valueClass">{{ stat.value }}</p>
          <p class="text-xs" :class="stat.unitClass">nap</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { RemovalsData } from '~/composables/useReports';
import {
  formatPrice,
  getRemovalReasonLabel,
  getRemovalReasonDotClass,
  getRemovalReasonBarClass,
} from '~/utils/reportHelpers';

const props = defineProps<{
  data: RemovalsData | null;
}>();

const totalRemovals = computed(() => {
  if (!props.data?.by_reason) return 0;
  return Object.values(props.data.by_reason).reduce((sum, count) => sum + (count || 0), 0);
});

function getRemovalPercentage(count: number): number {
  if (totalRemovals.value === 0) return 0;
  return (count / totalRemovals.value) * 100;
}

const durationStats = computed(() => [
  {
    label: 'Átlag',
    value: props.data?.avg_days_listed || 0,
    bgClass: 'bg-gradient-to-br from-indigo-50 to-blue-50 dark:from-indigo-900/20 dark:to-blue-900/20',
    labelClass: 'text-indigo-600 dark:text-indigo-400',
    valueClass: 'text-indigo-700 dark:text-indigo-300',
    unitClass: 'text-indigo-500 dark:text-indigo-400',
  },
  {
    label: 'Minimum',
    value: props.data?.min_days_listed || 0,
    bgClass: 'bg-gradient-to-br from-emerald-50 to-teal-50 dark:from-emerald-900/20 dark:to-teal-900/20',
    labelClass: 'text-emerald-600 dark:text-emerald-400',
    valueClass: 'text-emerald-700 dark:text-emerald-300',
    unitClass: 'text-emerald-500 dark:text-emerald-400',
  },
  {
    label: 'Maximum',
    value: props.data?.max_days_listed || 0,
    bgClass: 'bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20',
    labelClass: 'text-amber-600 dark:text-amber-400',
    valueClass: 'text-amber-700 dark:text-amber-300',
    unitClass: 'text-amber-500 dark:text-amber-400',
  },
  {
    label: 'Medián',
    value: props.data?.median_days_listed || 0,
    bgClass: 'bg-gradient-to-br from-violet-50 to-purple-50 dark:from-violet-900/20 dark:to-purple-900/20',
    labelClass: 'text-violet-600 dark:text-violet-400',
    valueClass: 'text-violet-700 dark:text-violet-300',
    unitClass: 'text-violet-500 dark:text-violet-400',
  },
]);
</script>
