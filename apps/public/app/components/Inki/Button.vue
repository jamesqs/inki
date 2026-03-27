<template>
  <button
    :class="[
      'px-6 py-3 rounded-xl font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 cursor-pointer flex items-center justify-center gap-x-3',
      variantClasses,
    ]"
    :disabled="disabled"
  >
    <slot />
  </button>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  variant: {
    type: String,
    default: 'primary',
    validator: (value) => {
      return ['primary', 'secondary', 'outline', 'save', 'cancel', 'error', 'warning', 'brand', 'ghost'].includes(value)
    },
  },
  disabled: {
    type: Boolean,
    default: false,
  },
})

const variantClasses = computed(() => {
  const variants = {
    brand: 'bg-primary text-white hover:bg-gray-800 focus:ring-gray-500 disabled:bg-gray-400',
    primary: 'bg-black text-white hover:bg-gray-800 focus:ring-gray-500 disabled:bg-gray-400',
    secondary: 'bg-gray-100 text-black hover:bg-gray-700 focus:ring-gray-400 disabled:bg-gray-300 hover:text-white',
    outline:
      'bg-transparent text-gray-800 border-2 border-gray-800 hover:bg-gray-800 hover:text-white focus:ring-gray-500 disabled:border-gray-300 disabled:text-gray-300',
    ghost: 'bg-transparent text-gray-700 hover:bg-gray-100 focus:ring-gray-300 disabled:text-gray-400',
    save: 'bg-green-600 text-white hover:bg-green-700 focus:ring-green-500 disabled:bg-green-300',
    cancel: 'bg-gray-400 text-white hover:bg-gray-500 focus:ring-gray-300 disabled:bg-gray-200',
    error: 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500 disabled:bg-red-300',
    warning: 'bg-amber-500 text-white hover:bg-amber-600 focus:ring-amber-400 disabled:bg-amber-300',
  }

  return variants[props.variant] || variants.primary
})
</script>
