<template>
  <span :class="badgeClass">
    <slot></slot>
  </span>
</template>

<script setup lang="ts">
import { computed } from 'vue';

interface Props {
  variant?: 'primary' | 'secondary' | 'success' | 'danger' | 'warning' | 'info' | 'neutral';
  size?: 'xs' | 'sm' | 'md' | 'lg';
  rounded?: 'none' | 'sm' | 'md' | 'lg' | 'full';
  outline?: boolean;
  dot?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
  variant: 'primary',
  size: 'md',
  rounded: 'md',
  outline: false,
  dot: false,
});

const badgeClass = computed(() => {
  const base = 'inline-flex items-center font-medium';

  const variants = props.outline
    ? {
        primary: 'border border-blue-600 text-blue-600 bg-blue-50',
        secondary: 'border border-gray-600 text-gray-600 bg-gray-50',
        success: 'border border-green-600 text-green-600 bg-green-50',
        danger: 'border border-red-600 text-red-600 bg-red-50',
        warning: 'border border-yellow-600 text-yellow-600 bg-yellow-50',
        info: 'border border-cyan-600 text-cyan-600 bg-cyan-50',
        neutral: 'border border-gray-400 text-gray-600 bg-gray-50',
      }
    : {
        primary: 'bg-blue-600 text-white',
        secondary: 'bg-gray-600 text-white',
        success: 'bg-green-600 text-white',
        danger: 'bg-red-600 text-white',
        warning: 'bg-yellow-500 text-white',
        info: 'bg-cyan-600 text-white',
        neutral: 'bg-gray-400 text-white',
      };

  const sizes = {
    xs: 'px-1.5 py-0.5 text-xs',
    sm: 'px-2 py-1 text-sm',
    md: 'px-2.5 py-1 text-sm',
    lg: 'px-3 py-1.5 text-base',
  };

  const rounded = {
    none: 'rounded-none',
    sm: 'rounded-sm',
    md: 'rounded',
    lg: 'rounded-lg',
    full: 'rounded-full',
  };

  const dot = props.dot ? 'gap-1.5' : '';

  return `${base} ${variants[props.variant]} ${sizes[props.size]} ${rounded[props.rounded]} ${dot}`;
});
</script>
