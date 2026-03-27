<template>
  <div :class="containerClass">
    <div v-if="label && showLabel" :class="groupLabelClass">
      {{ label }}
      <span v-if="required" class="text-red-500">*</span>
    </div>
    <div :class="optionsContainerClass">
      <label v-for="option in options" :key="getOptionValue(option)" :class="optionLabelClass">
        <input
          type="radio"
          :name="name"
          :value="getOptionValue(option)"
          :checked="modelValue === getOptionValue(option)"
          :disabled="disabled"
          :required="required"
          :class="radioClass"
          @change="$emit('update:modelValue', getOptionValue(option))"
        />
        <span>{{ getOptionLabel(option) }}</span>
      </label>
    </div>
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
  name?: string;
  disabled?: boolean;
  required?: boolean;
  showLabel?: boolean;
  size?: 'sm' | 'md' | 'lg';
  error?: string;
  hint?: string;
  layout?: 'horizontal' | 'vertical';
  valueKey?: string;
  labelKey?: string;
}

const props = withDefaults(defineProps<Props>(), {
  modelValue: undefined,
  label: undefined,
  showLabel: true,
  size: 'md',
  layout: 'vertical',
  options: () => [],
  name: `radio-${Math.random().toString(36).slice(2, 11)}`,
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

const containerClass = computed(() => 'flex flex-col gap-2');

const groupLabelClass = computed(() => 'font-medium');

const optionsContainerClass = computed(() => {
  const base = 'flex gap-3';
  const layout = props.layout === 'horizontal' ? 'flex-row' : 'flex-col';
  return `${base} ${layout}`;
});

const optionLabelClass = computed(() => 'flex items-center gap-2 cursor-pointer');

const radioClass = computed(() => {
  const base = 'border rounded-full cursor-pointer';
  const sizes = {
    sm: 'w-4 h-4',
    md: 'w-5 h-5',
    lg: 'w-6 h-6',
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
