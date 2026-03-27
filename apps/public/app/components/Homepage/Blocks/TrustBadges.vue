<template>
  <section class="w-full my-16">
    <div class="flex justify-center items-center gap-12 flex-wrap">
      <div v-for="(badge, index) in badges" :key="index" class="flex items-center gap-3">
        <component :is="getIcon(badge.icon)" class="w-8 h-8 text-green-600" />
        <span class="text-lg font-semibold">{{ badge.title }}</span>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import {
  ShieldCheckIcon,
  LockClosedIcon,
  CheckBadgeIcon,
  TrophyIcon,
  BoltIcon,
  StarIcon,
} from '@heroicons/vue/24/solid'
import { CheckCircleIcon } from '@heroicons/vue/24/outline'

interface Badge {
  icon: string
  title: string
}

interface TrustBadgesSettings {
  badges?: Badge[]
}

const props = defineProps<{
  settings?: TrustBadgesSettings
}>()

const defaultBadges = [
  { icon: 'shield-check', title: 'Megbízható' },
  { icon: 'lock', title: 'Biztonságos' },
  { icon: 'check-circle', title: 'Ellenőrzött' },
  { icon: 'star', title: 'Kiváló minőség' },
]

const badges = computed(() => props.settings?.badges || defaultBadges)

const getIcon = (iconName: string) => {
  const icons = {
    'shield-check': ShieldCheckIcon,
    lock: LockClosedIcon,
    zap: BoltIcon,
    star: StarIcon,
    award: TrophyIcon,
    'check-circle': CheckCircleIcon,
    verified: CheckBadgeIcon,
  }
  return icons[iconName] || ShieldCheckIcon
}
</script>
