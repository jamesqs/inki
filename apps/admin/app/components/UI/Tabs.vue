<template>
  <div>
    <!-- Tab Navigation -->
    <div class="border-b border-gray-200 dark:border-gray-700">
      <nav class="-mb-px flex space-x-8 overflow-x-auto" aria-label="Tabs">
        <button
          v-for="tab in tabs"
          :key="tab.id"
          :class="[
            'whitespace-nowrap border-b-2 py-3 px-1 text-sm font-medium transition-colors',
            modelValue === tab.id
              ? 'border-blue-500 text-blue-600 dark:border-blue-400 dark:text-blue-400'
              : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200',
          ]"
          @click="$emit('update:modelValue', tab.id)"
        >
          <span v-if="tab.icon" class="mr-2">
            <component :is="tab.icon" class="h-5 w-5 inline" />
          </span>
          {{ tab.label }}
          <span
            v-if="tab.count !== undefined"
            :class="[
              'ml-2 rounded-full px-2 py-0.5 text-xs font-medium',
              modelValue === tab.id
                ? 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400'
                : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300',
            ]"
          >
            {{ tab.count }}
          </span>
        </button>
      </nav>
    </div>

    <!-- Tab Content -->
    <div class="mt-4">
      <slot :active-tab="modelValue" />
    </div>
  </div>
</template>

<script setup lang="ts">
interface Tab {
  id: string;
  label: string;
  icon?: Component;
  count?: number;
}

defineProps<{
  modelValue: string;
  tabs: Tab[];
}>();

defineEmits(['update:modelValue']);
</script>
