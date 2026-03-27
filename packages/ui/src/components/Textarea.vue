<template>
  <div class="w-full">
    <label v-if="label" :for="id" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
      {{ label }}
      <span v-if="required" class="text-red-500">*</span>
    </label>
    <textarea
      :id="id"
      :value="modelValue"
      :placeholder="placeholder"
      :disabled="disabled"
      :readonly="readonly"
      :required="required"
      :rows="rows"
      :class="textareaClass"
      @input="$emit('update:modelValue', ($event.target as HTMLTextAreaElement).value)"
      @blur="$emit('blur', $event)"
      @focus="$emit('focus', $event)"
    />
    <p v-if="error" class="mt-1 text-sm text-red-500">{{ error }}</p>
    <p v-else-if="hint" class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ hint }}</p>
  </div>
</template>

<script setup lang="ts">
const props = withDefaults(
  defineProps<{
    modelValue?: string;
    label?: string;
    placeholder?: string;
    disabled?: boolean;
    readonly?: boolean;
    required?: boolean;
    error?: string;
    hint?: string;
    rows?: number;
    monospace?: boolean;
  }>(),
  {
    modelValue: undefined,
    label: undefined,
    placeholder: undefined,
    disabled: false,
    readonly: false,
    required: false,
    error: undefined,
    hint: undefined,
    rows: 4,
    monospace: false,
  },
);

defineEmits(['update:modelValue', 'blur', 'focus']);

const id = computed(() => `textarea-${Math.random().toString(36).substring(2, 9)}`);

const textareaClass = computed(() => {
  const base = 'w-full rounded-lg border px-4 py-2 text-sm transition-colors focus:outline-none focus:ring-2';

  const states = props.error
    ? 'border-red-300 focus:border-red-500 focus:ring-red-500/20 dark:border-red-600'
    : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20 dark:border-gray-600 dark:bg-gray-800 dark:text-white';

  const disabled = props.disabled ? 'bg-gray-100 cursor-not-allowed dark:bg-gray-700' : 'bg-white dark:bg-gray-800';

  const monospace = props.monospace ? 'font-mono' : '';

  return [base, states, disabled, monospace].filter(Boolean).join(' ');
});
</script>
