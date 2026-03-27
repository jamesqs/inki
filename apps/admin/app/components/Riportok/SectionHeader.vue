<template>
  <div class="mb-4 sm:mb-5 flex items-center gap-2 sm:gap-3">
    <div
      class="flex h-8 w-8 sm:h-10 sm:w-10 items-center justify-center rounded-xl"
      :class="`bg-${color}-100 dark:bg-${color}-900/30`"
    >
      <Icon :name="icon" class="h-4 w-4 sm:h-5 sm:w-5" :class="`text-${color}-600 dark:text-${color}-400`" />
    </div>
    <div>
      <h4 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-white">{{ title }}</h4>
      <p v-if="subtitle" class="text-[10px] sm:text-xs text-gray-500 dark:text-gray-400">{{ subtitle }}</p>
    </div>
  </div>
</template>

<script setup lang="ts">
defineProps<{
  icon: string;
  color: string;
  title: string;
  subtitle?: string;
}>();
</script>
