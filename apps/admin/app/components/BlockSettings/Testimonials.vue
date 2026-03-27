<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between mb-2">
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Vélemények </label>
      <button
        class="px-2 py-1 text-xs bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors"
        @click="addTestimonial"
      >
        + Új vélemény
      </button>
    </div>

    <div
      v-for="(testimonial, index) in localSettings.testimonials"
      :key="index"
      class="border border-gray-200 dark:border-gray-700 rounded-lg p-3 space-y-2"
    >
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Vélemény {{ index + 1 }}</span>
        <button
          class="text-red-500 hover:text-red-600 transition-colors"
          title="Törlés"
          @click="removeTestimonial(index)"
        >
          <Icon name="i-lucide-trash-2" class="w-4 h-4" />
        </button>
      </div>

      <div>
        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">Név</label>
        <input
          v-model="testimonial.name"
          type="text"
          class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
          placeholder="Kiss János"
        />
      </div>

      <div>
        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">Vélemény szövege</label>
        <textarea
          v-model="testimonial.text"
          rows="3"
          class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
          placeholder="Nagyon elégedett vagyok a szolgáltatással..."
        ></textarea>
      </div>

      <div>
        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">Avatar URL (opcionális)</label>
        <input
          v-model="testimonial.avatar"
          type="text"
          class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
          placeholder="https://..."
        />
      </div>

      <div>
        <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">Értékelés (1-5)</label>
        <input
          v-model.number="testimonial.rating"
          type="number"
          min="1"
          max="5"
          class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
          placeholder="5"
        />
      </div>
    </div>

    <p
      v-if="!localSettings.testimonials || localSettings.testimonials.length === 0"
      class="text-xs text-gray-500 dark:text-gray-400 text-center py-4"
    >
      Nincs még vélemény. Kattints a "+ Új vélemény" gombra!
    </p>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  modelValue: {
    type: Object,
    default: () => ({ testimonials: [] }),
  },
});

const emit = defineEmits(['update:modelValue']);

const localSettings = ref({
  testimonials: props.modelValue?.testimonials || [],
});

const addTestimonial = () => {
  localSettings.value.testimonials.push({
    name: '',
    text: '',
    avatar: '',
    rating: 5,
  });
};

const removeTestimonial = (index) => {
  localSettings.value.testimonials.splice(index, 1);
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
      testimonials: newVal?.testimonials || [],
    };
  },
  { deep: true },
);
</script>
