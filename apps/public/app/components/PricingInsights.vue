<template>
  <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-3xl border-2 border-blue-100 p-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h3 class="text-2xl font-bold text-gray-900 flex items-center">
          <svg class="w-7 h-7 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
            />
          </svg>
          Piaci árak elemzése
        </h3>
        <p class="text-sm text-gray-600 mt-1">{{ locationName }} • {{ categoryName }}</p>
      </div>
      <button
        :disabled="loading"
        aria-label="Adatok frissítése"
        class="text-blue-600 hover:text-blue-700 transition-colors"
        @click="refresh"
      >
        <svg
          class="w-5 h-5"
          :class="{ 'animate-spin': loading }"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
          aria-hidden="true"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
          />
        </svg>
      </button>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex flex-col items-center justify-center py-12">
      <svg
        class="animate-spin h-10 w-10 text-blue-600 mb-4"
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
      <p class="text-gray-600">Piaci adatok betöltése...</p>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="text-center py-8">
      <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
        />
      </svg>
      <p class="text-gray-600 mb-4">{{ error }}</p>
      <button class="text-blue-600 hover:text-blue-700 font-medium" @click="refresh">Újrapróbálás</button>
    </div>

    <!-- Insights Content -->
    <div v-else-if="insights" class="space-y-6">
      <!-- Recommended Price -->
      <div class="bg-white rounded-2xl p-6 shadow-sm border-2 border-blue-200">
        <div class="flex items-center justify-between mb-4">
          <h4 class="font-bold text-gray-900">Ajánlott ár</h4>
          <span
            class="px-3 py-1 rounded-full text-xs font-medium"
            :class="{
              'bg-green-100 text-green-700': insights.pricing_analysis?.confidence === 'high',
              'bg-yellow-100 text-yellow-700': insights.pricing_analysis?.confidence === 'medium',
              'bg-gray-100 text-gray-700': insights.pricing_analysis?.confidence === 'low',
            }"
          >
            {{ getConfidenceLabel(insights.pricing_analysis?.confidence) }}
          </span>
        </div>

        <div class="text-center mb-4">
          <p class="text-4xl font-black text-blue-600">
            {{ formatPrice(insights.pricing_analysis?.target_price) }}
          </p>
          <p class="text-sm text-gray-600 mt-2">
            Tartomány: {{ formatPrice(insights.pricing_analysis?.price_range?.min) }} -
            {{ formatPrice(insights.pricing_analysis?.price_range?.max) }}
          </p>
        </div>

        <div v-if="insights.pricing_analysis?.average_price_per_sqm" class="text-center border-t pt-4">
          <p class="text-sm text-gray-600">Átlagos négyzetméter ár</p>
          <p class="text-xl font-bold text-gray-900">
            {{ formatPrice(insights.pricing_analysis.average_price_per_sqm) }} / m²
          </p>
        </div>

        <div v-if="insights.pricing_analysis?.similar_properties_count" class="mt-4 text-center text-sm text-gray-500">
          {{ insights.pricing_analysis.similar_properties_count }} hasonló ingatlan alapján
        </div>
      </div>

      <!-- Market Trend -->
      <div v-if="insights.market_trends" class="bg-white rounded-2xl p-6 shadow-sm">
        <h4 class="font-bold text-gray-900 mb-4">Piaci trend</h4>

        <div class="flex items-center justify-between mb-4">
          <div class="flex items-center">
            <svg
              v-if="insights.market_trends.trend_direction === 'increasing'"
              class="w-8 h-8 text-green-600 mr-2"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"
              />
            </svg>
            <svg
              v-else-if="insights.market_trends.trend_direction === 'decreasing'"
              class="w-8 h-8 text-red-600 mr-2"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"
              />
            </svg>
            <svg v-else class="w-8 h-8 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14" />
            </svg>
            <div>
              <p class="font-bold text-lg">{{ getTrendLabel(insights.market_trends.trend_direction) }}</p>
              <p class="text-sm text-gray-600">{{ getTrendDescription(insights.market_trends.trend_direction) }}</p>
            </div>
          </div>
          <div class="text-right">
            <p class="text-2xl font-bold" :class="getTrendColor(insights.market_trends.average_change_percentage)">
              {{ insights.market_trends.average_change_percentage > 0 ? '+' : ''
              }}{{ insights.market_trends.average_change_percentage }}%
            </p>
            <p class="text-xs text-gray-500">változás</p>
          </div>
        </div>

        <!-- Simple Trend Chart -->
        <div v-if="insights.market_trends.monthly_data && insights.market_trends.monthly_data.length" class="mt-6">
          <div class="h-32 flex items-end justify-between gap-2">
            <div
              v-for="(month, index) in insights.market_trends.monthly_data.slice(-6)"
              :key="index"
              class="flex-1 bg-gradient-to-t from-blue-500 to-blue-400 rounded-t-lg relative group"
              :style="{ height: getBarHeight(month.average_price, insights.market_trends.monthly_data) + '%' }"
            >
              <div
                class="absolute -top-16 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap"
              >
                {{ formatPrice(month.average_price) }}
              </div>
            </div>
          </div>
          <div class="flex justify-between mt-2 text-xs text-gray-500">
            <span>{{ formatMonth(insights.market_trends.monthly_data[0]?.month) }}</span>
            <span>Most</span>
          </div>
        </div>
      </div>

      <!-- Price Distribution -->
      <div v-if="insights.price_distribution" class="bg-white rounded-2xl p-6 shadow-sm">
        <h4 class="font-bold text-gray-900 mb-4">Ár eloszlás</h4>

        <div class="grid grid-cols-2 gap-4 mb-4">
          <div class="text-center p-4 bg-gray-50 rounded-xl">
            <p class="text-sm text-gray-600 mb-1">Medián ár</p>
            <p class="text-xl font-bold text-gray-900">{{ formatPrice(insights.price_distribution.median_price) }}</p>
          </div>
          <div class="text-center p-4 bg-gray-50 rounded-xl">
            <p class="text-sm text-gray-600 mb-1">Átlag ár</p>
            <p class="text-xl font-bold text-gray-900">{{ formatPrice(insights.price_distribution.mean_price) }}</p>
          </div>
        </div>

        <!-- Distribution Bars -->
        <div v-if="insights.price_distribution.distribution" class="space-y-2">
          <div
            v-for="(count, range) in insights.price_distribution.distribution"
            :key="range"
            class="flex items-center gap-3"
          >
            <div class="w-20 text-xs text-gray-600">{{ range }}</div>
            <div class="flex-1 bg-gray-100 rounded-full h-6 relative overflow-hidden">
              <div
                class="bg-blue-500 h-full rounded-full transition-all duration-500"
                :style="{ width: getDistributionWidth(count, insights.price_distribution.distribution) + '%' }"
              />
              <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs font-medium text-gray-700">{{
                count
              }}</span>
            </div>
          </div>
        </div>

        <div class="mt-4 text-center text-sm text-gray-500">
          Összesen {{ insights.price_distribution.total_properties }} ingatlan
        </div>
      </div>

      <!-- Recommendations -->
      <div v-if="insights.pricing_analysis?.recommendations?.length" class="bg-white rounded-2xl p-6 shadow-sm">
        <h4 class="font-bold text-gray-900 mb-3">Javaslatok</h4>
        <ul class="space-y-2">
          <li v-for="(rec, index) in insights.pricing_analysis.recommendations" :key="index" class="flex items-start">
            <svg
              class="w-5 h-5 text-green-600 mr-2 mt-0.5 flex-shrink-0"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
            <span class="text-sm text-gray-700">{{ rec }}</span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue'

type AttributeValue = string | number | boolean | string[] | { min: number | null; max: number | null } | null

interface PriceRange {
  min: number
  max: number
}

interface PricingAnalysis {
  target_price: number
  price_range: PriceRange
  average_price_per_sqm?: number
  similar_properties_count?: number
  confidence: 'high' | 'medium' | 'low'
  recommendations?: string[]
}

interface MonthlyData {
  month: string
  average_price: number
}

interface MarketTrends {
  trend_direction: 'increasing' | 'decreasing' | 'stable'
  average_change_percentage: number
  monthly_data?: MonthlyData[]
}

interface PriceDistribution {
  median_price: number
  mean_price: number
  total_properties: number
  distribution?: Record<string, number>
}

interface MarketInsights {
  pricing_analysis?: PricingAnalysis
  market_trends?: MarketTrends
  price_distribution?: PriceDistribution
}

const props = defineProps<{
  locationId: number | null
  categoryId: number | null
  attributes?: Record<string, AttributeValue>
  locationName?: string
  categoryName?: string
}>()

const loading = ref(false)
const error = ref<string | null>(null)
const insights = ref<MarketInsights | null>(null)

// Fetch market insights
const fetchInsights = async () => {
  if (!props.locationId || !props.categoryId) {
    insights.value = null
    return
  }

  loading.value = true
  error.value = null

  try {
    const response = await $fetch('/api/statistics/market-insights', {
      params: {
        location_id: props.locationId,
        category_id: props.categoryId,
      },
    })

    if (response.success) {
      insights.value = response.data
    } else {
      throw new Error('Failed to fetch insights')
    }
  } catch (_err) {
    error.value = 'Nem sikerült betölteni a piaci adatokat'
  } finally {
    loading.value = false
  }
}

// Watch for changes
watch(
  () => [props.locationId, props.categoryId],
  () => {
    fetchInsights()
  },
  { immediate: true }
)

// Refresh function
const refresh = () => {
  fetchInsights()
}

// Helper functions
const formatPrice = (price: number) => {
  if (!price) return 'N/A'
  return new Intl.NumberFormat('hu-HU', {
    style: 'currency',
    currency: 'HUF',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(price)
}

const formatMonth = (monthStr: string) => {
  if (!monthStr) return ''
  const date = new Date(monthStr)
  return date.toLocaleDateString('hu-HU', { month: 'short' })
}

const getConfidenceLabel = (confidence: string) => {
  const labels = {
    high: 'Nagy megbízhatóság',
    medium: 'Közepes megbízhatóság',
    low: 'Alacsony megbízhatóság',
  }
  return labels[confidence] || 'Ismeretlen'
}

const getTrendLabel = (direction: string) => {
  const labels = {
    increasing: 'Növekvő',
    decreasing: 'Csökkenő',
    stable: 'Stabil',
  }
  return labels[direction] || 'Ismeretlen'
}

const getTrendDescription = (direction: string) => {
  const descriptions = {
    increasing: 'Az árak emelkednek',
    decreasing: 'Az árak csökkennek',
    stable: 'Az árak stabilak',
  }
  return descriptions[direction] || ''
}

const getTrendColor = (percentage: number) => {
  if (percentage > 0) return 'text-green-600'
  if (percentage < 0) return 'text-red-600'
  return 'text-gray-600'
}

const getBarHeight = (price: number, data: MonthlyData[]) => {
  const prices = data.map((d) => d.average_price)
  const max = Math.max(...prices)
  const min = Math.min(...prices)
  return ((price - min) / (max - min)) * 100 || 50
}

const getDistributionWidth = (count: number, distribution: Record<string, number>) => {
  const max = Math.max(...Object.values(distribution))
  return (count / max) * 100
}

// Expose refresh method
defineExpose({
  refresh,
})
</script>
