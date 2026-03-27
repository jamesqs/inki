<template>
  <div class="w-full">
    <label v-if="label" :for="textareaId" class="block text-sm font-medium text-gray-700 mb-1">
      {{ label }}
      <span v-if="required" class="text-red-500">*</span>
    </label>

    <textarea
      :id="textareaId"
      :value="modelValue"
      :placeholder="placeholder"
      :disabled="disabled"
      :readonly="readonly"
      :required="required"
      :rows="rows"
      :class="[
        'block w-full rounded-xl border px-4 py-3 text-sm transition-all duration-200 resize-none',
        'focus:outline-none focus:ring-2 focus:ring-offset-2',
        textareaClasses,
        disabled ? 'bg-gray-100 cursor-not-allowed text-gray-500' : 'bg-white',
        error ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-blue-500 focus:border-blue-500',
      ]"
      @input="$emit('update:modelValue', $event.target.value)"
      @blur="$emit('blur', $event)"
      @focus="$emit('focus', $event)"
    />

    <!-- Character Count -->
    <div v-if="showCharCount || maxLength" class="flex justify-between mt-1">
      <p v-if="error" class="text-sm text-red-500">{{ error }}</p>
      <p v-else-if="helperText" class="text-sm text-gray-500">{{ helperText }}</p>
      <div v-else class="flex-1" />

      <p v-if="showCharCount || maxLength" class="text-xs text-gray-500">
        {{ modelValue?.length || 0 }}{{ maxLength ? ` / ${maxLength}` : '' }} karakter
      </p>
    </div>

    <!-- Error Message without char count -->
    <p v-else-if="error" class="mt-1 text-sm text-red-500">{{ error }}</p>

    <!-- Helper Text without char count -->
    <p v-else-if="helperText" class="mt-1 text-sm text-gray-500">{{ helperText }}</p>
  </div>
</template>

<script setup>
import { computed } from 'vue'

defineProps({
  modelValue: {
    type: String,
    default: '',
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
  rows: {
    type: Number,
    default: 4,
  },
  error: {
    type: String,
    default: '',
  },
  helperText: {
    type: String,
    default: '',
  },
  showCharCount: {
    type: Boolean,
    default: false,
  },
  maxLength: {
    type: Number,
    default: null,
  },
  textareaClasses: {
    type: String,
    default: '',
  },
})

defineEmits(['update:modelValue', 'blur', 'focus'])

const textareaId = computed(() => `textarea-${Math.random().toString(36).substr(2, 9)}`)
</script>
