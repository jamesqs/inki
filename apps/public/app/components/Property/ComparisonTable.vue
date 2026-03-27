<template>
  <div>
    <!-- Debug info -->
    <div
      v-if="!properties || properties.length === 0"
      class="text-center py-12 bg-white rounded-3xl border-2 border-gray-200"
    >
      <p class="text-gray-600">Nincs összehasonlítható ingatlan</p>
      <p class="text-sm text-gray-500 mt-2">Properties count: {{ properties?.length || 0 }}</p>
    </div>

    <div v-else class="w-full overflow-x-auto bg-white rounded-3xl border-2 border-gray-200 shadow-lg">
      <table class="w-full">
        <thead class="bg-gray-50 sticky top-0 z-10">
          <tr>
            <th
              class="sticky left-0 z-20 bg-gray-50 px-6 py-4 text-left text-sm font-bold text-gray-900 border-r-2 border-gray-200 min-w-[200px]"
            >
              Tulajdonság
            </th>
            <th
              v-for="property in properties"
              :key="property.id"
              class="px-6 py-4 text-center min-w-[280px] border-r border-gray-100"
            >
              <div class="flex flex-col items-center gap-2">
                <!-- Property Image -->
                <NuxtLink :to="`/property/${property.id}`" class="block">
                  <img
                    :src="property.photos?.[0]?.url || '/placeholder-property.jpg'"
                    :alt="property.title"
                    class="w-full h-32 object-cover rounded-xl border-2 border-gray-200 hover:border-blue-500 transition-all"
                  />
                </NuxtLink>
                <!-- Property Title -->
                <NuxtLink
                  :to="`/property/${property.id}`"
                  class="text-sm font-semibold text-gray-900 hover:text-blue-600 line-clamp-2"
                >
                  {{ property.title }}
                </NuxtLink>
              </div>
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <!-- Price -->
          <tr class="hover:bg-gray-50 transition-colors">
            <td
              class="sticky left-0 z-10 bg-white px-6 py-4 text-sm font-semibold text-gray-900 border-r-2 border-gray-200"
            >
              💰 Ár
            </td>
            <td
              v-for="property in properties"
              :key="`price-${property.id}`"
              class="px-6 py-4 text-center border-r border-gray-100"
            >
              <span class="text-lg font-bold text-blue-600">
                {{ formatPrice(property.price, property.currency) }}
              </span>
            </td>
          </tr>

          <!-- Location -->
          <tr class="hover:bg-gray-50 transition-colors">
            <td
              class="sticky left-0 z-10 bg-white px-6 py-4 text-sm font-semibold text-gray-900 border-r-2 border-gray-200"
            >
              📍 Település
            </td>
            <td
              v-for="property in properties"
              :key="`location-${property.id}`"
              class="px-6 py-4 text-center text-sm text-gray-900 border-r border-gray-100"
            >
              {{ property.location?.name || '-' }}
            </td>
          </tr>

          <!-- Property Type -->
          <tr class="hover:bg-gray-50 transition-colors">
            <td
              class="sticky left-0 z-10 bg-white px-6 py-4 text-sm font-semibold text-gray-900 border-r-2 border-gray-200"
            >
              🏠 Ingatlan típusa
            </td>
            <td
              v-for="property in properties"
              :key="`type-${property.id}`"
              class="px-6 py-4 text-center text-sm text-gray-900 border-r border-gray-100"
            >
              {{ property.category?.name || '-' }}
            </td>
          </tr>

          <!-- Listing Type -->
          <tr class="hover:bg-gray-50 transition-colors">
            <td
              class="sticky left-0 z-10 bg-white px-6 py-4 text-sm font-semibold text-gray-900 border-r-2 border-gray-200"
            >
              📋 Hirdetés típusa
            </td>
            <td
              v-for="property in properties"
              :key="`listing-${property.id}`"
              class="px-6 py-4 text-center border-r border-gray-100"
            >
              <span
                :class="[
                  'inline-block px-3 py-1 rounded-full text-xs font-medium',
                  property.listingType === 'sale' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800',
                ]"
              >
                {{ property.listingType === 'sale' ? 'Eladó' : 'Kiadó' }}
              </span>
            </td>
          </tr>

          <!-- Attributes -->
          <tr v-for="attr in allAttributes" :key="`attr-${attr.id}`" class="hover:bg-gray-50 transition-colors">
            <td
              class="sticky left-0 z-10 bg-white px-6 py-4 text-sm font-semibold text-gray-900 border-r-2 border-gray-200"
            >
              {{ attr.icon }} {{ attr.name }}
            </td>
            <td
              v-for="property in properties"
              :key="`attr-${attr.id}-${property.id}`"
              class="px-6 py-4 text-center text-sm text-gray-900 border-r border-gray-100"
            >
              {{ getAttributeValue(property, attr.id) }}
            </td>
          </tr>

          <!-- Address -->
          <tr class="hover:bg-gray-50 transition-colors">
            <td
              class="sticky left-0 z-10 bg-white px-6 py-4 text-sm font-semibold text-gray-900 border-r-2 border-gray-200"
            >
              🗺️ Cím
            </td>
            <td
              v-for="property in properties"
              :key="`address-${property.id}`"
              class="px-6 py-4 text-center text-sm text-gray-600 border-r border-gray-100"
            >
              {{ formatAddress(property) }}
            </td>
          </tr>

          <!-- Description -->
          <tr class="hover:bg-gray-50 transition-colors">
            <td
              class="sticky left-0 z-10 bg-white px-6 py-4 text-sm font-semibold text-gray-900 border-r-2 border-gray-200"
            >
              📝 Leírás
            </td>
            <td
              v-for="property in properties"
              :key="`desc-${property.id}`"
              class="px-6 py-4 text-sm text-gray-600 text-left border-r border-gray-100"
            >
              <div class="line-clamp-3 max-w-[280px]">
                {{ property.description || '-' }}
              </div>
            </td>
          </tr>

          <!-- Actions -->
          <tr class="bg-gray-50">
            <td
              class="sticky left-0 z-10 bg-gray-50 px-6 py-4 text-sm font-semibold text-gray-900 border-r-2 border-gray-200"
            >
              ⚡ Műveletek
            </td>
            <td
              v-for="property in properties"
              :key="`actions-${property.id}`"
              class="px-6 py-4 text-center border-r border-gray-100"
            >
              <NuxtLink :to="`/property/${property.id}`">
                <InkiButton variant="primary" size="sm" class="w-full"> Megtekintés </InkiButton>
              </NuxtLink>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, watch } from 'vue'

interface PropertyPhoto {
  url: string
  order?: number
}

interface PropertyAttribute {
  id: number
  name: string
  pivot?: {
    value: string | number | boolean | null
  }
}

interface ComparisonProperty {
  id: number
  title: string
  price: number | string
  currency?: string
  description?: string
  zip?: string
  address?: string
  listingType?: string
  location?: { name: string }
  category?: { name: string }
  photos?: PropertyPhoto[]
  attributes?: PropertyAttribute[]
}

const props = defineProps<{
  properties: ComparisonProperty[]
}>()

// Debug logging
watch(
  () => props.properties,
  (_newVal) => {
    // Properties updated
  },
  { immediate: true }
)

// Get all unique attributes from all properties
const allAttributes = computed(() => {
  const attributesMap = new Map()

  props.properties.forEach((property) => {
    if (property.attributes && Array.isArray(property.attributes)) {
      property.attributes.forEach((attr: PropertyAttribute) => {
        if (!attributesMap.has(attr.id)) {
          attributesMap.set(attr.id, {
            id: attr.id,
            name: attr.name,
            icon: getAttributeIcon(attr.name),
          })
        }
      })
    }
  })

  return Array.from(attributesMap.values())
})

const getAttributeIcon = (name: string): string => {
  const lowerName = name.toLowerCase()

  // Szobák és helyiségek
  if (lowerName.includes('szoba') || lowerName.includes('hálószoba')) return '🛏️'
  if (lowerName.includes('fürdő') || lowerName.includes('wc')) return '🚿'
  if (lowerName.includes('konyha')) return '🍳'

  // Méretek
  if (
    lowerName.includes('alapterület') ||
    lowerName.includes('terület') ||
    lowerName.includes('m²') ||
    lowerName.includes('m2')
  )
    return '📐'
  if (lowerName.includes('telek')) return '🌳'
  if (lowerName.includes('magasság') || lowerName.includes('belmagasság')) return '📏'

  // Építés és állapot
  if (lowerName.includes('építés') || lowerName.includes('épült')) return '🏗️'
  if (lowerName.includes('állapot')) return '⭐'
  if (lowerName.includes('felújít')) return '🔨'

  // Kényelem
  if (lowerName.includes('fűtés')) return '🔥'
  if (lowerName.includes('klíma') || lowerName.includes('légkondicionáló')) return '❄️'
  if (lowerName.includes('kilátás')) return '🌄'
  if (lowerName.includes('erkély') || lowerName.includes('terasz')) return '🪴'
  if (lowerName.includes('kert')) return '🌿'
  if (lowerName.includes('medence')) return '🏊'

  // Épület jellemzők
  if (lowerName.includes('lift')) return '🛗'
  if (lowerName.includes('emelet') || lowerName.includes('szint')) return '🏢'
  if (lowerName.includes('parkolás') || lowerName.includes('garázs')) return '🚗'
  if (lowerName.includes('tároló') || lowerName.includes('pince')) return '📦'

  // Közmű
  if (lowerName.includes('villany') || lowerName.includes('áram')) return '💡'
  if (lowerName.includes('víz')) return '💧'
  if (lowerName.includes('gáz')) return '🔥'
  if (lowerName.includes('csatorna') || lowerName.includes('szennyvíz')) return '🚰'
  if (lowerName.includes('internet') || lowerName.includes('kábel')) return '📡'

  // Egyéb
  if (lowerName.includes('tájolás') || lowerName.includes('fekvés')) return '🧭'
  if (lowerName.includes('akadálymentes') || lowerName.includes('mozgáskorlátozott')) return '♿'
  if (lowerName.includes('kisállat') || lowerName.includes('állat')) return '🐕'
  if (lowerName.includes('dohányzás')) return '🚭'

  return '•'
}

const getAttributeValue = (property: ComparisonProperty, attributeId: number): string => {
  if (!property.attributes || !Array.isArray(property.attributes)) return '-'

  const attr = property.attributes.find((a: PropertyAttribute) => a.id === attributeId)
  if (!attr || !attr.pivot) return '-'

  const value = attr.pivot.value
  if (value === null || value === undefined || value === '') return '-'

  // Handle boolean values - show checkmark or X
  if (typeof value === 'boolean') {
    return value ? '✓' : '✗'
  }

  // Handle array values - join with comma
  if (Array.isArray(value)) {
    return value.length > 0 ? value.join(', ') : '-'
  }

  // Handle object values (like JSON) - try to parse if string
  if (typeof value === 'string') {
    // Check if it looks like JSON array
    if (value.startsWith('[') && value.endsWith(']')) {
      try {
        const parsed = JSON.parse(value)
        if (Array.isArray(parsed)) {
          return parsed.length > 0 ? parsed.join(', ') : '-'
        }
      } catch {
        // Not valid JSON, continue with string processing
      }
    }

    // Check if it's a boolean string
    if (value.toLowerCase() === 'true') return '✓'
    if (value.toLowerCase() === 'false') return '✗'
  }

  // Format the value based on attribute type/name
  const attrName = attr.name?.toLowerCase() || ''

  // Area/size formatting (add m² if it's a number)
  if (
    (attrName.includes('terület') || attrName.includes('alapterület') || attrName.includes('telek')) &&
    !isNaN(Number(value))
  ) {
    return `${Number(value).toLocaleString('hu-HU')} m²`
  }

  // Year formatting (építési év)
  if (typeof value === 'string' && attrName.includes('építés') && value.length === 4 && !isNaN(Number(value))) {
    return `${value}`
  }

  // Number formatting with thousand separators
  if (!isNaN(Number(value)) && Number(value) > 100) {
    return Number(value).toLocaleString('hu-HU')
  }

  return String(value)
}

const formatPrice = (amount: number | string, currency: string = 'HUF'): string => {
  if (!amount) return '-'

  const numAmount = typeof amount === 'string' ? parseFloat(amount) : amount

  return new Intl.NumberFormat('hu-HU', {
    style: 'currency',
    currency: currency,
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(numAmount)
}

const formatAddress = (property: ComparisonProperty): string => {
  if (!property) return '-'

  const parts = []
  if (property.zip) parts.push(property.zip)
  if (property.location?.name) parts.push(property.location.name)
  if (property.address) parts.push(property.address) // address is a string

  return parts.length > 0 ? parts.join(', ') : '-'
}
</script>

<style scoped>
/* Horizontal scroll styling */
.overflow-x-auto::-webkit-scrollbar {
  height: 12px;
}

.overflow-x-auto::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 10px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 10px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
  background: #555;
}
</style>
