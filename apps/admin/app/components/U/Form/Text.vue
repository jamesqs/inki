<template>
  <div :class="containerClass">
    <label v-if="showLabel && label" :for="inputId" :class="labelClass">
      {{ label }}
      <span v-if="required" class="text-red-500">*</span>
    </label>
    <input
      :id="inputId"
      :type="type"
      :value="modelValue"
      :placeholder="placeholder"
      :disabled="disabled"
      :required="required"
      :class="inputClass"
      :autocomplete="autocomplete"
      @input="$emit('update:modelValue', ($event.target as HTMLInputElement).value)"
    />
    <span v-if="error" class="text-red-500 text-sm">{{ error }}</span>
    <span v-if="hint" class="text-gray-500 text-sm">{{ hint }}</span>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';

interface Props {
  modelValue?: string | number;
  label?: string;
  type?: 'text' | 'email' | 'password' | 'number' | 'tel' | 'url' | 'search';
  placeholder?: string;
  disabled?: boolean;
  required?: boolean;
  showLabel?: boolean;
  size?: 'sm' | 'md' | 'lg';
  error?: string;
  hint?: string;
  autocomplete?: string;
}

const props = withDefaults(defineProps<Props>(), {
  modelValue: undefined,
  label: undefined,
  type: 'text',
  placeholder: undefined,
  disabled: false,
  required: false,
  showLabel: true,
  size: 'md',
  error: undefined,
  hint: undefined,
  autocomplete: 'off',
});

defineEmits<{
  'update:modelValue': [value: string | number];
}>();

const inputId = computed(() => `input-${Math.random().toString(36).slice(2, 11)}`);

const containerClass = computed(() => 'flex flex-col gap-1');

const labelClass = computed(() => 'font-medium text-black dark:text-white');

const inputClass = computed(() => {
  const base =
    'border rounded-full bg-white dark:bg-gray-700 px-3 py-2 w-full text-black dark:text-white placeholder:text-gray-400';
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
