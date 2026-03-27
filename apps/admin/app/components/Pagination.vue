<template>
  <nav v-if="meta && meta.last_page > 1" class="flex items-center justify-center space-x-1">
    <!-- Previous Button -->
    <button
      :disabled="!links.prev"
      class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
      @click="changePage(meta.current_page - 1)"
    >
      <Icon name="i-lucide-chevron-left" class="w-4 h-4" />
    </button>

    <!-- First Page -->
    <button
      v-if="meta.current_page > 3"
      class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
      @click="changePage(1)"
    >
      1
    </button>

    <!-- Ellipsis -->
    <span v-if="meta.current_page > 4" class="px-3 py-2 text-sm font-medium text-gray-500 dark:text-gray-400">
      ...
    </span>

    <!-- Page Numbers -->
    <button
      v-for="page in visiblePages"
      :key="page"
      :class="[
        'px-3 py-2 text-sm font-medium rounded-md border',
        page === meta.current_page
          ? 'bg-blue-600 text-white border-blue-600 hover:bg-blue-700'
          : 'text-gray-500 bg-white border-gray-300 hover:bg-gray-50 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200',
      ]"
      @click="changePage(page)"
    >
      {{ page }}
    </button>

    <!-- Ellipsis -->
    <span
      v-if="meta.current_page < meta.last_page - 3"
      class="px-3 py-2 text-sm font-medium text-gray-500 dark:text-gray-400"
    >
      ...
    </span>

    <!-- Last Page -->
    <button
      v-if="meta.current_page < meta.last_page - 2"
      class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
      @click="changePage(meta.last_page)"
    >
      {{ meta.last_page }}
    </button>

    <!-- Next Button -->
    <button
      :disabled="!links.next"
      class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700 disabled:opacity-50 disabled:cursor-not-allowed dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200"
      @click="changePage(meta.current_page + 1)"
    >
      <Icon name="i-lucide-chevron-right" class="w-4 h-4" />
    </button>
  </nav>

  <!-- Pagination Info -->
  <div v-if="meta" class="text-center mt-4 text-sm text-gray-600 dark:text-gray-400">
    {{ $t('showing') }} {{ meta.from }} {{ $t('to') }} {{ meta.to }} {{ $t('of') }} {{ meta.total }} {{ $t('results') }}
  </div>
</template>

<script setup lang="ts">
interface PaginationMeta {
  current_page: number;
  from: number;
  last_page: number;
  per_page: number;
  to: number;
  total: number;
}

interface PaginationLinks {
  first: string;
  last: string;
  prev: string | null;
  next: string | null;
}

interface Props {
  meta: PaginationMeta | null;
  links: PaginationLinks | null;
}

interface Emits {
  (e: 'page-change', page: number): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

// Calculate visible page numbers around current page
const visiblePages = computed(() => {
  if (!props.meta) return [];

  const current = props.meta.current_page;
  const last = props.meta.last_page;
  const pages: number[] = [];

  // Show 2 pages before and after current page
  const start = Math.max(1, current - 2);
  const end = Math.min(last, current + 2);

  for (let i = start; i <= end; i++) {
    pages.push(i);
  }

  return pages;
});

const changePage = (page: number) => {
  if (page >= 1 && page <= (props.meta?.last_page || 1) && page !== props.meta?.current_page) {
    emit('page-change', page);
  }
};
</script>
