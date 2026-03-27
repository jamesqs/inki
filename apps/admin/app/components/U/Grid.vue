<template>
  <div :class="containerClass">
    <div v-if="showFilter && $slots.filters" class="mb-4">
      <slot name="filters"></slot>
    </div>

    <div :class="gridClass">
      <div
        v-for="(item, index) in paginatedData"
        :key="getItemKey(item, index)"
        :class="itemClass"
        @click="$emit('item-click', item)"
      >
        <slot name="item" :item="item" :index="index"></slot>
      </div>
    </div>

    <div v-if="paginatedData.length === 0" class="text-center py-8 text-gray-500">
      {{ emptyText }}
    </div>

    <div v-if="showPagination && totalPages > 1" class="mt-6">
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

interface Props {
  data?: Record<string, unknown>[];
  columns?: 1 | 2 | 3 | 4 | 5 | 6 | 'auto';
  gap?: 'none' | 'sm' | 'md' | 'lg' | 'xl';
  sortBy?: string;
  sortOrder?: 'asc' | 'desc';
  currentPage?: number;
  pageSize?: number;
  showPagination?: boolean;
  showFilter?: boolean;
  emptyText?: string;
  itemKey?: string;
  responsive?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
  data: () => [],
  columns: 3,
  gap: 'md',
  sortBy: undefined,
  sortOrder: 'asc',
  currentPage: 1,
  pageSize: 12,
  showPagination: true,
  showFilter: false,
  emptyText: 'No items to display',
  itemKey: 'id',
  responsive: true,
});

const emit = defineEmits<{
  'update:sortBy': [value: string];
  'update:sortOrder': [value: 'asc' | 'desc'];
  'update:currentPage': [value: number];
  'update:pageSize': [value: number];
  'item-click': [item: Record<string, unknown>];
}>();

const sortByModel = ref(props.sortBy || '');
const sortOrderModel = ref(props.sortOrder);
const currentPageModel = ref(props.currentPage);
const pageSizeModel = ref(props.pageSize);

const containerClass = computed(() => 'w-full');

const gridClass = computed(() => {
  const base = 'grid';

  const gaps = {
    none: 'gap-0',
    sm: 'gap-2',
    md: 'gap-4',
    lg: 'gap-6',
    xl: 'gap-8',
  };

  let columnClass = '';
  if (props.columns === 'auto') {
    columnClass = 'grid-cols-auto-fit';
  } else if (props.responsive) {
    const colMap = {
      1: 'grid-cols-1',
      2: 'grid-cols-1 md:grid-cols-2',
      3: 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3',
      4: 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4',
      5: 'grid-cols-2 md:grid-cols-3 lg:grid-cols-5',
      6: 'grid-cols-2 md:grid-cols-3 lg:grid-cols-6',
    };
    columnClass = colMap[props.columns];
  } else {
    columnClass = `grid-cols-${props.columns}`;
  }

  return `${base} ${columnClass} ${gaps[props.gap]}`;
});

const itemClass = computed(() => 'cursor-pointer');

const getValue = (item: Record<string, unknown>, key: string): unknown => {
  return key.split('.').reduce<unknown>((obj, k) => (obj as Record<string, unknown>)?.[k], item) ?? '';
};

const getItemKey = (item: Record<string, unknown>, index: number) => {
  return getValue(item, props.itemKey) || index;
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

const handlePageSizeChange = (newSize: number) => {
  pageSizeModel.value = newSize;
  currentPageModel.value = 1;
  emit('update:pageSize', newSize);
  emit('update:currentPage', 1);
};
</script>
