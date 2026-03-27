<template>
  <div class="bg-white rounded-xl shadow-lg p-3">
    <p class="text-xs font-semibold text-gray-700 mb-2">Ár/m² (Ft)</p>
    <div class="flex items-center gap-1">
      <div class="h-3 w-32 rounded-full bg-gradient-to-r from-green-500 via-yellow-500 to-red-500"></div>
    </div>
    <div class="flex justify-between text-xs text-gray-500 mt-1.5 w-32">
      <span>{{ formatPrice(minPrice) }}</span>
      <span>{{ formatPrice(maxPrice) }}</span>
    </div>
  </div>
</template>

<script setup lang="ts">
defineProps<{
  minPrice: number
  maxPrice: number
}>()

const formatPrice = (price: number): string => {
  if (price >= 1000000) {
    return (price / 1000000).toFixed(1) + 'M'
  }
  if (price >= 1000) {
    return Math.round(price / 1000) + 'k'
  }
  return String(price)
}
</script>
