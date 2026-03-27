<template>
  <div v-if="landingPage" :style="rootStyles" class="landing-page">
    <!-- Hero Section -->
    <section
      class="hero min-h-[70vh] md:min-h-[80vh] flex items-center relative overflow-hidden rounded-3xl mx-4 md:mx-6 lg:mx-8 mb-16"
      :style="heroStyles"
    >
      <!-- Background image overlay -->
      <div class="absolute inset-0 bg-black/20 rounded-3xl" />

      <div class="w-full px-6 md:px-8 lg:px-12 relative z-10" :style="{ textAlign: landingPage.hero.alignment }">
        <div
          class="bg-white/40 backdrop-blur-xs px-6 md:px-8 py-6 md:py-8 border border-white/50 rounded-2xl inline-block"
          :class="getAlignmentClass(landingPage.hero.alignment)"
        >
          <h1
            class="text-3xl md:text-5xl lg:text-6xl font-black mb-4 leading-tight"
            :style="{ color: landingPage.theme.textColor }"
          >
            {{ landingPage.hero.title }}
          </h1>
          <p
            class="text-base md:text-lg lg:text-xl mb-6 max-w-3xl"
            :class="{ 'mx-auto': landingPage.hero.alignment === 'center' }"
            :style="{ color: landingPage.theme.textColor }"
          >
            {{ landingPage.hero.subtitle }}
          </p>

          <div class="flex flex-wrap gap-3 md:gap-4" :class="getAlignmentClass(landingPage.hero.alignment)">
            <a
              v-for="cta in visibleHeroCTAs"
              :key="cta.text"
              :href="cta.url"
              :class="getCtaClasses(cta)"
              :style="getCtaStyles(cta)"
              @click="trackCTAClick(cta)"
            >
              {{ cta.text }}
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Custom Sections -->
    <section
      v-for="section in visibleSections"
      :key="section.id"
      class="py-12 md:py-16 relative"
      :style="{
        backgroundColor: section.backgroundColor || 'transparent',
        color: section.textColor || landingPage.theme.textColor,
      }"
    >
      <div class="w-full px-4 md:px-6 lg:px-8">
        <!-- Text Section -->
        <div v-if="section.type === 'text'" class="max-w-5xl mx-auto">
          <h2 v-if="section.title" class="text-2xl md:text-3xl lg:text-4xl font-black mb-6 text-center">
            {{ section.title }}
          </h2>
          <!-- eslint-disable-next-line vue/no-v-html -- CMS landing page content -->
          <div
            v-if="section.content"
            class="prose prose-base md:prose-lg max-w-none"
            v-html="sanitizeHtml(section.content)"
          />
        </div>

        <!-- Image Section -->
        <div
          v-if="section.type === 'image' && section.images"
          class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6"
        >
          <img
            v-for="(image, idx) in section.images"
            :key="idx"
            :src="image"
            :alt="`Image ${idx + 1}`"
            class="w-full h-auto rounded-3xl shadow-lg hover:shadow-xl transition-all duration-200"
            loading="lazy"
          />
        </div>

        <!-- Features Section -->
        <div v-if="section.type === 'features'">
          <h2 v-if="section.title" class="text-2xl md:text-3xl lg:text-4xl font-black mb-12 text-center">
            {{ section.title }}
          </h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
            <!-- Features content would come from section.content parsed as JSON or array -->
          </div>
        </div>

        <!-- Custom HTML Section -->
        <!-- eslint-disable vue/no-v-html -- Sanitized CMS content -->
        <div
          v-if="section.type === 'custom' && section.customHtml"
          class="custom-section"
          v-html="sanitizeHtml(section.customHtml)"
        />
        <!-- eslint-enable vue/no-v-html -->
      </div>
    </section>

    <!-- Lead Capture Form -->
    <section v-if="landingPage.form.enabled" class="py-12 md:py-16">
      <div class="w-full px-4 md:px-6 lg:px-8 max-w-2xl">
        <h2
          class="text-2xl md:text-3xl lg:text-4xl font-black mb-3 text-center"
          :style="{ color: landingPage.theme.primaryColor }"
        >
          {{ landingPage.form.title }}
        </h2>
        <p
          v-if="landingPage.form.description"
          class="text-sm md:text-base mb-8 text-center text-gray-600 max-w-xl mx-auto"
        >
          {{ landingPage.form.description }}
        </p>

        <form
          class="bg-white/70 backdrop-blur-xs border border-white p-6 md:p-8 rounded-3xl shadow-lg"
          @submit.prevent="handleSubmit"
        >
          <div v-for="field in landingPage.form.fields" :key="field.name" class="mb-4">
            <label :for="field.name" class="block text-sm font-medium mb-1 text-black">
              {{ field.label }} <span v-if="field.required" class="text-red-500">*</span>
            </label>

            <input
              v-if="field.type !== 'textarea' && field.type !== 'select'"
              :id="field.name"
              :type="field.type"
              :name="field.name"
              :placeholder="field.placeholder"
              :required="field.required"
              class="w-full px-4 py-3 bg-white/50 border border-white rounded-lg focus:outline-none focus:ring-2 focus:ring-opacity-50 transition-all duration-200"
              :style="{ '--tw-ring-color': landingPage.theme.primaryColor }"
            />

            <textarea
              v-else-if="field.type === 'textarea'"
              :id="field.name"
              :name="field.name"
              :placeholder="field.placeholder"
              :required="field.required"
              rows="4"
              class="w-full px-4 py-3 bg-white/50 border border-white rounded-lg focus:outline-none focus:ring-2 focus:ring-opacity-50 transition-all duration-200 resize-none"
              :style="{ '--tw-ring-color': landingPage.theme.primaryColor }"
            />

            <select
              v-else-if="field.type === 'select'"
              :id="field.name"
              :name="field.name"
              :required="field.required"
              class="w-full px-4 py-3 bg-white/50 border border-white rounded-lg focus:outline-none focus:ring-2 focus:ring-opacity-50 transition-all duration-200"
              :style="{ '--tw-ring-color': landingPage.theme.primaryColor }"
            >
              <option value="">{{ field.placeholder || 'Select an option' }}</option>
              <option v-for="option in field.options" :key="option" :value="option">{{ option }}</option>
            </select>
          </div>

          <div v-if="submitError" class="mb-4 p-3 bg-red-50/80 border border-red-200 text-red-700 rounded-lg text-sm">
            {{ submitError }}
          </div>

          <div
            v-if="submitSuccess"
            class="mb-4 p-3 bg-green-50/80 border border-green-200 text-green-700 rounded-lg text-sm"
          >
            Form submitted successfully! Thank you.
          </div>

          <button
            type="submit"
            :disabled="submitting"
            class="w-full py-3 px-6 rounded-full font-medium text-white transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 cursor-pointer"
            :style="{
              backgroundColor: landingPage.theme.primaryColor,
              '--tw-ring-color': landingPage.theme.primaryColor,
            }"
            :class="{ 'opacity-50 cursor-not-allowed': submitting }"
          >
            {{ submitting ? 'Submitting...' : landingPage.form.submitButtonText }}
          </button>
        </form>
      </div>
    </section>

    <!-- Footer CTAs -->
    <section
      v-if="visibleFooterCTAs.length > 0"
      class="py-16 md:py-20"
      :style="{ backgroundColor: landingPage.theme.primaryColor }"
    >
      <div class="w-full px-4 md:px-6 lg:px-8 text-center">
        <div class="flex flex-wrap gap-4 md:gap-6 justify-center">
          <a
            v-for="cta in visibleFooterCTAs"
            :key="cta.text"
            :href="cta.url"
            :class="getCtaClasses(cta)"
            :style="getCtaStyles(cta)"
            @click="trackCTAClick(cta)"
          >
            {{ cta.text }}
          </a>
        </div>
      </div>
    </section>
  </div>

  <div v-else-if="pending" class="min-h-screen flex items-center justify-center">
    <div class="text-center">
      <div
        class="inline-block h-12 w-12 animate-spin rounded-full border-4 border-solid border-primary border-r-transparent"
      />
      <p class="mt-4 text-gray-600">Loading...</p>
    </div>
  </div>

  <div v-else class="min-h-screen flex items-center justify-center">
    <div class="text-center">
      <h1 class="text-4xl font-bold text-gray-900 mb-4">Page Not Found</h1>
      <p class="text-gray-600 mb-8">The landing page you're looking for doesn't exist.</p>
      <NuxtLink to="/" class="text-primary hover:underline">Go back home</NuxtLink>
    </div>
  </div>
</template>

<script setup lang="ts">
const route = useRoute()
const config = useRuntimeConfig()
const slug = route.params.slug as string

// Fetch landing page
const { data: response, pending, error: _error } = await useFetch(`${config.public.apiUrl}/landing-pages/slug/${slug}`)
const landingPage = computed(() => response.value?.data)

// Form submission state
const submitting = ref(false)
const submitError = ref('')
const submitSuccess = ref(false)

// SEO Meta Tags
useHead(() => {
  if (!landingPage.value) return {}

  return {
    title: landingPage.value.meta.title,
    meta: [
      { name: 'description', content: landingPage.value.meta.description },
      { name: 'keywords', content: landingPage.value.meta.keywords?.join(', ') },
      { property: 'og:title', content: landingPage.value.meta.title },
      { property: 'og:description', content: landingPage.value.meta.description },
      { property: 'og:image', content: landingPage.value.meta.ogImage },
      { property: 'og:type', content: 'website' },
    ],
    link: landingPage.value.meta.favicon ? [{ rel: 'icon', href: landingPage.value.meta.favicon }] : [],
    // Custom scripts removed for security — arbitrary script injection is not allowed
  }
})

// Root styles
const rootStyles = computed(() => {
  if (!landingPage.value) return {}
  return {
    '--primary-color': landingPage.value.theme.primaryColor,
    '--secondary-color': landingPage.value.theme.secondaryColor,
    '--background-color': landingPage.value.theme.backgroundColor,
    '--text-color': landingPage.value.theme.textColor,
    '--accent-color': landingPage.value.theme.accentColor,
    fontFamily: landingPage.value.theme.fontFamily,
    backgroundColor: landingPage.value.theme.backgroundColor,
    color: landingPage.value.theme.textColor,
  }
})

// Hero styles
const heroStyles = computed(() => {
  if (!landingPage.value) return {}

  const hero = landingPage.value.hero
  let background = ''

  if (hero.backgroundType === 'gradient' && hero.gradientFrom && hero.gradientTo) {
    background = `linear-gradient(135deg, ${hero.gradientFrom}, ${hero.gradientTo})`
  } else if (hero.backgroundType === 'image' && hero.backgroundImage) {
    background = `url(${hero.backgroundImage})`
    return {
      background,
      backgroundSize: 'cover',
      backgroundPosition: 'center',
      backgroundRepeat: 'no-repeat',
    }
  } else {
    background = landingPage.value.theme.backgroundColor
  }

  return { background }
})

// Get URL parameters
const urlParams = computed(() => {
  if (import.meta.client) {
    return new URLSearchParams(window.location.search)
  }
  return new URLSearchParams()
})

// CTA type
interface LandingPageCTA {
  text: string
  url: string
  position: 'hero' | 'footer'
  style?: 'primary' | 'secondary' | 'outline'
  size?: 'sm' | 'md' | 'lg'
  targetingRules?: {
    utmSource?: string
    utmCampaign?: string
    customParam?: string
  }
}

// Section type
interface LandingPageSection {
  id: string
  type: 'text' | 'image' | 'features' | 'custom'
  title?: string
  content?: string
  images?: string[]
  customHtml?: string
  visible: boolean
  order: number
  backgroundColor?: string
  textColor?: string
}

// CTA targeting logic
function shouldShowCTA(cta: LandingPageCTA) {
  if (!cta.targetingRules) return true

  const params = urlParams.value

  if (cta.targetingRules.utmSource && params.get('utm_source') !== cta.targetingRules.utmSource) {
    return false
  }

  if (cta.targetingRules.utmCampaign && params.get('utm_campaign') !== cta.targetingRules.utmCampaign) {
    return false
  }

  if (cta.targetingRules.customParam) {
    const [key, value] = cta.targetingRules.customParam.split('=')
    if (params.get(key) !== value) {
      return false
    }
  }

  return true
}

// Visible CTAs
const visibleHeroCTAs = computed(() => {
  if (!landingPage.value) return []
  return landingPage.value.ctas.filter((cta: LandingPageCTA) => cta.position === 'hero').filter(shouldShowCTA)
})

const visibleFooterCTAs = computed(() => {
  if (!landingPage.value) return []
  return landingPage.value.ctas.filter((cta: LandingPageCTA) => cta.position === 'footer').filter(shouldShowCTA)
})

// Visible sections
const visibleSections = computed(() => {
  if (!landingPage.value) return []
  return landingPage.value.sections
    .filter((section: LandingPageSection) => section.visible)
    .sort((a: LandingPageSection, b: LandingPageSection) => a.order - b.order)
})

// CTA styling
function getAlignmentClass(alignment: string) {
  if (alignment === 'center') return 'justify-center'
  if (alignment === 'right') return 'justify-end'
  return 'justify-start'
}

function getCtaClasses(cta: LandingPageCTA) {
  const classes = [
    'inline-block',
    'font-medium',
    'rounded-full',
    'transition-all',
    'duration-200',
    'focus:outline-none',
    'focus:ring-2',
    'focus:ring-offset-2',
    'cursor-pointer',
  ]

  if (cta.size === 'sm') classes.push('px-5', 'py-2', 'text-sm')
  else if (cta.size === 'lg') classes.push('px-8', 'py-4', 'text-base', 'md:text-lg')
  else classes.push('px-6', 'py-3', 'text-base')

  return classes.join(' ')
}

function getCtaStyles(cta: LandingPageCTA) {
  if (!landingPage.value) return {}

  const _theme = landingPage.value.theme

  if (cta.style === 'primary') {
    return {
      backgroundColor: '#000000',
      color: '#ffffff',
      border: 'none',
    }
  } else if (cta.style === 'secondary') {
    return {
      backgroundColor: '#f3f4f6',
      color: '#000000',
      border: 'none',
    }
  } else if (cta.style === 'outline') {
    return {
      backgroundColor: 'transparent',
      color: '#000000',
      border: '2px solid #1f2937',
    }
  }

  return {}
}

// Analytics tracking
function trackCTAClick(cta: LandingPageCTA) {
  const win = window as unknown as Record<string, Record<string, unknown>[]>
  if (import.meta.client && win.dataLayer) {
    win.dataLayer.push({
      event: 'cta_click',
      cta_text: cta.text,
      cta_url: cta.url,
      cta_position: cta.position,
      landing_page_slug: slug,
    })
  }
}

// Form submission
async function handleSubmit(event: Event) {
  const formElement = event.target as HTMLFormElement
  const formData = new FormData(formElement)
  const data = Object.fromEntries(formData.entries())

  submitting.value = true
  submitError.value = ''
  submitSuccess.value = false

  try {
    const payload = {
      landingPageId: landingPage.value?.id,
      slug: landingPage.value?.slug,
      timestamp: new Date().toISOString(),
      formData: data,
      metadata: {
        utm_source: urlParams.value.get('utm_source'),
        utm_campaign: urlParams.value.get('utm_campaign'),
        referrer: import.meta.client ? document.referrer : '',
        userAgent: import.meta.client ? navigator.userAgent : '',
      },
    }

    // Send to webhook if configured (validate URL to prevent SSRF)
    if (landingPage.value?.form.webhookUrl) {
      try {
        const webhookUrl = new URL(landingPage.value.form.webhookUrl)
        const blockedHosts = ['localhost', '127.0.0.1', '0.0.0.0', '169.254.169.254', '[::1]']
        if (
          ['https:', 'http:'].includes(webhookUrl.protocol) &&
          !blockedHosts.includes(webhookUrl.hostname) &&
          !webhookUrl.hostname.startsWith('10.') &&
          !webhookUrl.hostname.startsWith('192.168.') &&
          !webhookUrl.hostname.startsWith('172.')
        ) {
          await fetch(landingPage.value.form.webhookUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
          })
        }
      } catch {
        /* invalid webhook URL, skip */
      }
    }

    // Track form submission
    const win = window as unknown as Record<string, Record<string, unknown>[]>
    if (import.meta.client && win.dataLayer) {
      win.dataLayer.push({
        event: 'form_submit',
        form_name: landingPage.value?.form.title,
        landing_page_slug: slug,
      })
    }

    submitSuccess.value = true
    formElement.reset()
  } catch (err: unknown) {
    submitError.value = err instanceof Error ? err.message : 'Failed to submit form. Please try again.'
  } finally {
    submitting.value = false
  }
}

const { sanitizeHtml } = useSanitize()
</script>

<style scoped>
.landing-page {
  min-height: 100vh;
}

.hero {
  position: relative;
}

.prose {
  max-width: 65ch;
}

.prose h2 {
  margin-top: 2em;
  margin-bottom: 1em;
  font-weight: 700;
}

.prose h3 {
  margin-top: 1.5em;
  margin-bottom: 0.75em;
  font-weight: 600;
}

.prose p {
  margin-bottom: 1.25em;
  line-height: 1.75;
}

.prose ul,
.prose ol {
  margin-bottom: 1.25em;
  padding-left: 1.5em;
}

.prose li {
  margin-bottom: 0.5em;
}

.custom-section :deep(h2) {
  font-size: 1.875rem;
  font-weight: 900;
  margin-bottom: 1.5rem;
}

@media (min-width: 768px) {
  .custom-section :deep(h2) {
    font-size: 2.25rem;
  }
}

.custom-section :deep(h3) {
  font-size: 1.25rem;
  font-weight: 700;
  margin-bottom: 1rem;
}

@media (min-width: 768px) {
  .custom-section :deep(h3) {
    font-size: 1.5rem;
  }
}

.custom-section :deep(p) {
  margin-bottom: 1rem;
  line-height: 1.75;
}

.custom-section :deep(.feature-box) {
  transition: all 0.2s ease;
  border-radius: 1.5rem;
}

.custom-section :deep(.feature-box:hover) {
  transform: translateY(-2px);
  box-shadow:
    0 10px 15px -3px rgba(0, 0, 0, 0.1),
    0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.custom-section :deep(.accordion-item) {
  border-radius: 1rem;
  overflow: hidden;
  transition: all 0.2s ease;
}

.custom-section :deep(.accordion-button) {
  transition: all 0.2s ease;
  font-weight: 500;
}

.custom-section :deep(.accordion-button:hover) {
  background-color: rgba(0, 0, 0, 0.03);
}

/* Smooth scrolling for anchor links */
html {
  scroll-behavior: smooth;
}
</style>
