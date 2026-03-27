<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between mb-3">
      <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide"> Statisztikák </label>
      <button
        class="px-3 py-1.5 text-xs bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors font-medium shadow-sm"
        @click="addStat"
      >
        + Új statisztika
      </button>
    </div>

    <div
      v-for="(stat, index) in localSettings.stats"
      :key="index"
      class="border border-gray-200 rounded-xl p-4 space-y-3 bg-gray-50"
    >
      <div class="flex items-center justify-between mb-1">
        <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Statisztika {{ index + 1 }}</span>
        <button
          class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
          title="Törlés"
          @click="removeStat(index)"
        >
          <Icon name="i-lucide-trash-2" class="w-4 h-4" />
        </button>
      </div>

      <div>
        <label class="block text-xs text-gray-600 mb-1.5">Érték</label>
        <input
          v-model="stat.value"
          type="text"
          class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
          placeholder="5000+"
        />
      </div>

      <div>
        <label class="block text-xs text-gray-600 mb-1.5">Címke</label>
        <input
          v-model="stat.label"
          type="text"
          class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
          placeholder="Ingatlan"
        />
      </div>

      <div>
        <label class="block text-xs text-gray-600 mb-1.5">Ikon</label>
        <select
          v-model="stat.icon"
          class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
        >
          <option value="building">Épület</option>
          <option value="check-circle">Pipa</option>
          <option value="users">Felhasználók</option>
          <option value="map-pin">Térkép pin</option>
          <option value="home">Otthon</option>
          <option value="star">Csillag</option>
          <option value="heart">Szív</option>
        </select>
      </div>
    </div>

    <p
      v-if="!localSettings.stats || localSettings.stats.length === 0"
      class="text-xs text-gray-500 text-center py-8 bg-gray-50 rounded-lg"
    >
      Nincs még statisztika. Kattints a "+ Új statisztika" gombra!
    </p>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  modelValue: {
    type: Object,
    default: () => ({ stats: [] }),
  },
});

const emit = defineEmits(['update:modelValue']);

const localSettings = ref({
  stats: props.modelValue?.stats || [],
});

const addStat = () => {
  localSettings.value.stats.push({
    value: '',
    label: '',
    icon: 'building',
  });
};

const removeStat = (index) => {
  localSettings.value.stats.splice(index, 1);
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
      stats: newVal?.stats || [],
    };
  },
  { deep: true },
);
</script>
