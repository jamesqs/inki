<template>
  <div :class="containerClass">
    <!-- Icon and Badge -->
    <div class="flex items-center justify-between mb-4">
      <div :class="iconContainerClass">
        <Icon :name="icon" class="w-6 h-6" :class="iconColorClass" />
      </div>
      <span v-if="badge" :class="badgeClass">{{ badge }}</span>
    </div>

    <!-- Stats -->
    <div class="space-y-1">
      <h3 class="text-2xl font-bold text-gray-900">{{ value }}</h3>
      <p class="text-sm text-gray-600">{{ label }}</p>

      <!-- Subtitle/Trend -->
      <div v-if="subtitle || trend" class="flex items-center space-x-2 text-xs">
        <span v-if="trend" :class="trendClass">{{ trend }}</span>
        <span v-if="subtitle" class="text-gray-500">{{ subtitle }}</span>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
interface Props {
  icon?: string;
  value?: string | number;
  label?: string;
  badge?: string;
  subtitle?: string;
  trend?: string;
  variant?: 'blue' | 'green' | 'purple' | 'orange' | 'red' | 'neutral';
  trendDirection?: 'up' | 'down' | 'neutral';
}

const props = withDefaults(defineProps<Props>(), {
  icon: 'i-lucide-activity',
  value: '0',
  label: 'Stat',
  badge: undefined,
  subtitle: undefined,
  trend: undefined,
  variant: 'blue',
  trendDirection: 'up',
});

const containerClass = computed(() => {
  return 'bg-white rounded-2xl border border-gray-200 p-6 hover:shadow-md transition-shadow';
});

const iconContainerClass = computed(() => {
  const variants = {
    blue: 'bg-blue-50',
    green: 'bg-green-50',
    purple: 'bg-purple-50',
    orange: 'bg-orange-50',
    red: 'bg-red-50',
    neutral: 'bg-gray-50',
  };

  return `w-12 h-12 rounded-xl flex items-center justify-center ${variants[props.variant]}`;
});

const iconColorClass = computed(() => {
  const variants = {
    blue: 'text-blue-600',
    green: 'text-green-600',
    purple: 'text-purple-600',
    orange: 'text-orange-600',
    red: 'text-red-600',
    neutral: 'text-gray-600',
  };

  return variants[props.variant];
});

const badgeClass = computed(() => {
  return 'text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full';
});

const trendClass = computed(() => {
  const directions = {
    up: 'text-green-600',
    down: 'text-red-600',
    neutral: 'text-gray-500',
  };

  return directions[props.trendDirection];
});
</script>
