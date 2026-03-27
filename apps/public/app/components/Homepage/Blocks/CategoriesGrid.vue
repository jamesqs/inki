<template>
  <section class="w-full my-16">
    <div class="flex mb-8">
      <LogoArrow class="h-6 rotate-180 mr-5 mt-1.5" />
      <h2 class="text-3xl urbanist font-black">Kategóriák</h2>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
      <NuxtLink
        v-for="category in displayCategories"
        :key="category.id"
        :to="`/ingatlanok/${category.slug}`"
        class="relative rounded-2xl overflow-hidden h-48 group cursor-pointer"
      >
        <img
          v-if="category.image"
          :src="category.image"
          :alt="category.name"
          class="absolute w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent" />
        <div class="absolute bottom-0 left-0 right-0 p-6">
          <h3 class="text-white text-2xl font-bold">{{ category.name }}</h3>
        </div>
      </NuxtLink>
    </div>
  </section>
</template>

<script setup lang="ts">
interface CategoriesGridSettings {
  categories?: string[]
}

const props = defineProps<{
  settings?: CategoriesGridSettings
}>()

// Fetch categories from API
const { data: categoriesResponse } = await useFetch(`${useRuntimeConfig().public.apiUrl}/public/v1/category`)
const allCategories = computed(() => categoriesResponse.value?.data || [])

const displayCategories = computed(() => {
  // Ha nincs categories setting vagy 'all' string van benne
  if (
    !props.settings?.categories ||
    props.settings.categories.length === 0 ||
    props.settings.categories.includes('all')
  ) {
    return allCategories.value.slice(0, 8)
  }
  // Szűrés megadott ID-k vagy slug-ok alapján
  return allCategories.value.filter(
    (cat) => props.settings.categories.includes(cat.id.toString()) || props.settings.categories.includes(cat.slug)
  )
})
</script>
