<template>
  <div class="w-full">
    <label v-if="label" :for="inputId" class="block text-sm font-medium text-gray-700 mb-1">
      {{ label }}
      <span v-if="required" class="text-red-500">*</span>
    </label>

    <div class="relative">
      <!-- Icon Prefix -->
      <div v-if="$slots.prefix || prefixIcon" class="absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none">
        <slot name="prefix">
          <component :is="prefixIcon" v-if="prefixIcon" class="w-6 h-6 text-gray-400" />
        </slot>
      </div>

      <input
        :id="inputId"
        :type="type"
        :value="modelValue"
        :placeholder="placeholder"
        :disabled="disabled"
        :readonly="readonly"
        :required="required"
        :class="[
          'block w-full rounded-xl border px-4 py-3 text-sm transition-all duration-200',
          'focus:outline-none focus:ring-2 focus:ring-offset-2',
          inputClasses,
          disabled ? 'bg-gray-100 cursor-not-allowed text-gray-500' : 'bg-white',
          error ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500',
          $slots.prefix || prefixIcon ? 'pl-12' : '',
          $slots.suffix || suffixIcon
            ? 'pr-12 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none'
            : '',
        ]"
        @input="$emit('update:modelValue', $event.target.value)"
        @blur="$emit('blur', $event)"
        @focus="$emit('focus', $event)"
        @keydown.enter="$emit('enter', $event)"
      />

      <!-- Icon Suffix -->
      <div v-if="$slots.suffix || suffixIcon" class="absolute right-4 top-1/2 -translate-y-1/2">
        <slot name="suffix">
          <component :is="suffixIcon" v-if="suffixIcon" class="w-5 h-5 text-gray-400" />
        </slot>
      </div>
    </div>

    <!-- Error Message -->
    <p v-if="error" class="mt-1 text-sm text-red-500">{{ error }}</p>

    <!-- Helper Text -->
    <p v-else-if="helperText" class="mt-1 text-sm text-gray-500">{{ helperText }}</p>
  </div>
</template>

<script setup>
import { computed } from 'vue'

defineProps({
  modelValue: {
    type: [String, Number],
    default: '',
  },
  type: {
    type: String,
    default: 'text',
  },
  label: {
    type: String,
    default: '',
  },
  placeholder: {
    type: String,
    default: '',
  },
  disabled: {
    type: Boolean,
    default: false,
  },
  readonly: {
    type: Boolean,
    default: false,
  },
  required: {
    type: Boolean,
    default: false,
  },
  error: {
    type: String,
    default: '',
  },
  helperText: {
    type: String,
    default: '',
  },
  prefixIcon: {
    type: Object,
    default: null,
  },
  suffixIcon: {
    type: Object,
    default: null,
  },
  inputClasses: {
    type: String,
    default: '',
  },
})

defineEmits(['update:modelValue', 'blur', 'focus', 'enter'])

const inputId = computed(() => `input-${Math.random().toString(36).substr(2, 9)}`)
</script>
