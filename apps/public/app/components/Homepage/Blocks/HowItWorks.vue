<template>
  <section class="w-full my-16 bg-gray-50 rounded-3xl p-8 md:p-12">
    <div class="flex mb-8 justify-center">
      <h2 class="text-3xl urbanist font-black text-center">Hogyan működik?</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div v-for="(step, index) in steps" :key="index" class="text-center">
        <div class="flex justify-center mb-4">
          <div v-if="step.icon" class="w-16 h-16 rounded-full bg-primary text-white flex items-center justify-center">
            <component :is="getIcon(step.icon)" class="w-8 h-8" />
          </div>
          <div
            v-else
            class="w-16 h-16 rounded-full bg-primary text-white flex items-center justify-center text-2xl font-bold"
          >
            {{ index + 1 }}
          </div>
        </div>
        <h3 class="text-xl font-bold mb-2">{{ step.title }}</h3>
        <p class="text-gray-600">{{ step.description }}</p>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import {
  UserPlusIcon,
  HomeIcon,
  MagnifyingGlassIcon,
  CheckCircleIcon,
  StarIcon,
  BoltIcon,
  HeartIcon,
} from '@heroicons/vue/24/outline'

interface Step {
  title: string
  description: string
  icon?: string
}

interface HowItWorksSettings {
  steps?: Step[]
}

const props = defineProps<{
  settings?: HowItWorksSettings
}>()

const defaultSteps = [
  {
    title: '1. Keresd meg álmaid otthonát',
    description: 'Böngészd át széles ingatlan kínálatunkat, és találd meg a tökéletes otthont.',
    icon: 'search',
  },
  {
    title: '2. Foglalj időpontot',
    description: 'Egyeztess szakértőinkkel, és nézd meg személyesen a kiválasztott ingatlant.',
    icon: 'home',
  },
  {
    title: '3. Költözz be',
    description: 'Intézzük az összes papírmunkát, te csak élvezd új otthonod!',
    icon: 'check-circle',
  },
]

const steps = computed(() => props.settings?.steps || defaultSteps)

const getIcon = (iconName: string) => {
  const icons = {
    'user-plus': UserPlusIcon,
    home: HomeIcon,
    search: MagnifyingGlassIcon,
    'check-circle': CheckCircleIcon,
    star: StarIcon,
    zap: BoltIcon,
    heart: HeartIcon,
  }
  return icons[iconName] || MagnifyingGlassIcon
}
</script>
