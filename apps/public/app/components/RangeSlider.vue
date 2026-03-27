<template>
  <div class="range-slider">
    <!-- Histogram -->
    <div v-if="histogram && histogram.length > 0" class="relative h-16 mb-2 flex items-end gap-[2px]">
      <div
        v-for="(bar, index) in normalizedHistogram"
        :key="index"
        class="flex-1 rounded-t transition-colors duration-200"
        :class="isBarInRange(index) ? 'bg-primary' : 'bg-gray-200'"
        :style="{ height: `${bar}%`, minHeight: bar > 0 ? '4px' : '0' }"
      />
    </div>

    <!-- Slider Track -->
    <div class="relative h-2 mb-8" :class="{ 'mt-2': !histogram || histogram.length === 0 }">
      <!-- Background Track -->
      <div class="absolute inset-0 bg-gray-200 rounded-full" />

      <!-- Active Range -->
      <div
        class="absolute h-full bg-primary rounded-full transition-all duration-100"
        :style="{
          left: `${leftPercent}%`,
          right: `${100 - rightPercent}%`,
        }"
      />

      <!-- Clickable Track Area -->
      <div class="absolute inset-0 -top-3 -bottom-3 cursor-pointer" @click="handleTrackClick" />

      <!-- Left Handle -->
      <div
        class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 cursor-grab active:cursor-grabbing z-20"
        :style="{ left: `${leftPercent}%` }"
        @mousedown="startDrag('min', $event)"
        @touchstart.prevent="startDrag('min', $event)"
      >
        <div
          class="w-8 h-8 bg-white rounded-full shadow-lg border-2 border-gray-300 hover:border-primary hover:scale-110 active:scale-95 transition-all flex items-center justify-center group"
        >
          <div class="w-0.5 h-3 bg-gray-400 group-hover:bg-primary rounded-full mx-[1px]" />
          <div class="w-0.5 h-3 bg-gray-400 group-hover:bg-primary rounded-full mx-[1px]" />
        </div>
      </div>

      <!-- Right Handle -->
      <div
        class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 cursor-grab active:cursor-grabbing z-20"
        :style="{ left: `${rightPercent}%` }"
        @mousedown="startDrag('max', $event)"
        @touchstart.prevent="startDrag('max', $event)"
      >
        <div
          class="w-8 h-8 bg-white rounded-full shadow-lg border-2 border-gray-300 hover:border-primary hover:scale-110 active:scale-95 transition-all flex items-center justify-center group"
        >
          <div class="w-0.5 h-3 bg-gray-400 group-hover:bg-primary rounded-full mx-[1px]" />
          <div class="w-0.5 h-3 bg-gray-400 group-hover:bg-primary rounded-full mx-[1px]" />
        </div>
      </div>
    </div>

    <!-- Min/Max Inputs -->
    <div class="flex items-center gap-3">
      <!-- Min Input -->
      <div class="flex-1">
        <label class="text-xs text-gray-500 mb-1.5 block font-medium">Minimum</label>
        <div class="relative">
          <span v-if="prefix" class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm font-medium">
            {{ prefix }}
          </span>
          <input
            type="text"
            :value="formatDisplayValue(localMin)"
            class="w-full py-3 rounded-2xl border-2 border-gray-200 bg-white text-sm font-medium focus:outline-none focus:ring-0 focus:border-primary transition-colors text-center"
            :placeholder="formatDisplayValue(min)"
            @input="handleMinInput"
            @blur="validateMinInput"
          />
          <span v-if="suffix" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
            {{ suffix }}
          </span>
        </div>
      </div>

      <!-- Separator -->
      <div class="text-gray-300 mt-6 font-light text-xl">–</div>

      <!-- Max Input -->
      <div class="flex-1">
        <label class="text-xs text-gray-500 mb-1.5 block font-medium">Maximum</label>
        <div class="relative">
          <span v-if="prefix" class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm font-medium">
            {{ prefix }}
          </span>
          <input
            type="text"
            :value="isMaxAtLimit ? `${formatDisplayValue(localMax)}+` : formatDisplayValue(localMax)"
            class="w-full py-3 rounded-2xl border-2 border-gray-200 bg-white text-sm font-medium focus:outline-none focus:ring-0 focus:border-primary transition-colors text-center"
            :placeholder="formatDisplayValue(max)"
            @input="handleMaxInput"
            @blur="validateMaxInput"
          />
          <span v-if="suffix" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
            {{ suffix }}
          </span>
        </div>
      </div>
    </div>

    <!-- Quick Select Buttons (optional) -->
    <div v-if="presets && presets.length > 0" class="flex flex-wrap gap-2 mt-4">
      <button
        v-for="preset in presets"
        :key="preset.label"
        :class="[
          'px-3 py-1.5 rounded-full text-xs font-medium transition-all border',
          isPresetActive(preset)
            ? 'bg-primary text-white border-primary'
            : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300 hover:bg-gray-50',
        ]"
        @click="applyPreset(preset)"
      >
        {{ preset.label }}
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted, onUnmounted } from 'vue'

interface Preset {
  label: string
  min: number
  max: number
}

interface Props {
  modelValue?: { min: number | null; max: number | null }
  min?: number
  max?: number
  step?: number
  prefix?: string
  suffix?: string
  presets?: Preset[]
  histogram?: number[]
  formatValue?: (value: number) => string
}

const props = withDefaults(defineProps<Props>(), {
  modelValue: () => ({ min: null, max: null }),
  min: 0,
  max: 100,
  step: 1,
  prefix: '',
  suffix: '',
  presets: () => [],
  histogram: () => [],
  formatValue: undefined,
})

const emit = defineEmits<{
  (e: 'update:modelValue', value: { min: number | null; max: number | null }): void
}>()

// Local state for the slider values
const localMin = ref<number>(props.modelValue?.min ?? props.min)
const localMax = ref<number>(props.modelValue?.max ?? props.max)
const dragging = ref<'min' | 'max' | null>(null)

// Check if max is at the limit
const isMaxAtLimit = computed(() => localMax.value >= props.max)

// Normalize histogram values to percentages (0-100)
const normalizedHistogram = computed(() => {
  if (!props.histogram || props.histogram.length === 0) return []
  const maxValue = Math.max(...props.histogram)
  if (maxValue === 0) return props.histogram.map(() => 0)
  return props.histogram.map((v) => (v / maxValue) * 100)
})

// Check if a histogram bar is within the selected range
const isBarInRange = (index: number): boolean => {
  const totalBars = props.histogram.length
  const barMin = props.min + (index / totalBars) * (props.max - props.min)
  const barMax = props.min + ((index + 1) / totalBars) * (props.max - props.min)
  return barMin >= localMin.value && barMax <= localMax.value
}

// Calculate percentages for positioning
const leftPercent = computed(() => {
  return ((localMin.value - props.min) / (props.max - props.min)) * 100
})

const rightPercent = computed(() => {
  return ((localMax.value - props.min) / (props.max - props.min)) * 100
})

// Format display value
const formatDisplayValue = (value: number): string => {
  if (props.formatValue) {
    return props.formatValue(value)
  }
  return new Intl.NumberFormat('hu-HU').format(value)
}

// Parse input value
const parseInputValue = (input: string): number => {
  // Remove spaces, plus signs and non-numeric characters except decimal separator
  const cleaned = input.replace(/[^\d,.-]/g, '').replace(',', '.')
  return parseFloat(cleaned) || 0
}

// Handle input changes
const handleMinInput = (event: Event) => {
  const target = event.target as HTMLInputElement
  const value = parseInputValue(target.value)
  if (!isNaN(value)) {
    localMin.value = Math.max(props.min, Math.min(value, localMax.value - props.step))
  }
}

const handleMaxInput = (event: Event) => {
  const target = event.target as HTMLInputElement
  const value = parseInputValue(target.value)
  if (!isNaN(value)) {
    localMax.value = Math.min(props.max, Math.max(value, localMin.value + props.step))
  }
}

const validateMinInput = () => {
  localMin.value = Math.max(props.min, Math.min(localMin.value, localMax.value - props.step))
  emitValue()
}

const validateMaxInput = () => {
  localMax.value = Math.min(props.max, Math.max(localMax.value, localMin.value + props.step))
  emitValue()
}

// Handle clicking on track
const handleTrackClick = (event: MouseEvent) => {
  const target = event.currentTarget as HTMLElement
  const rect = target.getBoundingClientRect()
  const percent = (event.clientX - rect.left) / rect.width
  const value = props.min + percent * (props.max - props.min)
  const steppedValue = Math.round(value / props.step) * props.step

  // Move the closest handle
  const distToMin = Math.abs(steppedValue - localMin.value)
  const distToMax = Math.abs(steppedValue - localMax.value)

  if (distToMin < distToMax) {
    localMin.value = Math.max(props.min, Math.min(steppedValue, localMax.value - props.step))
  } else {
    localMax.value = Math.min(props.max, Math.max(steppedValue, localMin.value + props.step))
  }
  emitValue()
}

// Drag handling
const startDrag = (handle: 'min' | 'max', event: MouseEvent | TouchEvent) => {
  event.preventDefault()
  dragging.value = handle

  document.addEventListener('mousemove', onDrag)
  document.addEventListener('mouseup', stopDrag)
  document.addEventListener('touchmove', onDrag, { passive: false })
  document.addEventListener('touchend', stopDrag)
}

const onDrag = (event: MouseEvent | TouchEvent) => {
  if (!dragging.value) return
  event.preventDefault()

  const sliderTrack = document.querySelector('.range-slider .relative.h-2') as HTMLElement
  if (!sliderTrack) return

  const rect = sliderTrack.getBoundingClientRect()
  const clientX = 'touches' in event ? event.touches[0].clientX : event.clientX

  let percent = (clientX - rect.left) / rect.width
  percent = Math.max(0, Math.min(1, percent))

  const value = props.min + percent * (props.max - props.min)
  const steppedValue = Math.round(value / props.step) * props.step

  if (dragging.value === 'min') {
    localMin.value = Math.max(props.min, Math.min(steppedValue, localMax.value - props.step))
  } else {
    localMax.value = Math.min(props.max, Math.max(steppedValue, localMin.value + props.step))
  }
}

const stopDrag = () => {
  if (dragging.value) {
    emitValue()
  }
  dragging.value = null

  document.removeEventListener('mousemove', onDrag)
  document.removeEventListener('mouseup', stopDrag)
  document.removeEventListener('touchmove', onDrag)
  document.removeEventListener('touchend', stopDrag)
}

// Emit value to parent
const emitValue = () => {
  emit('update:modelValue', {
    min: localMin.value === props.min ? null : localMin.value,
    max: localMax.value === props.max ? null : localMax.value,
  })
}

// Preset handling
const applyPreset = (preset: Preset) => {
  localMin.value = preset.min
  localMax.value = preset.max
  emitValue()
}

const isPresetActive = (preset: Preset): boolean => {
  return localMin.value === preset.min && localMax.value === preset.max
}

// Watch for external changes
watch(
  () => props.modelValue,
  (newValue) => {
    if (newValue) {
      localMin.value = newValue.min ?? props.min
      localMax.value = newValue.max ?? props.max
    }
  },
  { deep: true }
)

// Initialize
onMounted(() => {
  if (props.modelValue?.min != null) {
    localMin.value = props.modelValue.min
  }
  if (props.modelValue?.max != null) {
    localMax.value = props.modelValue.max
  }
})

// Cleanup
onUnmounted(() => {
  document.removeEventListener('mousemove', onDrag)
  document.removeEventListener('mouseup', stopDrag)
  document.removeEventListener('touchmove', onDrag)
  document.removeEventListener('touchend', stopDrag)
})
</script>

<style scoped>
.range-slider {
  user-select: none;
  -webkit-user-select: none;
  touch-action: none;
}
</style>
