<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between mb-2">
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Bizalmi Jelvények </label>
      <button
        class="px-2 py-1 text-xs bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors"
        @click="addBadge"
      >
        + Új jelvény
      </button>
    </div>

    <div
      v-for="(badge, index) in localSettings.badges"
      :key="index"
      class="border border-gray-200 dark:border-gray-700 rounded-lg p-3 space-y-2"
    >
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Jelvény {{ index + 1 }}</span>
        <button class="text-red-500 hover:text-red-600 transition-colors" title="Törlés" @click="removeBadge(index)">
          <Icon name="i-lucide-trash-2" class="w-4 h-4" />
        </button>
      </div>

      <div>
        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">Cím</label>
        <input
          v-model="badge.title"
          type="text"
          class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
          placeholder="Megbízható"
        />
      </div>

      <div>
        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">Ikon</label>
        <select
          v-model="badge.icon"
          class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
        >
          <option value="shield-check">Pajzs pipa</option>
          <option value="lock">Lakat</option>
          <option value="zap">Villám</option>
          <option value="star">Csillag</option>
          <option value="award">Díj</option>
          <option value="check-circle">Pipa kör</option>
          <option value="verified">Ellenőrzött</option>
        </select>
      </div>
    </div>

    <p
      v-if="!localSettings.badges || localSettings.badges.length === 0"
      class="text-xs text-gray-500 dark:text-gray-400 text-center py-4"
    >
      Nincs még jelvény. Kattints a "+ Új jelvény" gombra!
    </p>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  modelValue: {
    type: Object,
    default: () => ({ badges: [] }),
  },
});

const emit = defineEmits(['update:modelValue']);

const localSettings = ref({
  badges: props.modelValue?.badges || [],
});

const addBadge = () => {
  localSettings.value.badges.push({
    title: '',
    icon: 'shield-check',
  });
};

const removeBadge = (index) => {
  localSettings.value.badges.splice(index, 1);
};

watch(
  localSettings,
  (newVal) => {
    emit('update:modelValue', newVal);
  },
  { deep: true },
);

watch(
  () => props.modelValue,
  (newVal) => {
    localSettings.value = {
      badges: newVal?.badges || [],
    };
  },
  { deep: true },
);
</script>
