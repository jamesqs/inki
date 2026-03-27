<template>
  <div class="grid grid-cols-1 md:grid-cols-2 min-h-screen">
    <!-- Architectural Image from Unsplash -->
    <div class="relative overflow-hidden min-h-96 md:order-first">
      <img
        :src="backgroundImage"
        alt="Modern architecture"
        class="w-full h-full object-cover absolute inset-0 rounded-4xl p-4"
      />
      <div class="absolute top left-10 top-10 w-20 h-20 bg-secondary rounded-full" />
      <!-- Dark overlay for better text contrast -->
      <!--<div class="absolute inset-0 bg-gradient-to-r from-black/20 to-transparent"></div>-->
    </div>

    <div class="flex items-center justify-center p-12 order-first md:order-last">
      <div class="w-full max-w-md">
        <NuxtLink to="/" class="absolute top-6 text-gray-500 hover:text-gray-800">Vissza a nyitólapra</NuxtLink>
        <NuxtLink to="/"><LogoWide class="h-8 mb-8 -ml-9" /></NuxtLink>

        <div class="mb-8">
          <h2 class="text-3xl font-black text-gray-900">Üdvözöl úrja az inki.hu</h2>
          <p class="text-gray-400 text-sm">Jelentkezz be felhasználói fiókodba.</p>
        </div>

        <form class="space-y-4" @submit.prevent="handleLogin">
          <div>
            <label class="text-black text-sm mb-1 block">E-mail cím</label>
            <InkiInput
              v-model="form.email"
              type="email"
              placeholder="pelda@email.com"
              :prefix-icon="EnvelopeIcon"
              required
              input-classes="!bg-gray-50 border-gray-100"
            />
          </div>

          <div>
            <label class="text-black text-sm mb-1 block">Jelszó</label>
            <InkiInput
              v-model="form.password"
              type="password"
              placeholder="Add meg a jelszavad"
              :prefix-icon="LockClosedIcon"
              required
              input-classes="!bg-gray-50 border-gray-100"
            />
          </div>

          <div class="flex items-center justify-between pt-2">
            <div class="flex items-center">
              <input
                id="remember-me"
                v-model="form.rememberMe"
                name="remember-me"
                type="checkbox"
                class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded"
              />
              <label for="remember-me" class="ml-2 block text-sm text-gray-900"> Emlékezz rám </label>
            </div>

            <div v-if="isEnabled('forgot_password')" class="text-sm">
              <NuxtLink to="/forgot-password" class="font-medium text-primary hover:underline">
                Elfelejtett jelszó?
              </NuxtLink>
            </div>
          </div>

          <div ref="turnstileContainer" class="pt-2" />
          <div class="pt-2">
            <InkiButton variant="brand" type="submit" :disabled="loading" class="w-full">
              <span v-if="loading" class="loading-spinner mr-2" />
              {{ loading ? 'Bejelentkezés...' : 'Bejelentkezés' }}
            </InkiButton>
          </div>

          <template v-if="isEnabled('google_login') || isEnabled('facebook_login')">
            <InkiSeparator label="instant login" variant="light" spacing="my-6" />

            <!-- Social Login Options -->
            <div class="space-y-3">
              <!-- Google Login -->
              <button
                v-if="isEnabled('google_login')"
                type="button"
                class="w-full flex items-center justify-center gap-3 px-6 py-3 border-2 border-gray-200 rounded-xl hover:bg-gray-50 transition-colors duration-200 group"
                @click="handleGoogleLogin"
              >
                <svg class="w-5 h-5" viewBox="0 0 24 24">
                  <path
                    fill="#4285F4"
                    d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                  />
                  <path
                    fill="#34A853"
                    d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                  />
                  <path
                    fill="#FBBC05"
                    d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"
                  />
                  <path
                    fill="#EA4335"
                    d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                  />
                </svg>
                <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900">
                  Bejelentkezés Google fiókkal
                </span>
              </button>

              <!-- Facebook Login -->
              <button
                v-if="isEnabled('facebook_login')"
                type="button"
                class="w-full flex items-center justify-center gap-3 px-6 py-3 border-2 border-gray-200 rounded-xl hover:bg-gray-50 transition-colors duration-200 group"
                @click="handleFacebookLogin"
              >
                <svg class="w-5 h-5" viewBox="0 0 24 24">
                  <path
                    fill="#1877F2"
                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"
                  />
                </svg>
                <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900">
                  Bejelentkezés Facebook fiókkal
                </span>
              </button>
            </div>
          </template>

          <p v-if="isEnabled('user_registration')" class="mt-6 text-center text-sm text-gray-700">
            Még nincs fiókod?
            <NuxtLink
              :to="route.query.redirect ? `/register?redirect=${route.query.redirect}` : '/register'"
              class="font-medium text-primary hover:underline"
            >
              Regisztrálj most
            </NuxtLink>
          </p>

          <!-- Success Message -->
          <InkiNotch v-if="successMessage" variant="success" :label="successMessage" :icon="CheckCircleIcon" block />

          <!-- Error Message -->
          <InkiNotch v-if="error" variant="error" :label="error" :icon="ExclamationTriangleIcon" block />
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ExclamationTriangleIcon, EnvelopeIcon, LockClosedIcon, CheckCircleIcon } from '@heroicons/vue/24/outline'

// Middleware: Guest only (redirects authenticated users)
definePageMeta({
  middleware: 'guest',
  layout: 'selling',
})

// Set page meta
useSeoMeta({
  title: 'Bejelentkezés - Inki',
  description: 'Jelentkezz be az Inki fiókodba és találd meg álmaid otthonát',
})

const { login } = useAuth()
const { isEnabled } = useFeatureFlags()
const route = useRoute()

// Turnstile bot protection
const { token: turnstileToken, render: renderTurnstile, reset: _resetTurnstile } = useTurnstile('login')
const turnstileContainer = ref<HTMLElement | null>(null)
onMounted(() => {
  if (turnstileContainer.value) {
    renderTurnstile(turnstileContainer.value)
  }
})

// Curated architectural images from Unsplash
const architecturalImages = [
  'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1920&h=1080&fit=crop',
  'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1920&h=1080&fit=crop',
  'https://images.unsplash.com/photo-1600607687644-c7171b42498f?w=1920&h=1080&fit=crop',
  'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=1920&h=1080&fit=crop',
  'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?w=1920&h=1080&fit=crop',
  'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?w=1920&h=1080&fit=crop',
  'https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=1920&h=1080&fit=crop',
  'https://images.unsplash.com/photo-1600607687123-9f92e6d3aba6?w=1920&h=1080&fit=crop',
  'https://images.unsplash.com/photo-1486718448742-163732cd1544?w=1920&h=1080&fit=crop',
  'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=1920&h=1080&fit=crop',
]

// Random architectural background image from Unsplash
const backgroundImage = computed(() => {
  // Select a random image on each page load
  const randomIndex = Math.floor(Math.random() * architecturalImages.length)
  return architecturalImages[randomIndex]
})

// Get the redirect URL from query params or default to dashboard
const redirectTo = computed(() => {
  const r = route.query.redirect as string
  return r && r.startsWith('/') && !r.startsWith('//') ? r : '/dashboard'
})

const form = ref({
  email: '',
  password: '',
  rememberMe: false,
})

const loading = ref(false)
const error = ref('')
const errors = ref<Record<string, string>>({})
const successMessage = ref('')

// Clear field-specific error when user types
watch(
  () => form.value.email,
  () => {
    if (errors.value.email) delete errors.value.email
  }
)
watch(
  () => form.value.password,
  () => {
    if (errors.value.password) delete errors.value.password
  }
)

const handleLogin = async () => {
  // Clear previous errors
  error.value = ''
  errors.value = {}
  successMessage.value = ''

  loading.value = true

  try {
    const result = await login({
      email: form.value.email,
      password: form.value.password,
      cf_turnstile_token: turnstileToken.value || undefined,
    })

    if (result.success) {
      // Show success message
      successMessage.value = 'Sikeres bejelentkezés! Átirányítás...'

      // Redirect after a short delay
      setTimeout(() => {
        navigateTo(redirectTo.value)
      }, 1000)
    } else {
      // Handle validation errors from API
      if (result.errors) {
        errors.value = {}
        Object.keys(result.errors).forEach((key) => {
          errors.value[key] = result.errors[key][0]
        })
      }

      // Show general error message
      error.value = result.error || 'Bejelentkezés sikertelen. Ellenőrizd az adatokat.'
    }
  } catch (_err: unknown) {
    error.value = 'Váratlan hiba történt. Kérjük, próbáld újra később.'
  } finally {
    loading.value = false
  }
}

// Social login handlers
let googlePopup: Window | null = null

const handleGoogleLogin = async () => {
  try {
    // Clear any previous errors
    error.value = ''
    successMessage.value = ''

    const config = useRuntimeConfig()

    // Check if Google Client ID is configured
    if (!config.public.googleClientId) {
      error.value = 'Google authentication is not configured. Please contact support.'
      return
    }

    // Build the OAuth URL
    const redirectUri = `${window.location.origin}/auth/google/callback`
    const scope = 'email profile'

    const googleAuthUrl = new URL('https://accounts.google.com/o/oauth2/v2/auth')
    googleAuthUrl.searchParams.append('client_id', config.public.googleClientId)
    googleAuthUrl.searchParams.append('redirect_uri', redirectUri)
    googleAuthUrl.searchParams.append('response_type', 'code')
    googleAuthUrl.searchParams.append('scope', scope)
    googleAuthUrl.searchParams.append('access_type', 'offline')
    googleAuthUrl.searchParams.append('prompt', 'select_account')

    // Store the redirect URL in session storage for after OAuth
    if (redirectTo.value !== '/dashboard') {
      sessionStorage.setItem('auth_redirect', redirectTo.value)
    }

    // Open Google OAuth in a popup window
    const width = 500
    const height = 600
    const left = window.screenX + (window.outerWidth - width) / 2
    const top = window.screenY + (window.outerHeight - height) / 2

    googlePopup = window.open(
      googleAuthUrl.toString(),
      'google-login',
      `width=${width},height=${height},left=${left},top=${top},scrollbars=yes`
    )

    // Focus the popup
    if (googlePopup) {
      googlePopup.focus()
    }
  } catch {
    error.value = 'Google bejelentkezés sikertelen'
  }
}

// Listen for messages from the popup window (Google and Facebook)
const handlePopupMessage = async (event: MessageEvent) => {
  // Verify origin
  if (event.origin !== window.location.origin) return

  const { type, success, token: authToken, user: authUser, error: authError } = event.data

  // Handle both Google and Facebook callbacks
  if (type === 'google-auth-callback' || type === 'facebook-auth-callback') {
    const isGoogle = type === 'google-auth-callback'

    // Close the appropriate popup
    if (isGoogle && googlePopup && !googlePopup.closed) {
      googlePopup.close()
    }
    if (!isGoogle && facebookPopup && !facebookPopup.closed) {
      facebookPopup.close()
    }

    if (success && authToken && authUser) {
      const isSecure = import.meta.prod || window.location.protocol === 'https:'
      // Set the token cookie
      const tokenCookie = useCookie('auth_token', {
        maxAge: 60 * 60 * 24 * 7, // 7 days
        sameSite: 'lax',
        secure: isSecure,
      })
      tokenCookie.value = authToken

      // Set the user cookie
      const userCookie = useCookie('auth_user', {
        maxAge: 60 * 60 * 24 * 7, // 7 days
        sameSite: 'lax',
        secure: isSecure,
      })
      userCookie.value = authUser

      // Also update the global useState to sync the header immediately
      const userState = useState('auth_user')
      userState.value = authUser

      // Show success message
      successMessage.value = 'Sikeres bejelentkezés! Átirányítás...'

      // Redirect after a short delay
      setTimeout(() => {
        navigateTo(redirectTo.value)
      }, 1000)
    } else {
      error.value = authError || (isGoogle ? 'Google bejelentkezés sikertelen' : 'Facebook bejelentkezés sikertelen')
    }
  }
}

// Add/remove message listener
onMounted(() => {
  window.addEventListener('message', handlePopupMessage)
})

onUnmounted(() => {
  window.removeEventListener('message', handlePopupMessage)
  // Close popups if still open
  if (googlePopup && !googlePopup.closed) {
    googlePopup.close()
  }
  if (facebookPopup && !facebookPopup.closed) {
    facebookPopup.close()
  }
})

// Facebook login handler
let facebookPopup: Window | null = null

const handleFacebookLogin = async () => {
  try {
    // Clear any previous errors
    error.value = ''
    successMessage.value = ''

    const config = useRuntimeConfig()

    // Check if Facebook App ID is configured
    if (!config.public.facebookAppId) {
      error.value = 'Facebook authentication is not configured. Please contact support.'
      return
    }

    // Build the OAuth URL
    const redirectUri = `${window.location.origin}/auth/facebook/callback`
    const scope = 'email,public_profile'

    const facebookAuthUrl = new URL('https://www.facebook.com/v18.0/dialog/oauth')
    facebookAuthUrl.searchParams.append('client_id', config.public.facebookAppId)
    facebookAuthUrl.searchParams.append('redirect_uri', redirectUri)
    facebookAuthUrl.searchParams.append('scope', scope)
    facebookAuthUrl.searchParams.append('response_type', 'code')

    // Store the redirect URL in session storage for after OAuth
    if (redirectTo.value !== '/dashboard') {
      sessionStorage.setItem('auth_redirect', redirectTo.value)
    }

    // Open Facebook OAuth in a popup window
    const width = 500
    const height = 600
    const left = window.screenX + (window.outerWidth - width) / 2
    const top = window.screenY + (window.outerHeight - height) / 2

    facebookPopup = window.open(
      facebookAuthUrl.toString(),
      'facebook-login',
      `width=${width},height=${height},left=${left},top=${top},scrollbars=yes`
    )

    // Focus the popup
    if (facebookPopup) {
      facebookPopup.focus()
    }
  } catch {
    error.value = 'Facebook bejelentkezés sikertelen'
  }
}
</script>
