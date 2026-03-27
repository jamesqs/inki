export default defineNuxtConfig({
  compatibilityDate: '2025-10-09',
  srcDir: 'app/',
  modules: ['@sentry/nuxt/module', '@nuxt/eslint', '@pinia/nuxt', '@vueuse/nuxt', '@nuxtjs/i18n'],
  css: ['~/assets/css/main.css'],
  runtimeConfig: {
    laravelApiBaseUrl: process.env.API_BASE_URL || 'http://inki.api.test/api',
    public: {
      storageBaseUrl: process.env.STORAGE_BASE_URL || 'http://inki.api.test',
      mapboxToken: process.env.NUXT_PUBLIC_MAPBOX_TOKEN || '',
      sentryDsn: process.env.SENTRY_DSN || '',
      turnstileSiteKey: process.env.NUXT_PUBLIC_TURNSTILE_SITE_KEY || '',
    },
  },
  sentry: {
    sourceMapsUploadOptions: {
      org: 'geckolabs',
      project: 'inki_admin',
    },
  },
  sourcemap: {
    client: 'hidden',
  },
  i18n: {
    locales: [{ code: 'hu', language: 'hu-HU', file: 'hu.json' }],
    defaultLocale: 'hu',
    strategy: 'no_prefix',
    detectBrowserLanguage: false,
  },
})
