<template>
  <section class="rounded-3xl w-full">
    <div class="w-full">
      <div class="flex justify-between flex-col md:flex-row block">
        <div class="flex">
          <LogoArrow class="h-6 rotate-180 mr-5 mt-1.5" />
          <h2 class="text-3xl urbanist font-black mb-4">Kiemelt ingatlanok</h2>
        </div>
        <div class="flex hidden md:block">
          <NuxtLink to="/ingatlanok/osszes" class="bg-black text-white rounded-full px-4 py-3">
            További ingatlanok
          </NuxtLink>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <PropertyCard
          v-for="(property, index) in properties"
          :key="`property-${property.id}-${index}`"
          :property="property"
        />
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
interface FeaturedPropertiesSettings {
  count?: number
  type?: 'random' | 'latest' | 'homepage' | 'central'
}

const props = defineProps<{
  settings?: FeaturedPropertiesSettings
}>()

const config = useRuntimeConfig()
const count = computed(() => props.settings?.count || 6)
const type = computed(() => props.settings?.type || 'homepage')

// Build API URL based on type
const apiUrl = computed(() => {
  const baseUrl = config.public.apiUrl
  if (type.value === 'latest') {
    return `${baseUrl}/public/v1/estate`
  }
  return `${baseUrl}/public/v1/estate/featured`
})

// Build query params
const queryParams = computed(() => {
  const params: Record<string, string | number> = {
    limit: count.value,
    // Use 'list' scope for better performance - only loads essential data
    scope: 'list',
  }

  if (type.value === 'latest') {
    params.sort = 'created_at'
    params.order = 'desc'
  } else if (type.value) {
    params.type = type.value
  }

  return params
})

// Use useAsyncData to prevent double-fetching
const { data: response } = await useAsyncData(
  `featured-properties-${type.value}-${count.value}`,
  () => $fetch(apiUrl.value, { query: queryParams.value }),
  {
    // Only fetch once, cache the result
    server: true,
    lazy: false,
    // Don't re-fetch when component mounts on client
    getCachedData: (key) => {
      return useNuxtApp().payload.data[key] || useNuxtApp().static.data[key]
    },
  }
)

// Extract properties from response
const properties = computed(() => {
  const data = response.value?.data || []
  // Return a fresh copy to avoid reference issues
  return JSON.parse(JSON.stringify(data))
})
</script>
