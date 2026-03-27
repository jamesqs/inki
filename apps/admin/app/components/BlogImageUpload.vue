<template>
  <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
    <div class="flex items-center justify-between mb-4">
      <div class="flex items-center gap-2">
        <div class="w-10 h-10 bg-pink-50 dark:bg-pink-900/30 rounded-xl flex items-center justify-center">
          <Icon name="i-lucide-images" class="w-5 h-5 text-pink-600 dark:text-pink-400" />
        </div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $t('blog.images') }}</h3>
      </div>
      <span v-if="images.length > 0" class="text-sm text-gray-500">
        {{ images.length }} {{ images.length === 1 ? 'image' : 'images' }}
      </span>
    </div>

    <!-- Upload Area -->
    <div
      class="border-2 border-dashed rounded-xl p-6 text-center transition-colors"
      :class="
        isDragging
          ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20'
          : 'border-gray-300 dark:border-gray-600 hover:border-gray-400'
      "
      @dragover.prevent="isDragging = true"
      @dragleave.prevent="isDragging = false"
      @drop.prevent="handleDrop"
    >
      <input ref="fileInput" type="file" multiple accept="image/*" class="hidden" @change="handleFileSelect" />

      <div class="flex flex-col items-center gap-3">
        <div class="w-12 h-12 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
          <Icon name="i-lucide-upload" class="w-6 h-6 text-gray-600 dark:text-gray-400" />
        </div>

        <div>
          <p class="text-sm font-medium text-gray-900 dark:text-white mb-1">
            {{ $t('blog.drop_images_or') }}
            <button type="button" class="text-blue-600 hover:text-blue-700 underline" @click="triggerFileInput">
              {{ $t('blog.browse') }}
            </button>
          </p>
          <p class="text-xs text-gray-500">
            {{ $t('blog.image_upload_hint') }}
          </p>
        </div>
      </div>

      <!-- Upload Progress -->
      <div v-if="uploading" class="mt-4">
        <div class="w-full bg-gray-200 rounded-full h-2">
          <div
            class="bg-blue-600 h-2 rounded-full transition-all duration-300"
            :style="{ width: `${uploadProgress}%` }"
          ></div>
        </div>
        <p class="text-xs text-gray-600 mt-2">Uploading... {{ uploadProgress }}%</p>
      </div>
    </div>

    <!-- Image Grid -->
    <div v-if="images.length > 0" class="mt-4">
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <div
          v-for="(image, index) in images"
          :key="image.id || index"
          class="relative group border-2 border-gray-200 dark:border-gray-600 rounded-lg overflow-hidden bg-white dark:bg-gray-700"
          style="aspect-ratio: 1/1"
        >
          <!-- Image -->
          <img
            :src="getImageUrl(image)"
            :alt="image.file_name"
            class="w-full h-full object-cover"
            @error="handleImageError"
            @load="handleImageLoad"
          />

          <!-- Hover Actions -->
          <div
            class="absolute inset-0 bg-black/0 group-hover:bg-black/50 transition-all flex items-center justify-center pointer-events-none"
          >
            <button
              type="button"
              class="pointer-events-auto opacity-0 group-hover:opacity-100 transition-opacity bg-red-500 hover:bg-red-600 text-white rounded-full p-2.5 shadow-lg"
              @click.stop="removeImage(index)"
            >
              <Icon name="i-lucide-trash-2" class="w-4 h-4" />
            </button>
          </div>

          <!-- Filename -->
          <div
            class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/70 via-black/50 to-transparent p-3 pointer-events-none"
          >
            <p class="text-xs text-white font-medium truncate">{{ image.file_name }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Error Messages -->
    <div
      v-if="errorMessage"
      class="mt-4 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg"
    >
      <p class="text-sm text-red-700 dark:text-red-300">{{ errorMessage }}</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Media } from '~/composables/useBlog';
import { useMedia } from '~/composables/useMedia';

interface Props {
  modelValue: Media[];
  blogPostId?: number;
}

interface Emits {
  (e: 'update:modelValue', value: Media[]): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

const { uploadFile, attachMediaToBlogPost, detachMediaFromBlogPost, getMediaUrl, validateFileSize, validateFileType } =
  useMedia();

// State
const fileInput = ref<HTMLInputElement | null>(null);
const isDragging = ref(false);
const uploading = ref(false);
const uploadProgress = ref(0);
const errorMessage = ref('');

// Computed
const images = computed(() => props.modelValue);

// Methods
const triggerFileInput = () => {
  fileInput.value?.click();
};

const handleFileSelect = async (event: Event) => {
  const target = event.target as HTMLInputElement;
  if (target.files) {
    await processFiles(Array.from(target.files));
    target.value = ''; // Reset input
  }
};

const handleDrop = async (event: DragEvent) => {
  isDragging.value = false;
  if (event.dataTransfer?.files) {
    await processFiles(Array.from(event.dataTransfer.files));
  }
};

const processFiles = async (files: File[]) => {
  errorMessage.value = '';

  // Validate files
  const validFiles: File[] = [];
  for (const file of files) {
    // Check if it's an image
    if (!validateFileType(file, ['image/*'])) {
      errorMessage.value = 'Only image files are allowed';
      continue;
    }

    // Check file size (max 10MB)
    if (!validateFileSize(file, 10)) {
      errorMessage.value = 'Image size must be less than 10MB';
      continue;
    }

    validFiles.push(file);
  }

  if (validFiles.length === 0) return;

  // Upload files
  uploading.value = true;
  uploadProgress.value = 0;

  try {
    const uploadedImages: Media[] = [];
    const uploadedMediaIds: number[] = [];

    // Step 1: Upload all files
    for (let i = 0; i < validFiles.length; i++) {
      const file = validFiles[i];

      const uploadOptions = {
        collection: 'blog_images',
      };

      const media = await uploadFile(file, uploadOptions);
      uploadedImages.push(media);
      uploadedMediaIds.push(media.id);

      // Update progress (upload is 80% of the work)
      uploadProgress.value = Math.round(((i + 1) / validFiles.length) * 80);
    }

    // Step 2: If we have a blog post ID, attach the media
    if (props.blogPostId && uploadedMediaIds.length > 0) {
      await attachMediaToBlogPost(props.blogPostId, uploadedMediaIds);
      uploadProgress.value = 100;
    }

    // Emit updated images
    emit('update:modelValue', [...images.value, ...uploadedImages]);

    useToast().add({
      title: 'Success',
      description: `${uploadedImages.length} image(s) uploaded successfully`,
      color: 'success',
    });
  } catch (error) {
    console.error('Upload error:', error);
    errorMessage.value = error instanceof Error ? error.message : 'Failed to upload images';

    useToast().add({
      title: 'Error',
      description: 'Failed to upload images. Please try again.',
      color: 'error',
    });
  } finally {
    uploading.value = false;
    uploadProgress.value = 0;
  }
};

const removeImage = async (index: number) => {
  const image = images.value[index];

  const confirmed = confirm('Are you sure you want to remove this image?');
  if (!confirmed) return;

  try {
    // If the image has an ID and is attached to a blog post, detach it
    if (image.id && props.blogPostId) {
      await detachMediaFromBlogPost(props.blogPostId, [image.id]);
    }

    // Optionally delete the media file completely
    // Uncomment if you want to delete the file from storage
    // if (image.id) {
    //   await deleteMedia(image.id)
    // }

    // Remove from local array
    const updatedImages = images.value.filter((_, i) => i !== index);
    emit('update:modelValue', updatedImages);

    useToast().add({
      title: 'Success',
      description: 'Image removed successfully',
      color: 'success',
    });
  } catch (error) {
    console.error('Remove error:', error);
    useToast().add({
      title: 'Error',
      description: 'Failed to remove image. Please try again.',
      color: 'error',
    });
  }
};

const getImageUrl = (image: Media): string => {
  return getMediaUrl(image);
};

const handleImageError = (event: Event) => {
  const img = event.target as HTMLImageElement;
  console.error('Failed to load image:', img.src);
};

const handleImageLoad = (_event: Event) => {
  // Image loaded successfully
};
</script>
