<template>
  <div v-if="!isEnabled('news_section')" class="w-full px-4 py-16 text-center">
    <h1 class="text-2xl font-bold text-gray-900 mb-4">Ez az oldal jelenleg nem elérhető.</h1>
  </div>
  <article v-else-if="article" class="w-full px-4 py-8 max-w-4xl">
    <!-- Article Header -->
    <header class="mb-8">
      <div class="mb-4">
        <NuxtLink to="/news" class="text-blue-600 hover:text-blue-700 text-sm font-medium"> ← Back to News </NuxtLink>
      </div>

      <div class="flex items-center justify-between mb-4">
        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium">
          {{ article.category }}
        </span>
        <time class="text-gray-500 text-sm">{{ formatDate(article.date) }}</time>
      </div>

      <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
        {{ article.title }}
      </h1>

      <p class="text-xl text-gray-600 mb-6">{{ article.excerpt }}</p>

      <!-- Source Info -->
      <div class="flex items-center justify-between py-4 border-t border-b border-gray-200">
        <div class="flex items-center">
          <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3">
            <NewspaperIcon class="w-6 h-6 text-red-600" />
          </div>
          <div>
            <h3 class="font-semibold text-gray-900">{{ article.source }}</h3>
            <p class="text-sm text-gray-600">News Source</p>
          </div>
        </div>

        <div class="flex items-center space-x-4 text-sm text-gray-500">
          <span class="flex items-center">
            <EyeIcon class="w-4 h-4 mr-1" />
            {{ article.views || 0 }} views
          </span>
          <span class="flex items-center">
            <ClockIcon class="w-4 h-4 mr-1" />
            {{ Math.ceil((article.content?.length || 1000) / 250) }} min read
          </span>
        </div>
      </div>
    </header>

    <!-- Featured Image -->
    <div v-if="article.image" class="mb-8">
      <img :src="article.image" :alt="article.title" class="w-full h-64 md:h-96 object-cover rounded-lg" />
    </div>

    <!-- Article Content -->
    <div class="prose prose-lg max-w-none mb-8">
      <!-- eslint-disable-next-line vue/no-v-html -- CMS news content, sanitized with DOMPurify -->
      <div v-html="sanitizeHtml(article.content)" />
    </div>

    <!-- Tags -->
    <div v-if="article.tags && article.tags.length" class="mb-8">
      <h3 class="text-lg font-semibold mb-3">Tags</h3>
      <div class="flex flex-wrap gap-2">
        <NuxtLink
          v-for="tag in article.tags"
          :key="tag"
          :to="`/news/tag/${tag}`"
          class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm hover:bg-red-100 hover:text-red-600 transition-colors"
        >
          {{ tag }}
        </NuxtLink>
      </div>
    </div>

    <!-- Social Share -->
    <div class="mb-8 p-6 bg-gray-50 rounded-lg">
      <h3 class="text-lg font-semibold mb-3">Share this article</h3>
      <div class="flex space-x-4">
        <button
          class="flex items-center px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors"
          @click="shareOnTwitter"
        >
          <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
            <path
              d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"
            />
          </svg>
          Twitter
        </button>
        <button
          class="flex items-center px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition-colors"
          @click="shareOnLinkedIn"
        >
          <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
            <path
              d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"
            />
          </svg>
          LinkedIn
        </button>
        <button
          class="flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors"
          @click="copyLink"
        >
          <LinkIcon class="w-5 h-5 mr-2" />
          Copy Link
        </button>
      </div>
    </div>

    <!-- Related Articles -->
    <div v-if="relatedArticles.length" class="mb-8">
      <h3 class="text-2xl font-bold mb-6">Related News</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <article
          v-for="relatedArticle in relatedArticles"
          :key="relatedArticle.id"
          class="bg-white rounded-lg shadow-md overflow-hidden"
        >
          <img :src="relatedArticle.image" :alt="relatedArticle.title" class="w-full h-48 object-cover" />
          <div class="p-4">
            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium mb-2 inline-block">
              {{ relatedArticle.category }}
            </span>
            <h4 class="font-bold mb-2 line-clamp-2">
              <NuxtLink :to="`/news/${relatedArticle.slug}`" class="hover:text-red-600">
                {{ relatedArticle.title }}
              </NuxtLink>
            </h4>
            <p class="text-sm text-gray-600">{{ formatDate(relatedArticle.date) }}</p>
          </div>
        </article>
      </div>
    </div>

    <!-- Newsletter Subscription -->
    <div class="bg-red-600 text-white p-8 rounded-lg text-center">
      <h3 class="text-2xl font-bold mb-4">Stay Informed</h3>
      <p class="mb-6">Get the latest real estate news delivered to your inbox</p>
      <form class="max-w-md mx-auto flex gap-3" @submit.prevent="subscribeNewsletter">
        <input
          v-model="newsletterEmail"
          type="email"
          placeholder="Enter your email"
          class="flex-1 px-4 py-2 rounded text-gray-900"
          required
        />
        <button
          type="submit"
          class="bg-white text-red-600 px-6 py-2 rounded font-medium hover:bg-gray-100 transition-colors"
        >
          Subscribe
        </button>
      </form>
    </div>
  </article>

  <div v-else class="w-full px-4 py-16 text-center">
    <h1 class="text-2xl font-bold text-gray-900 mb-4">Article Not Found</h1>
    <p class="text-gray-600 mb-8">The news article you're looking for doesn't exist.</p>
    <NuxtLink to="/news" class="btn-primary"> Back to News </NuxtLink>
  </div>
</template>

<script setup>
import { NewspaperIcon, ClockIcon, EyeIcon, LinkIcon } from '@heroicons/vue/24/outline'
import { useRoute } from '#app'

const { isEnabled } = useFeatureFlags()
const { sanitizeHtml } = useSanitize()
const route = useRoute()
const slug = route.params.slug

// Fetch article data
const article = await $fetch(`/api/news/${slug}`)

// Fetch related articles
const { data: relatedArticles } = article
  ? await $fetch('/api/news', {
      query: {
        category: article.category,
        exclude: article.id,
        limit: 3,
      },
    }).then((response) => ({
      data: response.data?.filter((a) => a.id !== article.id).slice(0, 3) || [],
    }))
  : { data: [] }

// SEO
if (article) {
  const canonicalUrl = `https://inki.hu/news/${article.slug}`

  useSeoMeta({
    title: `${article.title} - Ingatlan Trendek | Inki.hu`,
    description: article.excerpt,
    ogTitle: article.title,
    ogDescription: article.excerpt,
    ogImage: article.image,
    ogType: 'article',
    articlePublishedTime: article.date,
    articleTag: article.tags,
  })

  // JSON-LD NewsArticle schema
  useHead({
    script: [
      {
        type: 'application/ld+json',
        innerHTML: JSON.stringify({
          '@context': 'https://schema.org',
          '@type': 'NewsArticle',
          headline: article.title,
          description: article.excerpt,
          image: article.image ? [article.image] : [],
          datePublished: article.date,
          author: {
            '@type': 'Organization',
            name: 'Inki.hu',
          },
          publisher: {
            '@type': 'Organization',
            name: 'Inki.hu',
            logo: {
              '@type': 'ImageObject',
              url: 'https://inki.hu/favicon.png',
            },
          },
          mainEntityOfPage: {
            '@type': 'WebPage',
            '@id': canonicalUrl,
          },
        }),
      },
    ],
    link: [{ rel: 'canonical', href: canonicalUrl }],
  })
}

const newsletterEmail = ref('')

// Methods
const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  })
}

const shareOnTwitter = () => {
  const url = `https://twitter.com/intent/tweet?text=${encodeURIComponent(article.title)}&url=${encodeURIComponent(window.location.href)}`
  window.open(url, '_blank')
}

const shareOnLinkedIn = () => {
  const url = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(window.location.href)}`
  window.open(url, '_blank')
}

const copyLink = async () => {
  try {
    await navigator.clipboard.writeText(window.location.href)
    alert('Link copied to clipboard!')
  } catch {
    // Failed to copy link to clipboard
  }
}

const subscribeNewsletter = () => {
  if (newsletterEmail.value) {
    alert('Thank you for subscribing!')
    newsletterEmail.value = ''
  }
}

// Track page view
onMounted(() => {
  if (article) {
    $fetch(`/api/news/${slug}/view`, { method: 'POST' }).catch(() => {})
  }
})
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.prose h2 {
  font-size: 1.5rem;
  font-weight: 700;
  margin-top: 2rem;
  margin-bottom: 1rem;
}

.prose h3 {
  font-size: 1.25rem;
  font-weight: 600;
  margin-top: 1.5rem;
  margin-bottom: 0.75rem;
}

.prose p {
  margin-bottom: 1rem;
  line-height: 1.625;
}

.prose ul,
.prose ol {
  margin-bottom: 1rem;
  padding-left: 1.5rem;
}

.prose li {
  margin-bottom: 0.5rem;
}

.prose blockquote {
  border-left: 4px solid #ef4444;
  padding-left: 1rem;
  font-style: italic;
  margin-top: 1.5rem;
  margin-bottom: 1.5rem;
}
</style>
