<template>
  <UModal v-model="isOpen" :ui="{ width: 'w-full max-w-6xl' }">
    <div class="p-6">
      <!-- Header -->
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-slate-900">Photo Editor</h3>
        <UButton variant="ghost" color="gray" icon="i-lucide-x" size="sm" @click="$emit('close')" />
      </div>

      <!-- Editor Content -->
      <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Photo Canvas -->
        <div class="lg:col-span-3">
          <div class="bg-slate-100 rounded-lg p-4 min-h-96 flex items-center justify-center">
            <div class="relative max-w-full max-h-96">
              <canvas
                ref="canvas"
                class="max-w-full max-h-96 border border-slate-300 rounded"
                @mousedown="startCrop"
                @mousemove="updateCrop"
                @mouseup="endCrop"
                @touchstart="startCrop"
                @touchmove="updateCrop"
                @touchend="endCrop"
              />

              <!-- Crop Overlay -->
              <div
                v-if="isCropping && cropArea"
                class="absolute border-2 border-blue-500 bg-blue-500 bg-opacity-10"
                :style="{
                  left: cropArea.x + 'px',
                  top: cropArea.y + 'px',
                  width: cropArea.width + 'px',
                  height: cropArea.height + 'px',
                }"
              >
                <!-- Crop handles -->
                <div class="absolute -top-1 -left-1 w-3 h-3 bg-blue-500 rounded-full cursor-nw-resize"></div>
                <div class="absolute -top-1 -right-1 w-3 h-3 bg-blue-500 rounded-full cursor-ne-resize"></div>
                <div class="absolute -bottom-1 -left-1 w-3 h-3 bg-blue-500 rounded-full cursor-sw-resize"></div>
                <div class="absolute -bottom-1 -right-1 w-3 h-3 bg-blue-500 rounded-full cursor-se-resize"></div>
              </div>
            </div>
          </div>

          <!-- Image Info -->
          <div class="mt-4 p-3 bg-slate-50 rounded-lg">
            <div class="flex items-center justify-between text-sm text-slate-600">
              <span>{{ photoName }}</span>
              <span>{{ imageDimensions }}</span>
            </div>
          </div>
        </div>

        <!-- Editor Tools -->
        <div class="space-y-6">
          <!-- Basic Tools -->
          <div class="space-y-4">
            <h4 class="font-medium text-slate-900">Basic Tools</h4>

            <!-- Rotate -->
            <div class="space-y-2">
              <label class="text-sm text-slate-700">Rotate</label>
              <div class="flex space-x-2">
                <UButton size="sm" variant="outline" icon="i-lucide-rotate-ccw" @click="rotateImage(-90)">
                  Left
                </UButton>
                <UButton size="sm" variant="outline" icon="i-lucide-rotate-cw" @click="rotateImage(90)">
                  Right
                </UButton>
              </div>
            </div>

            <!-- Flip -->
            <div class="space-y-2">
              <label class="text-sm text-slate-700">Flip</label>
              <div class="flex space-x-2">
                <UButton size="sm" variant="outline" icon="i-lucide-flip-horizontal" @click="flipImage('horizontal')">
                  H
                </UButton>
                <UButton size="sm" variant="outline" icon="i-lucide-flip-vertical" @click="flipImage('vertical')">
                  V
                </UButton>
              </div>
            </div>

            <!-- Crop -->
            <div class="space-y-2">
              <label class="text-sm text-slate-700">Crop</label>
              <div class="space-y-2">
                <UButton
                  size="sm"
                  :variant="isCropping ? 'solid' : 'outline'"
                  :color="isCropping ? 'blue' : 'gray'"
                  icon="i-lucide-crop"
                  class="w-full"
                  @click="toggleCropMode"
                >
                  {{ isCropping ? 'Exit Crop' : 'Crop Mode' }}
                </UButton>

                <div v-if="isCropping" class="space-y-2">
                  <div class="grid grid-cols-2 gap-2">
                    <UButton size="xs" variant="outline" @click="setCropRatio(1)"> 1:1 </UButton>
                    <UButton size="xs" variant="outline" @click="setCropRatio(4 / 3)"> 4:3 </UButton>
                    <UButton size="xs" variant="outline" @click="setCropRatio(16 / 9)"> 16:9 </UButton>
                    <UButton size="xs" variant="outline" @click="setCropRatio(null)"> Free </UButton>
                  </div>
                  <UButton size="sm" color="blue" icon="i-lucide-check" class="w-full" @click="applyCrop">
                    Apply Crop
                  </UButton>
                </div>
              </div>
            </div>
          </div>

          <!-- Adjustments -->
          <div class="space-y-4">
            <h4 class="font-medium text-slate-900">Adjustments</h4>

            <!-- Brightness -->
            <div class="space-y-2">
              <div class="flex justify-between">
                <label class="text-sm text-slate-700">Brightness</label>
                <span class="text-xs text-slate-500">{{ adjustments.brightness }}%</span>
              </div>
              <input
                v-model="adjustments.brightness"
                type="range"
                min="0"
                max="200"
                class="w-full"
                @input="applyAdjustments"
              />
            </div>

            <!-- Contrast -->
            <div class="space-y-2">
              <div class="flex justify-between">
                <label class="text-sm text-slate-700">Contrast</label>
                <span class="text-xs text-slate-500">{{ adjustments.contrast }}%</span>
              </div>
              <input
                v-model="adjustments.contrast"
                type="range"
                min="0"
                max="200"
                class="w-full"
                @input="applyAdjustments"
              />
            </div>

            <!-- Saturation -->
            <div class="space-y-2">
              <div class="flex justify-between">
                <label class="text-sm text-slate-700">Saturation</label>
                <span class="text-xs text-slate-500">{{ adjustments.saturation }}%</span>
              </div>
              <input
                v-model="adjustments.saturation"
                type="range"
                min="0"
                max="200"
                class="w-full"
                @input="applyAdjustments"
              />
            </div>

            <!-- Blur -->
            <div class="space-y-2">
              <div class="flex justify-between">
                <label class="text-sm text-slate-700">Sharpness</label>
                <span class="text-xs text-slate-500">{{ adjustments.blur }}px</span>
              </div>
              <input
                v-model="adjustments.blur"
                type="range"
                min="0"
                max="10"
                step="0.1"
                class="w-full"
                @input="applyAdjustments"
              />
            </div>

            <!-- Quick Enhancements -->
            <div class="space-y-2">
              <label class="text-sm text-slate-700">Quick Enhance</label>
              <div class="grid grid-cols-2 gap-2">
                <UButton size="xs" variant="outline" @click="applyFilter('auto')"> Auto </UButton>
                <UButton size="xs" variant="outline" @click="applyFilter('vintage')"> Vintage </UButton>
                <UButton size="xs" variant="outline" @click="applyFilter('bw')"> B&W </UButton>
                <UButton size="xs" variant="outline" color="danger" @click="resetAdjustments"> Reset </UButton>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="space-y-2 pt-4 border-t border-slate-200">
            <UButton :loading="isSaving" color="blue" icon="i-lucide-save" class="w-full" @click="savePhoto">
              Save Changes
            </UButton>
            <UButton variant="outline" color="gray" class="w-full" @click="$emit('close')"> Cancel </UButton>
          </div>
        </div>
      </div>
    </div>
  </UModal>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch, nextTick } from 'vue';

interface PhotoFile {
  id: string;
  name: string;
  preview: string;
  size: number;
}

interface ExistingPhoto {
  id: number;
  url: string;
  filename: string;
  order: number;
}

interface CropArea {
  x: number;
  y: number;
  width: number;
  height: number;
}

interface Adjustments {
  brightness: number;
  contrast: number;
  saturation: number;
  blur: number;
}

const props = defineProps<{
  photo: PhotoFile | ExistingPhoto | null;
  isExisting: boolean;
}>();

const emit = defineEmits<{
  save: [data: { file?: File; adjustments?: Record<string, unknown> }];
  close: [];
}>();

// State
const isOpen = ref(true);
const canvas = ref<HTMLCanvasElement>();
const ctx = ref<CanvasRenderingContext2D>();
const originalImage = ref<HTMLImageElement>();
const currentImage = ref<HTMLImageElement>();
const isCropping = ref(false);
const cropArea = ref<CropArea | null>(null);
const cropRatio = ref<number | null>(null);
const isDragging = ref(false);
const isSaving = ref(false);

const adjustments = ref<Adjustments>({
  brightness: 100,
  contrast: 100,
  saturation: 100,
  blur: 0,
});

// Computed
const photoName = computed(() => {
  if (!props.photo) return '';
  return props.isExisting ? (props.photo as ExistingPhoto).filename : (props.photo as PhotoFile).name;
});

const imageDimensions = computed(() => {
  if (!currentImage.value) return '';
  return `${currentImage.value.width} × ${currentImage.value.height}`;
});

// Methods
const loadImage = async () => {
  if (!props.photo) return;

  const img = new Image();
  img.crossOrigin = 'anonymous';

  return new Promise<void>((resolve) => {
    img.onload = () => {
      originalImage.value = img;
      currentImage.value = img.cloneNode() as HTMLImageElement;
      setupCanvas();
      drawImage();
      resolve();
    };

    img.src = props.isExisting ? (props.photo as ExistingPhoto).url : (props.photo as PhotoFile).preview;
  });
};

const setupCanvas = () => {
  if (!canvas.value || !originalImage.value) return;

  const maxWidth = 800;
  const maxHeight = 600;

  let { width, height } = originalImage.value;

  // Scale down if too large
  if (width > maxWidth || height > maxHeight) {
    const ratio = Math.min(maxWidth / width, maxHeight / height);
    width *= ratio;
    height *= ratio;
  }

  canvas.value.width = width;
  canvas.value.height = height;
  ctx.value = canvas.value.getContext('2d')!;
};

const drawImage = () => {
  if (!ctx.value || !canvas.value || !currentImage.value) return;

  // Clear canvas
  ctx.value.clearRect(0, 0, canvas.value.width, canvas.value.height);

  // Apply filters
  ctx.value.filter = `
    brightness(${adjustments.value.brightness}%)
    contrast(${adjustments.value.contrast}%)
    saturate(${adjustments.value.saturation}%)
    blur(${adjustments.value.blur}px)
  `;

  // Draw image
  ctx.value.drawImage(currentImage.value, 0, 0, canvas.value.width, canvas.value.height);

  // Reset filter for other operations
  ctx.value.filter = 'none';
};

const rotateImage = (degrees: number) => {
  if (!originalImage.value || !canvas.value) return;

  const tempCanvas = document.createElement('canvas');
  const tempCtx = tempCanvas.getContext('2d')!;

  if (Math.abs(degrees) === 90) {
    tempCanvas.width = originalImage.value.height;
    tempCanvas.height = originalImage.value.width;
  } else {
    tempCanvas.width = originalImage.value.width;
    tempCanvas.height = originalImage.value.height;
  }

  tempCtx.translate(tempCanvas.width / 2, tempCanvas.height / 2);
  tempCtx.rotate((degrees * Math.PI) / 180);
  tempCtx.drawImage(originalImage.value, -originalImage.value.width / 2, -originalImage.value.height / 2);

  // Update current image
  const newImg = new Image();
  newImg.onload = () => {
    currentImage.value = newImg;
    setupCanvas();
    drawImage();
  };
  newImg.src = tempCanvas.toDataURL();
};

const flipImage = (direction: 'horizontal' | 'vertical') => {
  if (!originalImage.value || !canvas.value) return;

  const tempCanvas = document.createElement('canvas');
  const tempCtx = tempCanvas.getContext('2d')!;

  tempCanvas.width = originalImage.value.width;
  tempCanvas.height = originalImage.value.height;

  tempCtx.save();

  if (direction === 'horizontal') {
    tempCtx.scale(-1, 1);
    tempCtx.translate(-tempCanvas.width, 0);
  } else {
    tempCtx.scale(1, -1);
    tempCtx.translate(0, -tempCanvas.height);
  }

  tempCtx.drawImage(originalImage.value, 0, 0);
  tempCtx.restore();

  // Update current image
  const newImg = new Image();
  newImg.onload = () => {
    currentImage.value = newImg;
    drawImage();
  };
  newImg.src = tempCanvas.toDataURL();
};

const toggleCropMode = () => {
  isCropping.value = !isCropping.value;
  if (!isCropping.value) {
    cropArea.value = null;
  }
};

const setCropRatio = (ratio: number | null) => {
  cropRatio.value = ratio;
};

const startCrop = (event: MouseEvent | TouchEvent) => {
  if (!isCropping.value || !canvas.value) return;

  const rect = canvas.value.getBoundingClientRect();
  const clientX = 'touches' in event ? event.touches[0].clientX : event.clientX;
  const clientY = 'touches' in event ? event.touches[0].clientY : event.clientY;

  const x = clientX - rect.left;
  const y = clientY - rect.top;

  cropArea.value = { x, y, width: 0, height: 0 };
  isDragging.value = true;
};

const updateCrop = (event: MouseEvent | TouchEvent) => {
  if (!isDragging.value || !cropArea.value || !canvas.value) return;

  const rect = canvas.value.getBoundingClientRect();
  const clientX = 'touches' in event ? event.touches[0].clientX : event.clientX;
  const clientY = 'touches' in event ? event.touches[0].clientY : event.clientY;

  let width = clientX - rect.left - cropArea.value.x;
  let height = clientY - rect.top - cropArea.value.y;

  // Apply aspect ratio if set
  if (cropRatio.value) {
    if (Math.abs(width) > Math.abs(height)) {
      height = width / cropRatio.value;
    } else {
      width = height * cropRatio.value;
    }
  }

  cropArea.value.width = width;
  cropArea.value.height = height;
};

const endCrop = () => {
  isDragging.value = false;
};

const applyCrop = () => {
  if (!cropArea.value || !canvas.value || !ctx.value) return;

  const imageData = ctx.value.getImageData(
    cropArea.value.x,
    cropArea.value.y,
    Math.abs(cropArea.value.width),
    Math.abs(cropArea.value.height),
  );

  canvas.value.width = Math.abs(cropArea.value.width);
  canvas.value.height = Math.abs(cropArea.value.height);

  ctx.value.putImageData(imageData, 0, 0);

  // Update current image
  const newImg = new Image();
  newImg.onload = () => {
    currentImage.value = newImg;
  };
  newImg.src = canvas.value.toDataURL();

  isCropping.value = false;
  cropArea.value = null;
};

const applyAdjustments = () => {
  drawImage();
};

const applyFilter = (filterType: string) => {
  switch (filterType) {
    case 'auto':
      adjustments.value = {
        brightness: 110,
        contrast: 120,
        saturation: 110,
        blur: 0,
      };
      break;
    case 'vintage':
      adjustments.value = {
        brightness: 90,
        contrast: 130,
        saturation: 80,
        blur: 0.5,
      };
      break;
    case 'bw':
      adjustments.value = {
        brightness: 100,
        contrast: 120,
        saturation: 0,
        blur: 0,
      };
      break;
  }
  drawImage();
};

const resetAdjustments = () => {
  adjustments.value = {
    brightness: 100,
    contrast: 100,
    saturation: 100,
    blur: 0,
  };
  drawImage();
};

const savePhoto = async () => {
  if (!canvas.value) return;

  isSaving.value = true;

  try {
    // Convert canvas to blob
    const blob = await new Promise<Blob>((resolve) => {
      canvas.value!.toBlob(
        (blob) => {
          resolve(blob!);
        },
        'image/jpeg',
        0.9,
      );
    });

    // Create file from blob
    const filename = `edited_${photoName.value}`;
    const file = new File([blob], filename, { type: 'image/jpeg' });

    emit('save', {
      file,
      adjustments: adjustments.value,
    });
  } catch (error) {
    console.error('Error saving photo:', error);
  } finally {
    isSaving.value = false;
  }
};

// Watch for photo changes
watch(
  () => props.photo,
  () => {
    if (props.photo) {
      nextTick(() => {
        loadImage();
      });
    }
  },
  { immediate: true },
);

// Initialize
onMounted(() => {
  if (props.photo) {
    loadImage();
  }
});
</script>
