<template>
  <div :class="containerClass">
    <label :for="inputId" :class="labelWrapperClass">
      <input
        :id="inputId"
        type="checkbox"
        :checked="modelValue"
        :disabled="disabled"
        :required="required"
        :class="checkboxClass"
        @change="$emit('update:modelValue', ($event.target as HTMLInputElement).checked)"
      />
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

defineEmits<{
  'update:modelValue': [value: boolean];
}>();

const inputId = computed(() => `checkbox-${Math.random().toString(36).slice(2, 11)}`);

const containerClass = computed(() => 'flex flex-col gap-1');

const labelWrapperClass = computed(() => {
  const base = 'flex items-center cursor-pointer';
  const layout = props.layout === 'inline' ? 'flex-row gap-2' : 'flex-col gap-1';
  return `${base} ${layout}`;
});

const labelClass = computed(() => 'font-medium text-black');

const checkboxClass = computed(() => {
  const base = 'border rounded cursor-pointer';
  const sizes = {
    sm: 'w-4 h-4',
    md: 'w-5 h-5',
    lg: 'w-6 h-6',
  };
  const state = props.error ? 'border-red-500' : 'border-gray-300';
  const disabled = props.disabled ? 'bg-gray-100 cursor-not-allowed' : '';

  return `${base} ${sizes[props.size]} ${state} ${disabled}`;
});
</script>
