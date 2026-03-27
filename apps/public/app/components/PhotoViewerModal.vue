<template>
  <UModal
    v-model="isOpen"
    :ui="{
      width: 'w-full max-w-[95vw] sm:max-w-7xl',
      height: 'h-full max-h-[95vh]',
      padding: 'p-0',
      wrapper: 'z-[9999]',
      overlay: { background: 'bg-black/75' },
    }"
    :overlay="true"
    :transition="true"
  >
    <UCard
      :ui="{
        base: 'h-full max-h-[90vh] overflow-hidden',
        body: { base: 'h-full overflow-hidden p-0' },
        header: { base: 'px-6 py-4 border-b border-gray-200' },
      }"
    >
      <template #header>
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900">{{ photo?.original_filename || photo?.file?.name }}</h3>
            <p class="text-sm text-gray-600">AI Enhanced Real Estate Photo</p>
          </div>
          <div class="flex items-center space-x-4">
            <!-- View Mode Toggle -->
            <div class="flex bg-gray-100 rounded-lg p-1">
              <button
                :class="[
                  'px-3 py-2 rounded-md text-sm font-medium transition-colors',
                  viewMode === 'split' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900',
                ]"
                @click="viewMode = 'split'"
              >
                <UIcon name="i-heroicons-squares-2x2" class="w-4 h-4 mr-1" />
                Split View
              </button>
              <button
                :class="[
                  'px-3 py-2 rounded-md text-sm font-medium transition-colors',
                  viewMode === 'slider' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900',
                ]"
                @click="viewMode = 'slider'"
              >
                <UIcon name="i-heroicons-adjustments-horizontal" class="w-4 h-4 mr-1" />
                Slider
              </button>
              <button
                :class="[
                  'px-3 py-2 rounded-md text-sm font-medium transition-colors',
                  viewMode === 'toggle' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900',
                ]"
                @click="viewMode = 'toggle'"
              >
                <UIcon name="i-heroicons-eye" class="w-4 h-4 mr-1" />
                Toggle
              </button>
            </div>

            <UButton
              variant="ghost"
              color="gray"
              icon="i-heroicons-x-mark-20-solid"
              size="sm"
              @click="isOpen = false"
            />
          </div>
        </div>
      </template>

      <div class="h-full flex flex-col overflow-hidden">
        <!-- Split View -->
        <div v-if="viewMode === 'split'" class="flex-1 flex overflow-hidden">
          <!-- Before -->
          <div class="flex-1 relative bg-gray-50 flex flex-col">
            <div class="px-4 py-2 bg-gray-100 border-r border-gray-200">
              <div class="flex items-center justify-between">
                <h4 class="font-medium text-gray-900">Eredeti</h4>
                <span class="text-xs text-gray-500">{{ formatFileSize(photo?.file?.size || 0) }}</span>
              </div>
            </div>
            <div class="flex-1 overflow-hidden relative bg-gray-100">
              <img
                v-if="photo?.original_url || photo?.originalUrl"
                :src="photo?.original_url || photo?.originalUrl"
                :alt="photo?.original_filename || photo?.file?.name || 'Original'"
                class="w-full h-full object-contain"
                @load="onImageLoad"
                @error="onImageError('original')"
              />
              <div v-else class="w-full h-full flex items-center justify-center text-gray-500">
                <div class="text-center">
                  <UIcon name="i-heroicons-photo" class="w-16 h-16 mx-auto mb-4" />
                  <p>Eredeti kép nem található</p>
                  <p class="text-xs mt-2">URL: {{ photo?.original_url || photo?.originalUrl || 'None' }}</p>
                </div>
              </div>
              <div class="absolute top-4 right-4 bg-black/50 text-white px-2 py-1 rounded text-xs">Eredeti</div>
            </div>
          </div>

          <!-- After -->
          <div class="flex-1 relative bg-gray-50 flex flex-col">
            <div class="px-4 py-2 bg-green-100 border-l border-green-200">
              <div class="flex items-center justify-between">
                <h4 class="font-medium text-gray-900 flex items-center">
                  <UIcon name="i-heroicons-sparkles" class="w-4 h-4 mr-2 text-green-600" />
                  AI Javított
                </h4>
                <div class="flex items-center space-x-2 text-xs text-gray-600">
                  <span>Minőség: {{ Math.round((photo?.quality_score || photo?.quality || 0) * 100) }}%</span>
                  <span class="w-2 h-2 bg-green-500 rounded-full" />
                </div>
              </div>
            </div>
            <div class="flex-1 overflow-hidden relative bg-gray-100">
              <img
                v-if="photo?.enhanced_url || photo?.enhancedUrl"
                :src="photo?.enhanced_url || photo?.enhancedUrl"
                :alt="`Enhanced ${photo?.original_filename || photo?.file?.name || 'photo'}`"
                class="w-full h-full object-contain"
                @error="onImageError('enhanced')"
              />
              <div v-else class="w-full h-full flex items-center justify-center text-gray-500">
                <div class="text-center">
                  <UIcon name="i-heroicons-sparkles" class="w-16 h-16 mx-auto mb-4" />
                  <p>AI javított kép nem található</p>
                  <p class="text-xs mt-2">URL: {{ photo?.enhanced_url || photo?.enhancedUrl || 'None' }}</p>
                </div>
              </div>
              <div class="absolute top-4 right-4 bg-green-600 text-white px-2 py-1 rounded text-xs">AI Javított</div>
              <!-- Enhancement badges -->
              <div class="absolute bottom-4 left-4 flex flex-wrap gap-1 max-w-xs">
                <span
                  v-for="enhancement in (photo?.applied_enhancements || photo?.appliedEnhancements)?.slice(0, 4)"
                  :key="enhancement"
                  class="bg-green-600/90 text-white px-2 py-1 rounded text-xs backdrop-blur-sm"
                >
                  {{ getEnhancementLabel(enhancement) }}
                </span>
                <span
                  v-if="((photo?.applied_enhancements || photo?.appliedEnhancements)?.length || 0) > 4"
                  class="bg-green-600/90 text-white px-2 py-1 rounded text-xs backdrop-blur-sm"
                >
                  +{{ ((photo?.applied_enhancements || photo?.appliedEnhancements)?.length || 0) - 4 }} több
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- Slider View -->
        <div v-else-if="viewMode === 'slider'" class="flex-1 relative overflow-hidden bg-gray-50">
          <div class="absolute top-4 left-4 z-20 flex items-center space-x-2">
            <div class="bg-black/70 text-white px-3 py-1 rounded-full text-sm backdrop-blur-sm">
              {{ sliderPosition }}% Enhanced
            </div>
          </div>

          <div class="w-full h-full relative overflow-hidden">
            <!-- Before image (full) -->
            <img
              :src="photo?.original_url"
              :alt="photo?.original_filename"
              class="absolute inset-0 w-full h-full object-contain"
            />

            <!-- After image (clipped) -->
            <div
              class="absolute inset-0 overflow-hidden"
              :style="{ clipPath: `polygon(${sliderPosition}% 0%, 100% 0%, 100% 100%, ${sliderPosition}% 100%)` }"
            >
              <img
                :src="photo?.enhanced_url"
                :alt="`Enhanced ${photo?.original_filename}`"
                class="w-full h-full object-contain"
              />
            </div>

            <!-- Slider control -->
            <div
              class="absolute top-0 bottom-0 w-1 bg-white shadow-lg cursor-col-resize z-10"
              :style="{ left: `${sliderPosition}%` }"
              @mousedown="startSliderDrag"
            >
              <div
                class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-6 h-6 bg-white rounded-full shadow-lg flex items-center justify-center"
              >
                <UIcon name="i-heroicons-arrows-right-left" class="w-3 h-3 text-gray-600" />
              </div>
            </div>

            <!-- Labels -->
            <div class="absolute bottom-4 left-4 bg-black/70 text-white px-2 py-1 rounded text-xs backdrop-blur-sm">
              Eredeti
            </div>
            <div
              class="absolute bottom-4 right-4 bg-green-600/90 text-white px-2 py-1 rounded text-xs backdrop-blur-sm"
            >
              AI Javított
            </div>
          </div>
        </div>

        <!-- Toggle View -->
        <div v-else-if="viewMode === 'toggle'" class="flex-1 relative overflow-hidden bg-gray-50">
          <div class="absolute top-4 left-4 z-20">
            <UButton
              :color="showOriginal ? 'gray' : 'green'"
              size="lg"
              class="shadow-lg backdrop-blur-sm"
              @click="showOriginal = !showOriginal"
            >
              <UIcon :name="showOriginal ? 'i-heroicons-photo' : 'i-heroicons-sparkles'" class="w-5 h-5 mr-2" />
              {{ showOriginal ? 'Eredeti' : 'AI Javított' }}
            </UButton>
          </div>

          <div class="w-full h-full transition-all duration-300">
            <img
              :src="showOriginal ? photo?.original_url : photo?.enhanced_url"
              :alt="showOriginal ? photo?.original_filename : `Enhanced ${photo?.original_filename}`"
              class="w-full h-full object-contain"
            />
          </div>

          <!-- Auto-toggle controls -->
          <div class="absolute bottom-4 right-4 z-20">
            <div class="flex items-center space-x-2">
              <UToggle v-model="autoToggle" color="blue" />
              <span class="text-sm text-white bg-black/70 px-2 py-1 rounded backdrop-blur-sm">
                Auto Toggle ({{ autoToggleSpeed }}s)
              </span>
            </div>
          </div>
        </div>

        <!-- Photo Info Panel -->
        <div class="bg-gray-50 border-t border-gray-200 p-6">
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Enhancement Details -->
            <div>
              <h5 class="font-medium text-gray-900 mb-3 flex items-center">
                <UIcon name="i-heroicons-sparkles" class="w-4 h-4 mr-2 text-green-600" />
                Alkalmazott Javítások
              </h5>
              <div class="flex flex-wrap gap-1">
                <span
                  v-for="enhancement in photo?.applied_enhancements"
                  :key="enhancement"
                  class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs"
                >
                  {{ getEnhancementLabel(enhancement) }}
                </span>
              </div>
            </div>

            <!-- Quality Metrics -->
            <div>
              <h5 class="font-medium text-gray-900 mb-3 flex items-center">
                <UIcon name="i-heroicons-chart-bar" class="w-4 h-4 mr-2 text-blue-600" />
                Minőségi Mutatók
              </h5>
              <div class="space-y-2">
                <div class="flex justify-between items-center">
                  <span class="text-sm text-gray-600">Általános Minőség:</span>
                  <div class="flex items-center space-x-2">
                    <div class="w-20 bg-gray-200 rounded-full h-2">
                      <div
                        class="bg-green-600 h-2 rounded-full transition-all duration-300"
                        :style="{ width: `${(photo?.quality_score || 0) * 100}%` }"
                      />
                    </div>
                    <span class="text-sm font-medium text-gray-900"
                      >{{ Math.round((photo?.quality_score || 0) * 100) }}%</span
                    >
                  </div>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-sm text-gray-600">AI Biztonság:</span>
                  <div class="flex items-center space-x-2">
                    <div class="w-20 bg-gray-200 rounded-full h-2">
                      <div
                        class="bg-blue-600 h-2 rounded-full transition-all duration-300"
                        :style="{ width: `${(photo?.confidence_score || 0) * 100}%` }"
                      />
                    </div>
                    <span class="text-sm font-medium text-gray-900"
                      >{{ Math.round((photo?.confidence_score || 0) * 100) }}%</span
                    >
                  </div>
                </div>
              </div>
            </div>

            <!-- AI Suggestions -->
            <div>
              <h5 class="font-medium text-gray-900 mb-3 flex items-center">
                <UIcon name="i-heroicons-light-bulb" class="w-4 h-4 mr-2 text-amber-600" />
                AI Javaslatok
              </h5>
              <div class="space-y-1">
                <p v-for="suggestion in photo?.suggestions" :key="suggestion" class="text-sm text-gray-600">
                  • {{ suggestion }}
                </p>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex items-center justify-between mt-6 pt-4 border-t border-gray-200">
            <div class="flex items-center space-x-4">
              <UButton
                variant="outline"
                color="gray"
                icon="i-heroicons-arrow-down-tray"
                @click="downloadPhoto(photo, 'original')"
              >
                Eredeti Letöltése
              </UButton>
              <UButton color="green" icon="i-heroicons-arrow-down-tray" @click="downloadPhoto(photo, 'enhanced')">
                Javított Letöltése
              </UButton>
            </div>

            <div class="flex items-center space-x-2">
              <UButton
                :variant="photo?.isMain ? 'solid' : 'outline'"
                :color="photo?.isMain ? 'blue' : 'gray'"
                icon="i-heroicons-star"
                @click="setAsMainPhoto"
              >
                {{ photo?.isMain ? 'Főkép' : 'Főkép Beállítása' }}
              </UButton>
              <UButton variant="outline" color="red" icon="i-heroicons-trash" @click="removePhoto"> Törlés </UButton>
            </div>
          </div>
        </div>
      </div>
    </UCard>
  </UModal>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted, onUnmounted } from 'vue'

interface PhotoData {
  original_filename?: string
  originalUrl?: string
  original_url?: string
  enhanced_url?: string
  enhancedUrl?: string
  quality_score?: number
  quality?: number
  confidence_score?: number
  applied_enhancements?: string[]
  appliedEnhancements?: string[]
  suggestions?: string[]
  isMain?: boolean
  file?: {
    name: string
    size: number
  }
}

const props = defineProps<{
  modelValue: boolean
  photo: PhotoData | null
}>()

const emit = defineEmits<{
  (e: 'update:modelValue', value: boolean): void
  (e: 'download', payload: { photo: PhotoData | null; type: string }): void
  (e: 'setMain' | 'remove', photo: PhotoData | null): void
}>()

// Modal state
const isOpen = computed({
  get: () => props.modelValue,
  set: (value) => emit('update:modelValue', value),
})

// View modes
const viewMode = ref('split')
const showOriginal = ref(false)
const autoToggle = ref(false)
const autoToggleSpeed = ref(3)

// Slider functionality
const sliderPosition = ref(50)
const isDragging = ref(false)

// Auto-toggle functionality
let autoToggleInterval: ReturnType<typeof setInterval> | null = null

watch(autoToggle, (enabled) => {
  if (enabled && viewMode.value === 'toggle') {
    autoToggleInterval = setInterval(() => {
      showOriginal.value = !showOriginal.value
    }, autoToggleSpeed.value * 1000)
  } else {
    if (autoToggleInterval) {
      clearInterval(autoToggleInterval)
      autoToggleInterval = null
    }
  }
})

watch(viewMode, (newMode) => {
  if (newMode !== 'toggle' && autoToggleInterval) {
    clearInterval(autoToggleInterval)
    autoToggleInterval = null
    autoToggle.value = false
  }
})

// Slider drag functionality
const startSliderDrag = (event: MouseEvent) => {
  isDragging.value = true
  document.addEventListener('mousemove', handleSliderDrag)
  document.addEventListener('mouseup', stopSliderDrag)
  event.preventDefault()
}

const handleSliderDrag = (event: MouseEvent) => {
  if (!isDragging.value) return

  const target = event.target as HTMLElement
  const rect = target.closest('.relative')?.getBoundingClientRect()
  if (!rect) return
  const x = event.clientX - rect.left
  const percentage = Math.max(0, Math.min(100, (x / rect.width) * 100))
  sliderPosition.value = Math.round(percentage)
}

const stopSliderDrag = () => {
  isDragging.value = false
  document.removeEventListener('mousemove', handleSliderDrag)
  document.removeEventListener('mouseup', stopSliderDrag)
}

// Utility functions
const getEnhancementLabel = (enhancement: string): string => {
  const labels = {
    ai_upscaling: 'AI Upscaling',
    detail_enhancement: 'Részletek',
    photo_restoration: 'Restaurálás',
    color_enhancement: 'Színek',
    advanced_lighting: 'Fejlett világítás',
    professional_enhancement: 'Professzionális',
    virtual_staging: 'Virtual Staging',
    staging_modern: 'Modern staging',
    staging_classic: 'Klasszikus staging',
    staging_scandinavian: 'Skandináv staging',
    basic_lighting_optimization: 'Alapvető világítás',
    processing_attempted: 'Feldolgozva',
  }
  return labels[enhancement as keyof typeof labels] || enhancement.replace(/_/g, ' ')
}

const formatFileSize = (bytes: number): string => {
  if (bytes === 0) return '0 Bytes'
  const k = 1024
  const sizes = ['Bytes', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i]
}

const onImageLoad = () => {
  // Image loaded successfully
}

const onImageError = (_type: string) => {
  // Image load failed - handled gracefully in template
}

// Actions
const downloadPhoto = (photo: PhotoData | null, type: string) => {
  emit('download', { photo, type })
}

const setAsMainPhoto = () => {
  emit('setMain', props.photo)
}

const removePhoto = () => {
  emit('remove', props.photo)
  isOpen.value = false
}

// Keyboard shortcuts
const handleKeydown = (event: KeyboardEvent) => {
  if (!isOpen.value) return

  switch (event.key) {
    case 'Escape':
      isOpen.value = false
      break
    case '1':
      viewMode.value = 'split'
      break
    case '2':
      viewMode.value = 'slider'
      break
    case '3':
      viewMode.value = 'toggle'
      break
    case ' ':
      if (viewMode.value === 'toggle') {
        showOriginal.value = !showOriginal.value
        event.preventDefault()
      }
      break
    case 'ArrowLeft':
      if (viewMode.value === 'slider') {
        sliderPosition.value = Math.max(0, sliderPosition.value - 5)
      }
      break
    case 'ArrowRight':
      if (viewMode.value === 'slider') {
        sliderPosition.value = Math.min(100, sliderPosition.value + 5)
      }
      break
  }
}

onMounted(() => {
  document.addEventListener('keydown', handleKeydown)
})

onUnmounted(() => {
  document.removeEventListener('keydown', handleKeydown)
  if (autoToggleInterval) {
    clearInterval(autoToggleInterval)
  }
})
</script>

<style scoped>
.cursor-col-resize {
  cursor: col-resize;
}
</style>
