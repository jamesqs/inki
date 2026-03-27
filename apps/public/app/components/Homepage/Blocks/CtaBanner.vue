<template>
  <section class="w-full my-16">
    <div class="rounded-3xl p-12 text-center text-white" :style="{ backgroundColor: backgroundColor }">
      <h2 class="text-4xl font-black mb-4">{{ title }}</h2>
      <p class="text-xl mb-8">{{ subtitle }}</p>
      <NuxtLink
        v-if="buttonLink"
        :to="buttonLink"
        class="inline-block bg-white text-black font-bold px-8 py-4 rounded-full hover:bg-gray-100 transition-colors"
      >
        {{ buttonText }}
      </NuxtLink>
    </div>
  </section>
</template>

<script setup lang="ts">
interface CtaBannerSettings {
  title?: string
  subtitle?: string
  buttonText?: string
  buttonLink?: string
  backgroundColor?: string
}

const props = defineProps<{
  settings?: CtaBannerSettings
}>()

const title = computed(() => props.settings?.title || 'Készen állsz megtalálni álmaid otthonát?')
const subtitle = computed(() => props.settings?.subtitle || 'Kezdd el a keresést még ma!')
const buttonText = computed(() => props.settings?.buttonText || 'Kezdjük!')
const buttonLink = computed(() => props.settings?.buttonLink || '/ingatlanok/osszes')
const backgroundColor = computed(() => props.settings?.backgroundColor || '#C62A39')
</script>
