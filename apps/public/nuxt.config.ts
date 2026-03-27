// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  compatibilityDate: '2024-04-03',
  ssr: true,
  devtools: { enabled: true },

  // Route-specific rules
  routeRules: {
    '/ingatlan/**': { ssr: true },
    '/': { ssr: true },
    '/ingatlaneladas': { ssr: true },
    '/dashboard/**': { ssr: false }, // Dashboard needs client-side only
    '/property/sell': { ssr: false }, // Property form needs client-side only
  },

  // Performance optimizations
  experimental: {
    payloadExtraction: false,
    renderJsonPayloads: true,
    viewTransition: false,
  },

  // Image optimization
  image: {
    quality: 80,
    format: ['webp', 'avif', 'jpeg'],
    screens: {
      xs: 320,
      sm: 640,
      md: 768,
      lg: 1024,
      xl: 1280,
      xxl: 1536,
    },
  },

  css: ['~/assets/css/main.css'],
  postcss: {
    plugins: {
      '@tailwindcss/postcss': {},
      autoprefixer: {},
    },
  },
  modules: ['nuxt-i18n-micro', '@stefanobartoletti/nuxt-social-share', '@nuxt/image', '@nuxt/eslint'],

  // Build optimizations
  build: {
    transpile: ['mapbox-gl'],
  },

  vite: {
    optimizeDeps: {
      include: ['mapbox-gl'],
    },
    build: {
      cssCodeSplit: true,
      rollupOptions: {
        output: {
          manualChunks: {
            mapbox: ['mapbox-gl'],
            konva: ['konva', 'vue-konva'],
          },
        },
      },
    },
  },
  colorMode: {
    preference: 'light',
    fallback: 'light',
    storageKey: 'nuxt-color-mode',
    classSuffix: '',
    dataValue: 'theme',
  },
  runtimeConfig: {
    // Private keys (server-side only)
    googleClientSecret: process.env.GOOGLE_CLIENT_SECRET,
    facebookAppSecret: process.env.FACEBOOK_APP_SECRET,
    openaiApiKey: process.env.OPENAI_API_KEY,

    // Public keys (exposed to client)
    public: {
      mapboxToken: process.env.NUXT_PUBLIC_MAPBOX_TOKEN || '',
      // googleMapsApiKey: process.env.NUXT_PUBLIC_GOOGLE_MAPS_API_KEY || 'AIzaSyAYzRz9xMTDyRnV9QhAWKGUaF5cB3JStvY', // Removed - using Mapbox now
      apiUrl: process.env.NUXT_PUBLIC_API_URL || 'https://inki.api.test/api',
      // apiUrl: process.env.NUXT_PUBLIC_API_URL || 'http://192.168.4.57:8000/api',
      googleClientId: process.env.NUXT_PUBLIC_GOOGLE_CLIENT_ID,
      facebookAppId: process.env.NUXT_PUBLIC_FACEBOOK_APP_ID,
      turnstileSiteKey: process.env.NUXT_PUBLIC_TURNSTILE_SITE_KEY || '',
    },
  },

  i18n: {
    locales: [
      { code: 'hu', iso: 'hu-HU', dir: 'ltr' },
      { code: 'en', iso: 'en-US', dir: 'ltr' },
    ],
    defaultLocale: 'hu',
    translationDir: 'locales',
    meta: true,
  },
  app: {
    pageTransition: false,
    head: {
      title: 'Inki.hu - Ingatlanok eladása és kiadása Magyarországon',
      meta: [
        { charset: 'utf-8' },
        { name: 'viewport', content: 'width=device-width, initial-scale=1, maximum-scale=5' },
        { name: 'theme-color', content: '#ffffff' },
        {
          hid: 'description',
          name: 'description',
          content:
            'A megbízható partnered az ingatlan piacon. Találd meg álmaid otthonát vagy hirdesd meg ingatlanod gyorsan és ingyen. Lakások, házak eladása és kiadása Magyarországon.',
        },
        { hid: 'og:title', property: 'og:title', content: 'Inki.hu - Ingatlanok eladása és kiadása Magyarországon' },
        {
          hid: 'og:description',
          property: 'og:description',
          content:
            'A megbízható partnered az ingatlan piacon. Találd meg álmaid otthonát vagy hirdesd meg ingatlanod gyorsan és ingyen.',
        },
        { hid: 'og:image', property: 'og:image', content: 'https://inki.hu/og-image.jpg' },
        { hid: 'og:url', property: 'og:url', content: 'https://inki.hu' },
        { hid: 'og:type', property: 'og:type', content: 'website' },
        { hid: 'twitter:card', name: 'twitter:card', content: 'summary_large_image' },
        { hid: 'twitter:title', name: 'twitter:title', content: 'Inki.hu - Ingatlanok eladása és kiadása' },
        {
          hid: 'twitter:description',
          name: 'twitter:description',
          content:
            'A megbízható partnered az ingatlan piacon. Találd meg álmaid otthonát vagy hirdesd meg ingatlanod gyorsan és ingyen.',
        },
        { hid: 'twitter:image', name: 'twitter:image', content: 'https://inki.hu/og-image.jpg' },
      ],
      style: [
        {
          // Critical CSS - hide all content until app-ready class is added
          innerHTML: `
            html:not(.app-ready) #__nuxt { visibility: hidden !important; }
            html:not(.app-ready) body::before { content: ''; position: fixed; inset: 0; background: white; z-index: 99999; }
            html:not(.app-ready) body::after { content: ''; position: fixed; top: 50%; left: 50%; width: 48px; height: 48px; margin: -24px 0 0 -24px; border: 4px solid #e5e7eb; border-top-color: #7199BA; border-radius: 50%; animation: spin 1s linear infinite; z-index: 100000; }
            @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
          `,
        },
      ],
      link: [
        { rel: 'icon', type: 'image/png', href: '/favicon.png' },
        { rel: 'apple-touch-icon', href: '/favicon.png' },
        // Preconnect to external domains
        { rel: 'preconnect', href: 'https://fonts.googleapis.com' },
        { rel: 'preconnect', href: 'https://fonts.gstatic.com', crossorigin: 'anonymous' },
        // Preload critical fonts
        {
          rel: 'preload',
          as: 'style',
          href: 'https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Urbanist:wght@400;500;600;700;800;900&display=swap',
        },
        // Load fonts asynchronously with display=swap
        {
          rel: 'stylesheet',
          href: 'https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Urbanist:wght@400;500;600;700;800;900&display=swap',
          media: 'print',
          onload: "this.media='all'",
        },
      ],
    },
  },
})
