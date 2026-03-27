<template>
  <div
    :class="[
      'inline-flex items-center font-medium transition-all duration-200',
      block ? 'w-full rounded-2xl px-4 py-3 justify-start' : 'justify-center rounded-full',
      block ? '' : sizeClasses,
      variantClasses,
      clickable ? 'cursor-pointer hover:opacity-80' : '',
    ]"
    @click="handleClick"
  >
    <!-- Icon Only -->
    <component :is="icon" v-if="icon && !label" :class="iconSizeClasses" />

    <!-- Icon + Label -->
    <template v-else-if="icon && label">
      <component :is="icon" :class="[iconSizeClasses, block ? 'mr-3' : 'mr-2']" />
      <span :class="block ? 'text-sm' : ''">{{ label }}</span>
    </template>

    <!-- Label Only -->
    <span v-else-if="label">{{ label }}</span>

    <!-- Slot Content -->
    <slot v-else />
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  label: {
    type: String,
    default: '',
  },
  icon: {
    type: [Object, Function],
    default: null,
  },
  variant: {
    type: String,
    default: 'default',
    validator: (value) => ['default', 'primary', 'secondary', 'outline', 'ghost', 'success', 'error'].includes(value),
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => ['sm', 'md', 'lg', 'xl'].includes(value),
  },
  clickable: {
    type: Boolean,
    default: false,
  },
  block: {
    type: Boolean,
    default: false,
  },
})

const emit = defineEmits(['click'])

const sizeClasses = computed(() => {
  const sizes = {
    sm: 'w-8 h-8 text-xs',
    md: 'w-10 h-10 text-sm',
    lg: 'w-12 h-12 text-base',
    xl: 'w-16 h-16 text-lg',
  }

  // If has label, make it wider
  if (props.label && props.icon) {
    return sizes[props.size].replace(/w-\d+/, 'px-4')
  }

  return sizes[props.size]
})

const iconSizeClasses = computed(() => {
  if (props.block) {
    return 'w-5 h-5 flex-shrink-0'
  }
  const sizes = {
    sm: 'w-4 h-4',
    md: 'w-5 h-5',
    lg: 'w-6 h-6',
    xl: 'w-8 h-8',
  }
  return sizes[props.size]
})

const variantClasses = computed(() => {
  const variants = {
    default: 'bg-gray-100 text-gray-700 hover:bg-gray-200',
    primary: 'bg-black text-white hover:bg-gray-800',
    secondary: 'bg-gray-600 text-white hover:bg-gray-700',
    outline: 'bg-transparent border-2 border-gray-800 text-gray-800 hover:bg-gray-800 hover:text-white',
    ghost: 'bg-transparent text-gray-700 hover:bg-gray-100',
    success: 'bg-green-50 border-2 border-green-200 text-green-800',
    error: 'bg-red-50 border-2 border-red-200 text-red-800',
  }
  return variants[props.variant]
})

const handleClick = () => {
  if (props.clickable) {
    emit('click')
  }
}
</script>
