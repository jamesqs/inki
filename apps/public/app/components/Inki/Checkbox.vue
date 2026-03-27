<template>
  <label class="inline-flex items-center cursor-pointer">
    <input
      type="checkbox"
      :checked="modelValue"
      :disabled="disabled"
      :class="[
        'w-5 h-5 rounded border-gray-300 text-blue-600 transition-all duration-200',
        'focus:ring-2 focus:ring-offset-2 focus:ring-blue-500',
        disabled ? 'bg-gray-100 cursor-not-allowed' : 'cursor-pointer',
      ]"
      @change="$emit('update:modelValue', ($event.target as HTMLInputElement).checked)"
    />
    <span v-if="label" class="ml-3 text-sm text-gray-700">{{ label }}</span>
    <slot v-else />
  </label>
</template>

<script setup>
defineProps({
  modelValue: {
    type: Boolean,
    default: false,
  },
  label: {
    type: String,
    default: '',
  },
  disabled: {
    type: Boolean,
    default: false,
  },
})

defineEmits(['update:modelValue'])
</script>
