<template>
  <div v-if="isEnabled('blog_section')" class="w-full">
    <!-- Hero Section with Featured Post -->
    <div class="relative mb-12">
      <!-- Featured Post - Full Width Hero -->
      <NuxtLink v-if="featuredPost" :to="`/blog/${featuredPost.slug}`" class="block group">
        <div class="relative h-[500px] lg:h-[700px] rounded-3xl overflow-hidden">
          <!-- Background Image -->
          <img
            v-if="featuredPost.featured_image"
            :src="featuredPost.featured_image.url"
            :alt="featuredPost.title"
            class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
          />
          <img
            v-else-if="featuredPost.media && featuredPost.media.length > 0"
            :src="featuredPost.media[0].url"
            :alt="featuredPost.title"
            class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
          />
          <div v-else class="absolute inset-0 bg-gradient-to-br from-primary via-primary/90 to-secondary" />

          <!-- Overlay Gradient -->
          <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent" />

          <!-- Content -->
          <div class="absolute inset-0 flex flex-col justify-end p-8 lg:p-16">
            <!-- Category & Reading Time -->
            <div class="flex items-center gap-3 mb-4">
              <span class="px-4 py-1.5 bg-primary text-white text-sm font-semibold rounded-full">
                {{ featuredPost.category || 'Blog' }}
              </span>
              <span class="px-4 py-1.5 bg-white/20 backdrop-blur-sm text-white text-sm font-medium rounded-full">
                {{ calculateReadingTime(featuredPost.content) }} perc olvasás
              </span>
            </div>

            <!-- Title -->
            <h1 class="text-3xl md:text-5xl lg:text-6xl font-black text-white mb-6 max-w-4xl leading-tight">
              {{ featuredPost.title }}
            </h1>

            <!-- Excerpt -->
            <p class="text-lg lg:text-xl text-white/80 mb-8 max-w-2xl line-clamp-2">
              {{ featuredPost.excerpt }}
            </p>

            <!-- Author & CTA -->
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-4">
                <img
                  :src="featuredPost.author.avatar"
                  :alt="featuredPost.author.name"
                  class="w-14 h-14 rounded-full border-3 border-white shadow-lg object-cover"
                />
                <div>
                  <p class="text-white font-bold text-lg">{{ featuredPost.author.name }}</p>
                  <p class="text-white/70">{{ formatDate(featuredPost.created_at) }}</p>
                </div>
              </div>

              <span
                class="hidden md:inline-flex items-center gap-3 bg-white text-gray-900 font-bold px-8 py-4 rounded-full group-hover:bg-gray-100 transition-all shadow-xl"
              >
                Olvasás
                <ArrowRightIcon class="w-5 h-5 transition-transform group-hover:translate-x-1" />
              </span>
            </div>
          </div>
        </div>
      </NuxtLink>
    </div>

    <!-- Secondary Featured Posts -->
    <div v-if="sidePosts.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-16">
      <NuxtLink v-for="(post, index) in sidePosts" :key="post.id" :to="`/blog/${post.slug}`" class="group">
        <div
          :class="[
            'relative h-[300px] lg:h-[350px] rounded-3xl overflow-hidden',
            index === 0 ? 'bg-primary' : 'bg-secondary',
          ]"
        >
          <!-- Background Image -->
          <img
            v-if="post.featured_image"
            :src="post.featured_image.url"
            :alt="post.title"
            class="absolute inset-0 w-full h-full object-cover opacity-40 transition-transform duration-500 group-hover:scale-105"
          />
          <img
            v-else-if="post.media && post.media.length > 0"
            :src="post.media[0].url"
            :alt="post.title"
            class="absolute inset-0 w-full h-full object-cover opacity-40 transition-transform duration-500 group-hover:scale-105"
          />

          <!-- Gradient Overlay -->
          <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent" />

          <!-- Content -->
          <div class="absolute inset-0 flex flex-col justify-between p-8">
            <!-- Top: Category -->
            <div class="flex items-center justify-between">
              <span class="px-3 py-1 bg-white/20 backdrop-blur-sm text-white text-sm font-medium rounded-full">
                {{ post.category || 'Blog' }}
              </span>
              <div
                class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center transition-transform group-hover:scale-110 group-hover:bg-white/30"
              >
                <ArrowRightIcon class="w-5 h-5 text-white -rotate-45" />
              </div>
            </div>

            <!-- Bottom: Title & Meta -->
            <div>
              <h2 class="text-2xl lg:text-3xl font-bold text-white mb-4 line-clamp-2">
                {{ post.title }}
              </h2>
              <div class="flex items-center gap-3">
                <img
                  :src="post.author.avatar"
                  :alt="post.author.name"
                  class="w-10 h-10 rounded-full border-2 border-white/50 object-cover"
                />
                <div class="text-white/80 text-sm">
                  <span class="font-medium text-white">{{ post.author.name }}</span>
                  <span class="mx-2">·</span>
                  <span>{{ formatDate(post.created_at) }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </NuxtLink>
    </div>

    <!-- All Posts Section -->
    <div class="mb-12">
      <!-- Section Header -->
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-8">
        <div>
          <h2 class="text-3xl lg:text-4xl font-black text-gray-900 mb-2">Összes bejegyzés</h2>
          <p class="text-gray-600">Fedezd fel legújabb cikkeinket és tippjeinket</p>
        </div>

        <!-- Category Filter Pills -->
        <div class="flex gap-2 flex-wrap">
          <button
            :class="[
              'px-5 py-2.5 rounded-full font-medium transition-all text-sm',
              !selectedCategory ? 'bg-gray-900 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
            ]"
            @click="selectedCategory = null"
          >
            Mind
          </button>
          <button
            v-for="category in categories"
            :key="category"
            :class="[
              'px-5 py-2.5 rounded-full font-medium transition-all text-sm',
              selectedCategory === category
                ? 'bg-primary text-white shadow-lg'
                : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
            ]"
            @click="selectedCategory = selectedCategory === category ? null : category"
          >
            {{ category }}
          </button>
        </div>
      </div>

      <!-- Blog Posts Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <NuxtLink v-for="post in filteredPosts" :key="post.id" :to="`/blog/${post.slug}`" class="group">
          <article
            class="bg-gray-50 rounded-3xl overflow-hidden h-full flex flex-col hover:shadow-2xl transition-all duration-300 hover:-translate-y-1"
          >
            <!-- Image -->
            <div class="relative h-56 overflow-hidden">
              <img
                v-if="post.featured_image"
                :src="post.featured_image.url"
                :alt="post.title"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
              />
              <img
                v-else-if="post.media && post.media.length > 0"
                :src="post.media[0].url"
                :alt="post.title"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
              />
              <div v-else class="w-full h-full bg-gradient-to-br from-primary to-secondary" />

              <!-- Category Badge -->
              <div class="absolute top-4 left-4">
                <span
                  class="px-3 py-1.5 bg-white/90 backdrop-blur-sm text-gray-900 text-xs font-bold rounded-full shadow-sm"
                >
                  {{ post.category || 'Blog' }}
                </span>
              </div>

              <!-- Reading Time -->
              <div class="absolute top-4 right-4">
                <span class="px-3 py-1.5 bg-black/50 backdrop-blur-sm text-white text-xs font-medium rounded-full">
                  {{ calculateReadingTime(post.content) }} perc
                </span>
              </div>
            </div>

            <!-- Content -->
            <div class="p-6 flex-1 flex flex-col">
              <!-- Title -->
              <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-primary transition-colors">
                {{ post.title }}
              </h3>

              <!-- Excerpt -->
              <p class="text-gray-600 text-sm mb-6 line-clamp-3 flex-1">
                {{ post.excerpt }}
              </p>

              <!-- Author & Date -->
              <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                <div class="flex items-center gap-3">
                  <img :src="post.author.avatar" :alt="post.author.name" class="w-10 h-10 rounded-full object-cover" />
                  <span class="text-sm font-medium text-gray-900">{{ post.author.name }}</span>
                </div>
                <span class="text-sm text-gray-500">{{ formatDate(post.created_at) }}</span>
              </div>
            </div>
          </article>
        </NuxtLink>
      </div>

      <!-- Empty State -->
      <div v-if="filteredPosts.length === 0" class="text-center py-20">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
          <DocumentTextIcon class="w-10 h-10 text-gray-400" />
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Nincs találat</h3>
        <p class="text-gray-600">Ebben a kategóriában még nincsenek bejegyzések.</p>
      </div>

      <!-- Pagination -->
      <div v-if="totalPages > 1" class="mt-16 flex justify-center">
        <nav class="inline-flex items-center gap-2 bg-gray-100 rounded-full p-1.5">
          <!-- Previous -->
          <button
            :disabled="currentPage === 1"
            :class="[
              'w-10 h-10 rounded-full flex items-center justify-center transition-all',
              currentPage === 1 ? 'text-gray-400 cursor-not-allowed' : 'text-gray-700 hover:bg-white hover:shadow-sm',
            ]"
            @click="currentPage = Math.max(1, currentPage - 1)"
          >
            <ChevronLeftIcon class="w-5 h-5" />
          </button>

          <!-- Page Numbers -->
          <button
            v-for="page in visiblePages"
            :key="page"
            :class="[
              'w-10 h-10 rounded-full font-medium transition-all text-sm',
              page === currentPage ? 'bg-primary text-white shadow-md' : 'text-gray-700 hover:bg-white hover:shadow-sm',
            ]"
            @click="currentPage = page"
          >
            {{ page }}
          </button>

          <!-- Next -->
          <button
            :disabled="currentPage === totalPages"
            :class="[
              'w-10 h-10 rounded-full flex items-center justify-center transition-all',
              currentPage === totalPages
                ? 'text-gray-400 cursor-not-allowed'
                : 'text-gray-700 hover:bg-white hover:shadow-sm',
            ]"
            @click="currentPage = Math.min(totalPages, currentPage + 1)"
          >
            <ChevronRightIcon class="w-5 h-5" />
          </button>
        </nav>
      </div>
    </div>

    <!-- Newsletter CTA -->
    <div class="bg-gradient-to-br from-primary to-primary/90 rounded-3xl p-8 lg:p-16 text-center mb-8">
      <h2 class="text-3xl lg:text-4xl font-black text-white mb-4">Iratkozz fel hírlevelünkre!</h2>
      <p class="text-white/80 text-lg mb-8 max-w-xl mx-auto">
        Kapj értesítést legújabb cikkeinkről és exkluzív ingatlanpiaci elemzéseinkről.
      </p>
      <div class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
        <input
          type="email"
          placeholder="Email címed"
          class="flex-1 px-6 py-4 rounded-full bg-white/10 border-2 border-white/20 text-white placeholder-white/50 focus:outline-none focus:border-white/50 transition-colors"
        />
        <button
          class="px-8 py-4 bg-white text-primary font-bold rounded-full hover:bg-gray-100 transition-colors shadow-xl"
        >
          Feliratkozás
        </button>
      </div>
    </div>
  </div>
  <div v-else class="w-full px-4 py-16 text-center">
    <h1 class="text-2xl font-bold text-gray-900 mb-4">Ez az oldal jelenleg nem elérhető.</h1>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { useSeoMeta } from '#imports'
import { useApi } from '~/composables/useApi'
import { ArrowRightIcon, DocumentTextIcon, ChevronLeftIcon, ChevronRightIcon } from '@heroicons/vue/24/outline'

const { isEnabled } = useFeatureFlags()

// Set page meta
useSeoMeta({
  title: 'Blog - Inki Ingatlan',
  description: 'Hasznos tippek, trendek és hírek az ingatlanpiacról. Olvassa el szakértői cikkeinket!',
  ogTitle: 'Blog - Inki Ingatlan',
  ogDescription: 'Hasznos tippek, trendek és hírek az ingatlanpiacról. Olvassa el szakértői cikkeinket!',
  ogImage: 'https://inki.hu/og-image.jpg',
  ogUrl: 'https://inki.hu/blog',
  ogType: 'website',
  twitterCard: 'summary_large_image',
  twitterTitle: 'Blog - Inki Ingatlan',
  twitterDescription: 'Hasznos tippek, trendek és hírek az ingatlanpiacról. Olvassa el szakértői cikkeinket!',
  twitterImage: 'https://inki.hu/og-image.jpg',
})

// Fetch blog posts from Laravel API
const { fetchBlogPosts } = useApi()

let blogResponse
try {
  blogResponse = await fetchBlogPosts()
} catch {
  blogResponse = { data: [] }
}

const blogPosts = computed(() => {
  // Handle Laravel paginated response
  const data = blogResponse?.data?.data || blogResponse?.data || []
  if (!Array.isArray(data)) return []

  // Sort by created_at descending (newest first)
  return [...data].sort((a, b) => {
    const dateA = new Date(a.created_at || 0).getTime()
    const dateB = new Date(b.created_at || 0).getTime()
    return dateB - dateA
  })
})

// Pagination
const currentPage = ref(1)
const itemsPerPage = 9

// Category filter
const selectedCategory = ref<string | null>(null)

// Get unique categories
const categories = computed(() => {
  const cats = new Set(blogPosts.value.map((post) => post.category).filter(Boolean))
  return Array.from(cats)
})

// Featured post (most recent) - with safe access
const featuredPost = computed(() => {
  const post = blogPosts.value[0]
  if (!post) return null

  // Ensure author object exists
  return {
    ...post,
    author: post.author || {
      name: 'Inki Szerkesztő',
      avatar: 'https://ui-avatars.com/api/?name=Inki&background=7199BA&color=fff',
    },
  }
})

// Side posts (2nd and 3rd posts) - with safe access
const sidePosts = computed(() => {
  return blogPosts.value.slice(1, 3).map((post) => ({
    ...post,
    author: post.author || {
      name: 'Inki Szerkesztő',
      avatar: 'https://ui-avatars.com/api/?name=Inki&background=7199BA&color=fff',
    },
  }))
})

// Filtered posts (excluding featured and side posts)
const filteredPosts = computed(() => {
  let posts = blogPosts.value.slice(3) // Skip first 3 (featured + 2 side posts)

  // Add safe author defaults
  posts = posts.map((post) => ({
    ...post,
    author: post.author || {
      name: 'Inki Szerkesztő',
      avatar: 'https://ui-avatars.com/api/?name=Inki&background=7199BA&color=fff',
    },
  }))

  // Filter by category
  if (selectedCategory.value) {
    posts = posts.filter((post) => post.category === selectedCategory.value)
  }

  // Paginate
  const start = (currentPage.value - 1) * itemsPerPage
  return posts.slice(start, start + itemsPerPage)
})

// Pagination
const totalPages = computed(() => {
  const posts = selectedCategory.value
    ? blogPosts.value.slice(3).filter((post) => post.category === selectedCategory.value)
    : blogPosts.value.slice(3)
  return Math.ceil(posts.length / itemsPerPage)
})

const visiblePages = computed(() => {
  const pages = []
  const start = Math.max(1, currentPage.value - 2)
  const end = Math.min(totalPages.value, start + 4)

  for (let i = start; i <= end; i++) {
    pages.push(i)
  }
  return pages
})

// Format date
const formatDate = (date: string | Date | null | undefined) => {
  if (!date) return 'Nincs dátum'

  try {
    const dateObj = new Date(date)
    if (isNaN(dateObj.getTime())) {
      return 'Érvénytelen dátum'
    }

    return dateObj.toLocaleDateString('hu-HU', {
      year: 'numeric',
      month: 'long',
      day: 'numeric',
    })
  } catch {
    return 'Érvénytelen dátum'
  }
}

// Calculate reading time based on content length
const calculateReadingTime = (content: string | null | undefined) => {
  if (!content) return 1

  // Strip HTML tags if present
  const text = content.replace(/<[^>]*>/g, '')

  // Average reading speed: 200 words per minute for Hungarian
  const wordsPerMinute = 200
  const words = text.trim().split(/\s+/).length
  const minutes = Math.ceil(words / wordsPerMinute)

  return Math.max(1, minutes) // At least 1 minute
}

// Watch for category change to reset pagination
watch(selectedCategory, () => {
  currentPage.value = 1
})
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
