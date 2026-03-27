<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b border-gray-200">
      <div class="w-full px-4 py-8">
        <h1 class="text-3xl md:text-4xl font-black text-gray-900">
          {{ pageData?.title || 'Általános Szerződési Feltételek' }}
        </h1>
        <p class="text-gray-600 mt-2">Hatályos: {{ effectiveDate }}</p>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="w-full px-4 py-12">
      <div class="max-w-5xl mx-auto flex items-center justify-center py-12">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-[#7199BA]"></div>
      </div>
    </div>

    <!-- Content -->
    <div v-else class="w-full px-4 py-12">
      <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
          <!-- Table of Contents - Sidebar (Desktop) -->
          <aside class="lg:col-span-1 hidden lg:block">
            <div class="sticky top-4 bg-white rounded-2xl border-2 border-gray-100 p-6">
              <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider">Tartalomjegyzék</h3>
              <nav class="space-y-2">
                <a
                  v-for="section in tocSections"
                  :key="section.id"
                  :href="`#${section.id}`"
                  class="block text-sm text-gray-600 hover:text-[#7199BA] transition-colors py-1"
                >
                  {{ section.title }}
                </a>
              </nav>
            </div>
          </aside>

          <!-- Main Content -->
          <main class="lg:col-span-3">
            <div class="bg-white rounded-3xl border-2 border-gray-100 p-8 md:p-12 shadow-sm">
              <!-- eslint-disable-next-line vue/no-v-html -- sanitized with DOMPurify -->
              <div class="aszf-content prose prose-lg max-w-none" v-html="sanitizeHtml(renderedContent)"></div>
            </div>

            <!-- Back Button -->
            <div class="mt-8 text-center">
              <NuxtLink to="/" class="inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M10 19l-7-7m0 0l7-7m-7 7h18"
                  />
                </svg>
                Vissza a főoldalra
              </NuxtLink>
            </div>
          </main>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  layout: 'default',
})

const { sanitizeHtml } = useSanitize()
const config = useRuntimeConfig()
const loading = ref(true)

interface StaticPageData {
  title: string
  content: string
  effective_date: string | null
  meta_title: string | null
  meta_description: string | null
}

const pageData = ref<StaticPageData | null>(null)

const effectiveDate = computed(() => {
  if (pageData.value?.effective_date) {
    const date = new Date(pageData.value.effective_date)
    return `${date.getFullYear()}.${String(date.getMonth() + 1).padStart(2, '0')}.${String(date.getDate()).padStart(2, '0')}.`
  }
  return '2025.12.01.'
})

// Inject section IDs into h2 elements for anchor links
const renderedContent = computed(() => {
  if (!pageData.value?.content) return ''
  let index = 0
  return pageData.value.content.replace(/<h2([^>]*)>/gi, () => {
    index++
    return `<h2 id="section-${index}" class="scroll-mt-8">`
  })
})

// Auto-generate TOC from h2 elements in content
const tocSections = computed(() => {
  if (!pageData.value?.content) return []
  const regex = /<h2[^>]*>([^<]+)<\/h2>/gi
  const sections: { id: string; title: string }[] = []
  let match
  let index = 0
  while ((match = regex.exec(pageData.value.content)) !== null) {
    index++
    sections.push({
      id: `section-${index}`,
      title: match[1].trim(),
    })
  }
  return sections
})

const fetchPage = async () => {
  try {
    const data = await $fetch<StaticPageData>(`${config.public.apiUrl}/public/v1/static-pages/aszf`)
    pageData.value = data
  } catch (err) {
    console.error('Error fetching ÁSZF:', err)
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  await fetchPage()
})

// SEO
useHead({
  title: computed(() => pageData.value?.meta_title || 'ÁSZF - Általános Szerződési Feltételek - Inki.hu'),
  meta: [
    {
      name: 'description',
      content: computed(
        () =>
          pageData.value?.meta_description ||
          'Az inki.hu Általános Szerződési Feltételei. A szolgáltatás használatának jogi keretei és feltételei.'
      ),
    },
  ],
})
</script>

<style scoped>
.aszf-content :deep(h2) {
  font-size: 1.5rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 1rem;
  margin-top: 2.5rem;
}

.aszf-content :deep(h2:first-child) {
  margin-top: 0;
}

.aszf-content :deep(h3) {
  font-size: 1.125rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 0.75rem;
  margin-top: 1.5rem;
}

.aszf-content :deep(p) {
  color: #374151;
  line-height: 1.75;
  margin-bottom: 1rem;
}

.aszf-content :deep(ul) {
  list-style-type: disc;
  margin-left: 1.5rem;
  margin-bottom: 1rem;
  color: #374151;
}

.aszf-content :deep(ul li) {
  margin-bottom: 0.5rem;
}

.aszf-content :deep(table) {
  width: 100%;
  margin-bottom: 1.5rem;
}

.aszf-content :deep(table td) {
  padding: 0.5rem 0.75rem;
  font-size: 0.875rem;
}

.aszf-content :deep(table td:first-child) {
  color: #4b5563;
  width: 10rem;
}

.aszf-content :deep(table td:last-child) {
  color: #111827;
}

.aszf-content :deep(hr) {
  margin: 2rem 0;
  border-color: #e5e7eb;
}
</style>
