<template>
  <div
    class="relative overflow-hidden rounded-2xl p-3 sm:p-5 text-white shadow-lg"
    :class="`bg-gradient-to-br from-${color}-500 to-${color}-600`"
  >
    <div class="relative z-10">
      <p class="text-xs sm:text-sm font-medium" :class="`text-${color}-100`">{{ label }}</p>
      <p
        class="mt-1 sm:mt-2 font-bold"
        :class="[large ? 'text-xl sm:text-3xl' : 'text-base sm:text-xl', truncate ? 'truncate' : '']"
      >
        {{ value }}
      </p>
      <p class="mt-1 text-xs" :class="`text-${color}-200`">{{ subtitle }}</p>
    </div>
    <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-white/10"></div>
    <div v-if="showSecondCircle" class="absolute -bottom-2 -right-2 h-16 w-16 rounded-full bg-white/10"></div>
  </div>
</template>

<script setup lang="ts">
withDefaults(
  defineProps<{
    color: string;
    label: string;
    value: string;
    subtitle: string;
    large?: boolean;
    truncate?: boolean;
    showSecondCircle?: boolean;
  }>(),
  {
    large: true,
    truncate: false,
    showSecondCircle: false,
  },
);
</script>
