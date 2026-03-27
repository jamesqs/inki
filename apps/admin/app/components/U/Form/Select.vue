<template>
  <div :class="containerClass">
    <label v-if="showLabel && label" :for="inputId" :class="labelClass">
      {{ label }}
      <span v-if="required" class="text-red-500">*</span>
    </label>
    <select
      :id="inputId"
      :value="modelValue"
      :disabled="disabled"
      :required="required"
      :class="selectClass"
      @change="$emit('update:modelValue', ($event.target as HTMLSelectElement).value)"
    >
      <option v-if="placeholder" value="" disabled selected>{{ placeholder }}</option>
      <option v-for="option in options" :key="getOptionValue(option)" :value="getOptionValue(option)">
        {{ getOptionLabel(option) }}
      </option>
    </select>
    <span v-if="error" class="text-red-500 text-sm">{{ error }}</span>
    <span v-if="hint" class="text-gray-500 text-sm">{{ hint }}</span>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';

interface Option {
  label?: string;
  value?: string | number;
  [key: string]: unknown;
}

interface Props {
  modelValue?: string | number;
  label?: string;
  options?: (string | number | Option)[];
  placeholder?: string;
  disabled?: boolean;
  required?: boolean;
  showLabel?: boolean;
  size?: 'sm' | 'md' | 'lg';
  error?: string;
  hint?: string;
  valueKey?: string;
  labelKey?: string;
}

const props = withDefaults(defineProps<Props>(), {
  modelValue: undefined,
  label: undefined,
  showLabel: true,
  size: 'md',
  options: () => [],
  placeholder: undefined,
  disabled: false,
  required: false,
  error: undefined,
  hint: undefined,
  valueKey: 'value',
  labelKey: 'label',
});

defineEmits<{
  'update:modelValue': [value: string | number];
}>();

const inputId = computed(() => `select-${Math.random().toString(36).slice(2, 11)}`);

const containerClass = computed(() => 'flex flex-col gap-1');

const labelClass = computed(() => 'font-medium');

const selectClass = computed(() => {
  const base = 'border rounded px-3 py-2 w-full';
  const sizes = {
    sm: 'text-sm',
    md: 'text-base',
    lg: 'text-lg',
  };
  const state = props.error ? 'border-red-500' : 'border-gray-300';
  const disabled = props.disabled ? 'bg-gray-100 cursor-not-allowed' : '';

  return `${base} ${sizes[props.size]} ${state} ${disabled}`;
});

const getOptionValue = (option: string | number | Option): string | number => {
  if (typeof option === 'object') {
    return option[props.valueKey] ?? option.value ?? '';
  }
  return option;
};

const getOptionLabel = (option: string | number | Option): string => {
  if (typeof option === 'object') {
    return option[props.labelKey] ?? option.label ?? String(option.value ?? '');
  }
  return String(option);
};
</script>
