<template>
  <div v-if="!isEnabled('blog_section')" class="w-full px-4 py-16 text-center">
    <h1 class="text-2xl font-bold text-gray-900 mb-4">Ez az oldal jelenleg nem elérhető.</h1>
  </div>
  <div v-else class="w-full">
    <!-- Hero Header -->
    <div v-if="post" class="relative h-[400px] lg:h-[500px] rounded-3xl overflow-hidden mb-12">
      <!-- Background Image -->
      <img
        v-if="post.featured_image"
        :src="post.featured_image.url"
        :alt="post.title"
        class="absolute inset-0 w-full h-full object-cover"
      />
      <img
        v-else-if="post.media && post.media.length > 0"
        :src="post.media[0].url"
        :alt="post.title"
        class="absolute inset-0 w-full h-full object-cover"
      />
      <div v-else class="absolute inset-0 bg-gradient-to-br from-primary via-primary/90 to-secondary" />

      <!-- Overlay -->
      <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-black/20" />

      <!-- Content -->
      <div class="absolute inset-0 flex flex-col justify-end p-8 lg:p-12">
        <!-- Category & Reading Time -->
        <div class="flex items-center gap-3 mb-4">
          <span class="px-4 py-1.5 bg-primary text-white text-sm font-semibold rounded-full">
            {{ post.category || 'Blog' }}
          </span>
          <span class="px-4 py-1.5 bg-white/20 backdrop-blur-sm text-white text-sm font-medium rounded-full">
            {{ post.readTime || calculateReadingTime(post.content) }} perc olvasás
          </span>
        </div>

        <!-- Title -->
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-black text-white mb-6 max-w-4xl leading-tight">
          {{ post.title }}
        </h1>

        <!-- Author & Date -->
        <div class="flex items-center gap-4">
          <img
            :src="post.author?.avatar || 'https://ui-avatars.com/api/?name=Inki&background=7199BA&color=fff'"
            :alt="post.author?.name || 'Szerző'"
            class="w-12 h-12 rounded-full border-2 border-white shadow-lg object-cover"
          />
          <div>
            <p class="text-white font-bold">{{ post.author?.name || 'Inki Szerkesztő' }}</p>
            <p class="text-white/70 text-sm">{{ formatDate(post.created_at) }}</p>
          </div>
        </div>
      </div>

      <!-- Back Button -->
      <NuxtLink
        to="/blog"
        class="absolute top-6 left-6 flex items-center gap-2 px-4 py-2 bg-white/20 backdrop-blur-sm text-white rounded-full hover:bg-white/30 transition-colors"
      >
        <ArrowLeftIcon class="w-4 h-4" />
        <span class="text-sm font-medium">Vissza</span>
      </NuxtLink>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
      <!-- Main Content -->
      <div class="lg:col-span-2">
        <article v-if="post">
          <!-- Excerpt Box -->
          <div class="bg-primary/10 border-l-4 border-primary rounded-r-2xl p-6 mb-10">
            <p class="text-lg text-gray-700 leading-relaxed italic">
              {{ post.excerpt }}
            </p>
          </div>

          <!-- Article Content -->
          <div class="prose prose-lg max-w-none mb-12">
            <!-- eslint-disable-next-line vue/no-v-html -- CMS blog content, sanitized with DOMPurify -->
            <div v-html="sanitizeHtml(post.content)" />
          </div>

          <!-- Media Gallery -->
          <div v-if="post.media && post.media.length > 1" class="mb-12">
            <h3 class="text-2xl font-bold mb-6">Galéria</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
              <div
                v-for="(media, index) in post.media"
                :key="media.id"
                class="relative aspect-square rounded-2xl overflow-hidden cursor-pointer group"
                @click="openLightbox(index)"
              >
                <img
                  v-if="media.is_image"
                  :src="media.url"
                  :alt="media.name"
                  class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-110"
                />
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors" />
              </div>
            </div>
          </div>

          <!-- Tags -->
          <div v-if="post.tags && post.tags.length" class="mb-10">
            <h3 class="text-lg font-bold mb-4">Címkék</h3>
            <div class="flex flex-wrap gap-2">
              <span
                v-for="tag in post.tags"
                :key="tag"
                class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-full hover:bg-gray-200 transition-colors"
              >
                #{{ tag }}
              </span>
            </div>
          </div>

          <!-- Share Section -->
          <div class="bg-gray-50 rounded-3xl p-8 mb-10">
            <h3 class="text-xl font-bold mb-4">Tetszett a cikk? Oszd meg!</h3>
            <div class="flex flex-wrap gap-3">
              <button
                class="flex items-center gap-2 px-5 py-2.5 bg-[#1877F2] text-white rounded-full hover:bg-[#1877F2]/90 transition-colors"
                @click="shareOnFacebook"
              >
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                  <path
                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"
                  />
                </svg>
                Facebook
              </button>
              <button
                class="flex items-center gap-2 px-5 py-2.5 bg-black text-white rounded-full hover:bg-gray-800 transition-colors"
                @click="shareOnTwitter"
              >
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                  <path
                    d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"
                  />
                </svg>
                X / Twitter
              </button>
              <button
                class="flex items-center gap-2 px-5 py-2.5 bg-[#0A66C2] text-white rounded-full hover:bg-[#0A66C2]/90 transition-colors"
                @click="shareOnLinkedIn"
              >
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                  <path
                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"
                  />
                </svg>
                LinkedIn
              </button>
              <button
                class="flex items-center gap-2 px-5 py-2.5 bg-gray-200 text-gray-700 rounded-full hover:bg-gray-300 transition-colors"
                @click="copyLink"
              >
                <LinkIcon class="w-5 h-5" />
                Link másolása
              </button>
            </div>
          </div>

          <!-- Author Box -->
          <div class="bg-gray-50 rounded-3xl p-8">
            <div class="flex items-start gap-6">
              <img
                :src="post.author?.avatar || 'https://ui-avatars.com/api/?name=Inki&background=7199BA&color=fff'"
                :alt="post.author?.name || 'Szerző'"
                class="w-20 h-20 rounded-full object-cover flex-shrink-0"
              />
              <div>
                <p class="text-sm text-primary font-semibold mb-1">A cikk szerzője</p>
                <h4 class="text-xl font-bold text-gray-900 mb-2">{{ post.author?.name || 'Inki Szerkesztő' }}</h4>
                <p class="text-gray-600">
                  {{
                    post.author?.bio ||
                    'Ingatlanpiaci szakértő, aki segít eligazodni a lakásvásárlás és -eladás útvesztőjében.'
                  }}
                </p>
              </div>
            </div>
          </div>
        </article>

        <!-- Not Found State -->
        <div v-else class="bg-gray-50 rounded-3xl p-12 text-center">
          <div class="w-20 h-20 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
            <DocumentTextIcon class="w-10 h-10 text-gray-400" />
          </div>
          <h1 class="text-2xl font-bold text-gray-900 mb-4">Cikk nem található</h1>
          <p class="text-gray-600 mb-8">A keresett cikk nem létezik vagy eltávolításra került.</p>
          <NuxtLink to="/blog">
            <button
              class="px-8 py-3 bg-primary text-white font-bold rounded-full hover:bg-primary/90 transition-colors"
            >
              Vissza a bloghoz
            </button>
          </NuxtLink>
        </div>
      </div>

      <!-- Sidebar -->
      <aside class="lg:col-span-1">
        <div class="sticky top-24 space-y-6">
          <!-- Related Posts Header -->
          <h2 class="text-xl font-bold text-gray-900">További cikkek</h2>

          <!-- Related Posts -->
          <div class="space-y-4">
            <NuxtLink
              v-for="(relatedPost, index) in relatedPosts"
              :key="relatedPost.id"
              :to="`/blog/${relatedPost.slug}`"
              class="group block"
            >
              <div
                :class="[
                  'relative h-48 rounded-2xl overflow-hidden',
                  index === 0 ? 'bg-primary' : index === 1 ? 'bg-secondary' : 'bg-gray-800',
                ]"
              >
                <!-- Background Image -->
                <img
                  v-if="relatedPost.featured_image"
                  :src="relatedPost.featured_image.url"
                  :alt="relatedPost.title"
                  class="absolute inset-0 w-full h-full object-cover opacity-40 transition-transform duration-300 group-hover:scale-105"
                />
                <img
                  v-else-if="relatedPost.media && relatedPost.media.length > 0"
                  :src="relatedPost.media[0].url"
                  :alt="relatedPost.title"
                  class="absolute inset-0 w-full h-full object-cover opacity-40 transition-transform duration-300 group-hover:scale-105"
                />

                <!-- Gradient Overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent" />

                <!-- Content -->
                <div class="absolute inset-0 flex flex-col justify-between p-5">
                  <!-- Arrow -->
                  <div class="flex justify-end">
                    <div
                      class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center transition-transform group-hover:scale-110"
                    >
                      <ArrowRightIcon class="w-4 h-4 text-white -rotate-45" />
                    </div>
                  </div>

                  <!-- Title -->
                  <div>
                    <span class="text-xs text-white/70 font-medium mb-2 block">
                      {{ relatedPost.category || 'Blog' }}
                    </span>
                    <h3 class="text-lg font-bold text-white line-clamp-2">
                      {{ relatedPost.title }}
                    </h3>
                  </div>
                </div>
              </div>
            </NuxtLink>
          </div>

          <!-- View All Button -->
          <NuxtLink to="/blog" class="block">
            <button
              class="w-full px-6 py-3 bg-gray-100 text-gray-700 font-medium rounded-full hover:bg-gray-200 transition-colors"
            >
              Összes cikk
            </button>
          </NuxtLink>
        </div>
      </aside>
    </div>
  </div>
</template>

<script setup>
import { ArrowLeftIcon, ArrowRightIcon, LinkIcon, DocumentTextIcon } from '@heroicons/vue/24/outline'
import { useRoute } from '#app'
import { useApi } from '~/composables/useApi'

const { isEnabled } = useFeatureFlags()
const { sanitizeHtml } = useSanitize()

const route = useRoute()
const slug = route.params.slug

// Fetch post data from Laravel API
const { fetchBlogPost } = useApi()

let post = null
try {
  post = await fetchBlogPost(slug)
  // Ensure author object exists
  if (post && !post.author) {
    post.author = {
      name: 'Inki Szerkesztő',
      avatar: 'https://ui-avatars.com/api/?name=Inki&background=7199BA&color=fff',
    }
  }
} catch {
  // Error fetching blog post
}

// Fetch related posts - get latest posts excluding current one
let relatedPosts = []
try {
  const { fetchBlogPosts } = useApi()
  const response = await fetchBlogPosts({ limit: 6 })
  const allPosts = response?.data?.data || response?.data || []

  // If we have a post, filter out the current post, otherwise just take the posts
  if (post) {
    relatedPosts = allPosts.filter((p) => p.id !== post.id).slice(0, 3)
  } else {
    relatedPosts = allPosts.slice(0, 3)
  }
} catch {
  // Error fetching related posts
}

// SEO
if (post) {
  const canonicalUrl = `https://inki.hu/blog/${post.slug}`
  const featuredImage = post.featured_image?.url || post.media?.[0]?.url

  useSeoMeta({
    title: `${post.title} - Inki Blog`,
    description: post.excerpt,
    ogTitle: post.title,
    ogDescription: post.excerpt,
    ogImage: featuredImage,
    ogType: 'article',
    articleAuthor: post.author?.name,
    articlePublishedTime: post.created_at,
    articleTag: post.tags,
  })

  // JSON-LD Article schema
  useHead({
    script: [
      {
        type: 'application/ld+json',
        innerHTML: JSON.stringify({
          '@context': 'https://schema.org',
          '@type': 'Article',
          headline: post.title,
          description: post.excerpt,
          image: featuredImage ? [featuredImage] : [],
          datePublished: post.created_at,
          dateModified: post.updated_at || post.created_at,
          author: {
            '@type': 'Person',
            name: post.author?.name || 'Inki.hu',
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

// Calculate reading time
const calculateReadingTime = (content) => {
  if (!content) return 1
  const text = content.replace(/<[^>]*>/g, '')
  const wordsPerMinute = 200
  const words = text.trim().split(/\s+/).length
  return Math.max(1, Math.ceil(words / wordsPerMinute))
}

// Format date
const formatDate = (date) => {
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

const shareOnFacebook = () => {
  const url = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(window.location.href)}`
  window.open(url, '_blank')
}

const shareOnTwitter = () => {
  const url = `https://twitter.com/intent/tweet?text=${encodeURIComponent(post.title)}&url=${encodeURIComponent(window.location.href)}`
  window.open(url, '_blank')
}

const shareOnLinkedIn = () => {
  const url = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(window.location.href)}`
  window.open(url, '_blank')
}

const copyLink = async () => {
  const toast = useToast()
  try {
    await navigator.clipboard.writeText(window.location.href)
    toast.success('Link másolva!', 'A cikk linkje a vágólapra másolva.')
  } catch {
    toast.error('Hiba', 'Nem sikerült a link másolása.')
  }
}

// Track page view
onMounted(() => {
  if (post) {
    $fetch(`/api/blog/${slug}/view`, { method: 'POST' }).catch(() => {})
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

.prose {
  color: #374151;
  line-height: 1.8;
}

.prose :deep(h1) {
  font-size: 2.25rem;
  font-weight: 800;
  color: #111827;
  margin-top: 2.5rem;
  margin-bottom: 1.5rem;
  line-height: 1.2;
}

.prose :deep(h2) {
  font-size: 1.875rem;
  font-weight: 700;
  color: #1f2937;
  margin-top: 2.5rem;
  margin-bottom: 1.25rem;
  line-height: 1.3;
}

.prose :deep(h3) {
  font-size: 1.5rem;
  font-weight: 700;
  color: #374151;
  margin-top: 2rem;
  margin-bottom: 1rem;
  line-height: 1.4;
}

.prose :deep(h4) {
  font-size: 1.25rem;
  font-weight: 600;
  color: #4b5563;
  margin-top: 1.75rem;
  margin-bottom: 0.875rem;
}

.prose :deep(p) {
  margin-bottom: 1.5rem;
}

.prose :deep(ul),
.prose :deep(ol) {
  margin-bottom: 1.5rem;
  padding-left: 1.5rem;
}

.prose :deep(ul) {
  list-style-type: disc;
}

.prose :deep(ol) {
  list-style-type: decimal;
}

.prose :deep(li) {
  margin-bottom: 0.5rem;
}

.prose :deep(blockquote) {
  border-left: 4px solid #7199ba;
  padding-left: 1.5rem;
  font-style: italic;
  color: #6b7280;
  margin: 2rem 0;
  background: #f9fafb;
  padding: 1.5rem;
  border-radius: 0 1rem 1rem 0;
}

.prose :deep(img) {
  border-radius: 1rem;
  margin: 2rem 0;
}

.prose :deep(a) {
  color: #7199ba;
  text-decoration: underline;
}

.prose :deep(a:hover) {
  color: #5a7a9a;
}

.prose :deep(strong) {
  color: #111827;
  font-weight: 600;
}

.prose :deep(code) {
  background: #f3f4f6;
  padding: 0.25rem 0.5rem;
  border-radius: 0.375rem;
  font-size: 0.875rem;
}

.prose :deep(pre) {
  background: #1f2937;
  color: #f9fafb;
  padding: 1.5rem;
  border-radius: 1rem;
  overflow-x: auto;
  margin: 2rem 0;
}

.prose :deep(pre code) {
  background: transparent;
  padding: 0;
}
</style>
