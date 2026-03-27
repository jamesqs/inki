<template>
  <div :class="containerClass">
    <div :class="headerClass">
      <slot name="header">
        <h3 v-if="title" class="font-semibold">{{ title }}</h3>
      </slot>
      <button
        v-if="showClearButton && hasActiveFilters"
        class="text-sm text-blue-600 hover:text-blue-700"
        @click="clearAll"
      >
        Clear all
      </button>
    </div>

    <div :class="filtersClass">
      <slot></slot>
    </div>

    <div v-if="showApplyButton" class="mt-4">
      <UButton variant="primary" size="sm" block @click="$emit('apply')"> Apply Filters </UButton>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, provide } from 'vue';

interface Props {
  title?: string;
  layout?: 'vertical' | 'horizontal';
  showClearButton?: boolean;
  showApplyButton?: boolean;
  collapsed?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
  title: undefined,
  layout: 'vertical',
  showClearButton: true,
  showApplyButton: false,
  collapsed: false,
});

const emit = defineEmits<{
  clear: [];
  apply: [];
}>();

const hasActiveFilters = computed(() => {
  // This would need to be tracked based on actual filter values
  // For now, we'll just use a simple implementation
  return false;
});

const containerClass = computed(() => {
  const base = 'bg-white/70 backdrop-blur-md p-4 rounded-2xl border border-white text-black';
  return base;
});

const headerClass = computed(() => 'flex items-center justify-between mb-4');

const filtersClass = computed(() => {
  const base = 'flex gap-4';
  const layout = props.layout === 'horizontal' ? 'flex-row flex-wrap' : 'flex-col';
  return `${base} ${layout}`;
});

const clearAll = () => {
  emit('clear');
};

// Provide context for child filter components
provide('filters-context', {
  layout: props.layout,
});
</script>
