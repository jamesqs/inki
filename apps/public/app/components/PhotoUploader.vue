<template>
  <div class="w-full">
    <!-- Upload Area -->
    <div
      v-if="!maxReached"
      :class="[
        'relative border-2 border-dashed rounded-3xl p-8 text-center transition-all cursor-pointer',
        isDragging ? 'border-black bg-gray-50' : 'border-gray-300 hover:border-gray-400',
        uploading ? 'opacity-50 pointer-events-none' : '',
      ]"
      @drop.prevent="handleDrop"
      @dragover.prevent="isDragging = true"
      @dragleave.prevent="isDragging = false"
      @click="triggerFileInput"
    >
      <input
        ref="fileInput"
        type="file"
        multiple
        accept="image/jpeg,image/png,image/jpg,image/webp"
        class="hidden"
        :disabled="uploading"
        @change="handleFileSelect"
      />

      <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
        />
      </svg>

      <h3 class="text-lg font-medium text-gray-900 mb-2">
        {{ uploading ? 'Feltöltés folyamatban...' : 'Fotók feltöltése' }}
      </h3>
      <p class="text-sm text-gray-600 mb-4">Húzd ide a képeket vagy kattints a tallózáshoz</p>

      <div class="flex items-center justify-center">
        <InkiButton variant="primary" :disabled="uploading"> Tallózás </InkiButton>
      </div>

      <p class="text-xs text-gray-500 mt-4">
        Támogatott formátumok: JPG, PNG, WEBP<br />
        A képek automatikusan Full HD-ra (1920x1080) méretezésre kerülnek<br />
        Maximum {{ maxPhotos }} fotó tölthető fel ({{ remainingSlots }} hely maradt)
      </p>
    </div>

    <!-- Upload Progress -->
    <div v-if="uploading" class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-2xl">
      <div class="flex items-center gap-3">
        <svg
          class="animate-spin h-5 w-5 text-blue-600"
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
        >
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          />
        </svg>
        <span class="text-sm font-medium text-blue-900">{{ uploadProgress }}</span>
      </div>
    </div>

    <!-- Error Message -->
    <div v-if="error" class="mt-4 p-4 bg-red-50 border border-red-200 rounded-2xl">
      <p class="text-sm text-red-700">{{ error }}</p>
    </div>

    <!-- Photo Grid -->
    <div v-if="photos && photos.length > 0" class="mt-6 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
      <div
        v-for="(photo, index) in sortedPhotos"
        :key="photo.id"
        draggable="true"
        class="relative group aspect-square rounded-2xl overflow-hidden bg-gray-100 transition-all duration-200 cursor-move hover:shadow-lg"
        :class="[
          draggedIndex === index ? 'opacity-50 scale-95' : 'opacity-100',
          dragOverIndex === index && draggedIndex !== index
            ? 'border-4 border-blue-500 scale-105'
            : 'border-2 border-gray-200',
        ]"
        @dragstart="handlePhotoDragStart(index, $event)"
        @dragover.prevent="handlePhotoDragOver(index)"
        @drop.prevent="handlePhotoDrop(index)"
        @dragend="handlePhotoDragEnd"
      >
        <!-- Photo Image -->
        <img
          :src="photo.url"
          :alt="photo.name"
          class="absolute inset-0 w-full h-full object-cover"
          @load="handleImageLoad(photo.url)"
          @error="handleImageError(photo.url)"
        />

        <!-- Delete Button - Always visible -->
        <button
          class="absolute top-2 right-2 p-2 bg-red-500 hover:bg-red-600 text-white rounded-full cursor-pointer shadow-lg z-10 transition-opacity"
          :disabled="deleting"
          @click="deletePhoto(photo.id)"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
            />
          </svg>
        </button>

        <!-- Mobile: Reorder buttons (always visible on small screens) -->
        <div class="absolute bottom-2 left-2 right-2 flex justify-center gap-2 md:hidden">
          <!-- Move Left -->
          <button
            v-if="index > 0"
            class="p-2 bg-gray-700 hover:bg-gray-800 text-white rounded-full cursor-pointer shadow-lg"
            :disabled="reordering"
            @click="movePhoto(index, -1)"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
          </button>

          <!-- Move Right -->
          <button
            v-if="index < photos.length - 1"
            class="p-2 bg-gray-700 hover:bg-gray-800 text-white rounded-full cursor-pointer shadow-lg"
            :disabled="reordering"
            @click="movePhoto(index, 1)"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </button>
        </div>

        <!-- Desktop: Reorder buttons -->
        <div
          class="hidden md:flex absolute top-1/2 left-0 right-0 -translate-y-1/2 justify-between px-2 pointer-events-none"
        >
          <!-- Move Left -->
          <button
            v-if="index > 0"
            class="p-2 bg-gray-700 hover:bg-gray-800 text-white rounded-full cursor-pointer shadow-lg pointer-events-auto"
            :disabled="reordering"
            @click="movePhoto(index, -1)"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
          </button>

          <!-- Move Right -->
          <button
            v-if="index < photos.length - 1"
            class="p-2 bg-gray-700 hover:bg-gray-800 text-white rounded-full cursor-pointer shadow-lg pointer-events-auto"
            :disabled="reordering"
            @click="movePhoto(index, 1)"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </button>
        </div>

        <!-- First Photo Badge -->
        <div
          v-if="index === 0"
          class="absolute top-2 left-2 bg-black text-white text-xs font-medium px-2 py-1 rounded-full z-10"
        >
          Főfotó
        </div>

        <!-- Photo Order -->
        <div
          class="absolute bottom-2 right-2 bg-black bg-opacity-75 text-white text-xs font-medium px-2 py-1 rounded-full z-10"
        >
          {{ index + 1 }}
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'

const props = defineProps({
  estateId: {
    type: [Number, String],
    required: true,
  },
  photos: {
    type: Array,
    default: () => [],
  },
  maxPhotos: {
    type: Number,
    default: 20,
  },
})

const emit = defineEmits(['uploaded', 'deleted', 'reordered'])

const config = useRuntimeConfig()
const { token } = useAuth()

const fileInput = ref<HTMLInputElement>()
const isDragging = ref(false)
const uploading = ref(false)
const deleting = ref(false)
const reordering = ref(false)
const error = ref('')
const uploadProgress = ref('')

// Drag & drop state for photo reordering
const draggedIndex = ref<number | null>(null)
const dragOverIndex = ref<number | null>(null)

const sortedPhotos = computed(() => {
  if (!props.photos) return []
  const sorted = [...props.photos].sort((a, b) => (a.order ?? 0) - (b.order ?? 0))
  return sorted
})

const remainingSlots = computed(() => {
  return props.maxPhotos - (props.photos?.length || 0)
})

const maxReached = computed(() => {
  return (props.photos?.length || 0) >= props.maxPhotos
})

const triggerFileInput = () => {
  if (!uploading.value && !maxReached.value) {
    fileInput.value?.click()
  }
}

const handleFileSelect = (event: Event) => {
  const target = event.target as HTMLInputElement
  const files = target.files
  if (files && files.length > 0) {
    uploadFiles(Array.from(files))
  }
}

const handleDrop = (event: DragEvent) => {
  isDragging.value = false
  const files = event.dataTransfer?.files
  if (files && files.length > 0) {
    uploadFiles(Array.from(files))
  }
}

const resizeImage = async (file: File, maxWidth = 1920, maxHeight = 1080): Promise<File> => {
  return new Promise((resolve, reject) => {
    const img = new Image()
    const canvas = document.createElement('canvas')
    const ctx = canvas.getContext('2d')

    img.onload = () => {
      let width = img.width
      let height = img.height

      // Calculate new dimensions maintaining aspect ratio
      if (width > maxWidth || height > maxHeight) {
        const aspectRatio = width / height

        if (width > height) {
          width = maxWidth
          height = width / aspectRatio
        } else {
          height = maxHeight
          width = height * aspectRatio
        }

        // Ensure we don't exceed either dimension
        if (width > maxWidth) {
          width = maxWidth
          height = width / aspectRatio
        }
        if (height > maxHeight) {
          height = maxHeight
          width = height * aspectRatio
        }
      }

      canvas.width = width
      canvas.height = height

      // Draw image on canvas with new dimensions
      ctx?.drawImage(img, 0, 0, width, height)

      // Convert canvas to blob
      canvas.toBlob(
        (blob) => {
          if (blob) {
            // Create new file from blob with original name
            const resizedFile = new File([blob], file.name, {
              type: 'image/jpeg',
              lastModified: Date.now(),
            })
            resolve(resizedFile)
          } else {
            reject(new Error('Failed to create blob'))
          }
        },
        'image/jpeg',
        0.9
      ) // 90% quality JPEG
    }

    img.onerror = () => {
      reject(new Error('Failed to load image'))
    }

    // Load the image
    img.src = URL.createObjectURL(file)
  })
}

const uploadFiles = async (files: File[]) => {
  error.value = ''

  // Check if adding these files would exceed max
  const totalAfterUpload = (props.photos?.length || 0) + files.length
  if (totalAfterUpload > props.maxPhotos) {
    error.value = `Maximum ${props.maxPhotos} fotó tölthető fel. Jelenleg ${props.photos?.length || 0} fotód van.`
    return
  }

  // Validate file types and sizes
  const validFiles = []
  for (const file of files) {
    if (!file.type.match(/^image\/(jpeg|jpg|png|webp)$/)) {
      error.value = `Érvénytelen fájltípus: ${file.name}. Csak JPG, PNG, WEBP formátumok támogatottak.`
      continue
    }
    if (file.size > 10 * 1024 * 1024) {
      error.value = `Túl nagy fájl: ${file.name}. Maximum 10 MB engedélyezett.`
      continue
    }
    validFiles.push(file)
  }

  if (validFiles.length === 0) return

  uploading.value = true
  uploadProgress.value = `Képek átméretezése...`

  try {
    // Resize all images before upload
    const resizedFiles = []
    for (let i = 0; i < validFiles.length; i++) {
      uploadProgress.value = `Átméretezés: ${i + 1} / ${validFiles.length}`
      try {
        const resizedFile = await resizeImage(validFiles[i])
        resizedFiles.push(resizedFile)
      } catch {
        // If resize fails, use original
        resizedFiles.push(validFiles[i])
      }
    }

    // Upload in batches to avoid 413 error
    const BATCH_SIZE = 3
    let lastResponse = null

    for (let i = 0; i < resizedFiles.length; i += BATCH_SIZE) {
      const batch = resizedFiles.slice(i, i + BATCH_SIZE)
      const batchNumber = Math.floor(i / BATCH_SIZE) + 1
      const totalBatches = Math.ceil(resizedFiles.length / BATCH_SIZE)

      uploadProgress.value = `Feltöltés: ${batchNumber}. csomag / ${totalBatches} (${Math.min(i + BATCH_SIZE, resizedFiles.length)} / ${resizedFiles.length} kép)`

      const formData = new FormData()
      batch.forEach((file) => {
        formData.append('photos[]', file)
      })

      const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate/${props.estateId}/photos`, {
        method: 'POST',
        headers: {
          Authorization: `Bearer ${token.value}`,
        },
        body: formData,
      })

      if (response.success && response.photos) {
        // Keep only the last response (which contains all photos)
        lastResponse = response.photos
      }
    }

    // Emit only the last response (contains all photos including newly uploaded)
    if (lastResponse) {
      emit('uploaded', lastResponse)
    }

    // Clear file input
    if (fileInput.value) {
      fileInput.value.value = ''
    }
  } catch (err: unknown) {
    const fetchError = err as { data?: { message?: string } }
    error.value = fetchError.data?.message || 'Hiba történt a feltöltés során.'
  } finally {
    uploading.value = false
    uploadProgress.value = ''
  }
}

const deletePhoto = async (photoId: number) => {
  if (!confirm('Biztosan törölni szeretnéd ezt a fotót?')) return

  error.value = ''
  deleting.value = true

  try {
    const response = await $fetch(
      `${config.public.apiUrl}/private/v1/user/estate/${props.estateId}/photos/${photoId}`,
      {
        method: 'DELETE',
        headers: {
          Authorization: `Bearer ${token.value}`,
          Accept: 'application/json',
        },
      }
    )

    if (response.success) {
      emit('deleted', response.photos)
    }
  } catch (err: unknown) {
    const fetchError = err as { data?: { message?: string } }
    error.value = fetchError.data?.message || 'Hiba történt a törlés során.'
  } finally {
    deleting.value = false
  }
}

const movePhoto = async (currentIndex: number, direction: number) => {
  const newIndex = currentIndex + direction
  if (newIndex < 0 || newIndex >= sortedPhotos.value.length) return

  error.value = ''
  reordering.value = true

  try {
    // Create new array with swapped items
    const newOrder = [...sortedPhotos.value]
    const temp = newOrder[currentIndex]
    newOrder[currentIndex] = newOrder[newIndex]
    newOrder[newIndex] = temp

    // Update order values
    const reorderedPhotos = newOrder.map((photo, index) => ({
      ...photo,
      order: index,
    }))

    const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate/${props.estateId}/photos/reorder`, {
      method: 'PUT',
      headers: {
        Authorization: `Bearer ${token.value}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: { photos: reorderedPhotos },
    })

    if (response.success) {
      emit('reordered', response.photos)
    }
  } catch (err: unknown) {
    const fetchError = err as { data?: { message?: string } }
    error.value = fetchError.data?.message || 'Hiba történt a rendezés során.'
  } finally {
    reordering.value = false
  }
}

const handleImageLoad = (_url: string) => {
  // Image loaded successfully
}

const handleImageError = (_url: string) => {
  // Image failed to load - UI shows broken image placeholder
}

// Drag & drop handlers for photo reordering
const handlePhotoDragStart = (index: number, event: DragEvent) => {
  draggedIndex.value = index
  if (event.dataTransfer) {
    event.dataTransfer.effectAllowed = 'move'
    event.dataTransfer.setData('text/html', '')
  }
}

const handlePhotoDragOver = (index: number) => {
  if (draggedIndex.value !== null && draggedIndex.value !== index) {
    dragOverIndex.value = index
  }
}

const handlePhotoDrop = async (dropIndex: number) => {
  if (draggedIndex.value === null || draggedIndex.value === dropIndex) {
    draggedIndex.value = null
    dragOverIndex.value = null
    return
  }

  error.value = ''
  reordering.value = true

  try {
    // Reorder the photos array
    const newOrder = [...sortedPhotos.value]
    const draggedPhoto = newOrder[draggedIndex.value]
    newOrder.splice(draggedIndex.value, 1)
    newOrder.splice(dropIndex, 0, draggedPhoto)

    // Update order values
    const reorderedPhotos = newOrder.map((photo, index) => ({
      ...photo,
      order: index,
    }))

    const response = await $fetch(`${config.public.apiUrl}/private/v1/user/estate/${props.estateId}/photos/reorder`, {
      method: 'PUT',
      headers: {
        Authorization: `Bearer ${token.value}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: { photos: reorderedPhotos },
    })

    if (response.success) {
      emit('reordered', response.photos)
    }
  } catch (err: unknown) {
    const fetchError = err as { data?: { message?: string } }
    error.value = fetchError.data?.message || 'Hiba történt a rendezés során.'
  } finally {
    reordering.value = false
    draggedIndex.value = null
    dragOverIndex.value = null
  }
}

const handlePhotoDragEnd = () => {
  draggedIndex.value = null
  dragOverIndex.value = null
}
</script>
