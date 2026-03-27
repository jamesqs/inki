<template>
  <div class="space-y-6">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 bg-green-50 dark:bg-green-900/30 rounded-xl flex items-center justify-center">
        <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
          />
        </svg>
      </div>
      <div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $t('properties.tabs.images') }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $t('properties.tabs.images_desc') }}</p>
      </div>
    </div>

    <PropertyPhotoUploader
      :model-value="modelValue"
      @update:model-value="emit('update:modelValue', $event)"
      @upload="emit('upload', $event)"
      @reorder="emit('reorder', $event)"
      @edit="emit('edit', $event)"
      @delete="emit('delete', $event)"
    />
  </div>
</template>

<script setup lang="ts">
const _props = defineProps<{
  modelValue: File[];
}>();

const emit = defineEmits<{
  'update:modelValue': [files: File[]];
  upload: [files: File[]];
  reorder: [files: File[]];
  edit: [index: number, file: File];
  delete: [index: number];
}>();
</script>
