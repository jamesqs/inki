<template>
  <div class="space-y-4">
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2"> Kategóriák </label>
      <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Hagyd üresen az összes kategória megjelenítéséhez</p>
      <textarea
        v-model="categoriesText"
        rows="3"
        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-white font-mono text-xs"
        placeholder="Kategória ID-k soronként (pl: 1, 2, 3) vagy hagyd üresen"
      ></textarea>
      <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
        Írj egy kategória ID-t minden sorba, vagy írj "all"-t az összes megjelenítéséhez
      </p>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  modelValue: {
    type: Object,
    default: () => ({ categories: [] }),
  },
});

const emit = defineEmits(['update:modelValue']);

const categoriesText = computed({
  get() {
    const cats = props.modelValue?.categories || [];
    if (cats.length === 0 || cats[0] === 'all') return 'all';
    return cats.join('\n');
  },
  set(value) {
    const trimmed = value.trim();
    if (!trimmed || trimmed === 'all') {
      emit('update:modelValue', { categories: ['all'] });
    } else {
      const categories = trimmed
        .split('\n')
        .map((c) => c.trim())
        .filter((c) => c);
      emit('update:modelValue', { categories });
    }
  },
});
</script>
