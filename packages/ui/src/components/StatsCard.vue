<template>
  <component
    :is="clickable ? 'button' : 'div'"
    :class="[
      'rounded-xl border bg-white p-5 text-left transition-all dark:bg-gray-800',
      clickable ? 'cursor-pointer hover:shadow-md' : '',
      active
        ? 'border-2 ring-2 ring-offset-2 dark:ring-offset-gray-900 ' + activeBorderClass
        : 'border-gray-200 dark:border-gray-700',
    ]"
    @click="clickable && $emit('click')"
  >
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ label }}</p>
        <h4 class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">
          {{ formattedValue }}
        </h4>
        <p v-if="subtitle" class="mt-1 text-sm text-gray-500 dark:text-gray-400 text-left">{{ subtitle }}</p>
        <div v-if="change !== undefined" class="mt-1 flex items-center gap-1">
          <span :class="changeClass">
            <svg v-if="change >= 0" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
            </svg>
            <svg v-else class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
          </span>
          <span :class="changeClass" class="text-sm font-medium"> {{ Math.abs(change).toFixed(1) }}% </span>
          <span class="text-sm text-gray-500 dark:text-gray-400">vs előző időszak</span>
        </div>
      </div>
      <div :class="['flex h-12 w-12 items-center justify-center rounded-full', iconBgClass]">
        <slot name="icon">
          <svg class="h-6 w-6 text-current" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
          </svg>
        </slot>
      </div>
    </div>
  </component>
</template>

<script setup lang="ts">
const props = withDefaults(
  defineProps<{
    label: string;
    value: number | string;
    subtitle?: string;
    change?: number;
    color?: 'blue' | 'green' | 'yellow' | 'red' | 'purple' | 'cyan';
    format?: 'number' | 'currency' | 'percent';
    clickable?: boolean;
    active?: boolean;
  }>(),
  {
    subtitle: undefined,
    change: undefined,
    color: 'blue',
    format: 'number',
    clickable: false,
    active: false,
  },
);

defineEmits<{
  click: [];
}>();

const formattedValue = computed(() => {
  if (typeof props.value === 'string') return props.value;

  switch (props.format) {
    case 'currency':
      return new Intl.NumberFormat('hu-HU', { style: 'currency', currency: 'HUF', maximumFractionDigits: 0 }).format(
        props.value,
      );
    case 'percent':
      return `${props.value.toFixed(1)}%`;
    default:
      return props.value.toLocaleString('hu-HU');
  }
});

const changeClass = computed(() => {
  if (props.change === undefined) return '';
  return props.change >= 0
    ? 'text-green-600 dark:text-green-400 flex items-center'
    : 'text-red-600 dark:text-red-400 flex items-center';
});

const iconBgClass = computed(() => {
  const colors = {
    blue: 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400',
    green: 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400',
    yellow: 'bg-yellow-100 text-yellow-600 dark:bg-yellow-900/30 dark:text-yellow-400',
    red: 'bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400',
    purple: 'bg-purple-100 text-purple-600 dark:bg-purple-900/30 dark:text-purple-400',
    cyan: 'bg-cyan-100 text-cyan-600 dark:bg-cyan-900/30 dark:text-cyan-400',
  };
  return colors[props.color || 'blue'];
});

const activeBorderClass = computed(() => {
  const colors = {
    blue: 'border-blue-500 ring-blue-500/30',
    green: 'border-green-500 ring-green-500/30',
    yellow: 'border-amber-500 ring-amber-500/30',
    red: 'border-red-500 ring-red-500/30',
    purple: 'border-purple-500 ring-purple-500/30',
    cyan: 'border-cyan-500 ring-cyan-500/30',
  };
  return colors[props.color || 'blue'];
});
</script>
