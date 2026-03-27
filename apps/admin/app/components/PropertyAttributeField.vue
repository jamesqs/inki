<template>
  <!-- String/Text -->
  <div v-if="attribute.type === 'string'">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
      {{ attribute.name }}
      <span v-if="attribute.pivot?.required || attribute.is_required" class="text-red-500">*</span>
    </label>
    <input
      type="text"
      :value="(value as string) ?? ''"
      :placeholder="`${attribute.name} megadása`"
      class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:border-blue-500 focus:ring-blue-500 transition-colors"
      @input="emit('update', ($event.target as HTMLInputElement).value)"
    />
  </div>

  <!-- Number -->
  <div v-else-if="attribute.type === 'number'">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
      {{ attribute.name }}
      <span v-if="attribute.pivot?.required || attribute.is_required" class="text-red-500">*</span>
    </label>
    <input
      type="number"
      :value="(value as number) ?? ''"
      :placeholder="`${attribute.name} megadása`"
      class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:border-blue-500 focus:ring-blue-500 transition-colors"
      @input="emit('update', ($event.target as HTMLInputElement).value)"
    />
  </div>

  <!-- Select -->
  <div v-else-if="attribute.type === 'select' && attribute.options">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
      {{ attribute.name }}
      <span v-if="attribute.pivot?.required || attribute.is_required" class="text-red-500">*</span>
    </label>
    <select
      :value="(value as string) ?? ''"
      class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500 transition-colors"
      @change="emit('update', ($event.target as HTMLSelectElement).value)"
    >
      <option value="">{{ attribute.name }} választása</option>
      <option v-for="option in attribute.options" :key="option" :value="option">{{ option }}</option>
    </select>
  </div>

  <!-- Multiple Select -->
  <div v-else-if="attribute.type === 'multiple' && attribute.options">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
      {{ attribute.name }}
      <span v-if="attribute.pivot?.required || attribute.is_required" class="text-red-500">*</span>
    </label>
    <select
      multiple
      :value="Array.isArray(value) ? (value as string[]) : []"
      class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-blue-500 focus:ring-blue-500 transition-colors"
      style="min-height: 100px"
      @change="handleMultipleChange"
    >
      <option v-for="option in attribute.options" :key="option" :value="option">{{ option }}</option>
    </select>
  </div>

  <!-- Boolean / Checkbox -->
  <div v-else-if="attribute.type === 'boolean' || attribute.type === 'checkbox'" class="flex items-center h-full pt-6">
    <label class="flex items-center gap-3 cursor-pointer">
      <input
        type="checkbox"
        :checked="!!value"
        class="w-5 h-5 text-blue-600 border-gray-300 dark:border-gray-600 rounded focus:ring-blue-500 dark:bg-gray-800"
        @change="emit('update', ($event.target as HTMLInputElement).checked)"
      />
      <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ attribute.name }}</span>
    </label>
  </div>
</template>

<script setup lang="ts">
interface CategoryAttribute {
  id: number;
  name: string;
  type: 'string' | 'number' | 'boolean' | 'select' | 'multiple' | 'checkbox';
  is_required: boolean;
  options?: string[];
  pivot?: {
    required: boolean;
    order: number;
    group: string | null;
  };
  conditional_fields_true?: number[] | null;
  conditional_fields_false?: number[] | null;
  conditional_fields_map?: Record<string, number[]> | null;
}

defineProps<{
  attribute: CategoryAttribute;
  value: string | number | boolean | string[] | null | undefined;
}>();

const emit = defineEmits<{
  update: [value: string | number | boolean | string[]];
}>();

const handleMultipleChange = (event: Event) => {
  const select = event.target as HTMLSelectElement;
  emit(
    'update',
    Array.from(select.selectedOptions).map((opt) => opt.value),
  );
};
</script>
