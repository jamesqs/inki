<template>
  <div class="relative">
    <!-- AI Suggestion Button - Eye-catching design -->
    <button
      :disabled="!isEnabled || loading"
      class="group relative px-4 py-2 rounded-xl font-semibold text-white overflow-hidden transition-all duration-300 hover:scale-105 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100"
      :class="[
        isEnabled
          ? 'bg-gradient-to-r from-purple-600 via-pink-600 to-purple-600 bg-size-200 animate-gradient shadow-lg hover:shadow-xl'
          : 'bg-gray-300',
      ]"
      @click="toggleSuggestions"
    >
      <!-- Shimmer effect overlay -->
      <div
        v-if="isEnabled && !loading"
        class="absolute inset-0 bg-gradient-to-r from-transparent via-white to-transparent opacity-0 group-hover:opacity-20 group-hover:animate-shimmer"
      />

      <!-- Button content -->
      <div class="relative flex items-center gap-2">
        <svg v-if="!loading" class="w-5 h-5 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
          <path
            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
          />
        </svg>
        <svg v-else class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
          />
        </svg>
        <span class="text-sm font-bold tracking-wide">{{ loading ? 'Generálás...' : 'AI Javaslat' }}</span>
      </div>
    </button>

    <!-- Modal for All Suggestions (Title and Description) -->
    <Teleport to="body">
      <div
        v-if="showModal"
        class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4"
        @click.self="closeModal"
      >
        <div class="bg-white rounded-3xl w-full max-w-6xl max-h-[90vh] overflow-hidden shadow-2xl">
          <!-- Modal Header -->
          <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-purple-50 to-pink-50">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <svg class="w-6 h-6 text-purple-600 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                  <path
                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                  />
                </svg>
                <h3 class="text-xl font-bold text-gray-900">{{ getHeaderText() }}</h3>
              </div>
              <button
                class="w-10 h-10 rounded-full bg-white hover:bg-gray-100 flex items-center justify-center transition-colors shadow-sm"
                @click="closeModal"
              >
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Modal Body -->
          <div class="overflow-y-auto max-h-[calc(90vh-200px)] px-6 py-6">
            <!-- Loading State -->
            <div v-if="loading" class="flex flex-col items-center justify-center py-12">
              <svg
                class="w-12 h-12 text-purple-600 animate-spin mb-4"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                />
              </svg>
              <span class="text-lg font-semibold text-purple-600">AI javaslat generálása...</span>
              <span class="text-sm text-gray-500 mt-2">Ez néhány másodpercet vehet igénybe</span>
            </div>

            <!-- Error State -->
            <div v-if="error" class="bg-red-50 border-2 border-red-200 rounded-2xl p-4 mb-4">
              <div class="flex items-start gap-3">
                <svg
                  class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                  />
                </svg>
                <div class="flex-1">
                  <p class="font-semibold text-red-900 mb-1">Hiba történt</p>
                  <p class="text-sm text-red-800">{{ error }}</p>
                </div>
                <button class="text-red-400 hover:text-red-600" @click="error = ''">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Suggestions Display -->
            <div v-if="suggestions.length > 0" class="grid grid-cols-1 lg:grid-cols-2 gap-4">
              <div
                v-for="(suggestion, index) in suggestions"
                :key="index"
                class="p-5 border-2 rounded-2xl cursor-pointer transition-all hover:bg-gradient-to-br hover:from-purple-50 hover:to-pink-50 border-gray-200 hover:border-purple-300 hover:shadow-lg group"
                :class="{
                  'bg-gradient-to-br from-purple-50 to-pink-50 border-purple-400 shadow-lg': selectedIndex === index,
                }"
                @click="selectAndApplySuggestion(index)"
              >
                <div class="flex items-start gap-3">
                  <div
                    class="flex-shrink-0 w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center font-bold text-purple-600 group-hover:bg-purple-200 transition-colors"
                  >
                    {{ index + 1 }}
                  </div>
                  <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-2">
                      <div class="text-sm font-semibold text-gray-900">
                        {{ fieldType === 'title' ? 'Cím javaslat' : 'Leírás' }} {{ index + 1 }}
                      </div>
                      <div class="text-xs text-purple-600 bg-purple-100 px-2 py-1 rounded-full">
                        Kattintson az alkalmazáshoz
                      </div>
                    </div>
                    <div class="text-sm text-gray-700 whitespace-pre-line leading-relaxed">{{ suggestion }}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Modal Footer -->
          <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex justify-between items-center">
              <button
                :disabled="loading"
                class="px-4 py-2 bg-white border-2 border-gray-300 rounded-xl font-medium text-gray-700 hover:bg-gray-50 hover:border-gray-400 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
                @click="generateSuggestions"
              >
                <svg
                  class="w-5 h-5"
                  :class="{ 'animate-spin': loading }"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                  />
                </svg>
                Új javaslat
              </button>
              <div class="flex gap-3">
                <button
                  :disabled="selectedIndex === null"
                  class="px-4 py-2 bg-white border-2 border-gray-300 rounded-xl font-medium text-gray-700 hover:bg-gray-50 hover:border-gray-400 transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
                  @click="copySuggestion"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"
                    />
                  </svg>
                  Másolás
                </button>
                <button
                  :disabled="selectedIndex === null"
                  class="px-6 py-2 bg-gradient-to-r from-purple-600 to-pink-600 rounded-xl font-semibold text-white hover:from-purple-700 hover:to-pink-700 transition-all disabled:opacity-50 disabled:cursor-not-allowed shadow-lg hover:shadow-xl flex items-center gap-2"
                  @click="applySuggestion"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  Alkalmazás
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'

// Props
const props = defineProps<{
  fieldType: 'title' | 'description'
  formData: {
    type?: string
    title?: string
    description?: string
    price?: string
    location?: string
    attributes?: Record<string, string | number | boolean | string[] | null>
  }
}>()

// Emits
const emit = defineEmits<{
  applySuggestion: [suggestion: string]
  aiGenerated: [fieldType: 'title' | 'description']
}>()

// State
const showModal = ref(false)
const suggestions = ref<string[]>([])
const selectedIndex = ref<number | null>(null)
const loading = ref(false)
const error = ref('')

// Computed
const isEnabled = computed(() => {
  if (props.fieldType === 'title') {
    return !!(props.formData.type || props.formData.location)
  } else if (props.fieldType === 'description') {
    return !!(props.formData.type || props.formData.title)
  }
  return false
})

// Methods
const getHeaderText = () => {
  return props.fieldType === 'title' ? 'Cím javaslatok' : 'Leírás javaslatok'
}

const toggleSuggestions = () => {
  // Always show modal for both title and description
  if (showModal.value) {
    closeModal()
  } else {
    showModal.value = true
    if (suggestions.value.length === 0) {
      generateSuggestions()
    }
  }
}

const generateSuggestions = async () => {
  loading.value = true
  error.value = ''
  suggestions.value = []
  selectedIndex.value = null

  try {
    const { data } = await useFetch('/api/properties/suggestions', {
      method: 'POST',
      body: {
        suggestionType: props.fieldType,
        ...props.formData,
      },
    })

    if (data.value?.success) {
      const rawSuggestion = data.value.suggestion || ''

      if (props.fieldType === 'title') {
        // Parse title suggestions - each line is a separate option
        suggestions.value = rawSuggestion
          .split('\n')
          .filter((line) => line.trim())
          .map((line) => line.trim())
      } else if (props.fieldType === 'description') {
        // Parse description suggestions with OPTION 1: and OPTION 2: format
        const parts = rawSuggestion.split(/OPTION \d+:/i).filter((part) => part.trim())
        suggestions.value = parts.map((part) => part.trim())
      }
    } else {
      throw new Error('Failed to generate suggestion')
    }
  } catch (_err) {
    error.value = 'Hiba történt a javaslat generálása során. Kérjük próbálja újra.'
  } finally {
    loading.value = false
  }
}

const applySuggestion = () => {
  if (selectedIndex.value !== null && suggestions.value[selectedIndex.value]) {
    emit('applySuggestion', suggestions.value[selectedIndex.value])
    // Emit AI generated event to track usage
    emit('aiGenerated', props.fieldType)
    closeModal()
  }
}

const selectAndApplySuggestion = (index: number) => {
  selectedIndex.value = index
  // Apply the suggestion immediately
  emit('applySuggestion', suggestions.value[index])
  // Emit AI generated event to track usage
  emit('aiGenerated', props.fieldType)

  // Clear suggestions and close immediately
  suggestions.value = []
  selectedIndex.value = null
  showModal.value = false
}

const copySuggestion = async () => {
  if (selectedIndex.value !== null && suggestions.value[selectedIndex.value]) {
    try {
      await navigator.clipboard.writeText(suggestions.value[selectedIndex.value])
    } catch {
      // clipboard write failed
    }
  }
}

const closeModal = () => {
  showModal.value = false
  selectedIndex.value = null
}
</script>
