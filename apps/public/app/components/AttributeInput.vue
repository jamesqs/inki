<template>
  <div>
    <label class="text-gray-600 text-sm font-medium mb-1.5 block">
      {{ attribute.name }}
    </label>

    <!-- Number Input with Range Slider -->
    <div v-if="attribute.type === 'number' || isNumericTextAttribute">
      <RangeSlider
        :model-value="rangeValue"
        :min="sliderConfig.min"
        :max="sliderConfig.max"
        :step="sliderConfig.step"
        :suffix="sliderConfig.suffix"
        :presets="sliderConfig.presets"
        :histogram="sliderConfig.histogram"
        @update:model-value="handleRangeChange"
      />
    </div>

    <!-- Text Input (non-numeric) -->
    <input
      v-else-if="attribute.type === 'text'"
      :value="modelValue"
      type="text"
      :placeholder="attribute.name"
      class="w-full px-4 py-2.5 rounded-xl border bg-white border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary placeholder:text-gray-400"
      @input="$emit('update:modelValue', ($event.target as HTMLInputElement).value)"
    />

    <!-- Select -->
    <InkiSelect
      v-else-if="attribute.type === 'select'"
      :model-value="modelValue"
      :options="selectOptions"
      :placeholder="`Válassz...`"
      custom-classes="bg-white border-gray-200 shadow-sm"
      @update:model-value="$emit('update:modelValue', $event)"
    />

    <!-- Multiselect / Checkbox group -->
    <div v-else-if="attribute.type === 'multiselect'" class="space-y-2">
      <label
        v-for="option in attribute.options"
        :key="option"
        class="flex items-center gap-2 cursor-pointer select-none"
      >
        <input
          type="checkbox"
          :checked="isOptionSelected(option)"
          class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary/50"
          @change="toggleOption(option)"
        />
        <span class="text-sm text-gray-700">{{ option }}</span>
      </label>
    </div>

    <!-- Boolean -->
    <label v-else-if="attribute.type === 'boolean'" class="flex items-center gap-2 cursor-pointer select-none">
      <input
        type="checkbox"
        :checked="modelValue === true"
        class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary/50"
        @change="$emit('update:modelValue', ($event.target as HTMLInputElement).checked)"
      />
      <span class="text-sm text-gray-700">Igen</span>
    </label>

    <!-- Date -->
    <input
      v-else-if="attribute.type === 'date'"
      :value="modelValue"
      type="date"
      class="w-full px-4 py-2.5 rounded-xl border bg-white border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary"
      @input="$emit('update:modelValue', ($event.target as HTMLInputElement).value)"
    />

    <!-- Fallback text input -->
    <input
      v-else
      :value="modelValue"
      type="text"
      :placeholder="attribute.name"
      class="w-full px-4 py-2.5 rounded-xl border bg-white border-gray-200 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary placeholder:text-gray-400"
      @input="$emit('update:modelValue', ($event.target as HTMLInputElement).value)"
    />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import type { Attribute } from '~/types'

type AttributeValue = string | number | boolean | string[] | { min: number | null; max: number | null } | null

interface Props {
  attribute: Attribute
  modelValue: AttributeValue
}

const props = defineProps<Props>()
const emit = defineEmits<{
  (e: 'update:modelValue', value: AttributeValue): void
}>()

// Detect if this is a numeric text attribute based on slug patterns
const isNumericTextAttribute = computed(() => {
  if (props.attribute.type !== 'text') return false

  const slug = props.attribute.slug?.toLowerCase() || ''
  const name = props.attribute.name?.toLowerCase() || ''

  // Common numeric field patterns
  const numericPatterns = [
    'terulet',
    'alapterulet',
    'meret',
    'nm',
    'm2',
    'm²',
    'ar',
    'price',
    'koltseg',
    'dij',
    'ft',
    'huf',
    'szoba',
    'felszoba',
    'szobak',
    'furdo',
    'furdoszoba',
    'emelet',
    'szint',
    'epites',
    'epitesi',
    'ev',
    'belmagassag',
    'magassag',
    'telek',
    'kert',
    'parkolo',
    'garázs',
    'garage',
    'erkely',
    'terasz',
    'rezsiköltseg',
    'rezsi',
    'kozoskoltseg',
    'kozos',
  ]

  return numericPatterns.some((pattern) => slug.includes(pattern) || name.includes(pattern))
})

// Generate a realistic distribution histogram
const generateHistogram = (type: string): number[] => {
  const bars = 30

  // Different distributions based on attribute type
  switch (type) {
    case 'area':
      // Most properties are 40-120 m², normal distribution centered around 70
      return Array.from({ length: bars }, (_, i) => {
        const x = (i / bars) * 500
        const peak = 70
        const spread = 40
        return Math.max(
          0,
          Math.round(100 * Math.exp(-Math.pow(x - peak, 2) / (2 * spread * spread)) + Math.random() * 10)
        )
      })

    case 'plot':
      // Plot sizes: peak around 800-1200 m²
      return Array.from({ length: bars }, (_, i) => {
        const x = (i / bars) * 5000
        const peak = 1000
        const spread = 500
        return Math.max(
          0,
          Math.round(80 * Math.exp(-Math.pow(x - peak, 2) / (2 * spread * spread)) + Math.random() * 8)
        )
      })

    case 'rooms':
      // Rooms: mostly 2-4 rooms
      return [5, 15, 45, 80, 95, 70, 35, 15, 5, 2]

    case 'floor':
      // Floors: ground floor and 1-4 are most common
      return [60, 90, 85, 75, 60, 45, 35, 25, 18, 12, 8, 5, 3, 2, 1, 1, 0, 0, 0, 0]

    case 'year':
      // Year built: more recent years have more listings
      return Array.from({ length: bars }, (_, i) => {
        return Math.max(0, Math.round(5 + (i / bars) * 80 + Math.random() * 15))
      })

    case 'cost':
      // Costs: peak around 15-30k Ft
      return Array.from({ length: bars }, (_, i) => {
        const x = (i / bars) * 100000
        const peak = 25000
        const spread = 15000
        return Math.max(
          0,
          Math.round(90 * Math.exp(-Math.pow(x - peak, 2) / (2 * spread * spread)) + Math.random() * 10)
        )
      })

    case 'balcony':
      // Balcony: most are 5-15 m²
      return Array.from({ length: bars }, (_, i) => {
        const x = (i / bars) * 100
        const peak = 8
        const spread = 6
        return Math.max(
          0,
          Math.round(95 * Math.exp(-Math.pow(x - peak, 2) / (2 * spread * spread)) + Math.random() * 8)
        )
      })

    default:
      // Generic bell curve
      return Array.from({ length: bars }, (_, i) => {
        const x = i / bars
        const peak = 0.4
        const spread = 0.2
        return Math.max(
          0,
          Math.round(80 * Math.exp(-Math.pow(x - peak, 2) / (2 * spread * spread)) + Math.random() * 10)
        )
      })
  }
}

// Slider configuration based on attribute type/name
const sliderConfig = computed(() => {
  const slug = props.attribute.slug?.toLowerCase() || ''
  const name = props.attribute.name?.toLowerCase() || ''

  // Area related (m²)
  if (slug.includes('terulet') || slug.includes('alapterulet') || slug.includes('nm') || name.includes('m²')) {
    return {
      min: 0,
      max: 500,
      step: 5,
      suffix: 'm²',
      histogram: generateHistogram('area'),
      presets: [
        { label: '30-50 m²', min: 30, max: 50 },
        { label: '50-80 m²', min: 50, max: 80 },
        { label: '80-120 m²', min: 80, max: 120 },
        { label: '120+ m²', min: 120, max: 500 },
      ],
    }
  }

  // Plot/land size
  if (slug.includes('telek') || slug.includes('kert')) {
    return {
      min: 0,
      max: 5000,
      step: 50,
      suffix: 'm²',
      histogram: generateHistogram('plot'),
      presets: [
        { label: '500-1000 m²', min: 500, max: 1000 },
        { label: '1000-2000 m²', min: 1000, max: 2000 },
        { label: '2000+ m²', min: 2000, max: 5000 },
      ],
    }
  }

  // Rooms
  if (slug.includes('szoba') || slug.includes('felszoba')) {
    return {
      min: 1,
      max: 10,
      step: 1,
      suffix: 'db',
      histogram: generateHistogram('rooms'),
      presets: [
        { label: '1-2 szoba', min: 1, max: 2 },
        { label: '2-3 szoba', min: 2, max: 3 },
        { label: '3-4 szoba', min: 3, max: 4 },
        { label: '4+ szoba', min: 4, max: 10 },
      ],
    }
  }

  // Floor/level
  if (slug.includes('emelet') || slug.includes('szint')) {
    return {
      min: -1,
      max: 20,
      step: 1,
      suffix: '',
      histogram: generateHistogram('floor'),
      presets: [
        { label: 'Földszint', min: 0, max: 0 },
        { label: '1-3. emelet', min: 1, max: 3 },
        { label: '4-10. emelet', min: 4, max: 10 },
        { label: '10+ emelet', min: 10, max: 20 },
      ],
    }
  }

  // Year built
  if (slug.includes('epites') || slug.includes('ev')) {
    const currentYear = new Date().getFullYear()
    return {
      min: 1900,
      max: currentYear,
      step: 1,
      suffix: '',
      histogram: generateHistogram('year'),
      presets: [
        { label: 'Újépítésű', min: currentYear - 5, max: currentYear },
        { label: '2000 után', min: 2000, max: currentYear },
        { label: '1990-2000', min: 1990, max: 2000 },
        { label: '1990 előtt', min: 1900, max: 1990 },
      ],
    }
  }

  // Costs (Ft)
  if (slug.includes('koltseg') || slug.includes('dij') || slug.includes('rezsi') || slug.includes('kozos')) {
    return {
      min: 0,
      max: 100000,
      step: 1000,
      suffix: 'Ft',
      histogram: generateHistogram('cost'),
      presets: [
        { label: '0-20 000 Ft', min: 0, max: 20000 },
        { label: '20-40 000 Ft', min: 20000, max: 40000 },
        { label: '40-60 000 Ft', min: 40000, max: 60000 },
        { label: '60 000+ Ft', min: 60000, max: 100000 },
      ],
    }
  }

  // Balcony/terrace size
  if (slug.includes('erkely') || slug.includes('terasz')) {
    return {
      min: 0,
      max: 100,
      step: 1,
      suffix: 'm²',
      histogram: generateHistogram('balcony'),
      presets: [
        { label: '5-10 m²', min: 5, max: 10 },
        { label: '10-20 m²', min: 10, max: 20 },
        { label: '20+ m²', min: 20, max: 100 },
      ],
    }
  }

  // Parking spaces
  if (slug.includes('parkolo') || slug.includes('garazs') || slug.includes('garage')) {
    return {
      min: 0,
      max: 5,
      step: 1,
      suffix: 'db',
      histogram: [80, 60, 25, 10, 3, 1],
      presets: [],
    }
  }

  // Ceiling height
  if (slug.includes('belmagassag') || slug.includes('magassag')) {
    return {
      min: 200,
      max: 500,
      step: 10,
      suffix: 'cm',
      histogram: generateHistogram('area'),
      presets: [
        { label: '250-300 cm', min: 250, max: 300 },
        { label: '300-350 cm', min: 300, max: 350 },
        { label: '350+ cm', min: 350, max: 500 },
      ],
    }
  }

  // Default numeric config
  return {
    min: 0,
    max: 1000,
    step: 1,
    suffix: '',
    histogram: generateHistogram('default'),
    presets: [],
  }
})

// Convert single value to range format for slider
const rangeValue = computed(() => {
  if (typeof props.modelValue === 'object' && props.modelValue !== null) {
    return props.modelValue
  }
  // If it's a single value, use it as both min and max
  if (props.modelValue) {
    const numValue = parseFloat(props.modelValue)
    if (!isNaN(numValue)) {
      return { min: numValue, max: numValue }
    }
  }
  return { min: null, max: null }
})

// Handle range change
const handleRangeChange = (value: { min: number | null; max: number | null }) => {
  // Emit as range object for filter processing
  emit('update:modelValue', value)
}

// Computed options for select
const selectOptions = computed(() => {
  if (!props.attribute.options) return []
  return props.attribute.options.map((opt) => ({
    label: opt,
    value: opt,
  }))
})

// Multiselect helpers
const isOptionSelected = (option: string): boolean => {
  if (!props.modelValue || !Array.isArray(props.modelValue)) return false
  return props.modelValue.includes(option)
}

const toggleOption = (option: string) => {
  const current = Array.isArray(props.modelValue) ? [...props.modelValue] : []
  const index = current.indexOf(option)

  if (index > -1) {
    current.splice(index, 1)
  } else {
    current.push(option)
  }

  emit('update:modelValue', current)
}
</script>
