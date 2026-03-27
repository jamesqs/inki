<template>
  <div
    :class="[
      'rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800',
      noPadding ? '' : 'p-4 md:p-6',
      className,
    ]"
  >
    <!-- Header -->
    <div v-if="title || $slots.header" class="mb-4 flex items-center justify-between">
      <div v-if="title">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ title }}</h3>
        <p v-if="subtitle" class="text-sm text-gray-500 dark:text-gray-400">{{ subtitle }}</p>
      </div>
      <slot name="header" />
    </div>

    <!-- Content -->
    <slot />

    <!-- Footer -->
    <div v-if="$slots.footer" class="mt-4 border-t border-gray-200 pt-4 dark:border-gray-700">
      <slot name="footer" />
    </div>
  </div>
</template>

<script setup lang="ts">
withDefaults(
  defineProps<{
    title?: string;
    subtitle?: string;
    noPadding?: boolean;
    className?: string;
  }>(),
  {
    title: undefined,
    subtitle: undefined,
    noPadding: false,
    className: undefined,
  },
);
</script>
