<template>
  <div :class="['flex items-center', spacing]">
    <!-- Left line -->
    <div :class="['flex-1 border-t', lineColorClass]" />

    <!-- Text content -->
    <span v-if="label" :class="['px-4 text-sm font-medium', textColorClass]">
      {{ label }}
    </span>
    <div v-else-if="$slots.default" :class="['px-4', textColorClass]">
      <slot />
    </div>

    <!-- Right line -->
    <div :class="['flex-1 border-t', lineColorClass]" />
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  label: {
    type: String,
    default: '',
  },
  variant: {
    type: String,
    default: 'default',
    validator: (value) => ['default', 'primary', 'light'].includes(value),
  },
  spacing: {
    type: String,
    default: 'my-6',
    validator: (value) => ['my-2', 'my-4', 'my-6', 'my-8'].includes(value),
  },
})

const lineColorClass = computed(() => {
  const variants = {
    default: 'border-gray-300',
    primary: 'border-gray-900',
    light: 'border-gray-200',
  }
  return variants[props.variant]
})

const textColorClass = computed(() => {
  const variants = {
    default: 'text-gray-500',
    primary: 'text-gray-900',
    light: 'text-gray-400',
  }
  return variants[props.variant]
})
</script>
