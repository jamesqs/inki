<template>
  <div :class="containerClass">
    <div v-if="showPageSize" class="flex items-center gap-2">
      <span class="text-sm text-gray-600">Show</span>
      <select
        :value="pageSize"
        class="border rounded px-2 py-1 text-sm"
        @change="$emit('update:pageSize', parseInt(($event.target as HTMLSelectElement).value))"
      >
        <option v-for="size in pageSizes" :key="size" :value="size">
          {{ size }}
        </option>
      </select>
      <span class="text-sm text-gray-600">per page</span>
    </div>

    <div v-if="showInfo" class="text-sm text-gray-600">Showing {{ startItem }} to {{ endItem }} of {{ total }}</div>

    <div class="flex items-center gap-1">
      <button :disabled="currentPage === 1" :class="buttonClass" class="px-2" @click="goToPage(1)">«</button>

      <button :disabled="currentPage === 1" :class="buttonClass" @click="goToPage(currentPage - 1)">‹</button>

      <template v-for="page in visiblePages" :key="page">
        <span v-if="page === '...'" class="px-3 py-1 text-gray-400">...</span>
        <button
          v-else
          :class="[buttonClass, currentPage === page ? activeClass : '']"
          @click="goToPage(page as number)"
        >
          {{ page }}
        </button>
      </template>

      <button :disabled="currentPage === totalPages" :class="buttonClass" @click="goToPage(currentPage + 1)">›</button>

      <button :disabled="currentPage === totalPages" :class="buttonClass" class="px-2" @click="goToPage(totalPages)">
        »
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';

interface Props {
  currentPage?: number;
  totalPages?: number;
  pageSize?: number;
  total?: number;
  pageSizes?: number[];
  maxVisible?: number;
  showPageSize?: boolean;
  showInfo?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
  currentPage: 1,
  totalPages: 1,
  pageSize: 10,
  total: 0,
  pageSizes: () => [10, 25, 50, 100],
  maxVisible: 7,
  showPageSize: true,
  showInfo: true,
});

const emit = defineEmits<{
  'update:currentPage': [value: number];
  'update:pageSize': [value: number];
}>();

const containerClass = computed(() => 'flex items-center justify-between gap-4 flex-wrap');

const buttonClass = computed(
  () => 'px-3 py-1 border rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors',
);

const activeClass = computed(() => 'bg-blue-600 text-white hover:bg-blue-700 border-blue-600');

const startItem = computed(() => {
  return (props.currentPage - 1) * props.pageSize + 1;
});

const endItem = computed(() => {
  return Math.min(props.currentPage * props.pageSize, props.total);
});

const visiblePages = computed(() => {
  const pages: (number | string)[] = [];
  const { currentPage, totalPages, maxVisible } = props;

  if (totalPages <= maxVisible) {
    for (let i = 1; i <= totalPages; i++) {
      pages.push(i);
    }
    return pages;
  }

  const half = Math.floor(maxVisible / 2);
  let start = currentPage - half;
  let end = currentPage + half;

  if (start < 1) {
    end += 1 - start;
    start = 1;
  }

  if (end > totalPages) {
    start -= end - totalPages;
    end = totalPages;
  }

  if (start > 1) {
    pages.push(1);
    if (start > 2) pages.push('...');
  }

  for (let i = start; i <= end; i++) {
    pages.push(i);
  }

  if (end < totalPages) {
    if (end < totalPages - 1) pages.push('...');
    pages.push(totalPages);
  }

  return pages;
});

const goToPage = (page: number) => {
  if (page >= 1 && page <= props.totalPages) {
    emit('update:currentPage', page);
  }
};
</script>
