<template>
  <div
    class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700/60 overflow-hidden"
  >
    <!-- Table Header -->
    <div class="bg-slate-50 dark:bg-slate-900 px-6 py-4 border-b border-slate-200/60 dark:border-slate-700/60">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4 flex-1">
          <!-- Select All -->
          <input
            v-if="selectable"
            type="checkbox"
            :checked="allSelected"
            class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-2 focus:ring-blue-500/20"
            @change="$emit('select-all', $event.target.checked)"
          />

          <!-- Column Headers - matching the content layout -->
          <div class="flex items-center space-x-8 flex-1">
            <div v-for="column in columns" :key="column.key" :class="column.width || 'min-w-0'">
              <button
                class="flex items-center space-x-1 text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-slate-100 transition-colors"
                :class="{ 'cursor-pointer': column.sortable, 'cursor-default': !column.sortable }"
                @click="column.sortable ? $emit('sort', column.key) : null"
              >
                <span>{{ column.label }}</span>
                <Icon
                  v-if="column.sortable && sortField === column.key"
                  :name="sortOrder === 'asc' ? 'i-lucide-chevron-up' : 'i-lucide-chevron-down'"
                  class="w-3 h-3"
                />
              </button>
            </div>
          </div>
        </div>

        <!-- Bulk Actions -->
        <div v-if="selectedCount > 0" class="flex items-center space-x-2">
          <span class="text-sm text-slate-600 dark:text-slate-400">{{ selectedCount }} selected</span>
          <button
            v-for="action in bulkActions"
            :key="action.key"
            class="px-3 py-1 text-xs font-medium rounded-md transition-colors"
            :class="
              action.color === 'red'
                ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 hover:bg-red-200 dark:hover:bg-red-900/50'
                : 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-200 dark:hover:bg-blue-900/50'
            "
            @click="$emit('bulk-action', action.key)"
          >
            {{ action.label }}
          </button>
        </div>
      </div>
    </div>

    <!-- Table Body -->
    <div class="divide-y divide-slate-200/60 dark:divide-slate-700/60">
      <!-- Loading State -->
      <div v-if="loading" class="flex justify-center py-12">
        <Icon name="i-lucide-loader-2" class="w-6 h-6 animate-spin text-blue-600 dark:text-blue-400" />
      </div>

      <!-- Empty State -->
      <div v-else-if="!data.length" class="text-center py-12">
        <Icon name="i-lucide-inbox" class="w-12 h-12 text-slate-400 dark:text-slate-500 mx-auto mb-4" />
        <p class="text-slate-600 dark:text-slate-400">{{ emptyMessage || 'No data found' }}</p>
      </div>

      <!-- Data Rows -->
      <div
        v-for="(item, index) in data"
        v-else
        :key="getItemKey(item, index)"
        class="px-6 py-4 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer"
        :class="{ 'bg-blue-50 dark:bg-blue-900/30 border-l-4 border-blue-500': isSelected(item) }"
        @click="$emit('row-click', item)"
      >
        <div class="flex items-center justify-between">
          <div class="flex items-center space-x-4">
            <!-- Row Select -->
            <input
              v-if="selectable"
              type="checkbox"
              :checked="isSelected(item)"
              class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-2 focus:ring-blue-500/20"
              @click.stop
              @change="$emit('toggle-select', item)"
            />

            <!-- Row Content -->
            <div class="flex items-center space-x-8">
              <div v-for="column in columns" :key="column.key" class="text-sm" :class="column.width || 'min-w-0'">
                <slot :name="`cell-${column.key}`" :item="item" :value="getNestedValue(item, column.key)">
                  <span
                    v-if="column.key === 'status'"
                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium"
                    :class="getStatusClass(getNestedValue(item, column.key))"
                  >
                    {{ getNestedValue(item, column.key) }}
                  </span>
                  <span v-else-if="column.type === 'date'" class="text-slate-600 dark:text-slate-400">
                    {{ formatDate(getNestedValue(item, column.key)) }}
                  </span>
                  <span
                    v-else
                    class="text-slate-900 dark:text-slate-100 font-medium"
                    :class="{ 'text-slate-600 dark:text-slate-400 font-normal': column.secondary }"
                  >
                    {{ getNestedValue(item, column.key) }}
                  </span>
                </slot>
              </div>
            </div>
          </div>

          <!-- Row Actions -->
          <div v-if="rowActions.length" class="flex items-center space-x-1">
            <button
              v-for="action in rowActions"
              :key="action.key"
              class="p-2 hover:bg-slate-100 dark:hover:bg-slate-600 rounded-lg transition-colors"
              :title="action.label"
              @click.stop="$emit('row-action', action.key, item)"
            >
              <Icon :name="action.icon" class="w-4 h-4 text-slate-600 dark:text-slate-400" />
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="pagination && !loading" class="px-6 py-4 border-t border-slate-200/60 dark:border-slate-700/60">
      <div class="flex items-center justify-between">
        <p class="text-sm text-slate-600 dark:text-slate-400">
          Showing {{ pagination.from }} to {{ pagination.to }} of {{ pagination.total }} results
        </p>

        <div class="flex items-center space-x-2">
          <button
            :disabled="pagination.current_page === 1"
            class="p-2 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
            @click="$emit('page-change', pagination.current_page - 1)"
          >
            <Icon name="i-lucide-chevron-left" class="w-4 h-4 text-slate-600 dark:text-slate-400" />
          </button>

          <span class="px-3 py-1 text-sm font-medium text-slate-900 dark:text-slate-100">
            {{ pagination.current_page }} of {{ pagination.last_page }}
          </span>

          <button
            :disabled="pagination.current_page === pagination.last_page"
            class="p-2 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
            @click="$emit('page-change', pagination.current_page + 1)"
          >
            <Icon name="i-lucide-chevron-right" class="w-4 h-4 text-slate-600 dark:text-slate-400" />
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { format } from 'date-fns';

interface Column {
  key: string;
  label: string;
  sortable?: boolean;
  type?: 'text' | 'date' | 'status';
  width?: string;
  secondary?: boolean;
}

interface Action {
  key: string;
  label: string;
  icon: string;
  color?: string;
}

interface Pagination {
  current_page: number;
  last_page: number;
  from: number;
  to: number;
  total: number;
}

interface Props {
  data: Record<string, unknown>[];
  columns: Column[];
  loading?: boolean;
  selectable?: boolean;
  selectedItems?: Record<string, unknown>[];
  allSelected?: boolean;
  selectedCount?: number;
  sortField?: string;
  sortOrder?: 'asc' | 'desc';
  pagination?: Pagination;
  bulkActions?: Action[];
  rowActions?: Action[];
  emptyMessage?: string;
  keyField?: string;
}

const props = withDefaults(defineProps<Props>(), {
  loading: false,
  selectable: false,
  selectedItems: () => [],
  selectedCount: 0,
  sortField: undefined,
  sortOrder: undefined,
  pagination: undefined,
  bulkActions: () => [],
  rowActions: () => [],
  emptyMessage: undefined,
  keyField: 'id',
});

defineEmits<{
  'select-all': [selected: boolean];
  'toggle-select': [item: Record<string, unknown>];
  sort: [field: string];
  'bulk-action': [action: string];
  'row-action': [action: string, item: Record<string, unknown>];
  'row-click': [item: Record<string, unknown>];
  'page-change': [page: number];
}>();

const getItemKey = (item: Record<string, unknown>, index: number) => {
  return item[props.keyField] || index;
};

const isSelected = (item: Record<string, unknown>) => {
  return props.selectedItems.some((selected) => selected[props.keyField] === item[props.keyField]);
};

const getNestedValue = (obj: Record<string, unknown>, path: string): unknown => {
  return path.split('.').reduce<unknown>((o, p) => (o as Record<string, unknown>)?.[p], obj);
};

const formatDate = (dateString: string) => {
  if (!dateString) return '';
  try {
    return format(new Date(dateString), 'MMM dd, yyyy');
  } catch {
    return dateString;
  }
};

const getStatusClass = (status: string) => {
  const statusClasses: Record<string, string> = {
    active: 'bg-green-100 text-green-800',
    inactive: 'bg-gray-100 text-gray-800',
    pending: 'bg-yellow-100 text-yellow-800',
    suspended: 'bg-red-100 text-red-800',
  };
  return statusClasses[status?.toLowerCase()] || 'bg-gray-100 text-gray-800';
};
</script>
