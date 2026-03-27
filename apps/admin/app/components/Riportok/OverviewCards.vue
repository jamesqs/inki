<template>
  <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
    <div
      v-for="card in cards"
      :key="card.label"
      class="rounded-xl border border-gray-200 bg-white p-3 sm:p-5 dark:border-gray-700 dark:bg-gray-800"
    >
      <div class="flex items-center justify-between gap-2">
        <div class="min-w-0">
          <p class="text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400 truncate">{{ card.label }}</p>
          <p class="mt-1 text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">
            {{ card.formatted ? formatNumber(card.value) : card.value }}
          </p>
        </div>
        <div
          class="flex h-10 w-10 sm:h-12 sm:w-12 items-center justify-center rounded-xl flex-shrink-0"
          :class="card.iconBg"
        >
          <Icon :name="card.icon" class="h-5 w-5 sm:h-6 sm:w-6" :class="card.iconColor" />
        </div>
      </div>
      <p
        v-if="card.change !== undefined"
        class="mt-2 text-[10px] sm:text-xs hidden sm:block"
        :class="getChangeClass(card.change)"
      >
        {{ formatChange(card.change) }} előző időszakhoz képest
      </p>
      <p v-else-if="card.subtitle" class="mt-2 text-[10px] sm:text-xs text-gray-500 dark:text-gray-400 hidden sm:block">
        {{ card.subtitle }}
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { OverviewData } from '~/composables/useReports';
import { formatNumber, formatChange, getChangeClass } from '~/utils/reportHelpers';

const props = defineProps<{
  data: OverviewData | null;
}>();

const cards = computed(() => [
  {
    label: 'Új ingatlan',
    value: props.data?.period?.new_estates || 0,
    change: props.data?.period?.new_estates_change,
    icon: 'i-lucide-home',
    iconBg: 'bg-blue-100 dark:bg-blue-900/30',
    iconColor: 'text-blue-600 dark:text-blue-400',
    formatted: false,
  },
  {
    label: 'Új felhasználó',
    value: props.data?.period?.new_users || 0,
    change: props.data?.period?.new_users_change,
    icon: 'i-lucide-user-plus',
    iconBg: 'bg-green-100 dark:bg-green-900/30',
    iconColor: 'text-green-600 dark:text-green-400',
    formatted: false,
  },
  {
    label: 'Megtekintések',
    value: props.data?.period?.views || 0,
    change: props.data?.period?.views_change,
    icon: 'i-lucide-eye',
    iconBg: 'bg-purple-100 dark:bg-purple-900/30',
    iconColor: 'text-purple-600 dark:text-purple-400',
    formatted: true,
  },
  {
    label: 'Telefon',
    value: props.data?.period?.phone_reveals || 0,
    subtitle: `${props.data?.period?.messages_sent || 0} üzenet`,
    icon: 'i-lucide-phone',
    iconBg: 'bg-orange-100 dark:bg-orange-900/30',
    iconColor: 'text-orange-600 dark:text-orange-400',
    formatted: false,
  },
]);
</script>
