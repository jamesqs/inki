<script setup lang="ts">
interface Photo {
  id: string
  url: string
  name: string
  order: number
  analysis?: PhotoAnalysis
}

interface PhotoAnalysis {
  score: number
  issues: string[]
  suggestion: string
  error?: boolean
}

const props = defineProps<{
  existingPhotos?: Photo[]
  estateId?: number
}>()

const emit = defineEmits<{
  uploaded: [photos: Photo[]]
  deleted: [photoId: string]
  reordered: [photos: Photo[]]
  analyzed: [analysis: Record<string, PhotoAnalysis>]
}>()

const { api } = useApi()
const config = useRuntimeConfig()
const storageBaseUrl = config.public.storageBaseUrl as string

const modalRef = ref<HTMLElement | null>(null)
const files = ref<File[]>([])
const uploading = ref(false)
const uploadProgress = ref('')
const dragOver = ref(false)
const fileInput = ref<HTMLInputElement | null>(null)

// AI analysis state
const analyzing = ref(false)
const analysisResults = ref<Record<string, PhotoAnalysis>>({})
const activeTooltip = ref<string | null>(null)
const analysisError = ref('')
const analyzingPhotoId = ref<string | null>(null)

const allPhotos = computed(() => props.existingPhotos ?? [])

// Build analysis map from photos' embedded analysis data
watch(() => props.existingPhotos, (photos) => {
  if (!photos) return
  const map: Record<string, PhotoAnalysis> = {}
  for (const p of photos) {
    if (p.analysis && !p.analysis.error) {
      map[p.id] = p.analysis
    }
  }
  // Merge with any fresh results (from current session's runAnalysis)
  analysisResults.value = { ...map, ...analysisResults.value }
}, { immediate: true })

function getAnalysis(photoId: string): PhotoAnalysis | null {
  return analysisResults.value[photoId] ?? null
}

function dotColor(dotIndex: number, score: number): string {
  if (dotIndex > score) return 'bg-gray-400/50'
  if (score >= 4) return 'bg-emerald-400'
  if (score === 3) return 'bg-yellow-400'
  return 'bg-red-400'
}

function scoreBgColor(score: number): string {
  if (score >= 4) return 'bg-emerald-500'
  if (score === 3) return 'bg-yellow-500'
  return 'bg-red-500'
}

const analysisProgress = ref('')

async function runAnalysis() {
  if (!props.estateId || !allPhotos.value.length) return

  // Filter photos that don't have analysis yet
  const photosToAnalyze = allPhotos.value.filter((p) => !p.analysis && !analysisResults.value[p.id])

  if (photosToAnalyze.length === 0) {
    analysisError.value = ''
    analysisProgress.value = 'Minden kép már elemezve van.'
    setTimeout(() => { analysisProgress.value = '' }, 3000)
    return
  }

  analyzing.value = true
  analysisError.value = ''

  let done = 0
  let failed = 0

  for (const photo of photosToAnalyze) {
    done++
    analyzingPhotoId.value = photo.id
    analysisProgress.value = `Elemzés: ${done}/${photosToAnalyze.length}...`

    try {
      const res = await api<{ success: boolean; analysis: PhotoAnalysis; cached?: boolean }>(
        `/private/v1/partner/estate/${props.estateId}/photos/${photo.id}/analyze`,
        { method: 'POST' },
      )
      analysisResults.value = { ...analysisResults.value, [photo.id]: res.analysis }
    } catch (e: unknown) {
      console.error('Analysis error for photo', photo.id, e)
      failed++
    }
  }

  analyzing.value = false
  analyzingPhotoId.value = null

  if (failed === photosToAnalyze.length) {
    analysisError.value = 'Az AI képelemzés nem sikerült. Ellenőrizd az API kulcsot.'
    analysisProgress.value = ''
  } else {
    analysisProgress.value = `Kész! ${done - failed}/${photosToAnalyze.length} kép elemezve.`
    emit('analyzed', analysisResults.value)
    setTimeout(() => { analysisProgress.value = '' }, 5000)
  }
}

// Drag & drop reorder — track drag vs click
const draggedPhotoId = ref<string | null>(null)
const dragOverPhotoId = ref<string | null>(null)
const reordering = ref(false)
const didDrag = ref(false)

function onPhotoDragStart(event: DragEvent, photoId: string) {
  didDrag.value = true
  draggedPhotoId.value = photoId
  if (event.dataTransfer) {
    event.dataTransfer.effectAllowed = 'move'
    event.dataTransfer.setData('text/plain', photoId)
  }
}

function onPhotoDragOver(event: DragEvent, photoId: string) {
  event.preventDefault()
  if (event.dataTransfer) event.dataTransfer.dropEffect = 'move'
  dragOverPhotoId.value = photoId
}

function onPhotoDragLeave() {
  dragOverPhotoId.value = null
}

async function onPhotoDrop(event: DragEvent, targetPhotoId: string) {
  event.preventDefault()
  dragOverPhotoId.value = null

  if (!draggedPhotoId.value || draggedPhotoId.value === targetPhotoId || !props.estateId) {
    draggedPhotoId.value = null
    return
  }

  const photos = [...allPhotos.value]
  const fromIndex = photos.findIndex((p) => p.id === draggedPhotoId.value)
  const toIndex = photos.findIndex((p) => p.id === targetPhotoId)

  if (fromIndex === -1 || toIndex === -1) {
    draggedPhotoId.value = null
    return
  }

  const [moved] = photos.splice(fromIndex, 1)
  photos.splice(toIndex, 0, moved)

  const reorderedPhotos = photos.map((p, i) => ({ ...p, order: i }))
  emit('reordered', reorderedPhotos)

  draggedPhotoId.value = null
  reordering.value = true

  try {
    await api(`/private/v1/partner/estate/${props.estateId}/photos/reorder`, {
      method: 'PUT',
      body: { photo_ids: reorderedPhotos.map((p) => p.id) },
    })
  } catch (e) {
    console.error('Reorder error:', e)
  } finally {
    reordering.value = false
  }
}

function onPhotoDragEnd() {
  draggedPhotoId.value = null
  dragOverPhotoId.value = null
  // Reset didDrag after a tick so click handler can check it
  setTimeout(() => { didDrag.value = false }, 0)
}

function onPhotoClick(photoId: string) {
  if (didDrag.value) return
  // Open modal if there's analysis data
  if (getAnalysis(photoId)) {
    activeTooltip.value = photoId
    modalOpen.value = true
  }
}

// Modal state
const modalOpen = ref(false)
const modalPhotoIndex = computed(() => allPhotos.value.findIndex((p) => p.id === activeTooltip.value))

function modalPrev() {
  const idx = modalPhotoIndex.value
  if (idx <= 0) return
  activeTooltip.value = allPhotos.value[idx - 1].id
}

function modalNext() {
  const idx = modalPhotoIndex.value
  if (idx >= allPhotos.value.length - 1) return
  activeTooltip.value = allPhotos.value[idx + 1].id
}

function closeModal() {
  modalOpen.value = false
  activeTooltip.value = null
}

function onModalKeydown(e: KeyboardEvent) {
  if (e.key === 'ArrowLeft') modalPrev()
  else if (e.key === 'ArrowRight') modalNext()
  else if (e.key === 'Escape') closeModal()
}

watch(modalOpen, (open) => {
  if (open) nextTick(() => modalRef.value?.focus())
})

function photoUrl(photo: Photo): string {
  if (photo.url.startsWith('http')) return photo.url
  return storageBaseUrl + photo.url
}

function openFileDialog() {
  fileInput.value?.click()
}

function onFileSelect(event: Event) {
  const input = event.target as HTMLInputElement
  if (!input.files) return
  addFiles(Array.from(input.files))
  input.value = ''
}

function onDrop(event: DragEvent) {
  dragOver.value = false
  if (!event.dataTransfer?.files) return
  addFiles(Array.from(event.dataTransfer.files))
}

const MAX_PHOTOS = 8

function addFiles(newFiles: File[]) {
  const imageFiles = newFiles.filter((f) => f.type.startsWith('image/'))
  const validFiles = imageFiles.filter((f) => f.size <= 10 * 1024 * 1024) // 10MB
  const currentCount = allPhotos.value.length + files.value.length
  const remaining = MAX_PHOTOS - currentCount
  if (remaining <= 0) {
    alert(`Maximum ${MAX_PHOTOS} kép tölthető fel egy ingatlanhoz.`)
    return
  }
  files.value.push(...validFiles.slice(0, remaining))
}

function removeFile(index: number) {
  files.value.splice(index, 1)
}

async function uploadFiles() {
  if (!props.estateId || !files.value.length) return

  uploading.value = true
  uploadProgress.value = 'Feltöltés folyamatban...'

  try {
    const formData = new FormData()
    files.value.forEach((file) => {
      formData.append('photos[]', file)
    })

    const res = await api<{ success: boolean; photos: Photo[] }>(
      `/private/v1/partner/estate/${props.estateId}/photos`,
      { method: 'POST', body: formData },
    )

    emit('uploaded', res.photos)
    files.value = []
    uploadProgress.value = 'Sikeres feltöltés!'
    setTimeout(() => { uploadProgress.value = '' }, 3000)
  } catch (e) {
    console.error('Upload error:', e)
    uploadProgress.value = 'Hiba a feltöltés során.'
  } finally {
    uploading.value = false
  }
}

async function deletePhoto(photoId: string) {
  if (!props.estateId) return

  try {
    await api(`/private/v1/partner/estate/${props.estateId}/photos/${photoId}`, {
      method: 'DELETE',
    })
    emit('deleted', photoId)
    if (analysisResults.value[photoId]) {
      const updated = { ...analysisResults.value }
      delete updated[photoId]
      analysisResults.value = updated
    }
  } catch (e) {
    console.error('Delete error:', e)
  }
}

function fileSizeFormatted(size: number): string {
  if (size < 1024) return `${size} B`
  if (size < 1024 * 1024) return `${(size / 1024).toFixed(1)} KB`
  return `${(size / (1024 * 1024)).toFixed(1)} MB`
}
</script>

<template>
  <div>
    <!-- Existing photos -->
    <div v-if="allPhotos.length" class="mb-4">
      <div class="mb-2 flex items-center justify-between">
        <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
          Feltöltött képek ({{ allPhotos.length }})
          <span class="ml-1 text-xs font-normal text-gray-400">— húzd a képeket a sorrend módosításához</span>
        </p>
        <button
          type="button"
          :disabled="analyzing || !estateId"
          class="inline-flex items-center gap-1.5 rounded-lg border border-violet-200 bg-violet-50 px-3 py-1.5 text-xs font-medium text-violet-700 transition hover:bg-violet-100 disabled:opacity-50 dark:border-violet-700 dark:bg-violet-900/30 dark:text-violet-300 dark:hover:bg-violet-900/50"
          @click="runAnalysis"
        >
          <svg v-if="analyzing" class="h-3.5 w-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
          </svg>
          <svg v-else class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
          </svg>
          {{ analyzing ? 'Elemzés...' : 'AI képelemzés' }}
        </button>
      </div>

      <!-- Analysis error -->
      <div
        v-if="analysisError"
        class="mb-3 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700 dark:border-red-700 dark:bg-red-900/20 dark:text-red-300"
      >
        {{ analysisError }}
      </div>

      <!-- Analysis progress / summary -->
      <div
        v-if="analysisProgress || (Object.keys(analysisResults).length > 0 && !analyzing)"
        class="mb-3 rounded-lg border border-violet-200 bg-violet-50 p-3 dark:border-violet-700 dark:bg-violet-900/20"
      >
        <div class="flex items-center gap-2 text-sm">
          <svg v-if="analyzing" class="h-4 w-4 animate-spin text-violet-600 dark:text-violet-400" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
          </svg>
          <svg v-else class="h-4 w-4 text-violet-600 dark:text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
          </svg>
          <span v-if="analysisProgress" class="font-medium text-violet-800 dark:text-violet-200">{{ analysisProgress }}</span>
          <template v-else>
            <span class="font-medium text-violet-800 dark:text-violet-200">AI elemzés kész</span>
            <span class="text-violet-600 dark:text-violet-400">— kattints bármelyik képre a részletekért</span>
          </template>
        </div>
      </div>

      <!-- AI analysis modal -->
      <Teleport to="body">
        <Transition
          enter-active-class="transition-all duration-200 ease-out"
          leave-active-class="transition-all duration-150 ease-in"
          enter-from-class="opacity-0"
          enter-to-class="opacity-100"
          leave-from-class="opacity-100"
          leave-to-class="opacity-0"
        >
          <div
            v-if="modalOpen && activeTooltip && getAnalysis(activeTooltip)"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
            @click.self="closeModal"
            @keydown="onModalKeydown"
            tabindex="0"
            ref="modalRef"
          >
            <div class="relative flex w-full max-w-3xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-gray-800">
              <!-- Header -->
              <div class="flex items-center justify-between border-b border-gray-200 px-5 py-3 dark:border-gray-700">
                <span class="text-sm font-medium text-gray-500 dark:text-gray-400">
                  {{ modalPhotoIndex + 1 }} / {{ allPhotos.length }}
                </span>
                <button
                  type="button"
                  class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                  @click="closeModal"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>

              <!-- Content -->
              <div class="flex flex-col sm:flex-row">
                <!-- Photo -->
                <div class="relative flex items-center justify-center bg-gray-900 sm:w-1/2">
                  <img
                    :src="photoUrl(allPhotos.find((p) => p.id === activeTooltip)!)"
                    :alt="activeTooltip"
                    class="max-h-[50vh] w-full object-contain"
                  >

                  <!-- Nav arrows -->
                  <button
                    v-if="modalPhotoIndex > 0"
                    type="button"
                    class="absolute left-2 top-1/2 -translate-y-1/2 rounded-full bg-black/50 p-2 text-white transition hover:bg-black/70"
                    @click="modalPrev"
                  >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                  </button>
                  <button
                    v-if="modalPhotoIndex < allPhotos.length - 1"
                    type="button"
                    class="absolute right-2 top-1/2 -translate-y-1/2 rounded-full bg-black/50 p-2 text-white transition hover:bg-black/70"
                    @click="modalNext"
                  >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                  </button>
                </div>

                <!-- Analysis panel -->
                <div class="flex-1 p-5 sm:w-1/2">
                  <!-- Score -->
                  <div class="mb-4 flex items-center gap-3">
                    <div class="flex gap-1.5">
                      <span
                        v-for="dot in 5"
                        :key="dot"
                        class="block h-4 w-4 rounded-full"
                        :class="dotColor(dot, getAnalysis(activeTooltip)!.score)"
                      />
                    </div>
                    <span class="text-lg font-bold" :class="getAnalysis(activeTooltip)!.score >= 4 ? 'text-emerald-600 dark:text-emerald-400' : getAnalysis(activeTooltip)!.score === 3 ? 'text-yellow-600 dark:text-yellow-400' : 'text-red-600 dark:text-red-400'">
                      {{ getAnalysis(activeTooltip)!.score }}/5
                    </span>
                  </div>

                  <!-- Issues -->
                  <div v-if="getAnalysis(activeTooltip)!.issues.length" class="mb-4 space-y-2">
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Problémák</h4>
                    <div
                      v-for="(issue, idx) in getAnalysis(activeTooltip)!.issues"
                      :key="idx"
                      class="flex items-start gap-2"
                    >
                      <svg class="mt-0.5 h-4 w-4 shrink-0 text-yellow-500 dark:text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                      </svg>
                      <span class="text-sm text-gray-700 dark:text-gray-300">{{ issue }}</span>
                    </div>
                  </div>

                  <!-- No issues -->
                  <div v-else class="mb-4">
                    <div class="flex items-center gap-2 text-sm text-emerald-600 dark:text-emerald-400">
                      <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                      </svg>
                      Nincs probléma
                    </div>
                  </div>

                  <!-- Suggestion -->
                  <div class="rounded-lg bg-violet-50 p-3 dark:bg-violet-900/20">
                    <h4 class="mb-1 text-xs font-semibold uppercase tracking-wider text-violet-600 dark:text-violet-400">Javaslat</h4>
                    <p class="text-sm text-violet-800 dark:text-violet-200">
                      {{ getAnalysis(activeTooltip)!.suggestion }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </Transition>
      </Teleport>

      <div class="grid grid-cols-3 gap-3 sm:grid-cols-4 md:grid-cols-5">
        <div
          v-for="photo in allPhotos"
          :key="photo.id"
          draggable="true"
          class="group relative aspect-square cursor-grab overflow-hidden rounded-lg bg-gray-100 transition-all dark:bg-gray-700"
          :class="{
            'opacity-50 scale-95': draggedPhotoId === photo.id,
            'ring-2 ring-emerald-500': dragOverPhotoId === photo.id && draggedPhotoId !== photo.id,
          }"
          @dragstart="onPhotoDragStart($event, photo.id)"
          @dragover="onPhotoDragOver($event, photo.id)"
          @dragleave="onPhotoDragLeave"
          @drop="onPhotoDrop($event, photo.id)"
          @dragend="onPhotoDragEnd"
          @click="onPhotoClick(photo.id)"
        >
          <img :src="photoUrl(photo)" :alt="photo.name" class="pointer-events-none h-full w-full select-none object-cover">

          <!-- Delete button -->
          <button
            type="button"
            class="absolute right-1 top-1 z-20 rounded-full bg-red-500 p-1 text-white opacity-0 transition-opacity group-hover:opacity-100"
            @click.stop="deletePhoto(photo.id)"
          >
            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>

          <!-- Cover badge -->
          <div
            v-if="photo.order === 0"
            class="absolute bottom-1 left-1 z-10 rounded bg-emerald-600 px-1.5 py-0.5 text-[10px] font-medium text-white"
          >
            Borítókép
          </div>

          <!-- AI analyzing animation -->
          <div
            v-if="analyzingPhotoId === photo.id"
            class="absolute left-1 top-1 z-10 flex gap-1 rounded-full bg-black/60 px-1.5 py-1"
          >
            <span
              v-for="dot in 5"
              :key="dot"
              class="block h-2 w-2 animate-pulse rounded-full bg-violet-400"
              :style="{ animationDelay: `${dot * 150}ms` }"
            />
          </div>

          <!-- AI score dots -->
          <div
            v-else-if="getAnalysis(photo.id) && !getAnalysis(photo.id)?.error"
            class="absolute left-1 top-1 z-10 flex gap-1 rounded-full bg-black/60 px-1.5 py-1"
          >
            <span
              v-for="dot in 5"
              :key="dot"
              class="block h-2 w-2 rounded-full"
              :class="dotColor(dot, getAnalysis(photo.id)!.score)"
            />
          </div>

          <!-- Selected highlight ring -->
          <div
            v-if="activeTooltip === photo.id && getAnalysis(photo.id)"
            class="absolute inset-0 z-20 rounded-lg ring-2 ring-violet-500"
          />
        </div>
      </div>

    </div>

    <!-- Upload area -->
    <div
      class="rounded-lg border-2 border-dashed p-6 text-center transition-colors"
      :class="dragOver ? 'border-emerald-500 bg-emerald-50 dark:bg-emerald-900/30' : 'border-gray-300 bg-gray-50 dark:border-gray-600 dark:bg-gray-700/50'"
      @dragover.prevent="dragOver = true"
      @dragleave="dragOver = false"
      @drop.prevent="onDrop"
    >
      <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
      </svg>
      <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
        Húzd ide a képeket vagy
        <button type="button" class="font-medium text-emerald-600 hover:text-emerald-700" @click="openFileDialog">tallózz</button>
      </p>
      <p class="mt-1 text-xs text-gray-400">
        JPG, PNG, WebP · Max 10 MB / kép · {{ allPhotos.length + files.length }}/{{ MAX_PHOTOS }} kép
      </p>
      <input
        ref="fileInput"
        type="file"
        accept="image/*"
        multiple
        class="hidden"
        @change="onFileSelect"
      >
    </div>

    <!-- Pending files -->
    <div v-if="files.length" class="mt-4">
      <p class="mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Feltöltésre vár ({{ files.length }})</p>
      <div class="space-y-2">
        <div
          v-for="(file, i) in files"
          :key="i"
          class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-3 py-2 dark:border-gray-600 dark:bg-gray-700"
        >
          <div class="flex items-center gap-2 min-w-0">
            <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14" />
            </svg>
            <span class="truncate text-sm text-gray-700 dark:text-gray-300">{{ file.name }}</span>
            <span class="shrink-0 text-xs text-gray-400">{{ fileSizeFormatted(file.size) }}</span>
          </div>
          <button type="button" class="ml-2 text-gray-400 hover:text-red-500" @click="removeFile(i)">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>

      <button
        type="button"
        :disabled="uploading || !estateId"
        class="mt-3 inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700 disabled:opacity-50"
        @click="uploadFiles"
      >
        <svg v-if="uploading" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
        </svg>
        {{ uploading ? 'Feltöltés...' : `${files.length} kép feltöltése` }}
      </button>
    </div>

    <!-- Progress message -->
    <p v-if="uploadProgress" class="mt-2 text-sm" :class="uploadProgress.includes('Hiba') ? 'text-red-600' : 'text-emerald-600'">
      {{ uploadProgress }}
    </p>
  </div>
</template>
