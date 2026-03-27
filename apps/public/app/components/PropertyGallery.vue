<template>
  <div class="relative group/gallery">
    <!-- Main Image Display -->
    <div
      class="h-72 md:h-[500px] bg-gray-200 overflow-hidden rounded-3xl"
      @touchstart="handleTouchStart"
      @touchmove="handleTouchMove"
      @touchend="handleTouchEnd"
    >
      <img
        :src="images[currentImageIndex] || '/placeholder-property.jpg'"
        :alt="title"
        class="w-full h-full object-cover"
        draggable="false"
      />
      <!-- Watermarks -->
      <div class="absolute inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="absolute top-12 left-8 opacity-20 -rotate-12">
          <LogoNewWide class="h-6 w-auto" />
        </div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-15 rotate-[-20deg]">
          <LogoNewWide class="h-14 w-auto" />
        </div>
        <div class="absolute bottom-24 right-8 opacity-20 rotate-12">
          <LogoNewWide class="h-6 w-auto" />
        </div>
        <div class="absolute top-1/4 right-12 opacity-15 rotate-6">
          <LogoNewWide class="h-5 w-auto" />
        </div>
        <div class="absolute bottom-1/3 left-12 opacity-15 -rotate-6">
          <LogoNewWide class="h-5 w-auto" />
        </div>
      </div>
    </div>

    <!-- Navigation Arrows (like PropertyCard) -->
    <template v-if="images.length > 1">
      <button
        aria-label="Előző kép"
        class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-black/50 hover:bg-black/70 rounded-full flex items-center justify-center transition-all opacity-100 lg:opacity-0 lg:group-hover/gallery:opacity-100"
        @click="previousImage"
      >
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
      </button>
      <button
        aria-label="Következő kép"
        class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-black/50 hover:bg-black/70 rounded-full flex items-center justify-center transition-all opacity-100 lg:opacity-0 lg:group-hover/gallery:opacity-100"
        @click="nextImage"
      >
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </button>

      <!-- Dot indicators (like PropertyCard) -->
      <div class="absolute bottom-14 left-1/2 -translate-x-1/2 flex items-center gap-1.5">
        <span
          v-for="(image, index) in images.slice(0, 5)"
          :key="index"
          :class="[
            'rounded-full transition-all cursor-pointer',
            currentImageIndex === index ? 'bg-white w-5 h-2' : 'bg-white/60 w-2 h-2',
          ]"
          @click="currentImageIndex = index"
        />
        <span v-if="images.length > 5" class="text-white text-xs font-medium bg-black/50 px-2 py-0.5 rounded-full ml-1"
          >{{ currentImageIndex + 1 }}/{{ images.length }}</span
        >
      </div>
    </template>

    <!-- Image Counter -->
    <div
      v-if="images.length > 1"
      class="absolute bottom-4 right-4 bg-black/70 text-white px-3 py-1 rounded-full text-sm"
    >
      {{ currentImageIndex + 1 }} / {{ images.length }}
    </div>

    <!-- Gallery Button -->
    <button
      v-if="images.length > 1"
      class="absolute bottom-4 left-4 bg-white text-gray-800 px-4 py-2 rounded-lg shadow-lg hover:bg-gray-100 transition-colors flex items-center"
      @click="openGallery()"
    >
      <PhotoIcon class="w-5 h-5 mr-2" />
      Összes fotó ({{ images.length }})
    </button>

    <!-- Fullscreen Gallery Modal -->
    <Teleport to="body">
      <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div v-if="galleryOpen" class="fixed inset-0 z-[9999] flex items-center justify-center md:p-4">
          <!-- Backdrop -->
          <div class="absolute inset-0 bg-black/90 md:bg-black/80" @click="closeGallery" />

          <!-- Modal Content -->
          <div
            class="relative bg-white md:rounded-3xl shadow-2xl w-full md:max-w-6xl h-full md:max-h-[90vh] overflow-hidden flex flex-col"
          >
            <!-- Header -->
            <div class="flex items-center justify-between p-3 md:p-4 border-b border-gray-200">
              <div class="flex items-center gap-2 md:gap-3 min-w-0">
                <PhotoIcon class="w-5 h-5 md:w-6 md:h-6 text-gray-600 shrink-0" />
                <span class="font-semibold text-gray-900 text-sm md:text-base truncate">{{ title }}</span>
                <span class="text-sm text-gray-500 shrink-0">{{ currentImageIndex + 1 }} / {{ images.length }}</span>
              </div>
              <button class="p-2 hover:bg-gray-100 rounded-full transition-colors shrink-0" @click="closeGallery">
                <XMarkIcon class="w-6 h-6 text-gray-600" />
              </button>
            </div>

            <!-- Gallery Content - vertical on mobile, horizontal on desktop -->
            <div class="flex flex-col md:flex-row flex-1 overflow-hidden">
              <!-- Main Image Area -->
              <div
                class="flex-1 relative bg-gray-100 flex items-center justify-center p-2 md:p-4"
                @touchstart="handleGalleryTouchStart"
                @touchmove="handleGalleryTouchMove"
                @touchend="handleGalleryTouchEnd"
              >
                <!-- Navigation Arrows - hidden on mobile, visible on desktop -->
                <button
                  v-if="images.length > 1"
                  class="hidden md:flex absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/90 hover:bg-white rounded-full shadow-lg items-center justify-center transition-all z-10"
                  @click="previousImage"
                >
                  <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                  </svg>
                </button>

                <div class="relative w-full h-full flex items-center justify-center">
                  <img
                    :src="images[currentImageIndex]"
                    :alt="`${title} - Image ${currentImageIndex + 1}`"
                    class="max-w-full max-h-full md:max-h-[70vh] object-contain rounded-xl"
                    draggable="false"
                  />
                  <!-- Watermarks -->
                  <div class="absolute inset-0 pointer-events-none overflow-hidden rounded-xl" aria-hidden="true">
                    <div class="absolute top-8 left-8 opacity-20 -rotate-12">
                      <LogoNewWide class="h-6 w-auto" />
                    </div>
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-15 rotate-[-20deg]">
                      <LogoNewWide class="h-12 w-auto" />
                    </div>
                    <div class="absolute bottom-8 right-8 opacity-20 rotate-12">
                      <LogoNewWide class="h-6 w-auto" />
                    </div>
                    <div class="absolute top-1/4 right-12 opacity-15 rotate-6">
                      <LogoNewWide class="h-5 w-auto" />
                    </div>
                    <div class="absolute bottom-1/3 left-12 opacity-15 -rotate-6">
                      <LogoNewWide class="h-5 w-auto" />
                    </div>
                  </div>
                </div>

                <button
                  v-if="images.length > 1"
                  class="hidden md:flex absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/90 hover:bg-white rounded-full shadow-lg items-center justify-center transition-all z-10"
                  @click="nextImage"
                >
                  <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </button>
              </div>

              <!-- Thumbnail Strip - horizontal on mobile (bottom), vertical sidebar on desktop (right) -->
              <div
                v-if="images.length > 1"
                ref="thumbnailContainer"
                class="flex md:flex-col gap-2 p-2 bg-gray-50 border-t md:border-t-0 md:border-l border-gray-200 overflow-x-auto md:overflow-x-hidden md:overflow-y-auto md:w-32 shrink-0"
              >
                <button
                  v-for="(image, index) in images"
                  :key="index"
                  :ref="
                    (el) => {
                      if (el) thumbnailRefs[index] = el
                    }
                  "
                  :class="[
                    'shrink-0 w-16 h-16 md:w-full md:h-auto md:aspect-square rounded-lg overflow-hidden border-2 transition-all relative',
                    index === currentImageIndex
                      ? 'border-primary ring-2 ring-primary/30'
                      : 'border-transparent hover:border-gray-300',
                  ]"
                  @click="currentImageIndex = index"
                >
                  <img :src="image" :alt="`Thumbnail ${index + 1}`" class="w-full h-full object-cover" />
                  <!-- Watermark -->
                  <div class="absolute inset-0 flex items-center justify-center pointer-events-none" aria-hidden="true">
                    <LogoNewWide class="h-3 w-auto opacity-30 rotate-[-15deg]" />
                  </div>
                </button>
              </div>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script setup>
import { PhotoIcon, XMarkIcon } from '@heroicons/vue/24/outline'
import { ref } from 'vue'

const props = defineProps({
  images: {
    type: Array,
    default: () => [],
  },
  title: {
    type: String,
    default: 'Property',
  },
  initialIndex: {
    type: Number,
    default: 0,
  },
  propertyId: {
    type: Number,
    default: null,
  },
})

const emit = defineEmits(['galleryInteraction'])

const currentImageIndex = ref(props.initialIndex)
const galleryOpen = ref(false)
const thumbnailContainer = ref(null)
const thumbnailRefs = ref({})

// Touch/swipe handling for main image on detail page
const touchStartX = ref(0)
const touchEndX = ref(0)
const touchStartY = ref(0)
const touchEndY = ref(0)
const minSwipeDistance = 50

const handleTouchStart = (e) => {
  touchStartX.value = e.touches[0].clientX
  touchStartY.value = e.touches[0].clientY
}

const handleTouchMove = (e) => {
  touchEndX.value = e.touches[0].clientX
  touchEndY.value = e.touches[0].clientY
}

const handleTouchEnd = () => {
  if (props.images.length <= 1) return
  const deltaX = touchStartX.value - touchEndX.value
  const deltaY = Math.abs(touchStartY.value - touchEndY.value)
  const absDeltaX = Math.abs(deltaX)
  if (absDeltaX > minSwipeDistance && absDeltaX > deltaY * 1.5) {
    if (deltaX > 0) nextImage()
    else previousImage()
  }
}

// Touch/swipe handling for fullscreen gallery modal
const galleryTouchStartX = ref(0)
const galleryTouchEndX = ref(0)
const galleryTouchStartY = ref(0)
const galleryTouchEndY = ref(0)

const handleGalleryTouchStart = (e) => {
  galleryTouchStartX.value = e.touches[0].clientX
  galleryTouchStartY.value = e.touches[0].clientY
}

const handleGalleryTouchMove = (e) => {
  galleryTouchEndX.value = e.touches[0].clientX
  galleryTouchEndY.value = e.touches[0].clientY
}

const handleGalleryTouchEnd = () => {
  if (props.images.length <= 1) return
  const deltaX = galleryTouchStartX.value - galleryTouchEndX.value
  const deltaY = Math.abs(galleryTouchStartY.value - galleryTouchEndY.value)
  const absDeltaX = Math.abs(deltaX)
  if (absDeltaX > minSwipeDistance && absDeltaX > deltaY * 1.5) {
    if (deltaX > 0) nextImage()
    else previousImage()
  }
}

// Scroll active thumbnail into view
const scrollThumbnailIntoView = (index) => {
  const el = thumbnailRefs.value[index]
  if (el?.$el) {
    el.$el.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' })
  } else if (el) {
    el.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' })
  }
}

watch(currentImageIndex, (newIndex) => {
  if (galleryOpen.value) {
    scrollThumbnailIntoView(newIndex)
  }
})

// Watch for initialIndex changes
watch(
  () => props.initialIndex,
  (newIndex) => {
    currentImageIndex.value = newIndex
  }
)

const nextImage = () => {
  currentImageIndex.value = (currentImageIndex.value + 1) % props.images.length

  // Emit gallery interaction event
  if (galleryOpen.value) {
    emit('galleryInteraction', { action: 'next', imageIndex: currentImageIndex.value })
  }
}

const previousImage = () => {
  currentImageIndex.value = currentImageIndex.value === 0 ? props.images.length - 1 : currentImageIndex.value - 1

  // Emit gallery interaction event
  if (galleryOpen.value) {
    emit('galleryInteraction', { action: 'prev', imageIndex: currentImageIndex.value })
  }
}

const openGallery = (index = null) => {
  if (index !== null) {
    currentImageIndex.value = index
  }
  galleryOpen.value = true
  document.body.style.overflow = 'hidden'

  // Emit gallery interaction event
  emit('galleryInteraction', { action: 'open', imageIndex: currentImageIndex.value })
}

const closeGallery = () => {
  galleryOpen.value = false
  document.body.style.overflow = 'auto'
}

// Expose methods to parent component
defineExpose({
  openGallery,
  closeGallery,
})

// Keyboard navigation
onMounted(() => {
  const handleKeydown = (e) => {
    if (galleryOpen.value) {
      if (e.key === 'Escape') {
        closeGallery()
      } else if (e.key === 'ArrowLeft') {
        previousImage()
      } else if (e.key === 'ArrowRight') {
        nextImage()
      }
    }
  }

  window.addEventListener('keydown', handleKeydown)

  onUnmounted(() => {
    window.removeEventListener('keydown', handleKeydown)
    document.body.style.overflow = 'auto'
  })
})
</script>
