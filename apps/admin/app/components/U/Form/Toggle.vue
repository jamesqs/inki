<template>
  <div :class="containerClass">
    <label :class="labelWrapperClass">
      <div :class="toggleClass" role="switch" :aria-checked="modelValue" @click="toggle">
        <div :class="toggleHandleClass"></div>
      </div>
      <span v-if="label" :class="labelClass">
        {{ label }}
        <span v-if="required" class="text-red-500">*</span>
      </span>
    </label>
    <span v-if="error" class="text-red-500 text-sm">{{ error }}</span>
    <span v-if="hint" class="text-gray-500 text-sm">{{ hint }}</span>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';

interface Props {
  modelValue?: boolean;
  label?: string;
  disabled?: boolean;
  required?: boolean;
  size?: 'sm' | 'md' | 'lg';
  error?: string;
  hint?: string;
  layout?: 'inline' | 'stacked';
}

const props = withDefaults(defineProps<Props>(), {
  modelValue: false,
  label: undefined,
  disabled: false,
  required: false,
  size: 'md',
  error: undefined,
  hint: undefined,
  layout: 'inline',
});

const emit = defineEmits<{
  'update:modelValue': [value: boolean];
}>();

const containerClass = computed(() => 'flex flex-col gap-1');

const labelWrapperClass = computed(() => {
  const base = 'flex items-center cursor-pointer';
  const layout = props.layout === 'inline' ? 'flex-row gap-3' : 'flex-col gap-2';
  return `${base} ${layout}`;
});

const labelClass = computed(() => 'font-medium text-black dark:text-white');

const toggleClass = computed(() => {
  const base = 'relative inline-flex items-center rounded-full transition-colors';
  const sizes = {
    sm: 'w-9 h-5',
    md: 'w-11 h-6',
    lg: 'w-14 h-8',
  };
  const state = props.modelValue ? 'bg-blue-500' : 'bg-gray-300';
  const disabled = props.disabled ? 'opacity-50 cursor-not-allowed' : '';

  return `${base} ${sizes[props.size]} ${state} ${disabled}`;
});

const toggleHandleClass = computed(() => {
  const base = 'bg-white rounded-full shadow-md transform transition-transform';
  const sizes = {
    sm: 'w-4 h-4',
    md: 'w-5 h-5',
    lg: 'w-6 h-6',
  };
  const position = props.modelValue
    ? props.size === 'sm'
      ? 'translate-x-4'
      : props.size === 'lg'
        ? 'translate-x-7'
        : 'translate-x-5'
    : 'translate-x-0.5';

  return `${base} ${sizes[props.size]} ${position}`;
});

const toggle = () => {
  if (!props.disabled) {
    emit('update:modelValue', !props.modelValue);
  }
};
</script>
