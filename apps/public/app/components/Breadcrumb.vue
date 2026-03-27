<template>
  <nav class="flex items-center space-x-2 text-sm text-gray-600 mb-6 relative z-[60]">
    <NuxtLink
      v-for="(item, index) in items"
      :key="index"
      :to="item.to"
      class="flex items-center space-x-2 hover:text-primary transition-colors"
      :class="{ 'text-gray-400 pointer-events-none': index === items.length - 1 }"
    >
      <component :is="item.icon" v-if="item.icon" class="w-4 h-4" />
      <span>{{ item.label }}</span>
      <ChevronRightIcon v-if="index < items.length - 1" class="w-4 h-4 text-gray-400" />
    </NuxtLink>
  </nav>
</template>

<script setup>
import { ChevronRightIcon } from '@heroicons/vue/24/outline'

defineProps({
  items: {
    type: Array,
    required: true,
    // items: [{ label: 'Home', to: '/', icon: HomeIcon }, { label: 'Properties', to: '/properties' }]
  },
})
</script>
