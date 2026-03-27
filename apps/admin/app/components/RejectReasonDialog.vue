<template>
  <UModal v-model="isOpen" :ui="{ width: 'max-w-lg' }">
    <div class="p-6">
      <!-- Header -->
      <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900 mb-2">Ingatlan elutasítása</h2>
        <p v-if="estate" class="text-gray-600">{{ estate.name }}</p>
      </div>

      <!-- Suggested Reasons -->
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-2"> Gyakori okok: </label>
        <div class="space-y-2">
          <button
            v-for="suggestion in suggestionReasons"
            :key="suggestion"
            type="button"
            class="w-full text-left px-3 py-2 text-sm border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition-colors text-gray-900"
            :class="{ 'bg-blue-50 border-blue-300': reason === suggestion }"
            @click="reason = suggestion"
          >
            {{ suggestion }}
          </button>
        </div>
      </div>

      <!-- Reason Textarea -->
      <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Elutasítás oka <span class="text-red-500">*</span>
        </label>
        <textarea
          v-model="reason"
          rows="4"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
          :class="{ 'border-red-300 focus:ring-red-500': error }"
          placeholder="Kérlek, add meg az elutasítás okát (minimum 10 karakter)..."
        />
        <p v-if="error" class="text-sm text-red-600 mt-1">{{ error }}</p>
        <p v-else class="text-sm text-gray-500 mt-1">{{ reason.length }} / 10 karakter minimum</p>
      </div>

      <!-- Actions -->
      <div class="flex gap-3">
        <UButton variant="outline" class="flex-1" @click="close"> Mégse </UButton>
        <UButton variant="error" class="flex-1" :disabled="isSubmitting" @click="handleReject">
          <Icon v-if="isSubmitting" name="i-lucide-loader-2" class="w-4 h-4 mr-2 animate-spin" />
          <Icon v-else name="i-lucide-x-circle" class="w-4 h-4 mr-2" />
          {{ isSubmitting ? 'Elutasítás...' : 'Elutasítás' }}
        </UButton>
      </div>
    </div>
  </UModal>
</template>

<script setup lang="ts">
import type { Estate } from '~/types/estate';

interface Props {
  modelValue: boolean;
  estate: Estate | null;
}

const props = defineProps<Props>();

const emit = defineEmits<{
  'update:modelValue': [value: boolean];
  reject: [estate: Estate, reason: string];
}>();

// State
const reason = ref('');
const error = ref('');
const isSubmitting = ref(false);

// Suggested reasons
const suggestionReasons = [
  'Nem megfelelő vagy félrevezető képek',
  'Sértő vagy helytelenül megfogalmazott tartalom',
  'Hiányos vagy pontatlan információk',
  'Valós ingatlannak nem megfelelő hirdetés',
];

// Computed
const isOpen = computed({
  get: () => props.modelValue,
  set: (value) => emit('update:modelValue', value),
});

// Validate and submit
const handleReject = () => {
  error.value = '';

  // Validation
  if (!reason.value || reason.value.trim().length < 10) {
    error.value = 'Az elutasítás okának legalább 10 karakternek kell lennie';
    return;
  }

  if (!props.estate) {
    error.value = 'Hiba: Nincs kiválasztott ingatlan';
    return;
  }

  // Emit reject event
  isSubmitting.value = true;
  emit('reject', props.estate, reason.value.trim());
};

// Close dialog
const close = () => {
  isOpen.value = false;
  // Reset form after a short delay
  setTimeout(() => {
    reason.value = '';
    error.value = '';
    isSubmitting.value = false;
  }, 300);
};

// Reset form when dialog opens
watch(isOpen, (newVal) => {
  if (newVal) {
    reason.value = '';
    error.value = '';
    isSubmitting.value = false;
  }
});

// Expose close method for parent component
defineExpose({
  close,
  reset: () => {
    isSubmitting.value = false;
  },
});
</script>
