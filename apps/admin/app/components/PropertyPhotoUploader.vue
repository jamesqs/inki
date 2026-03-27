<template>
  <div class="space-y-6 min-w-0">
    <!-- Upload Area -->
    <div
      class="border-2 border-dashed rounded-xl p-4 sm:p-8 text-center cursor-pointer transition-all"
      :class="{
        'border-blue-400 bg-blue-50 dark:bg-blue-900/20': isDragOver,
        'border-gray-300 dark:border-gray-600 hover:border-gray-400 dark:hover:border-gray-500 bg-gray-50 dark:bg-gray-900':
          !isDragOver,
      }"
      @dragover.prevent="isDragOver = true"
      @dragleave.prevent="isDragOver = false"
      @drop.prevent="handleDrop"
      @click="triggerFileInput"
    >
      <input ref="fileInput" type="file" multiple accept="image/*" class="hidden" @change="handleFileSelect" />

      <svg
        class="w-10 h-10 sm:w-12 sm:h-12 text-gray-400 dark:text-gray-500 mx-auto mb-3 sm:mb-4"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
        />
      </svg>
      <p class="text-base sm:text-lg font-medium text-gray-700 dark:text-gray-300 mb-1 sm:mb-2">
        {{ isDragOver ? 'Engedd el a képeket' : 'Képek feltöltése' }}
      </p>
      <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400">Húzd ide a képeket vagy kattints a böngészéshez</p>
      <p class="text-xs text-gray-400 dark:text-gray-500 mt-2">JPG, PNG, WebP. Max 10MB/kép.</p>
    </div>

    <!-- Existing Photos -->
    <div v-if="existingPhotos && existingPhotos.length > 0" class="space-y-3 min-w-0">
      <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300">Meglévő képek ({{ existingPhotos.length }})</h4>
      <draggable
        v-model="sortedExistingPhotos"
        item-key="id"
        class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-3"
        handle=".drag-handle"
        ghost-class="opacity-50"
        @end="handleExistingPhotoReorder"
      >
        <template #item="{ element: photo }">
          <div
            class="relative group bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden min-w-0"
          >
            <!-- Drag Handle -->
            <div
              class="drag-handle absolute top-1 left-1 sm:top-2 sm:left-2 p-1 sm:p-1.5 bg-black/50 rounded cursor-move opacity-0 group-hover:opacity-100 transition-opacity z-10"
            >
              <svg class="w-3 h-3 sm:w-4 sm:h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
              </svg>
            </div>

            <!-- Photo Preview -->
            <div class="aspect-square bg-gray-100 dark:bg-gray-900 overflow-hidden">
              <img
                :src="photo.url"
                :alt="photo.filename"
                class="w-full h-full object-cover"
                loading="lazy"
                @error="handleImageError"
              />
            </div>

            <!-- Photo Actions -->
            <div
              class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-200 flex items-center justify-center opacity-0 group-hover:opacity-100"
            >
              <button
                type="button"
                class="p-1.5 sm:p-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors"
                @click="deleteExistingPhoto(photo.id)"
              >
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                  />
                </svg>
              </button>
            </div>

            <!-- Photo Info -->
            <div class="p-1.5 sm:p-2 bg-white dark:bg-gray-800">
              <p class="text-[10px] sm:text-xs text-gray-600 dark:text-gray-400 truncate">{{ photo.filename }}</p>
            </div>
          </div>
        </template>
      </draggable>
    </div>

    <!-- New Photos -->
    <div v-if="modelValue.length > 0" class="space-y-3 min-w-0">
      <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300">Új képek ({{ modelValue.length }})</h4>
      <draggable
        v-model="sortedPhotos"
        item-key="id"
        class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2 sm:gap-3"
        handle=".drag-handle"
        ghost-class="opacity-50"
        @end="handlePhotoReorder"
      >
        <template #item="{ element: photo, index }">
          <div
            class="relative group bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden min-w-0"
          >
            <!-- Drag Handle -->
            <div
              class="drag-handle absolute top-1 left-1 sm:top-2 sm:left-2 p-1 sm:p-1.5 bg-black/50 rounded cursor-move opacity-0 group-hover:opacity-100 transition-opacity z-10"
            >
              <svg class="w-3 h-3 sm:w-4 sm:h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
              </svg>
            </div>

            <!-- Photo Preview -->
            <div class="aspect-square bg-gray-100 dark:bg-gray-900 overflow-hidden">
              <img
                :src="photo.preview"
                :alt="photo.name"
                class="w-full h-full object-cover"
                loading="lazy"
                @error="handleImageError"
              />
            </div>

            <!-- Photo Actions -->
            <div
              class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-200 flex items-center justify-center opacity-0 group-hover:opacity-100"
            >
              <button
                type="button"
                class="p-1.5 sm:p-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors"
                @click="removePhoto(index)"
              >
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                  />
                </svg>
              </button>
            </div>

            <!-- Photo Info -->
            <div class="p-1.5 sm:p-2 bg-white dark:bg-gray-800">
              <p class="text-[10px] sm:text-xs text-gray-600 dark:text-gray-400 truncate">{{ photo.name }}</p>
              <p class="text-[10px] sm:text-xs text-gray-500 dark:text-gray-500">{{ formatFileSize(photo.size) }}</p>
            </div>
          </div>
        </template>
      </draggable>
    </div>

    <!-- Upload Status -->
    <div
      v-if="uploadStatus"
      class="p-4 rounded-lg"
      :class="{
        'bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800':
          uploadStatus.type === 'success',
        'bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800': uploadStatus.type === 'error',
        'bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800': uploadStatus.type === 'info',
      }"
    >
      <p
        class="text-sm"
        :class="{
          'text-green-700 dark:text-green-400': uploadStatus.type === 'success',
          'text-red-700 dark:text-red-400': uploadStatus.type === 'error',
          'text-blue-700 dark:text-blue-400': uploadStatus.type === 'info',
        }"
      >
        {{ uploadStatus.message }}
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onBeforeUnmount } from 'vue';
import draggable from 'vuedraggable';

interface ExistingPhoto {
  id: number;
  url: string;
  filename: string;
  order: number;
}

interface UploadStatus {
  type: 'success' | 'error' | 'info';
  message: string;
}

const props = withDefaults(
  defineProps<{
    modelValue: File[];
    existingPhotos?: ExistingPhoto[];
  }>(),
  {
    existingPhotos: () => [],
  },
);

const emit = defineEmits<{
  'update:modelValue': [files: File[]];
  upload: [files: File[]];
  reorder: [files: File[]];
  edit: [index: number, file: File];
  delete: [index: number];
  'delete-existing': [photoId: number];
  'reorder-existing': [photos: ExistingPhoto[]];
}>();

// State
const fileInput = ref<HTMLInputElement>();
const isDragOver = ref(false);
const uploadStatus = ref<UploadStatus | null>(null);
const isProcessingFiles = ref(false);

// Computed
const sortedPhotos = computed({
  get: () =>
    props.modelValue.map((file, _index) => ({
      ...file,
      id: `${file.name}-${file.lastModified}`,
      preview: URL.createObjectURL(file),
    })),
  set: (value) => {
    const files = value.map((item) => {
      return props.modelValue.find((f) => `${f.name}-${f.lastModified}` === item.id) || item;
    });
    emit('update:modelValue', files);
  },
});

const sortedExistingPhotos = computed({
  get: () => props.existingPhotos || [],
  set: (value) => {
    emit('reorder-existing', value);
  },
});

// Methods
const triggerFileInput = () => {
  fileInput.value?.click();
};

const handleFileSelect = (event: Event) => {
  const target = event.target as HTMLInputElement;
  if (target.files) {
    handleFiles(Array.from(target.files));
  }
};

const handleDrop = (event: DragEvent) => {
  isDragOver.value = false;
  if (event.dataTransfer?.files) {
    handleFiles(Array.from(event.dataTransfer.files));
  }
};

const handleFiles = async (files: File[]) => {
  // Guard against double invocation (e.g. rapid clicks or duplicate events)
  if (isProcessingFiles.value) return;
  isProcessingFiles.value = true;

  try {
    const validFiles = files.filter((file) => {
      if (!file.type.startsWith('image/')) {
        showUploadStatus('error', `${file.name} nem érvényes képfájl`);
        return false;
      }
      if (file.size > 10 * 1024 * 1024) {
        showUploadStatus('error', `${file.name} túl nagy (max 10MB)`);
        return false;
      }
      return true;
    });

    if (validFiles.length === 0) return;

    // Deduplicate: skip files that are already in modelValue (same name + size + lastModified)
    const existingKeys = new Set(props.modelValue.map((f) => `${f.name}-${f.size}-${f.lastModified}`));
    const newUniqueFiles = validFiles.filter((f) => !existingKeys.has(`${f.name}-${f.size}-${f.lastModified}`));

    if (newUniqueFiles.length === 0) {
      showUploadStatus('info', 'Ezek a képek már hozzá vannak adva');
      return;
    }

    // Only emit update:modelValue with the combined list.
    // The parent's @upload handler should NOT re-append files since
    // update:modelValue already contains the full updated array.
    const newFiles = [...props.modelValue, ...newUniqueFiles];
    emit('update:modelValue', newFiles);
    emit('upload', newUniqueFiles);

    showUploadStatus('success', `${newUniqueFiles.length} kép sikeresen hozzáadva`);
  } finally {
    isProcessingFiles.value = false;
    // Reset file input so the same file(s) can be selected again if needed
    if (fileInput.value) {
      fileInput.value.value = '';
    }
  }
};

const handlePhotoReorder = () => {
  emit('reorder', sortedPhotos.value);
};

const handleExistingPhotoReorder = () => {
  emit('reorder-existing', sortedExistingPhotos.value);
};

const removePhoto = (index: number) => {
  const newFiles = [...props.modelValue];
  newFiles.splice(index, 1);
  emit('update:modelValue', newFiles);
  emit('delete', index);
};

const deleteExistingPhoto = (photoId: number) => {
  emit('delete-existing', photoId);
};

const handleImageError = (event: Event) => {
  const img = event.target as HTMLImageElement;
  img.src =
    'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjI0IiBoZWlnaHQ9IjI0IiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik0xMiAxNkM5Ljc5IDEzIDcgMTMgNyAxNkM3IDE5IDkuNzkgMTkgMTIgMTZaIiBmaWxsPSIjOUI5QkEwIi8+CjxjaXJjbGUgY3g9IjEyIiBjeT0iOCIgcj0iMyIgZmlsbD0iIzlCOUJBMCIvPgo8L3N2Zz4K';
};

const formatFileSize = (bytes: number) => {
  if (bytes === 0) return '0 Bytes';
  const k = 1024;
  const sizes = ['Bytes', 'KB', 'MB', 'GB'];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};

const showUploadStatus = (type: UploadStatus['type'], message: string) => {
  uploadStatus.value = { type, message };
  setTimeout(() => {
    uploadStatus.value = null;
  }, 5000);
};

// Cleanup object URLs when component unmounts
onBeforeUnmount(() => {
  sortedPhotos.value.forEach((photo) => {
    if (photo.preview.startsWith('blob:')) {
      URL.revokeObjectURL(photo.preview);
    }
  });
});
</script>
