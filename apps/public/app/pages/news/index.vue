<template>
  <div v-if="!isEnabled('news_section')" class="w-full px-4 py-16 text-center">
    <h1 class="text-2xl font-bold text-gray-900 mb-4">Ez az oldal jelenleg nem elérhető.</h1>
  </div>
  <div v-else class="w-full px-4 py-8">
    <!-- Page Header -->
    <div class="text-center mb-12">
      <h1 class="text-4xl font-bold mb-4">Real Estate News</h1>
      <p class="text-gray-600 max-w-2xl mx-auto">
        Stay up-to-date with the latest real estate market news, policy changes, and industry developments.
      </p>
    </div>

    <!-- Filter Tabs -->
    <div class="flex justify-center mb-8">
      <nav class="flex space-x-8">
        <button
          v-for="category in newsCategories"
          :key="category.slug"
          :class="[
            'py-2 px-1 border-b-2 font-medium text-sm transition-colors',
            activeCategory === category.slug
              ? 'border-blue-500 text-blue-600'
              : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300',
          ]"
          @click="activeCategory = category.slug"
        >
          {{ category.name }}
        </button>
      </nav>
    </div>

    <!-- Breaking News Banner -->
    <div v-if="breakingNews" class="bg-red-600 text-white p-4 rounded-lg mb-8">
      <div class="flex items-center">
        <span class="bg-white text-red-600 px-2 py-1 rounded text-xs font-bold mr-3">BREAKING</span>
        <p class="font-medium">{{ breakingNews.title }}</p>
        <NuxtLink :to="`/news/${breakingNews.slug}`" class="ml-auto text-white underline text-sm">
          Read More →
        </NuxtLink>
      </div>
    </div>

    <!-- Featured News -->
    <div v-if="featuredNews.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
      <article v-for="article in featuredNews" :key="article.id" class="bg-white rounded-lg shadow-lg overflow-hidden">
        <img :src="article.image" :alt="article.title" class="w-full h-48 object-cover" />
        <div class="p-6">
          <div class="flex items-center justify-between mb-3">
            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium">
              {{ article.category }}
            </span>
            <span class="text-sm text-gray-500">{{ formatDate(article.date) }}</span>
          </div>

          <h2 class="text-xl font-bold mb-3">
            <NuxtLink :to="`/news/${article.slug}`" class="hover:text-blue-600">
              {{ article.title }}
            </NuxtLink>
          </h2>

          <p class="text-gray-600 mb-4">{{ article.excerpt }}</p>

          <div class="flex items-center justify-between">
            <span class="text-sm text-gray-500">{{ article.source }}</span>
            <NuxtLink :to="`/news/${article.slug}`" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
              Read More →
            </NuxtLink>
          </div>
        </div>
      </article>
    </div>

    <!-- News List -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Main Content -->
      <div class="lg:col-span-2">
        <h2 class="text-2xl font-bold mb-6">{{ getCategoryName(activeCategory) }} News</h2>

        <div class="space-y-6">
          <article
            v-for="article in filteredNews"
            :key="article.id"
            class="bg-white rounded-lg shadow-md overflow-hidden"
          >
            <div class="md:flex">
              <div class="md:flex-shrink-0">
                <img :src="article.image" :alt="article.title" class="h-48 w-full md:h-32 md:w-48 object-cover" />
              </div>
              <div class="p-6 md:flex-1">
                <div class="flex items-center justify-between mb-2">
                  <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">
                    {{ article.category }}
                  </span>
                  <span class="text-sm text-gray-500">{{ formatDate(article.date) }}</span>
                </div>

                <h3 class="text-lg font-bold mb-2">
                  <NuxtLink :to="`/news/${article.slug}`" class="hover:text-blue-600">
                    {{ article.title }}
                  </NuxtLink>
                </h3>

                <p class="text-gray-600 text-sm mb-3">{{ article.excerpt }}</p>

                <div class="flex items-center justify-between">
                  <span class="text-xs text-gray-500">{{ article.source }}</span>
                  <NuxtLink :to="`/news/${article.slug}`" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                    Read Full Article →
                  </NuxtLink>
                </div>
              </div>
            </div>
          </article>
        </div>

        <!-- Load More Button -->
        <div v-if="hasMoreNews" class="text-center mt-8">
          <button class="btn-primary" @click="loadMoreNews">Load More News</button>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="lg:col-span-1">
        <div class="space-y-6">
          <!-- Market Updates Widget -->
          <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4">Market Snapshot</h3>
            <div class="space-y-3">
              <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Avg. Home Price</span>
                <span class="font-semibold text-green-600">$425,000 ↑</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Mortgage Rates</span>
                <span class="font-semibold text-red-600">6.8% ↑</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Inventory</span>
                <span class="font-semibold text-yellow-600">2.1 months ↓</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Sales Volume</span>
                <span class="font-semibold text-green-600">+12% ↑</span>
              </div>
            </div>
          </div>

          <!-- Newsletter Signup -->
          <div class="bg-blue-600 rounded-lg shadow-md p-6 text-white">
            <h3 class="text-lg font-semibold mb-4">Stay Informed</h3>
            <p class="text-blue-100 text-sm mb-4">Get the latest real estate news delivered to your inbox weekly.</p>
            <form class="space-y-3" @submit.prevent="subscribeNewsletter">
              <input
                v-model="newsletterEmail"
                type="email"
                placeholder="Enter your email"
                class="w-full px-3 py-2 rounded text-gray-900"
                required
              />
              <button
                type="submit"
                class="w-full bg-white text-blue-600 py-2 rounded font-medium hover:bg-gray-100 transition-colors"
              >
                Subscribe
              </button>
            </form>
          </div>

          <!-- Trending Topics -->
          <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4">Trending Topics</h3>
            <div class="space-y-3">
              <NuxtLink
                v-for="topic in trendingTopics"
                :key="topic"
                :to="`/news/topic/${topic.toLowerCase().replace(/\s+/g, '-')}`"
                class="block text-sm text-gray-600 hover:text-blue-600 transition-colors"
              >
                # {{ topic }}
              </NuxtLink>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const { isEnabled } = useFeatureFlags()

// Set page meta
useSeoMeta({
  title: 'News',
  description: 'Latest real estate market news, trends, and industry developments',
})

const activeCategory = ref('all')
const newsletterEmail = ref('')

const newsCategories = [
  { name: 'All News', slug: 'all' },
  { name: 'Market News', slug: 'market' },
  { name: 'Local News', slug: 'local' },
  { name: 'Policy News', slug: 'policy' },
  { name: 'Industry News', slug: 'industry' },
]

// Mock data
const { data: allNews } = await $fetch('/api/news')

const breakingNews = ref({
  title: 'Fed Announces Interest Rate Cut - Impact on Real Estate Market Expected',
  slug: 'fed-announces-interest-rate-cut',
})

const featuredNews = computed(() => allNews.slice(0, 2))

const filteredNews = computed(() => {
  if (activeCategory.value === 'all') {
    return allNews.slice(2) // Exclude featured news
  }
  return allNews.filter((article) => article.category.toLowerCase().includes(activeCategory.value)).slice(0, 10)
})

const hasMoreNews = ref(true)

const trendingTopics = ref([
  'Interest Rates',
  'Housing Market',
  'First Time Buyers',
  'Real Estate Investment',
  'Mortgage Trends',
  'Market Predictions',
])

// Methods
const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  })
}

const getCategoryName = (slug) => {
  const category = newsCategories.find((cat) => cat.slug === slug)
  return category ? category.name : 'All News'
}

const loadMoreNews = () => {
  // In a real app, this would load more articles from the API
  hasMoreNews.value = false
}

const subscribeNewsletter = () => {
  if (newsletterEmail.value) {
    alert('Thank you for subscribing to our newsletter!')
    newsletterEmail.value = ''
  }
}
</script>
