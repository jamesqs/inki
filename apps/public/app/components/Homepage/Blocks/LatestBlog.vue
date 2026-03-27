<template>
  <section v-if="blogPosts.length > 0" class="w-full my-16">
    <!-- Full-width background wrapper -->
    <div
      class="relative bg-gradient-to-br from-slate-50 via-blue-50/50 to-slate-100 -mx-2 md:-mx-4 lg:-mx-6 xl:-mx-8 px-2 md:px-4 lg:px-6 xl:px-8 py-6 md:py-10 overflow-hidden"
    >
      <!-- Decorative elements -->
      <div
        class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-[#7199BA]/20 to-transparent rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"
      />
      <div
        class="absolute bottom-0 left-0 w-48 h-48 bg-gradient-to-tr from-[#B02929]/15 to-transparent rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"
      />

      <!-- Header -->
      <div class="relative flex items-center justify-between mb-8">
        <NuxtLink to="/blog" class="flex w-fit cursor-pointer hover:opacity-80 transition-opacity group">
          <div class="flex items-center gap-4">
            <LogoArrow class="h-6 rotate-180 mt-1" />
            <h2 class="text-3xl urbanist font-black text-gray-800">Blog</h2>
          </div>
        </NuxtLink>
        <NuxtLink
          to="/blog"
          class="hidden md:flex items-center gap-2 bg-black text-white rounded-full px-5 py-2.5 hover:bg-gray-800 transition-all text-sm font-medium"
        >
          Összes bejegyzés
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="w-4 h-4"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
        </NuxtLink>
      </div>

      <!-- Blog posts grid -->
      <div class="relative flex flex-col gap-y-4 lg:gap-4">
        <!-- First row: 1 nagy (left) + 2 kis (right stack) -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-y-4 lg:gap-4">
          <!-- Featured Blog Post (First/Latest) -->
          <NuxtLink v-if="blogPosts[0]" :to="`/blog/${blogPosts[0].slug}`" class="lg:col-span-3 flex flex-col gap-y-4">
            <InkiBox class="grow cursor-pointer hover:shadow-xl transition-shadow">
              <div class="relative h-96 lg:h-156">
                <h2 class="absolute text-3xl lg:text-5xl font-bold top-20 left-12 max-w-xs lg:max-w-md z-10">
                  <span class="inline-box-title-dark rounded-t-md rounded-b-md">{{ blogPosts[0].title }}</span>
                </h2>
                <div class="w-16 h-16 absolute bottom-8 right-8 z-10">
                  <LazyLogoArrowCircle :rotation="180" class="w-16 h-16" color="white" />
                </div>
                <img
                  v-if="blogPosts[0].featured_image"
                  class="object-cover w-full h-full"
                  :src="
                    typeof blogPosts[0].featured_image === 'string'
                      ? blogPosts[0].featured_image
                      : blogPosts[0].featured_image?.url
                  "
                  :alt="blogPosts[0].title"
                  loading="lazy"
                  width="800"
                  height="600"
                />
                <div v-else class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300" />
              </div>
            </InkiBox>
          </NuxtLink>

          <!-- Second and Third Blog Posts -->
          <div class="lg:col-span-1 flex flex-col gap-4 w-full h-156">
            <NuxtLink v-if="blogPosts[1]" :to="`/blog/${blogPosts[1].slug}`" class="block h-1/2">
              <InkiBox
                class="bg-[#3B809F] flex items-center relative cursor-pointer hover:bg-[#336D88] transition-colors h-full"
              >
                <h3 class="text-3xl font-bold p-8 pr-24 lg:pr-8 text-white">{{ blogPosts[1].title }}</h3>
                <div class="w-8 h-8 lg:w-16 lg:h-16 absolute bottom-4 right-4 lg:bottom-8 lg:right-8">
                  <LazyLogoArrowCircle :rotation="180" class="w-8 h-8 lg:w-16 lg:h-16" color="white" />
                </div>
              </InkiBox>
            </NuxtLink>

            <NuxtLink v-if="blogPosts[2]" :to="`/blog/${blogPosts[2].slug}`" class="block h-1/2">
              <InkiBox
                class="bg-[#C62A39] flex items-center relative cursor-pointer hover:bg-[#A62230] transition-colors h-full"
              >
                <h3 class="text-3xl font-bold p-8 pr-24 lg:pr-8 text-white">{{ blogPosts[2].title }}</h3>
                <div class="w-8 h-8 lg:w-16 lg:h-16 absolute bottom-4 right-4 lg:bottom-8 lg:right-8">
                  <LazyLogoArrowCircle :rotation="180" class="w-8 h-8 lg:w-16 lg:h-16" color="white" />
                </div>
              </InkiBox>
            </NuxtLink>
          </div>
        </div>

        <!-- If 5 posts: Second row with 2 large image posts split 50/50 -->
        <div v-if="count === 5 && blogPosts.length >= 5" class="grid grid-cols-1 lg:grid-cols-2 gap-4">
          <NuxtLink v-if="blogPosts[3]" :to="`/blog/${blogPosts[3].slug}`">
            <InkiBox class="cursor-pointer hover:shadow-xl transition-shadow">
              <div class="relative h-96">
                <h3 class="absolute text-2xl lg:text-4xl font-bold top-16 left-8 max-w-xs z-10">
                  <span class="inline-box-title-dark rounded-t-md rounded-b-md">{{ blogPosts[3].title }}</span>
                </h3>
                <div class="w-12 h-12 lg:w-16 lg:h-16 absolute bottom-6 right-6 z-10">
                  <LazyLogoArrowCircle :rotation="180" class="w-12 h-12 lg:w-16 lg:h-16" color="white" />
                </div>
                <img
                  v-if="blogPosts[3].featured_image"
                  class="object-cover w-full h-full"
                  :src="
                    typeof blogPosts[3].featured_image === 'string'
                      ? blogPosts[3].featured_image
                      : blogPosts[3].featured_image?.url
                  "
                  :alt="blogPosts[3].title"
                  loading="lazy"
                  width="600"
                  height="400"
                />
                <div v-else class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300" />
              </div>
            </InkiBox>
          </NuxtLink>

          <NuxtLink v-if="blogPosts[4]" :to="`/blog/${blogPosts[4].slug}`">
            <InkiBox class="cursor-pointer hover:shadow-xl transition-shadow">
              <div class="relative h-96">
                <h3 class="absolute text-2xl lg:text-4xl font-bold top-16 left-8 max-w-xs z-10">
                  <span class="inline-box-title-dark rounded-t-md rounded-b-md">{{ blogPosts[4].title }}</span>
                </h3>
                <div class="w-12 h-12 lg:w-16 lg:h-16 absolute bottom-6 right-6 z-10">
                  <LazyLogoArrowCircle :rotation="180" class="w-12 h-12 lg:w-16 lg:h-16" color="white" />
                </div>
                <img
                  v-if="blogPosts[4].featured_image"
                  class="object-cover w-full h-full"
                  :src="
                    typeof blogPosts[4].featured_image === 'string'
                      ? blogPosts[4].featured_image
                      : blogPosts[4].featured_image?.url
                  "
                  :alt="blogPosts[4].title"
                  loading="lazy"
                  width="600"
                  height="400"
                />
                <div v-else class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300" />
              </div>
            </InkiBox>
          </NuxtLink>
        </div>

        <!-- If 6+ posts: Second row (mirrored) - 2 kis (left stack) + 1 nagy (right) -->
        <div v-if="count >= 6 && blogPosts.length >= 6" class="grid grid-cols-1 lg:grid-cols-4 gap-y-4 lg:gap-4">
          <!-- Fourth and Fifth Blog Posts (left stack) -->
          <div class="lg:col-span-1 flex flex-col gap-4 w-full h-156">
            <NuxtLink v-if="blogPosts[3]" :to="`/blog/${blogPosts[3].slug}`" class="block h-1/2">
              <InkiBox
                class="bg-[#C62A39] flex items-center relative cursor-pointer hover:bg-[#A62230] transition-colors h-full"
              >
                <h3 class="text-3xl font-bold p-8 pr-24 lg:pr-8 text-white">{{ blogPosts[3].title }}</h3>
                <div class="w-8 h-8 lg:w-16 lg:h-16 absolute bottom-4 right-4 lg:bottom-8 lg:right-8">
                  <LazyLogoArrowCircle :rotation="180" class="w-8 h-8 lg:w-16 lg:h-16" color="white" />
                </div>
              </InkiBox>
            </NuxtLink>

            <NuxtLink v-if="blogPosts[4]" :to="`/blog/${blogPosts[4].slug}`" class="block h-1/2">
              <InkiBox
                class="bg-[#3B809F] flex items-center relative cursor-pointer hover:bg-[#336D88] transition-colors h-full"
              >
                <h3 class="text-3xl font-bold p-8 pr-24 lg:pr-8 text-white">{{ blogPosts[4].title }}</h3>
                <div class="w-8 h-8 lg:w-16 lg:h-16 absolute bottom-4 right-4 lg:bottom-8 lg:right-8">
                  <LazyLogoArrowCircle :rotation="180" class="w-8 h-8 lg:w-16 lg:h-16" color="white" />
                </div>
              </InkiBox>
            </NuxtLink>
          </div>

          <!-- Sixth Blog Post (right - large) -->
          <NuxtLink v-if="blogPosts[5]" :to="`/blog/${blogPosts[5].slug}`" class="lg:col-span-3 flex flex-col gap-y-4">
            <InkiBox class="grow cursor-pointer hover:shadow-xl transition-shadow">
              <div class="relative h-96 lg:h-156">
                <h2 class="absolute text-3xl lg:text-5xl font-bold top-20 left-12 max-w-xs lg:max-w-md z-10">
                  <span class="inline-box-title-dark rounded-t-md rounded-b-md">{{ blogPosts[5].title }}</span>
                </h2>
                <div class="w-16 h-16 absolute bottom-8 right-8 z-10">
                  <LazyLogoArrowCircle :rotation="180" class="w-16 h-16" color="white" />
                </div>
                <img
                  v-if="blogPosts[5].featured_image"
                  class="object-cover w-full h-full"
                  :src="
                    typeof blogPosts[5].featured_image === 'string'
                      ? blogPosts[5].featured_image
                      : blogPosts[5].featured_image?.url
                  "
                  :alt="blogPosts[5].title"
                  loading="lazy"
                  width="800"
                  height="600"
                />
                <div v-else class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300" />
              </div>
            </InkiBox>
          </NuxtLink>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
interface LatestBlogSettings {
  count?: number
}

const props = defineProps<{
  settings?: LatestBlogSettings
}>()

const count = computed(() => props.settings?.count || 3)

// Fetch latest blog posts with count parameter
const { data: blogResponse } = await useFetch('/api/blog/latest', {
  query: {
    limit: count.value,
  },
})

const blogPosts = computed(() => {
  const posts = blogResponse.value?.data || []
  return posts
})
</script>
