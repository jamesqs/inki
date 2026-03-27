<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between mb-2">
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Lépések </label>
      <button
        class="px-2 py-1 text-xs bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors"
        @click="addStep"
      >
        + Új lépés
      </button>
    </div>

    <div
      v-for="(step, index) in localSettings.steps"
      :key="index"
      class="border border-gray-200 dark:border-gray-700 rounded-lg p-3 space-y-2"
    >
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Lépés {{ index + 1 }}</span>
        <button class="text-red-500 hover:text-red-600 transition-colors" title="Törlés" @click="removeStep(index)">
          <Icon name="i-lucide-trash-2" class="w-4 h-4" />
        </button>
      </div>

      <div>
        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">Cím</label>
        <input
          v-model="step.title"
          type="text"
          class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
          placeholder="1. Regisztráció"
        />
      </div>

      <div>
        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">Leírás</label>
        <textarea
          v-model="step.description"
          rows="2"
          class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
          placeholder="Hozd létre a fiókodat"
        ></textarea>
      </div>

      <div>
        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">Ikon</label>
        <select
          v-model="step.icon"
          class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
        >
          <option value="user-plus">Regisztráció</option>
          <option value="home">Otthon</option>
          <option value="search">Keresés</option>
          <option value="check-circle">Pipa</option>
          <option value="star">Csillag</option>
          <option value="zap">Villám</option>
          <option value="heart">Szív</option>
        </select>
      </div>
    </div>

    <p
      v-if="!localSettings.steps || localSettings.steps.length === 0"
      class="text-xs text-gray-500 dark:text-gray-400 text-center py-4"
    >
      Nincs még lépés. Kattints a "+ Új lépés" gombra!
    </p>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  modelValue: {
    type: Object,
    default: () => ({ steps: [] }),
  },
});

const emit = defineEmits(['update:modelValue']);

const localSettings = ref({
  steps: props.modelValue?.steps || [],
});

const addStep = () => {
  localSettings.value.steps.push({
    title: '',
    description: '',
    icon: 'check-circle',
  });
};

const removeStep = (index) => {
  localSettings.value.steps.splice(index, 1);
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
      steps: newVal?.steps || [],
    };
  },
  { deep: true },
);
</script>
