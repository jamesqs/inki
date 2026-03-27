<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50">
    <div class="text-center">
      <!-- Loading State -->
      <div v-if="loading" class="space-y-4">
        <div class="w-16 h-16 mx-auto">
          <svg class="animate-spin text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path
              class="opacity-75"
              fill="currentColor"
              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
            />
          </svg>
        </div>
        <p class="text-gray-600">Facebook fiókkal történő bejelentkezés...</p>
      </div>

      <!-- Error State -->
      <div v-if="error" class="max-w-md mx-auto">
        <div class="bg-red-50 border-2 border-red-200 rounded-2xl p-6">
          <ExclamationTriangleIcon class="w-12 h-12 text-red-500 mx-auto mb-4" />
          <h2 class="text-lg font-bold text-red-900 mb-2">Bejelentkezési hiba</h2>
          <p class="text-sm text-red-700 mb-4">{{ error }}</p>
          <NuxtLink to="/login">
            <InkiButton variant="primary">Vissza a bejelentkezéshez</InkiButton>
          </NuxtLink>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ExclamationTriangleIcon } from '@heroicons/vue/24/outline'

definePageMeta({
  layout: 'default',
  middleware: 'guest',
})

const route = useRoute()
const loading = ref(true)
const error = ref('')

// Check if this page was opened in a popup
const isPopup = computed(() => {
  if (typeof window === 'undefined') return false
  return window.opener !== null && window.opener !== window
})

// Send message to opener window (for popup mode)
const sendMessageToOpener = (data: { type: string; success: boolean; error?: string; token?: string }) => {
  if (window.opener) {
    window.opener.postMessage(data, window.location.origin)
  }
}

onMounted(async () => {
  try {
    // Get the authorization code from the URL
    const code = route.query.code as string
    const errorParam = route.query.error as string
    const errorDescription = route.query.error_description as string

    // Check if user denied access
    if (errorParam) {
      const errorMsg = errorDescription || 'A hozzáférést nem engedélyezted. Kérjük, próbáld újra.'
      if (isPopup.value) {
        sendMessageToOpener({ type: 'facebook-auth-callback', success: false, error: errorMsg })
        window.close()
        return
      }
      error.value = errorMsg
      loading.value = false
      return
    }

    // Check if code is present
    if (!code) {
      const errorMsg = 'Érvénytelen válasz a Facebook-tól. Kérjük, próbáld újra.'
      if (isPopup.value) {
        sendMessageToOpener({ type: 'facebook-auth-callback', success: false, error: errorMsg })
        window.close()
        return
      }
      error.value = errorMsg
      loading.value = false
      return
    }

    // Get newsletter preference from session storage
    const subscribeToNewsletter = sessionStorage.getItem('social_newsletter') === 'true'
    sessionStorage.removeItem('social_newsletter')

    // Send the code to the Nuxt server endpoint for processing
    const response = await $fetch('/api/auth/facebook/callback', {
      method: 'POST',
      body: {
        code: code,
        redirect_uri: `${window.location.origin}/auth/facebook/callback`,
        subscribe_to_newsletter: subscribeToNewsletter,
      },
    })

    if (response.success && response.token && response.user) {
      // If opened in popup, send message to opener and close
      if (isPopup.value) {
        sendMessageToOpener({
          type: 'facebook-auth-callback',
          success: true,
          token: response.token,
          user: response.user,
        })
        window.close()
        return
      }

      // Standard flow: set cookies and redirect
      const isSecure = import.meta.prod || window.location.protocol === 'https:'
      const tokenCookie = useCookie('auth_token', {
        maxAge: 60 * 60 * 24 * 7, // 7 days
        sameSite: 'lax',
        secure: isSecure,
      })
      tokenCookie.value = response.token

      const userCookie = useCookie('auth_user', {
        maxAge: 60 * 60 * 24 * 7, // 7 days
        sameSite: 'lax',
        secure: isSecure,
      })
      userCookie.value = response.user

      // Get the redirect URL from session storage
      const rawRedirect = sessionStorage.getItem('auth_redirect') || '/dashboard'
      sessionStorage.removeItem('auth_redirect')
      // Only allow relative redirects to prevent open redirect
      let redirectUrl = '/dashboard'
      try {
        const parsed = new URL(rawRedirect, window.location.origin)
        if (parsed.origin === window.location.origin) redirectUrl = parsed.pathname + parsed.search
      } catch {
        /* invalid URL, use default */
      }

      // Use window.location instead of navigateTo to ensure full page reload
      window.location.href = redirectUrl
    } else {
      const errorMsg = 'Sikertelen bejelentkezés. Kérjük, próbáld újra.'
      if (isPopup.value) {
        sendMessageToOpener({ type: 'facebook-auth-callback', success: false, error: errorMsg })
        window.close()
        return
      }
      error.value = errorMsg
      loading.value = false
    }
  } catch (err: unknown) {
    const fetchError = err as { data?: { message?: string } }
    const errorMsg = fetchError.data?.message || 'Váratlan hiba történt a bejelentkezés során.'
    if (isPopup.value) {
      sendMessageToOpener({ type: 'facebook-auth-callback', success: false, error: errorMsg })
      window.close()
      return
    }
    error.value = errorMsg
    loading.value = false
  }
})
</script>
