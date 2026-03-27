<template>
  <div class="w-full">
    <label v-if="label" :for="id" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
      {{ label }}
      <span v-if="required" class="text-red-500">*</span>
    </label>
    <div class="relative">
      <div v-if="$slots.prefix" class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
        <slot name="prefix" />
      </div>
      <input
        :id="id"
        :type="type"
        :value="modelValue"
        :placeholder="placeholder"
        :disabled="disabled"
        :readonly="readonly"
        :required="required"
        :class="inputClass"
        @input="$emit('update:modelValue', ($event.target as HTMLInputElement).value)"
        @blur="$emit('blur', $event)"
        @focus="$emit('focus', $event)"
      />
      <div v-if="$slots.suffix" class="absolute inset-y-0 right-0 flex items-center pr-3">
        <slot name="suffix" />
      </div>
    </div>
    <p v-if="error" class="mt-1 text-sm text-red-500">{{ error }}</p>
    <p v-else-if="hint" class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ hint }}</p>
  </div>
</template>

<script setup lang="ts">
const props = withDefaults(
  defineProps<{
    modelValue?: string | number;
    label?: string;
    type?: string;
    placeholder?: string;
    disabled?: boolean;
    readonly?: boolean;
    required?: boolean;
    error?: string;
    hint?: string;
    size?: 'sm' | 'md' | 'lg';
  }>(),
  {
    modelValue: undefined,
    label: undefined,
    type: 'text',
    placeholder: undefined,
    disabled: false,
    readonly: false,
    required: false,
    error: undefined,
    hint: undefined,
    size: 'md',
  },
);

defineEmits(['update:modelValue', 'blur', 'focus']);

const id = computed(() => `input-${Math.random().toString(36).substring(2, 9)}`);

const slots = useSlots();

const inputClass = computed(() => {
  const base = 'w-full rounded-lg border transition-colors focus:outline-none focus:ring-2';

  const sizes = {
    sm: 'px-3 py-1.5 text-sm',
    md: 'px-4 py-2 text-sm',
    lg: 'px-4 py-3 text-base',
  };

  const states = props.error
    ? 'border-red-300 focus:border-red-500 focus:ring-red-500/20 dark:border-red-600'
    : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-800 dark:text-white';

  const disabled = props.disabled ? 'bg-gray-100 cursor-not-allowed dark:bg-gray-700' : 'bg-white dark:bg-gray-800';

  const prefix = slots.prefix ? 'pl-10' : '';

  return [base, sizes[props.size || 'md'], states, disabled, prefix].join(' ');
});
</script>
