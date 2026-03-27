<template>
  <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
    <!-- Header -->
    <div
      v-if="title || $slots.actions"
      class="flex items-center justify-between border-b border-gray-200 px-5 py-4 dark:border-gray-700"
    >
      <div>
        <h3 v-if="title" class="text-lg font-semibold text-gray-900 dark:text-white">{{ title }}</h3>
        <p v-if="subtitle" class="text-sm text-gray-500 dark:text-gray-400">{{ subtitle }}</p>
      </div>
      <slot name="actions" />
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
      <table class="w-full table-auto">
        <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-900">
          <tr>
            <th
              v-for="col in columns"
              :key="col.key"
              :class="[
                'px-5 py-4 text-left text-sm font-medium text-gray-500 dark:text-gray-400',
                col.align === 'center' && 'text-center',
                col.align === 'right' && 'text-right',
                col.width,
              ]"
            >
              {{ col.label }}
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
          <tr
            v-for="(row, index) in data"
            :key="rowKey ? row[rowKey] : index"
            class="hover:bg-gray-50 dark:hover:bg-gray-900/50"
          >
            <td
              v-for="col in columns"
              :key="col.key"
              :class="[
                'px-5 py-4 text-sm text-gray-700 dark:text-gray-300',
                col.align === 'center' && 'text-center',
                col.align === 'right' && 'text-right',
              ]"
            >
              <slot :name="`cell-${col.key}`" :row="row" :value="row[col.key]">
                {{ row[col.key] }}
              </slot>
            </td>
          </tr>
          <tr v-if="!data || data.length === 0">
            <td :colspan="columns.length" class="px-5 py-12 text-center text-gray-500 dark:text-gray-400">
              <slot name="empty">
                {{ emptyText || 'Nincs adat' }}
              </slot>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Footer / Pagination -->
    <div v-if="$slots.footer || pagination" class="border-t border-gray-200 px-5 py-4 dark:border-gray-700">
      <slot name="footer">
        <div v-if="pagination" class="flex items-center justify-between">
          <p class="text-sm text-gray-500 dark:text-gray-400">
            Összesen: <strong>{{ pagination.total }}</strong>
            <span v-if="pagination.from && pagination.to">
              ({{ pagination.from }}-{{ pagination.to }} megjelenítve)
            </span>
          </p>
          <div class="flex gap-2">
            <UIButton
              variant="outline"
              size="sm"
              :disabled="pagination.currentPage === 1"
              @click="$emit('page-change', pagination.currentPage - 1)"
            >
              Előző
            </UIButton>
            <span class="px-3 py-1.5 text-sm text-gray-600 dark:text-gray-400">
              {{ pagination.currentPage }} / {{ pagination.lastPage }}
            </span>
            <UIButton
              variant="outline"
              size="sm"
              :disabled="pagination.currentPage === pagination.lastPage"
              @click="$emit('page-change', pagination.currentPage + 1)"
            >
              Következő
            </UIButton>
          </div>
        </div>
      </slot>
    </div>
  </div>
</template>

<script setup lang="ts">
interface Column {
  key: string;
  label: string;
  align?: 'left' | 'center' | 'right';
  width?: string;
}

interface Pagination {
  total: number;
  currentPage: number;
  lastPage: number;
  from?: number;
  to?: number;
}

withDefaults(
  defineProps<{
    columns: Column[];
    data: Record<string, unknown>[];
    rowKey?: string;
    title?: string;
    subtitle?: string;
    emptyText?: string;
    pagination?: Pagination;
  }>(),
  {
    rowKey: undefined,
    title: undefined,
    subtitle: undefined,
    emptyText: undefined,
    pagination: undefined,
  },
);

defineEmits(['page-change']);
</script>
