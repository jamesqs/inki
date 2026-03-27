<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between mb-2">
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Kiemelt Helyszínek </label>
      <button
        class="px-2 py-1 text-xs bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors"
        @click="addLocation"
      >
        + Új helyszín
      </button>
    </div>

    <div
      v-for="(location, index) in localSettings.locations"
      :key="index"
      class="border border-gray-200 dark:border-gray-700 rounded-lg p-3 space-y-2"
    >
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Helyszín {{ index + 1 }}</span>
        <button class="text-red-500 hover:text-red-600 transition-colors" title="Törlés" @click="removeLocation(index)">
          <Icon name="i-lucide-trash-2" class="w-4 h-4" />
        </button>
      </div>

      <div>
        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">Helyszín neve</label>
        <input
          v-model="location.name"
          type="text"
          class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
          placeholder="Budapest"
        />
      </div>

      <div>
        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">Kép URL (opcionális)</label>
        <input
          v-model="location.image"
          type="text"
          class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
          placeholder="https://..."
        />
      </div>

      <div>
        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">Ingatlanok száma (opcionális)</label>
        <input
          v-model.number="location.propertyCount"
          type="number"
          min="0"
          class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
          placeholder="152"
        />
      </div>
    </div>

    <p
      v-if="!localSettings.locations || localSettings.locations.length === 0"
      class="text-xs text-gray-500 dark:text-gray-400 text-center py-4"
    >
      Nincs még helyszín. Kattints a "+ Új helyszín" gombra!
    </p>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  modelValue: {
    type: Object,
    default: () => ({ locations: [] }),
  },
});

const emit = defineEmits(['update:modelValue']);

const localSettings = ref({
  locations: props.modelValue?.locations || [],
});

const addLocation = () => {
  localSettings.value.locations.push({
    name: '',
    image: '',
    propertyCount: 0,
  });
};

const removeLocation = (index) => {
  localSettings.value.locations.splice(index, 1);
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
      locations: newVal?.locations || [],
    };
  },
  { deep: true },
);
</script>
