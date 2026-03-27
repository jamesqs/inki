<template>
  <span
    :class="[
      'inline-flex items-center gap-2 rounded-full font-light text-sm transition-all duration-200',
      sizeClasses,
      variantClasses,
      removable ? 'pr-1' : '',
      clickable ? 'cursor-pointer hover:opacity-80' : '',
    ]"
    @click="handleClick"
  >
    <!-- Prefix Icon -->
    <component :is="prefixIcon" v-if="prefixIcon" :class="iconSizeClasses" />

    <!-- Content -->
    <slot>{{ label }}</slot>

    <!-- Remove Button -->
    <button
      v-if="removable"
      :class="['rounded-full p-0.5 hover:bg-black/10 transition-colors', removeButtonClasses]"
      aria-label="Remove"
      @click.stop="$emit('remove')"
    >
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>

    <!-- Suffix Icon -->
    <component :is="suffixIcon" v-if="suffixIcon" :class="iconSizeClasses" />
  </span>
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
    validator: (value) => ['default', 'primary', 'success', 'warning', 'error', 'info'].includes(value),
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => ['sm', 'md', 'lg'].includes(value),
  },
  removable: {
    type: Boolean,
    default: false,
  },
  clickable: {
    type: Boolean,
    default: false,
  },
  prefixIcon: {
    type: Object,
    default: null,
  },
  suffixIcon: {
    type: Object,
    default: null,
  },
})

const emit = defineEmits(['click', 'remove'])

const sizeClasses = computed(() => {
  const sizes = {
    sm: 'px-2 py-0.5 text-xs',
    md: 'px-3 py-1 text-sm',
    lg: 'px-4 py-1.5 text-base',
  }
  return sizes[props.size]
})

const iconSizeClasses = computed(() => {
  const sizes = {
    sm: 'w-3 h-3',
    md: 'w-4 h-4',
    lg: 'w-5 h-5',
  }
  return sizes[props.size]
})

const variantClasses = computed(() => {
  const variants = {
    default: 'bg-gray-100 text-black',
    primary: 'bg-black text-white',
    success: 'bg-green-100 text-green-800',
    warning: 'bg-amber-100 text-amber-800',
    error: 'bg-red-100 text-red-800',
    info: 'bg-blue-100 text-blue-800',
  }
  return variants[props.variant]
})

const removeButtonClasses = computed(() => {
  const variants = {
    default: 'text-gray-600 hover:text-gray-800',
    primary: 'text-white/80 hover:text-white',
    success: 'text-green-700 hover:text-green-900',
    warning: 'text-amber-700 hover:text-amber-900',
    error: 'text-red-700 hover:text-red-900',
    info: 'text-blue-700 hover:text-blue-900',
  }
  return variants[props.variant]
})

const handleClick = () => {
  if (props.clickable) {
    emit('click')
  }
}
</script>
