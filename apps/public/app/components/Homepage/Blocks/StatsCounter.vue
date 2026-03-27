<template>
  <section class="w-full my-16">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
      <div v-for="(stat, index) in stats" :key="index" class="text-center">
        <div class="flex justify-center mb-4">
          <component :is="getIcon(stat.icon)" class="w-12 h-12 text-primary" />
        </div>
        <div class="text-4xl font-black mb-2">{{ stat.value }}</div>
        <div class="text-lg text-gray-600">{{ stat.label }}</div>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import {
  BuildingOffice2Icon,
  CheckCircleIcon,
  UsersIcon,
  MapPinIcon,
  HomeIcon,
  StarIcon,
  HeartIcon,
} from '@heroicons/vue/24/outline'

interface Stat {
  value: string
  label: string
  icon: string
}

interface StatsCounterSettings {
  stats?: Stat[]
}

const props = defineProps<{
  settings?: StatsCounterSettings
}>()

const defaultStats = [
  { value: '5000+', label: 'Ingatlan', icon: 'building' },
  { value: '2000+', label: 'Elégedett ügyfél', icon: 'check-circle' },
  { value: '50+', label: 'Ingatlanközvetítő', icon: 'users' },
  { value: '100+', label: 'Város', icon: 'map-pin' },
]

const stats = computed(() => props.settings?.stats || defaultStats)

const getIcon = (iconName: string) => {
  const icons = {
    building: BuildingOffice2Icon,
    'check-circle': CheckCircleIcon,
    users: UsersIcon,
    'map-pin': MapPinIcon,
    home: HomeIcon,
    star: StarIcon,
    heart: HeartIcon,
  }
  return icons[iconName] || BuildingOffice2Icon
}
</script>
