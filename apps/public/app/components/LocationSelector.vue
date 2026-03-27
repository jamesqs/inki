<template>
  <div class="flex-1">
    <div
      class="relative block w-full cursor-pointer focus:outline-none border rounded-xl px-4 py-3 text-sm hover:bg-white focus:ring-2 focus:ring-red-500 transition-colors"
      :class="[customClasses, selection === 'inside' ? 'flex-col' : 'flex items-center']"
      @click="showLocationModal = true"
    >
      <div class="flex items-center" :class="selection === 'inside' && selectedLocations.length > 0 ? 'mb-0' : ''">
        <div class="aspect-square w-5 h-5 bg-primary rounded-full text-white flex items-center justify-center mr-2">
          <MapPinIcon class="w-3 h-3" />
        </div>

        <div v-if="selectedLocations.length === 0" class="text-gray-400">
          {{ placeholder }}
        </div>

        <div v-if="selectedLocations.length > 0 && selection === 'outside'">
          {{ selectedLocations.length }} kiválasztott opció
        </div>

        <!-- Compact mode: just show location names -->
        <div v-if="selectedLocations.length > 0 && selection === 'compact'" class="text-gray-700 truncate">
          {{ compactLabel }}
        </div>

        <!-- Inside badges -->
        <div
          v-if="selection === 'inside' && selectedLocations.length > 0"
          class="flex flex-wrap gap-x-1 items-center px-1 pb-1 items-center mt-1.5"
        >
          <span
            v-for="location in selectedLocations.slice(0, maxVisibleBadges)"
            :key="location.value"
            class="flex items-center gap-x-2 bg-primary rounded-full text-white font-medium px-3 py-1 text-sm"
          >
            {{ location.label }}
            <button
              class="ml-1 -mr-1 text-white/70 hover:text-white rounded-full p-0.5 hover:bg-white/20 transition-colors"
              @click.stop="removeLocation(location.value)"
            >
              <XMarkIcon class="h-4 w-4" />
            </button>
          </span>
          <span v-if="selectedLocations.length > maxVisibleBadges" class="ml-3 text-sm text-primary font-medium">
            +{{ selectedLocations.length - maxVisibleBadges }} több
          </span>
        </div>
      </div>
    </div>

    <!-- Outside badges -->
    <div
      v-if="selection === 'outside' && selectedLocations.length > 0"
      class="flex flex-wrap gap-1.5 items-center mt-2"
    >
      <span
        v-for="location in selectedLocations.slice(0, maxVisibleBadges)"
        :key="location.value"
        class="inline-flex items-center gap-1.5 bg-primary text-white rounded-full font-medium pl-2.5 pr-0.5 py-0.5 text-xs"
      >
        {{ location.label }}
        <button
          class="flex items-center justify-center w-4 h-4 bg-black rounded-full hover:bg-gray-800 transition-colors"
          @click.stop="removeLocation(location.value)"
        >
          <XMarkIcon class="h-2.5 w-2.5 text-white" />
        </button>
      </span>
      <button
        v-if="selectedLocations.length > maxVisibleBadges"
        class="text-xs text-primary font-medium hover:underline cursor-pointer"
        @click.stop="showLocationModal = true"
      >
        +{{ selectedLocations.length - maxVisibleBadges }} további
      </button>
    </div>

    <!-- Location Modal -->
    <LocationModal
      v-model="showLocationModal"
      :initial-selection="selectedLocations"
      @apply="handleLocationSelection"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, watch, computed } from 'vue'
import { XMarkIcon, MapPinIcon } from '@heroicons/vue/20/solid'

interface LocationOption {
  label: string
  value: string
}

const props = withDefaults(
  defineProps<{
    modelValue?: LocationOption[]
    placeholder?: string
    maxVisibleBadges?: number
    customClasses?: string
    selection?: 'outside' | 'inside' | 'compact'
  }>(),
  {
    modelValue: () => [],
    placeholder: 'Helyszín',
    maxVisibleBadges: 3,
    customClasses: '',
    selection: 'outside',
  }
)

const emit = defineEmits<{
  (e: 'update:modelValue', value: LocationOption[]): void
}>()

// Component state
const showLocationModal = ref(false)
const selectedLocations = ref<LocationOption[]>([...props.modelValue])

// Compact label for compact mode
const compactLabel = computed(() => {
  if (selectedLocations.value.length === 0) return ''
  const names = selectedLocations.value.map((loc) => loc.label)
  if (names.length <= 2) {
    return names.join(', ')
  }
  return `${names.slice(0, 2).join(', ')} +${names.length - 2}`
})

// Watch for external changes to modelValue
watch(
  () => props.modelValue,
  (newValue) => {
    selectedLocations.value = [...newValue]
  },
  { deep: true }
)

// Methods
const handleLocationSelection = (locations: LocationOption[]) => {
  selectedLocations.value = locations
  emit('update:modelValue', locations)
}

const removeLocation = (value: string) => {
  selectedLocations.value = selectedLocations.value.filter((loc) => loc.value !== value)
  emit('update:modelValue', selectedLocations.value)
}
</script>
