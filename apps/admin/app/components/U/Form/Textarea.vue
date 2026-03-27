<template>
  <div :class="containerClass">
    <label v-if="showLabel && label" :for="inputId" :class="labelClass">
      {{ label }}
      <span v-if="required" class="text-red-500">*</span>
    </label>
    <textarea
      :id="inputId"
      :value="modelValue"
      :placeholder="placeholder"
      :disabled="disabled"
      :required="required"
      :rows="rows"
      :class="textareaClass"
      @input="$emit('update:modelValue', ($event.target as HTMLTextAreaElement).value)"
    ></textarea>
    <span v-if="error" class="text-red-500 text-sm">{{ error }}</span>
    <span v-if="hint" class="text-gray-500 text-sm">{{ hint }}</span>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';

interface Props {
  modelValue?: string;
  label?: string;
  placeholder?: string;
  disabled?: boolean;
  required?: boolean;
  showLabel?: boolean;
  size?: 'sm' | 'md' | 'lg';
  rows?: number;
  error?: string;
  hint?: string;
}

const props = withDefaults(defineProps<Props>(), {
  modelValue: undefined,
  label: undefined,
  placeholder: undefined,
  disabled: false,
  required: false,
  showLabel: true,
  size: 'md',
  rows: 4,
  error: undefined,
  hint: undefined,
});

defineEmits<{
  'update:modelValue': [value: string];
}>();

const inputId = computed(() => `textarea-${Math.random().toString(36).slice(2, 11)}`);

const containerClass = computed(() => 'flex flex-col gap-1');

const labelClass = computed(() => 'font-medium text-black dark:text-white');

const textareaClass = computed(() => {
  const base =
    'border rounded px-3 py-2 w-full resize-y text-black dark:text-white bg-white dark:bg-gray-700 placeholder:text-gray-400';
  const sizes = {
    sm: 'text-sm',
    md: 'text-base',
    lg: 'text-lg',
  };
  const state = props.error ? 'border-red-500' : 'border-gray-300 dark:border-gray-600';
  const disabled = props.disabled ? 'bg-gray-100 dark:bg-gray-800 cursor-not-allowed' : '';

  return `${base} ${sizes[props.size]} ${state} ${disabled}`;
});
</script>
