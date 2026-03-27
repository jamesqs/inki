<template>
  <section class="w-full my-16">
    <div class="flex mb-8">
      <LogoArrow class="h-6 rotate-180 mr-5 mt-1.5" />
      <h2 class="text-3xl urbanist font-black">Népszerű helyszínek</h2>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
      <NuxtLink
        v-for="(location, index) in locations"
        :key="index"
        :to="`/ingatlanok/${location.slug || location.name.toLowerCase()}`"
        class="relative rounded-2xl overflow-hidden h-64 group cursor-pointer"
      >
        <img
          v-if="location.image"
          :src="location.image"
          :alt="location.name"
          class="absolute w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent" />
        <div class="absolute bottom-0 left-0 right-0 p-6">
          <h3 class="text-white text-2xl font-bold mb-2">{{ location.name }}</h3>
          <p v-if="location.propertyCount" class="text-white/80">{{ location.propertyCount }} ingatlan</p>
        </div>
      </NuxtLink>
    </div>
  </section>
</template>

<script setup lang="ts">
interface Location {
  name: string
  image?: string
  propertyCount?: number
  slug?: string
}

interface LocationHighlightsSettings {
  locations?: Location[]
}

const props = defineProps<{
  settings?: LocationHighlightsSettings
}>()

const defaultLocations = [
  {
    name: 'Budapest',
    image: 'https://images.unsplash.com/photo-1541849546-216549ae216d?q=80&w=2370',
    propertyCount: 1500,
  },
  {
    name: 'Pécs',
    image: 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?q=80&w=2369',
    propertyCount: 250,
  },
  {
    name: 'Szeged',
    image: 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?q=80&w=2380',
    propertyCount: 200,
  },
  {
    name: 'Debrecen',
    image: 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?q=80&w=2370',
    propertyCount: 180,
  },
]

const locations = computed(() => props.settings?.locations || defaultLocations)
</script>
