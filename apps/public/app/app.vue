<template>
  <div class="bg-white min-h-screen">
    <!-- Google Tag Manager (noscript) -->
    <noscript>
      <iframe
        src="https://www.googletagmanager.com/ns.html?id=GTM-TC7N8GPL"
        height="0"
        width="0"
        style="display: none; visibility: hidden"
      ></iframe>
    </noscript>
    <!-- End Google Tag Manager (noscript) -->

    <!-- Global loading bar - blue to red gradient (for navigation) -->
    <Transition name="loader-fade">
      <div v-show="isLoading" class="fixed top-0 left-0 right-0 z-[10001] h-1 overflow-hidden">
        <div
          class="h-full w-full bg-gradient-to-r from-[#7199BA] via-[#B02929] to-[#7199BA] bg-[length:200%_100%] animate-loading-bar"
        />
      </div>
    </Transition>

    <!-- Content -->
    <NuxtLayout>
      <NuxtPage />
    </NuxtLayout>

    <!-- Cookie Banner -->
    <CookieBanner />
  </div>
</template>

<script setup>
// Google Tag Manager
useHead({
  script: [
    {
      innerHTML: `(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-TC7N8GPL');`,
      type: 'text/javascript',
      tagPosition: 'head',
    },
  ],
})

// Global meta tags
useSeoMeta({
  titleTemplate: '%s | Inki.hu',
  description: 'Találd meg álmaid ingatlanát vagy hirdess ingyen az inki.hu-n - Házak, lakások, minden ami ingatlan.',
})

// Hydration state - prevents FOUC
const isHydrated = ref(false)

// Loading state for navigation
const isLoading = ref(false)

// Router navigation handling
const router = useRouter()
const nuxtApp = useNuxtApp()

// Mark as hydrated after mount
onMounted(() => {
  // Wait for next frame to ensure CSS is fully loaded and applied
  requestAnimationFrame(() => {
    requestAnimationFrame(() => {
      isHydrated.value = true
      // Add app-ready class to html to show content and hide loader
      document.documentElement.classList.add('app-ready')
    })
  })
})

router.beforeEach((to, from) => {
  if (to.path !== from.path) {
    isLoading.value = true
  }
})

// Hide loader when page is fully loaded
nuxtApp.hook('page:finish', () => {
  setTimeout(() => {
    isLoading.value = false
    window.scrollTo(0, 0)
  }, 200)
})

nuxtApp.hook('page:loading:end', () => {
  setTimeout(() => {
    isLoading.value = false
  }, 200)
})

nuxtApp.hook('vue:error', () => {
  isLoading.value = false
})
</script>

<style>
/* Loader fade transition */
.loader-fade-enter-active,
.loader-fade-leave-active {
  transition: opacity 0.3s ease;
}

.loader-fade-enter-from,
.loader-fade-leave-to {
  opacity: 0;
}

/* Loading bar animation */
@keyframes loading-bar {
  0% {
    background-position: 0% 50%;
  }
  100% {
    background-position: 100% 50%;
  }
}

.animate-loading-bar {
  animation: loading-bar 1s linear infinite;
}
</style>
