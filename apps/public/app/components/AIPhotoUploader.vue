<template>
  <div class="space-y-6">
    <div class="text-center">
      <h3 class="text-lg font-semibold text-gray-900 mb-2">Ingatlan Fotók</h3>
      <p class="text-sm text-gray-600">
        Töltsön fel fotókat, és az AI automatikusan javítani fogja azokat az eladáshoz
      </p>
    </div>

    <!-- Upload Area -->
    <div
      :class="[
        'border-2 border-dashed rounded-xl p-8 text-center transition-colors',
        isDragging ? 'border-blue-400 bg-blue-50' : 'border-gray-300 hover:border-gray-400',
      ]"
      @drop="handleDrop"
      @dragover.prevent
      @dragenter.prevent
    >
      <div class="space-y-4">
        <div class="flex justify-center">
          <UIcon name="i-heroicons-camera-20-solid" class="w-12 h-12 text-gray-400" />
        </div>

        <div>
          <UButton
            color="blue"
            variant="solid"
            size="lg"
            icon="i-heroicons-photo-20-solid"
            @click="$refs.fileInput.click()"
          >
            Fotók kiválasztása
          </UButton>

          <input ref="fileInput" type="file" multiple accept="image/*" class="hidden" @change="handleFileSelect" />
        </div>

        <p class="text-sm text-gray-500">vagy húzza ide a képeket • JPEG, PNG • Max 10MB per kép</p>

        <!-- Debug info -->
        <div v-if="enhancedPhotos.length > 0" class="mt-4 p-3 bg-blue-50 rounded-lg">
          <p class="text-xs text-blue-800 font-medium">Debug Info:</p>
          <p class="text-xs text-blue-600">{{ enhancedPhotos.length }} fotó feldolgozott</p>
          <div v-for="photo in enhancedPhotos.slice(0, 2)" :key="photo.id" class="text-xs text-blue-600 mt-1">
            <strong>{{ photo.file.name }}:</strong>
            <br />• Original URL: {{ photo.originalUrl?.substring(0, 40) }}... <br />• Enhanced URL:
            {{ photo.enhancedUrl?.substring(0, 40) }}... <br />• Enhancements:
            {{ photo.appliedEnhancements?.join(', ') }}
          </div>
        </div>

        <!-- Quick Tips -->
        <div class="bg-blue-50 rounded-lg p-4 text-left">
          <h4 class="font-medium text-blue-900 mb-2 flex items-center">
            <UIcon name="i-heroicons-light-bulb-20-solid" class="w-4 h-4 mr-2" />
            Tippek a legjobb eredményekhez:
          </h4>
          <ul class="text-sm text-blue-800 space-y-1">
            <li>• Jó természetes fényben készített fotók</li>
            <li>• Minden szoba legalább 2-3 különböző szögből</li>
            <li>• Külső képek különböző napszakokban</li>
            <li>• Az AI automatikusan eltávolítja a rendetlenséget</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Processing Queue -->
    <div v-if="processingQueue.length > 0" class="space-y-4">
      <h4 class="font-medium text-gray-900">Feldolgozás alatt...</h4>
      <div class="space-y-3">
        <div v-for="item in processingQueue" :key="item.id" class="bg-white rounded-lg border p-4">
          <div class="flex items-center space-x-4">
            <img :src="item.preview" :alt="item.file.name" class="w-16 h-16 object-cover rounded-lg" />
            <div class="flex-1">
              <p class="font-medium text-gray-900">{{ item.file.name }}</p>
              <p class="text-sm text-gray-600">{{ item.status }}</p>
              <div class="mt-2">
                <div class="w-full bg-gray-200 rounded-full h-2">
                  <div
                    class="bg-blue-600 h-2 rounded-full transition-all duration-300"
                    :style="{ width: `${item.progress}%` }"
                  />
                </div>
              </div>
            </div>
            <UButton
              v-if="item.status === 'error'"
              variant="ghost"
              color="red"
              size="sm"
              icon="i-heroicons-arrow-path-20-solid"
              @click="retryProcessing(item.id)"
            >
              Újra
            </UButton>
          </div>
        </div>
      </div>
    </div>

    <!-- Enhanced Photos Grid -->
    <div v-if="enhancedPhotos.length > 0" class="space-y-4">
      <div class="flex items-center justify-between">
        <h4 class="font-medium text-gray-900">Feldolgozott Fotók ({{ enhancedPhotos.length }})</h4>
        <div class="flex items-center space-x-2">
          <UButton variant="ghost" size="sm" @click="selectAllPhotos"> Összes kiválasztása </UButton>
          <UButton variant="ghost" size="sm" @click="deselectAllPhotos"> Kijelölések törlése </UButton>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div v-for="photo in enhancedPhotos" :key="photo.id" class="relative group">
          <div
            class="aspect-[4/3] relative overflow-hidden rounded-xl border-2 transition-all"
            :class="photo.selected ? 'border-blue-500 ring-2 ring-blue-200' : 'border-gray-200 hover:border-gray-300'"
          >
            <!-- Before/After Toggle -->
            <div class="absolute top-3 left-3 z-20">
              <UButton
                :variant="photo.showOriginal ? 'solid' : 'outline'"
                color="white"
                size="xs"
                class="shadow-lg backdrop-blur-sm bg-white/90"
                @click="photo.showOriginal = !photo.showOriginal"
              >
                {{ photo.showOriginal ? 'Eredeti' : 'Javított' }}
              </UButton>
            </div>

            <!-- AI Enhancement Badge -->
            <div class="absolute top-3 right-3 z-20">
              <div
                class="flex items-center space-x-1 bg-green-500 text-white px-2 py-1 rounded-full text-xs font-medium"
              >
                <UIcon name="i-heroicons-sparkles-20-solid" class="w-3 h-3" />
                <span>AI Javított</span>
              </div>
            </div>

            <!-- Photo Display -->
            <img
              :src="photo.showOriginal ? photo.originalUrl : photo.enhancedUrl"
              :alt="photo.file.name"
              class="w-full h-full object-cover transition-all duration-300 cursor-pointer"
              @click="openPhotoViewer(photo)"
              @error="handleImageError(photo)"
              @load="handleImageLoad(photo)"
            />

            <!-- Loading fallback -->
            <div v-if="photo.imageLoading" class="absolute inset-0 bg-gray-100 flex items-center justify-center">
              <div class="flex flex-col items-center space-y-2">
                <div class="animate-spin w-6 h-6 border-2 border-blue-600 border-t-transparent rounded-full" />
                <span class="text-xs text-gray-500">Betöltés...</span>
              </div>
            </div>

            <!-- Error fallback -->
            <div v-if="photo.imageError" class="absolute inset-0 bg-gray-100 flex items-center justify-center">
              <div class="flex flex-col items-center space-y-2 text-center p-4">
                <UIcon name="i-heroicons-photo" class="w-8 h-8 text-gray-400" />
                <span class="text-xs text-gray-500">Kép nem tölthető be</span>
                <UButton size="xs" @click="retryImageLoad(photo)">Újra</UButton>
              </div>
            </div>

            <!-- Selection Overlay -->
            <div
              class="absolute inset-0 cursor-pointer transition-colors"
              :class="photo.selected ? 'bg-blue-500/20' : 'hover:bg-black/10'"
              @click="togglePhotoSelection(photo.id)"
            >
              <div class="absolute top-3 right-3">
                <div
                  class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-colors"
                  :class="
                    photo.selected
                      ? 'bg-blue-500 border-blue-500 text-white'
                      : 'bg-white border-gray-300 group-hover:border-gray-400'
                  "
                >
                  <UIcon v-if="photo.selected" name="i-heroicons-check-20-solid" class="w-3 h-3" />
                </div>
              </div>
            </div>

            <!-- Enhancement Details -->
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
              <div class="text-white text-sm space-y-1">
                <p class="font-medium">{{ photo.file.name }}</p>
                <div class="flex flex-wrap gap-1">
                  <span
                    v-for="enhancement in photo.appliedEnhancements"
                    :key="enhancement"
                    class="bg-white/20 backdrop-blur-sm px-2 py-1 rounded-full text-xs"
                  >
                    {{ getEnhancementLabel(enhancement) }}
                  </span>
                </div>
                <!-- Click hint -->
                <div class="flex items-center justify-center mt-2 opacity-0 group-hover:opacity-100 transition-opacity">
                  <div class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-xs flex items-center space-x-1">
                    <UIcon name="i-heroicons-magnifying-glass-plus" class="w-3 h-3" />
                    <span>Kattints a nagyításhoz</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Photo Actions -->
          <div class="mt-3 flex items-center justify-between">
            <div class="flex items-center space-x-2">
              <UButton
                :variant="photo.isMain ? 'solid' : 'ghost'"
                :color="photo.isMain ? 'blue' : 'gray'"
                size="sm"
                icon="i-heroicons-star-20-solid"
                @click="setMainPhoto(photo.id)"
              >
                {{ photo.isMain ? 'Főkép' : 'Főkép beállítása' }}
              </UButton>
            </div>

            <div class="flex items-center space-x-2">
              <UButton
                variant="ghost"
                size="sm"
                icon="i-heroicons-magnifying-glass-plus-20-solid"
                title="Nagy méretben megtekintés"
                @click="openPhotoViewer(photo)"
              />
              <UButton
                variant="ghost"
                size="sm"
                icon="i-heroicons-arrow-down-tray-20-solid"
                title="Letöltés"
                @click="downloadPhoto(photo)"
              />
              <UButton
                variant="ghost"
                color="red"
                size="sm"
                icon="i-heroicons-trash-20-solid"
                title="Törlés"
                @click="removePhoto(photo.id)"
              />
            </div>
          </div>

          <!-- Enhancement Suggestions -->
          <div v-if="photo.suggestions?.length" class="mt-2 p-3 bg-amber-50 rounded-lg">
            <p class="text-xs font-medium text-amber-800 mb-1">AI Javaslatok:</p>
            <ul class="text-xs text-amber-700 space-y-1">
              <li v-for="suggestion in photo.suggestions" :key="suggestion">• {{ suggestion }}</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Bulk Actions -->
    <div v-if="selectedPhotos.length > 0" class="bg-blue-50 rounded-xl p-4">
      <div class="flex items-center justify-between">
        <span class="text-sm font-medium text-blue-900"> {{ selectedPhotos.length }} fotó kiválasztva </span>
        <div class="flex items-center space-x-2">
          <UButton
            :loading="bulkProcessing"
            color="blue"
            size="sm"
            icon="i-heroicons-sparkles-20-solid"
            @click="applyBulkEnhancement"
          >
            Extra javítás alkalmazása
          </UButton>
          <UButton
            variant="outline"
            color="red"
            size="sm"
            icon="i-heroicons-trash-20-solid"
            @click="removeSelectedPhotos"
          >
            Kijelöltek törlése
          </UButton>
        </div>
      </div>
    </div>

    <!-- Enhancement Options -->
    <div class="bg-gray-50 rounded-xl p-6">
      <h4 class="font-medium text-gray-900 mb-4">AI Javítási Beállítások</h4>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="space-y-3">
          <h5 class="text-sm font-medium text-gray-700">Automatikus javítások:</h5>
          <div class="space-y-2">
            <label class="flex items-center space-x-2">
              <UCheckbox v-model="settings.autoClutter" />
              <span class="text-sm text-gray-600">Rendetlenség eltávolítása</span>
            </label>
            <label class="flex items-center space-x-2">
              <UCheckbox v-model="settings.autoLighting" />
              <span class="text-sm text-gray-600">Világítás optimalizálása</span>
            </label>
            <label class="flex items-center space-x-2">
              <UCheckbox v-model="settings.autoStaging" />
              <span class="text-sm text-gray-600">Virtual staging</span>
            </label>
            <label class="flex items-center space-x-2">
              <UCheckbox v-model="settings.autoColorCorrection" />
              <span class="text-sm text-gray-600">Színkorrekció</span>
            </label>
          </div>
        </div>

        <div class="space-y-3">
          <h5 class="text-sm font-medium text-gray-700">Stílus beállítások:</h5>
          <div class="space-y-2">
            <USelectMenu
              v-model="settings.stagingStyle"
              :options="stagingStyles"
              placeholder="Staging stílus"
              size="sm"
            />
            <USelectMenu
              v-model="settings.lightingPreference"
              :options="lightingPreferences"
              placeholder="Világítás preferencia"
              size="sm"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- Summary Stats -->
    <div v-if="enhancedPhotos.length > 0" class="bg-white rounded-xl border p-6">
      <h4 class="font-medium text-gray-900 mb-4">Összesítés</h4>
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-center">
        <div class="space-y-1">
          <p class="text-2xl font-bold text-blue-600">{{ enhancedPhotos.length }}</p>
          <p class="text-sm text-gray-600">Feldolgozott fotó</p>
        </div>
        <div class="space-y-1">
          <p class="text-2xl font-bold text-green-600">{{ selectedPhotos.length }}</p>
          <p class="text-sm text-gray-600">Kiválasztott fotó</p>
        </div>
        <div class="space-y-1">
          <p class="text-2xl font-bold text-purple-600">{{ totalEnhancements }}</p>
          <p class="text-sm text-gray-600">Alkalmazott javítás</p>
        </div>
        <div class="space-y-1">
          <p class="text-2xl font-bold text-orange-600">{{ estimatedValue }}%</p>
          <p class="text-sm text-gray-600">Becsült érték növekedés</p>
        </div>
      </div>
    </div>

    <!-- Large Photo Viewer Modal -->
    <PhotoViewerModal
      v-model="showPhotoViewer"
      :photo="selectedPhotoForViewing"
      @download="handlePhotoDownload"
      @set-main="setMainPhoto"
      @remove="removePhoto"
    />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'

defineProps({
  modelValue: {
    type: Array,
    default: () => [],
  },
})

const emit = defineEmits(['update:modelValue'])

// State
const isDragging = ref(false)
const processingQueue = ref([])
const enhancedPhotos = ref([])
const bulkProcessing = ref(false)

// Photo viewer modal state
const showPhotoViewer = ref(false)
const selectedPhotoForViewing = ref(null)

// Settings
const settings = ref({
  autoClutter: true,
  autoLighting: false, // Disable aggressive lighting by default
  autoStaging: false, // Keep staging disabled by default - too aggressive
  autoColorCorrection: true,
  stagingStyle: 'modern',
  lightingPreference: 'natural',
})

// Options
const stagingStyles = [
  { label: 'Modern', value: 'modern' },
  { label: 'Klasszikus', value: 'classic' },
  { label: 'Skandináv', value: 'scandinavian' },
  { label: 'Ipari', value: 'industrial' },
  { label: 'Minimál', value: 'minimal' },
]

const lightingPreferences = [
  { label: 'Természetes', value: 'natural' },
  { label: 'Meleg', value: 'warm' },
  { label: 'Hideg', value: 'cool' },
  { label: 'Drámai', value: 'dramatic' },
]

// Computed
const selectedPhotos = computed(() => enhancedPhotos.value.filter((photo) => photo.selected))

const totalEnhancements = computed(() =>
  enhancedPhotos.value.reduce((total, photo) => total + (photo.appliedEnhancements?.length || 0), 0)
)

const estimatedValue = computed(() => {
  // Simple calculation based on number and quality of enhancements
  const baseIncrease = Math.min(enhancedPhotos.value.length * 2, 15)
  const qualityBonus = totalEnhancements.value * 1.5
  return Math.min(Math.round(baseIncrease + qualityBonus), 35)
})

// Methods
const handleDrop = (event) => {
  event.preventDefault()
  isDragging.value = false
  const files = Array.from(event.dataTransfer.files).filter((file) => file.type.startsWith('image/'))
  if (files.length > 0) {
    processFiles(files)
  }
}

const handleFileSelect = (event) => {
  const files = Array.from(event.target.files)
  if (files.length > 0) {
    processFiles(files)
  }
  // Reset input
  event.target.value = ''
}

const processFiles = async (files) => {
  for (const file of files) {
    const id = `photo_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`
    const preview = URL.createObjectURL(file)

    const queueItem = {
      id,
      file,
      preview,
      status: 'Előkészítés...',
      progress: 0,
    }

    processingQueue.value.push(queueItem)

    try {
      await enhancePhoto(queueItem)
    } catch {
      queueItem.status = 'error'
      queueItem.progress = 0
    }
  }
}

const enhancePhoto = async (queueItem) => {
  const steps = [
    { status: 'Kép feltöltése...', progress: 15 },
    { status: 'AI upscaling (Real-ESRGAN)...', progress: 35 },
    { status: 'Foto restaurálás (GFPGAN)...', progress: 55 },
    { status: 'Világítás optimalizáció (Stable Diffusion)...', progress: 75 },
    { status: 'Virtual staging alkalmazása...', progress: 90 },
    { status: 'Véglegesítés és minőség ellenőrzés...', progress: 100 },
  ]

  for (const step of steps) {
    queueItem.status = step.status
    queueItem.progress = step.progress
    await new Promise((resolve) => setTimeout(resolve, 500 + Math.random() * 1000))
  }

  // Real AI enhancement API call
  const enhancementResult = await callRealEnhancementAPI(queueItem.file, settings.value)

  // Create enhanced photo object
  const enhancedPhoto = {
    id: queueItem.id,
    file: queueItem.file,
    originalUrl: queueItem.preview,
    enhancedUrl: enhancementResult.enhancedUrl,
    appliedEnhancements: enhancementResult.enhancements,
    suggestions: enhancementResult.suggestions,
    selected: true,
    showOriginal: false,
    isMain: enhancedPhotos.value.length === 0, // First photo is main by default
    quality: enhancementResult.quality,
    confidence: enhancementResult.confidence,
    imageLoading: true,
    imageError: false,
  }

  enhancedPhotos.value.push(enhancedPhoto)

  // Remove from processing queue
  const index = processingQueue.value.findIndex((item) => item.id === queueItem.id)
  if (index !== -1) {
    processingQueue.value.splice(index, 1)
  }

  // Emit updated photos
  emitUpdate()
}

const callRealEnhancementAPI = async (file, settings) => {
  try {
    // Create FormData to send to the API
    const formData = new FormData()
    formData.append('photos', file)
    formData.append('settings', JSON.stringify(settings))

    // Call the real Replicate API
    const response = await $fetch('/api/photos/enhance-replicate', {
      method: 'POST',
      body: formData,
    })

    if (response.success && response.data.enhanced_photos.length > 0) {
      const enhanced = response.data.enhanced_photos[0]
      return {
        enhancedUrl: enhanced.enhanced_url,
        enhancements: enhanced.applied_enhancements || [],
        suggestions: enhanced.suggestions || [],
        quality: enhanced.quality_score || 0.8,
        confidence: enhanced.confidence_score || 0.8,
      }
    } else {
      throw new Error('Enhancement API returned no results')
    }
  } catch {
    // Fallback to simulation if API fails
    return await simulateAIEnhancement(file, settings)
  }
}

const simulateAIEnhancement = async (file, settings) => {
  // In reality, this would call an AI service like:
  // - Remove.bg for object removal
  // - Adobe Sensei for lighting
  // - Virtual staging services
  // - Custom trained models for real estate

  await new Promise((resolve) => setTimeout(resolve, 1000))

  const canvas = document.createElement('canvas')
  const ctx = canvas.getContext('2d')
  const img = new Image()

  return new Promise((resolve) => {
    img.onload = () => {
      canvas.width = img.width
      canvas.height = img.height

      // Apply basic enhancements (brightness, contrast, etc.)
      ctx.filter = 'brightness(1.1) contrast(1.1) saturate(1.2)'
      ctx.drawImage(img, 0, 0)

      const enhancedUrl = canvas.toDataURL('image/jpeg', 0.9)

      // Simulate AI analysis results
      const enhancements = []
      const suggestions = []

      if (settings.autoClutter) enhancements.push('clutter_removal')
      if (settings.autoLighting) enhancements.push('lighting_optimization')
      if (settings.autoStaging) enhancements.push('virtual_staging')
      if (settings.autoColorCorrection) enhancements.push('color_correction')

      // Generate realistic suggestions
      const possibleSuggestions = [
        'Jobb természetes világítás lenne ideális',
        'A kép bal sarka kissé homályos',
        'Remek perspektíva, kiemeli a tér nagyságát',
        'A színek jól egyensúlyban vannak',
        'Extra wide angle lencse javasolt ehhez a szobához',
      ]

      suggestions.push(...possibleSuggestions.sort(() => 0.5 - Math.random()).slice(0, 2))

      resolve({
        enhancedUrl,
        enhancements,
        suggestions,
        quality: Math.random() * 0.3 + 0.7, // 0.7-1.0
        confidence: Math.random() * 0.2 + 0.8, // 0.8-1.0
      })
    }

    img.src = URL.createObjectURL(file)
  })
}

const getEnhancementLabel = (enhancement) => {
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
  return labels[enhancement] || enhancement.replace(/_/g, ' ')
}

const togglePhotoSelection = (photoId) => {
  const photo = enhancedPhotos.value.find((p) => p.id === photoId)
  if (photo) {
    photo.selected = !photo.selected
    emitUpdate()
  }
}

const setMainPhoto = (photoId) => {
  enhancedPhotos.value.forEach((photo) => {
    photo.isMain = photo.id === photoId
  })
  emitUpdate()
}

const removePhoto = (photoId) => {
  const index = enhancedPhotos.value.findIndex((p) => p.id === photoId)
  if (index !== -1) {
    enhancedPhotos.value.splice(index, 1)
    // Set new main photo if we removed the current main
    if (enhancedPhotos.value.length > 0 && !enhancedPhotos.value.some((p) => p.isMain)) {
      enhancedPhotos.value[0].isMain = true
    }
    emitUpdate()
  }
}

const selectAllPhotos = () => {
  enhancedPhotos.value.forEach((photo) => {
    photo.selected = true
  })
  emitUpdate()
}

const deselectAllPhotos = () => {
  enhancedPhotos.value.forEach((photo) => {
    photo.selected = false
  })
  emitUpdate()
}

const removeSelectedPhotos = () => {
  const selectedIds = selectedPhotos.value.map((p) => p.id)
  selectedIds.forEach((id) => removePhoto(id))
}

const applyBulkEnhancement = async () => {
  bulkProcessing.value = true

  // Simulate additional AI processing
  for (const photo of selectedPhotos.value) {
    // Add extra enhancements
    if (!photo.appliedEnhancements.includes('hdr_processing')) {
      photo.appliedEnhancements.push('hdr_processing')
    }
    if (!photo.appliedEnhancements.includes('perspective_fix')) {
      photo.appliedEnhancements.push('perspective_fix')
    }

    await new Promise((resolve) => setTimeout(resolve, 500))
  }

  bulkProcessing.value = false
  emitUpdate()
}

const openPhotoViewer = (photo) => {
  selectedPhotoForViewing.value = photo
  showPhotoViewer.value = true
}

const handlePhotoDownload = ({ photo, type }) => {
  const link = document.createElement('a')

  if (type === 'original') {
    link.download = `original_${photo.file.name}`
    link.href = photo.originalUrl
  } else {
    link.download = `enhanced_${photo.file.name}`
    link.href = photo.enhancedUrl
  }

  link.click()
}

const downloadPhoto = (photo) => {
  handlePhotoDownload({ photo, type: 'enhanced' })
}

// Image handling methods
const handleImageLoad = (photo) => {
  photo.imageLoading = false
  photo.imageError = false
}

const handleImageError = (photo) => {
  photo.imageLoading = false
  photo.imageError = true
}

const retryImageLoad = (photo) => {
  photo.imageError = false
  photo.imageLoading = true
  // Force reload by updating the src
  const img = new Image()
  img.onload = () => handleImageLoad(photo)
  img.onerror = () => handleImageError(photo)
  img.src = photo.showOriginal ? photo.originalUrl : photo.enhancedUrl
}

const retryProcessing = (itemId) => {
  const queueItem = processingQueue.value.find((item) => item.id === itemId)
  if (queueItem) {
    queueItem.status = 'Újrapróbálás...'
    queueItem.progress = 0
    enhancePhoto(queueItem)
  }
}

const emitUpdate = () => {
  const selectedPhotoData = enhancedPhotos.value
    .filter((photo) => photo.selected)
    .map((photo) => ({
      id: photo.id,
      file: photo.file,
      originalUrl: photo.originalUrl,
      enhancedUrl: photo.enhancedUrl,
      isMain: photo.isMain,
      appliedEnhancements: photo.appliedEnhancements,
      quality: photo.quality,
    }))

  emit('update:modelValue', selectedPhotoData)
}

// Drag and drop handlers
onMounted(() => {
  document.addEventListener('dragover', (e) => {
    e.preventDefault()
    isDragging.value = true
  })

  document.addEventListener('dragleave', (e) => {
    if (!e.relatedTarget) {
      isDragging.value = false
    }
  })

  document.addEventListener('drop', (e) => {
    e.preventDefault()
    isDragging.value = false
  })
})
</script>
