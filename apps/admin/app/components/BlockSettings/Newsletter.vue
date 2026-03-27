<template>
  <div class="space-y-5">
    <div>
      <label class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide"> Cím </label>
      <input
        v-model="localSettings.title"
        type="text"
        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
        placeholder="Iratkozz fel hírlevelünkre"
      />
    </div>

    <div>
      <label class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide"> Alcím </label>
      <textarea
        v-model="localSettings.subtitle"
        rows="2"
        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"
        placeholder="Értesülj elsőként az új ingatlanokról"
      ></textarea>
    </div>

    <div>
      <label class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide"> Input placeholder </label>
      <input
        v-model="localSettings.placeholder"
        type="text"
        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
        placeholder="Email címed"
      />
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  modelValue: {
    type: Object,
    default: () => ({
      title: '',
      subtitle: '',
      placeholder: 'Email címed',
    }),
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
