<template>
  <div class="space-y-5">
    <div>
      <label class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide"> Főcím </label>
      <input
        v-model="localSettings.title"
        type="text"
        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
        placeholder="Add fel ingatlanodat ingyen!"
      />
    </div>

    <div>
      <label class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide"> Alcím </label>
      <textarea
        v-model="localSettings.subtitle"
        rows="2"
        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"
        placeholder="Kezdj el hirdetni még ma"
      ></textarea>
    </div>

    <div>
      <label class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide"> Gomb szövege </label>
      <input
        v-model="localSettings.buttonText"
        type="text"
        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
        placeholder="Hirdetés feladása"
      />
    </div>

    <div>
      <label class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide"> Gomb link </label>
      <input
        v-model="localSettings.buttonLink"
        type="text"
        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
        placeholder="/property/sell"
      />
    </div>

    <div>
      <label class="block text-xs font-medium text-gray-500 mb-2 uppercase tracking-wide"> Háttérszín </label>
      <div class="flex gap-3">
        <input
          v-model="localSettings.backgroundColor"
          type="color"
          class="h-11 w-20 border border-gray-300 rounded-lg cursor-pointer"
        />
        <input
          v-model="localSettings.backgroundColor"
          type="text"
          class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all font-mono"
          placeholder="#3B82F6"
        />
      </div>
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
      buttonText: '',
      buttonLink: '',
      backgroundColor: '#3B82F6',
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
