<template>
  <div :class="containerClass">
    <div v-if="showFilter && $slots.filters" class="mb-4">
      <slot name="filters"></slot>
    </div>

    <div :class="wrapperClass">
      <table :class="tableClass">
        <thead :class="headClass">
          <tr>
            <th
              v-for="column in columns"
              :key="column.key"
              :class="getHeaderClass(column)"
              @click="column.sortable ? toggleSort(column.key) : null"
            >
              <div class="flex items-center gap-2">
                <span>{{ column.label }}</span>
                <span v-if="column.sortable && sortBy === column.key" class="text-xs">
                  {{ sortOrder === 'asc' ? '↑' : '↓' }}
                </span>
              </div>
            </th>
          </tr>
        </thead>
        <tbody :class="bodyClass">
          <tr
            v-for="(row, index) in paginatedData"
            :key="getRowKey(row, index)"
            :class="getRowClass(row, index)"
            @click="$emit('row-click', row)"
          >
            <td v-for="column in columns" :key="column.key" :class="getCellClass(column)">
              <slot
                v-if="$slots[`cell-${column.key}`]"
                :name="`cell-${column.key}`"
                :row="row"
                :value="getValue(row, column.key)"
              ></slot>
              <span v-else class="text-black">{{ getValue(row, column.key) }}</span>
            </td>
          </tr>
          <tr v-if="paginatedData.length === 0">
            <td :colspan="columns.length" class="text-center py-8 text-gray-500">
              {{ emptyText }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="showPagination && totalPages > 1" class="mt-4">
      <UPagination
        v-model:current-page="currentPageModel"
        :total-pages="totalPages"
        :page-size="pageSizeModel"
        :total="sortedData.length"
        @update:page-size="handlePageSizeChange"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue';

interface Column {
  key: string;
  label: string;
  sortable?: boolean;
  width?: string;
  align?: 'left' | 'center' | 'right';
}

interface Props {
  data?: Record<string, unknown>[];
  columns?: Column[];
  sortBy?: string;
  sortOrder?: 'asc' | 'desc';
  currentPage?: number;
  pageSize?: number;
  showPagination?: boolean;
  showFilter?: boolean;
  striped?: boolean;
  hoverable?: boolean;
  bordered?: boolean;
  dense?: boolean;
  emptyText?: string;
  rowKey?: string;
}

const props = withDefaults(defineProps<Props>(), {
  data: () => [],
  columns: () => [],
  sortBy: undefined,
  sortOrder: 'asc',
  currentPage: 1,
  pageSize: 10,
  showPagination: true,
  showFilter: false,
  striped: false,
  hoverable: true,
  bordered: true,
  dense: false,
  emptyText: 'No data available',
  rowKey: 'id',
});

const emit = defineEmits<{
  'update:sortBy': [value: string];
  'update:sortOrder': [value: 'asc' | 'desc'];
  'update:currentPage': [value: number];
  'update:pageSize': [value: number];
  'row-click': [row: Record<string, unknown>];
}>();

const sortByModel = ref(props.sortBy || '');
const sortOrderModel = ref(props.sortOrder);
const currentPageModel = ref(props.currentPage);
const pageSizeModel = ref(props.pageSize);

const containerClass = computed(() => 'w-full');

const wrapperClass = computed(() => {
  return props.bordered ? 'border rounded-2xl overflow-hidden' : 'overflow-auto';
});

const tableClass = computed(() => 'w-full');

const headClass = computed(() => 'bg-gray-50 border-b');

const bodyClass = computed(() => '');

const getHeaderClass = (column: Column) => {
  const base = 'px-4 py-3 text-left text-sm font-semibold text-black';
  const sortable = column.sortable ? 'cursor-pointer hover:bg-gray-100' : '';
  const align = column.align === 'center' ? 'text-center' : column.align === 'right' ? 'text-right' : 'text-left';
  const width = column.width ? `w-[${column.width}]` : '';

  return `${base} ${sortable} ${align} ${width}`;
};

const getRowClass = (_row: Record<string, unknown>, index: number) => {
  const base = 'border-b last:border-b-0';
  const striped = props.striped && index % 2 === 1 ? 'bg-white' : 'bg-gray-50';
  const hoverable = props.hoverable ? 'hover:bg-gray-100 cursor-pointer' : '';
  const dense = props.dense ? 'text-sm' : '';

  return `${base} ${striped} ${hoverable} ${dense}`;
};

const getCellClass = (column: Column) => {
  const base = props.dense ? 'px-4 py-2' : 'px-4 py-3';
  const align = column.align === 'center' ? 'text-center' : column.align === 'right' ? 'text-right' : 'text-left';

  return `${base} ${align}`;
};

const getValue = (row: Record<string, unknown>, key: string): unknown => {
  return key.split('.').reduce<unknown>((obj, k) => (obj as Record<string, unknown>)?.[k], row) ?? '';
};

const getRowKey = (row: Record<string, unknown>, index: number) => {
  return getValue(row, props.rowKey) || index;
};

const sortedData = computed(() => {
  if (!sortByModel.value) return props.data;

  return [...props.data].sort((a, b) => {
    const aVal = getValue(a, sortByModel.value);
    const bVal = getValue(b, sortByModel.value);

    if (aVal === bVal) return 0;

    const comparison = aVal > bVal ? 1 : -1;
    return sortOrderModel.value === 'asc' ? comparison : -comparison;
  });
});

const totalPages = computed(() => {
  if (!props.showPagination) return 1;
  return Math.ceil(sortedData.value.length / pageSizeModel.value);
});

const paginatedData = computed(() => {
  if (!props.showPagination) return sortedData.value;

  const start = (currentPageModel.value - 1) * pageSizeModel.value;
  const end = start + pageSizeModel.value;

  return sortedData.value.slice(start, end);
});

const toggleSort = (key: string) => {
  if (sortByModel.value === key) {
    sortOrderModel.value = sortOrderModel.value === 'asc' ? 'desc' : 'asc';
    emit('update:sortOrder', sortOrderModel.value);
  } else {
    sortByModel.value = key;
    sortOrderModel.value = 'asc';
    emit('update:sortBy', key);
    emit('update:sortOrder', 'asc');
  }
};

const handlePageSizeChange = (newSize: number) => {
  pageSizeModel.value = newSize;
  currentPageModel.value = 1;
  emit('update:pageSize', newSize);
  emit('update:currentPage', 1);
};
</script>
