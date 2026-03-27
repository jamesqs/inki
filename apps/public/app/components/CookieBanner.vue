<template>
  <!-- Backdrop overlay -->
  <Transition name="backdrop-fade">
    <div v-if="showBanner" class="fixed inset-0 bg-black/50 z-[9998]" @click="showBanner = false" />
  </Transition>

  <!-- Cookie banner -->
  <Transition name="banner-slide">
    <div
      v-if="showBanner"
      class="fixed bottom-0 left-0 right-0 z-[9999] bg-white shadow-2xl max-h-[85vh] overflow-y-auto"
    >
      <div class="container mx-auto px-4 py-6 md:px-6 md:py-8 max-w-5xl">
        <!-- Header -->
        <div class="flex items-start justify-between mb-6">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-[#7199BA]/10 rounded-full flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-[#7199BA]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
            </div>
            <div>
              <h3 class="text-xl font-semibold text-gray-900">{{ t('cookie_banner.title') }}</h3>
              <p class="text-sm text-gray-600 mt-1">{{ t('cookie_banner.subtitle') }}</p>
            </div>
          </div>
          <button class="text-gray-400 hover:text-gray-600 transition-colors" aria-label="Close" @click="rejectAll">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Description -->
        <p class="text-gray-700 mb-4 md:mb-6 leading-relaxed text-sm md:text-base">
          {{ t('cookie_banner.description') }}
        </p>

        <!-- Cookie categories -->
        <div class="space-y-2 md:space-y-3 mb-4 md:mb-6">
          <!-- Necessary cookies (always on) -->
          <div class="flex items-center justify-between p-3 md:p-4 bg-gray-50 rounded-lg">
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2 flex-wrap">
                <h4 class="font-semibold text-gray-900 text-sm md:text-base">
                  {{ t('cookie_banner.necessary.title') }}
                </h4>
                <span
                  class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium whitespace-nowrap"
                >
                  {{ t('cookie_banner.always_active') }}
                </span>
              </div>
              <p class="text-xs md:text-sm text-gray-600 mt-1 hidden md:block">
                {{ t('cookie_banner.necessary.description') }}
              </p>
            </div>
            <div class="ml-3 md:ml-4 flex-shrink-0">
              <div class="w-11 h-6 md:w-12 bg-green-500 rounded-full relative cursor-not-allowed">
                <div class="absolute right-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow-sm" />
              </div>
            </div>
          </div>

          <!-- Analytics cookies -->
          <div class="flex items-center justify-between p-3 md:p-4 bg-gray-50 rounded-lg">
            <div class="flex-1 min-w-0">
              <h4 class="font-semibold text-gray-900 text-sm md:text-base">{{ t('cookie_banner.analytics.title') }}</h4>
              <p class="text-xs md:text-sm text-gray-600 mt-1 hidden md:block">
                {{ t('cookie_banner.analytics.description') }}
              </p>
            </div>
            <div class="ml-3 md:ml-4 flex-shrink-0">
              <button
                :class="[
                  'w-11 h-6 md:w-12 rounded-full relative transition-colors duration-200',
                  preferences.analytics ? 'bg-[#7199BA]' : 'bg-gray-300',
                ]"
                @click="preferences.analytics = !preferences.analytics"
              >
                <div
                  :class="[
                    'absolute top-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-transform duration-200',
                    preferences.analytics ? 'right-0.5' : 'left-0.5',
                  ]"
                />
              </button>
            </div>
          </div>

          <!-- Marketing cookies -->
          <div class="flex items-center justify-between p-3 md:p-4 bg-gray-50 rounded-lg">
            <div class="flex-1 min-w-0">
              <h4 class="font-semibold text-gray-900 text-sm md:text-base">{{ t('cookie_banner.marketing.title') }}</h4>
              <p class="text-xs md:text-sm text-gray-600 mt-1 hidden md:block">
                {{ t('cookie_banner.marketing.description') }}
              </p>
            </div>
            <div class="ml-3 md:ml-4 flex-shrink-0">
              <button
                :class="[
                  'w-11 h-6 md:w-12 rounded-full relative transition-colors duration-200',
                  preferences.marketing ? 'bg-[#7199BA]' : 'bg-gray-300',
                ]"
                @click="preferences.marketing = !preferences.marketing"
              >
                <div
                  :class="[
                    'absolute top-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-transform duration-200',
                    preferences.marketing ? 'right-0.5' : 'left-0.5',
                  ]"
                />
              </button>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-2 md:gap-3">
          <button
            class="flex-1 px-4 py-2.5 md:px-6 md:py-3 bg-[#7199BA] text-white rounded-lg hover:bg-[#5d7d99] transition-colors font-medium text-sm md:text-base"
            @click="acceptAll"
          >
            {{ t('cookie_banner.accept_all') }}
          </button>
          <button
            class="flex-1 px-4 py-2.5 md:px-6 md:py-3 bg-white border-2 border-[#7199BA] text-[#7199BA] rounded-lg hover:bg-[#7199BA]/5 transition-colors font-medium text-sm md:text-base"
            @click="savePreferences"
          >
            {{ t('cookie_banner.save_preferences') }}
          </button>
          <button
            class="flex-1 px-4 py-2.5 md:px-6 md:py-3 bg-white border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium text-sm md:text-base"
            @click="rejectAll"
          >
            {{ t('cookie_banner.reject_all') }}
          </button>
        </div>

        <!-- Privacy links -->
        <div class="mt-3 md:mt-4 text-center text-xs md:text-sm text-gray-600">
          <NuxtLink to="/adatkezelesi-tajekoztato" class="text-[#7199BA] hover:underline">
            {{ t('cookie_banner.privacy_policy') }}
          </NuxtLink>
          <span class="mx-2">•</span>
          <NuxtLink to="/cookie-policy" class="text-[#7199BA] hover:underline">
            {{ t('cookie_banner.cookie_policy') }}
          </NuxtLink>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup>
const { t } = useI18n()
const showBanner = ref(false)
const preferences = ref({
  necessary: true,
  analytics: false,
  marketing: false,
})

// Block ONLY analytics scripts until consent is given
// Google/Facebook Login cookies are ALWAYS allowed (Strictly Necessary)
const blockScripts = () => {
  if (import.meta.client) {
    // Block Google Analytics/Tag Manager (but NOT Google Login)
    window['ga-disable-GTM-TC7N8GPL'] = true

    // Remove GTM script if not consented (analytics only)
    const gtmScripts = document.querySelectorAll('script[src*="googletagmanager.com/gtm.js"]')
    gtmScripts.forEach((script) => {
      if (!hasConsent()) {
        script.remove()
      }
    })

    // Google Sign-In scripts are NEVER blocked - they're strictly necessary
    // We don't touch: accounts.google.com, gstatic.com/firebasejs, etc.
  }
}

const hasConsent = () => {
  if (!import.meta.client) return false
  const consent = localStorage.getItem('cookie_consent')
  return consent !== null
}

const enableScripts = (prefs) => {
  if (!import.meta.client) return

  if (prefs.analytics) {
    // Enable Google Analytics
    window['ga-disable-GTM-TC7N8GPL'] = false

    // Reload GTM script
    if (!document.querySelector('script[src*="googletagmanager.com"]')) {
      const script = document.createElement('script')
      script.innerHTML = `(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-TC7N8GPL');`
      document.head.appendChild(script)
    }
  }
}

onMounted(() => {
  // Check if user has already made a choice
  const consent = localStorage.getItem('cookie_consent')

  if (!consent) {
    showBanner.value = true
    blockScripts()
  } else {
    // Load saved preferences
    const saved = JSON.parse(consent)
    preferences.value = saved
    enableScripts(saved)
  }
})

const acceptAll = () => {
  preferences.value = {
    necessary: true,
    analytics: true,
    marketing: true,
  }
  saveConsent()
}

const rejectAll = () => {
  preferences.value = {
    necessary: true,
    analytics: false,
    marketing: false,
  }
  saveConsent()
}

const savePreferences = () => {
  saveConsent()
}

const saveConsent = () => {
  localStorage.setItem('cookie_consent', JSON.stringify(preferences.value))
  localStorage.setItem('cookie_consent_date', new Date().toISOString())
  enableScripts(preferences.value)
  showBanner.value = false

  // Reload page to apply changes
  if (preferences.value.analytics || preferences.value.marketing) {
    window.location.reload()
  }
}
</script>

<style scoped>
.backdrop-fade-enter-active,
.backdrop-fade-leave-active {
  transition: opacity 0.3s ease;
}

.backdrop-fade-enter-from,
.backdrop-fade-leave-to {
  opacity: 0;
}

.banner-slide-enter-active,
.banner-slide-leave-active {
  transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.banner-slide-enter-from,
.banner-slide-leave-to {
  transform: translateY(100%);
}
</style>
