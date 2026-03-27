<script setup lang="ts">
interface PriceStats {
  min: number
  max: number
  avg: number
  median: number
  count: number
  p25: number
  p75: number
}

interface PriceStatsResponse {
  available: boolean
  level?: 'location' | 'county' | 'national'
  currency?: string
  stats?: PriceStats
}

interface PriceRating {
  label: string
  color: string
  bgColor: string
  description: string
}

const props = defineProps<{
  stats: PriceStatsResponse | null
  loading: boolean
  price: number | string
  rating: PriceRating | null
  formatPrice: (n: number) => string
  currency: string
}>()

const currencySymbol = computed(() => props.currency === 'EUR' ? 'EUR' : 'Ft')

const levelLabel = computed(() => {
  if (!props.stats) return ''
  const labels: Record<string, string> = {
    location: 'település',
    county: 'megye',
    national: 'országos',
  }
  return labels[props.stats.level || ''] || ''
})

// SVG gauge constants
const CX = 120
const CY = 115
const R = 85

// Convert a 0-180 degree angle to SVG point on the arc
function arcPoint(deg: number) {
  const rad = (180 - deg) * (Math.PI / 180)
  return { x: CX + R * Math.cos(rad), y: CY - R * Math.sin(rad) }
}

// Create SVG arc path from startDeg to endDeg
function arcPath(startDeg: number, endDeg: number): string {
  const s = arcPoint(startDeg)
  const e = arcPoint(endDeg)
  const largeArc = Math.abs(endDeg - startDeg) > 180 ? 1 : 0
  return `M ${s.x},${s.y} A ${R},${R} 0 ${largeArc},1 ${e.x},${e.y}`
}

// Gauge segments: 5 zones
const segments = computed(() => [
  { path: arcPath(0, 30), color: '#fecaca' },     // very low - red
  { path: arcPath(30, 60), color: '#fde68a' },     // low - amber
  { path: arcPath(60, 120), color: '#a7f3d0' },    // good - green
  { path: arcPath(120, 150), color: '#fde68a' },   // high - amber
  { path: arcPath(150, 180), color: '#fecaca' },   // very high - red
])

// Needle: map price to 0-180 degrees
const needleAngle = computed(() => {
  if (!props.stats?.stats || !props.price) return null
  const price = Number(props.price)
  const { min, max } = props.stats.stats
  if (max === min) return 90
  const ratio = (price - min) / (max - min)
  const clamped = Math.max(0.02, Math.min(0.98, ratio))
  return clamped * 180
})

const needleEnd = computed(() => {
  if (needleAngle.value === null) return null
  return arcPoint(needleAngle.value)
})

const gaugeNeedleColor = computed(() => {
  if (!props.rating?.label) return '#9ca3af'
  const colors: Record<string, string> = {
    'Nagyon alacsony': '#dc2626',
    'Átlag alatti': '#d97706',
    'Piaci ár': '#059669',
    'Átlag feletti': '#d97706',
    'Nagyon magas': '#dc2626',
  }
  return colors[props.rating.label] || '#9ca3af'
})
</script>

<template>
  <!-- Loading -->
  <div v-if="loading" class="flex items-center gap-2 rounded-xl bg-gray-50 p-4 dark:bg-gray-700/50">
    <svg class="h-4 w-4 animate-spin text-gray-400" fill="none" viewBox="0 0 24 24">
      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
    </svg>
    <span class="text-sm text-gray-500 dark:text-gray-400">Piaci adatok betöltése...</span>
  </div>

  <!-- Stats available -->
  <div v-else-if="stats?.available && stats.stats" class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-700">
    <!-- Header row -->
    <div class="mb-1 flex items-center justify-between">
      <div class="flex items-center gap-2">
        <svg class="h-4 w-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
        </svg>
        <span class="text-sm font-semibold text-gray-800 dark:text-gray-200">Piaci árelemzés</span>
      </div>
      <span class="rounded-full bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-500 dark:bg-gray-600 dark:text-gray-300">
        {{ stats.stats.count }} hirdetés · {{ levelLabel }}
      </span>
    </div>

    <div class="flex items-start gap-4">
      <!-- Gauge -->
      <div class="relative shrink-0">
        <svg width="240" height="135" viewBox="0 0 240 135">
          <!-- Arc segments -->
          <path
            v-for="(seg, i) in segments"
            :key="i"
            :d="seg.path"
            fill="none"
            :stroke="seg.color"
            stroke-width="16"
            stroke-linecap="round"
          />

          <!-- Needle -->
          <template v-if="needleEnd">
            <line
              :x1="CX" :y1="CY"
              :x2="needleEnd.x" :y2="needleEnd.y"
              :stroke="gaugeNeedleColor"
              stroke-width="3"
              stroke-linecap="round"
            />
          </template>

          <!-- Center hub -->
          <circle :cx="CX" :cy="CY" r="6" :fill="gaugeNeedleColor" />
          <circle :cx="CX" :cy="CY" r="3" fill="white" />

          <!-- Min label -->
          <text x="28" :y="CY + 16" text-anchor="middle" class="fill-gray-400" style="font-size: 10px">
            {{ formatPrice(stats.stats.min) }}
          </text>
          <!-- Max label -->
          <text x="212" :y="CY + 16" text-anchor="middle" class="fill-gray-400" style="font-size: 10px">
            {{ formatPrice(stats.stats.max) }}
          </text>
          <!-- Median label at top -->
          <text :x="CX" y="18" text-anchor="middle" class="fill-gray-400" style="font-size: 9px">
            medián: {{ formatPrice(stats.stats.median) }}
          </text>
        </svg>
      </div>

      <!-- Right panel -->
      <div class="flex flex-1 flex-col justify-center pt-2">
        <!-- Rating badge -->
        <div v-if="rating?.label && price">
          <span
            class="inline-block rounded-lg px-3 py-1.5 text-sm font-bold"
            :class="[rating.color, rating.bgColor]"
          >
            {{ rating.label }}
          </span>
          <p class="mt-2 text-xs leading-relaxed text-gray-500">{{ rating.description }}</p>
        </div>
        <p v-else class="text-sm text-gray-400">Add meg az árat az elemzéshez</p>

        <!-- Key stats -->
        <div class="mt-3 grid grid-cols-2 gap-2">
          <div class="rounded-lg bg-gray-50 px-3 py-2 dark:bg-gray-600">
            <p class="text-[10px] font-medium uppercase tracking-wide text-gray-400">Alsó 25%</p>
            <p class="text-sm font-bold text-gray-800 dark:text-gray-200">
              {{ formatPrice(stats.stats.p25) }}
              <span class="text-[10px] font-normal text-gray-400">{{ currencySymbol }}</span>
            </p>
          </div>
          <div class="rounded-lg bg-gray-50 px-3 py-2 dark:bg-gray-600">
            <p class="text-[10px] font-medium uppercase tracking-wide text-gray-400">Felső 25%</p>
            <p class="text-sm font-bold text-gray-800 dark:text-gray-200">
              {{ formatPrice(stats.stats.p75) }}
              <span class="text-[10px] font-normal text-gray-400">{{ currencySymbol }}</span>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- No data -->
  <div v-else-if="stats && !stats.available" class="flex items-center gap-3 rounded-xl bg-gray-50 p-4 dark:bg-gray-700/50">
    <svg class="h-5 w-5 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <p class="text-sm text-gray-500 dark:text-gray-400">Nincs elegendő adat az árelemzéshez ezen a területen.</p>
  </div>
</template>
