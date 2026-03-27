<template>
  <div class="space-y-5">
    <div>
      <label class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide">
        Megjelenítendő ingatlanok száma
      </label>
      <input
        v-model.number="localSettings.count"
        type="number"
        min="1"
        max="20"
        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
        placeholder="6"
      />
    </div>

    <div>
      <label class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide"> Ingatlan típus </label>
      <select
        v-model="localSettings.type"
        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
      >
        <option value="random">Véletlenszerű</option>
        <option value="latest">Legfrissebb</option>
        <option value="homepage">Főoldali kiemelés</option>
        <option value="central">Központi ingatlan</option>
      </select>
      <p class="text-xs text-gray-500 mt-2">
        A "Főoldali kiemelés" és "Központi ingatlan" a kiemelési típusokat használja
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  modelValue: {
    type: Object,
    default: () => ({ count: 6, type: 'random' }),
  },
});

const emit = defineEmits(['update:modelValue']);

const localSettings = ref({ ...props.modelValue });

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
    localSettings.value = { ...newVal };
  },
  { deep: true },
);
</script>
