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
        <NuxtLink to="/"><LogoWide class="h-8 mb-8 -ml-9" /></NuxtLink>

        <div class="mb-8">
          <h2 class="text-3xl font-black text-gray-900">
            {{ currentStep === 1 ? 'Regisztráció' : 'Jelszó beállítása' }}
          </h2>
          <p class="text-gray-400 text-sm">
            {{ currentStep === 1 ? 'Hozz létre egy fiókot az Inkin.' : 'Válassz egy biztonságos jelszót.' }}
          </p>

          <!-- Progress indicator -->
          <div class="flex gap-2 mt-4">
            <div :class="['h-1 flex-1 rounded-full', currentStep >= 1 ? 'bg-primary' : 'bg-gray-200']" />
            <div :class="['h-1 flex-1 rounded-full', currentStep >= 2 ? 'bg-primary' : 'bg-gray-200']" />
          </div>
        </div>

        <form class="space-y-4" @submit.prevent="currentStep === 1 ? handleStep1 : handleRegister">
          <!-- Step 1: Basic Information -->
          <template v-if="currentStep === 1">
            <div>
              <label class="text-black text-sm mb-1 block">Teljes neved *</label>
              <InkiInput
                v-model="form.name"
                type="text"
                placeholder="Add meg a neved"
                :prefix-icon="UserIcon"
                :error="errors.name"
                required
                input-classes="!bg-gray-50 border-gray-100"
              />
            </div>

            <div>
              <label class="text-black text-sm mb-1 block">E-mail címed *</label>
              <InkiInput
                v-model="form.email"
                type="email"
                placeholder="pelda@email.com"
                :prefix-icon="EnvelopeIcon"
                :error="errors.email"
                required
                input-classes="!bg-gray-50 border-gray-100"
              />
            </div>

            <div>
              <label class="text-black text-sm mb-1 block">Telefonszám</label>
              <InkiInput
                v-model="form.phone"
                type="tel"
                placeholder="+36 30 123 4567"
                :prefix-icon="PhoneIcon"
                :error="errors.phone"
                input-classes="!bg-gray-50 border-gray-100"
                @input="filterPhoneInput"
              />
            </div>
          </template>

          <!-- Step 2: Password -->
          <template v-else-if="currentStep === 2">
            <div>
              <label class="text-black text-sm mb-1 block">Jelszó *</label>
              <InkiInput
                v-model="form.password"
                type="password"
                placeholder="Adj meg egy erős jelszót (min. 8 karakter)"
                :prefix-icon="LockClosedIcon"
                :error="errors.password"
                required
                input-classes="!bg-gray-50 border-gray-100"
              />
            </div>

            <div>
              <label class="text-black text-sm mb-1 block">Jelszó megerősítése *</label>
              <InkiInput
                v-model="form.confirmPassword"
                type="password"
                placeholder="Írd be újra a jelszót"
                :prefix-icon="LockClosedIcon"
                :error="errors.confirmPassword"
                required
                input-classes="!bg-gray-50 border-gray-100"
              />
            </div>
          </template>

          <!-- Terms checkbox only on step 2 -->
          <div v-if="currentStep === 2" class="space-y-3 pt-2">
            <div>
              <div class="flex items-start">
                <input
                  id="terms"
                  v-model="form.agreeToTerms"
                  name="terms"
                  type="checkbox"
                  required
                  :class="[
                    'h-4 w-4 mt-0.5 focus:ring-primary rounded',
                    errors.terms ? 'border-red-500 text-red-500' : 'border-gray-300 text-primary',
                  ]"
                />
                <label for="terms" :class="['ml-2 block text-sm', errors.terms ? 'text-red-600' : 'text-gray-900']">
                  Elfogadom az
                  <NuxtLink to="/aszf" target="_blank" class="text-primary hover:underline"
                    >Általános Szerződési Feltételeket</NuxtLink
                  >
                  és az
                  <NuxtLink to="/adatvedelem" target="_blank" class="text-primary hover:underline"
                    >Adatvédelmi Nyilatkozatot</NuxtLink
                  >
                  *
                </label>
              </div>
              <p v-if="errors.terms" class="mt-1 text-sm text-red-600">{{ errors.terms }}</p>
            </div>

            <div class="flex items-start">
              <input
                id="newsletter"
                v-model="form.subscribeToNewsletter"
                name="newsletter"
                type="checkbox"
                class="h-4 w-4 mt-0.5 text-primary focus:ring-primary border-gray-300 rounded"
              />
              <label for="newsletter" class="ml-2 block text-sm text-gray-600">
                Szeretnék hírlevelet kapni az új ingatlanokról és kedvezményekről
              </label>
            </div>
          </div>

          <div v-if="currentStep === 2" ref="turnstileContainer" class="pt-2" />
          <div class="pt-2 flex gap-3">
            <!-- Back button on step 2 -->
            <InkiButton
              v-if="currentStep === 2"
              variant="secondary"
              type="button"
              class="flex-1"
              @click="currentStep = 1"
            >
              Vissza
            </InkiButton>

            <!-- Submit button -->
            <InkiButton
              variant="brand"
              type="button"
              :disabled="loading"
              :class="currentStep === 2 ? 'flex-1' : 'w-full'"
              @click="currentStep === 1 ? handleStep1() : handleRegister()"
            >
              <span v-if="loading" class="loading-spinner mr-2" />
              {{ loading ? 'Betöltés...' : currentStep === 1 ? 'Tovább' : 'Regisztráció' }}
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
                <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900"> Continue with Google </span>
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
                  Regisztráció Facebook fiókkal
                </span>
              </button>
            </div>
          </template>

          <p class="mt-6 text-center text-sm text-gray-700">
            Már van fiókod?
            <NuxtLink
              :to="route.query.redirect ? `/login?redirect=${route.query.redirect}` : '/login'"
              class="font-medium text-primary hover:underline"
            >
              Bejelentkezés
            </NuxtLink>
          </p>

          <!-- Success Message -->
          <InkiNotch v-if="successMessage" variant="success" :label="successMessage" :icon="CheckCircleIcon" block />

          <!-- Error Message -->
          <InkiNotch v-if="error" variant="error" :label="error" :icon="ExclamationTriangleIcon" block />
        </form>
      </div>
    </div>

    <!-- Terms Modal for Social Login -->
    <div v-if="showTermsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4">
        <h3 class="text-xl font-bold text-gray-900">Feltételek elfogadása</h3>

        <p class="text-sm text-gray-600">
          A {{ pendingSocialProvider === 'facebook' ? 'Facebook' : 'Google' }} fiókkal történő regisztrációhoz el kell
          fogadnod az alábbi feltételeket:
        </p>

        <div class="space-y-3">
          <div class="flex items-start">
            <input
              id="social-terms"
              v-model="socialTermsAccepted"
              name="social-terms"
              type="checkbox"
              class="h-4 w-4 mt-0.5 text-primary focus:ring-primary border-gray-300 rounded"
            />
            <label for="social-terms" class="ml-2 block text-sm text-gray-900">
              Elfogadom az
              <NuxtLink to="/aszf" target="_blank" class="text-primary hover:underline"
                >Általános Szerződési Feltételeket</NuxtLink
              >
              és az
              <NuxtLink to="/adatvedelem" target="_blank" class="text-primary hover:underline"
                >Adatvédelmi Nyilatkozatot</NuxtLink
              >
              *
            </label>
          </div>

          <div class="flex items-start">
            <input
              id="social-newsletter"
              v-model="socialNewsletterSubscribe"
              name="social-newsletter"
              type="checkbox"
              class="h-4 w-4 mt-0.5 text-primary focus:ring-primary border-gray-300 rounded"
            />
            <label for="social-newsletter" class="ml-2 block text-sm text-gray-600">
              Szeretnék hírlevelet kapni az új ingatlanokról és kedvezményekről
            </label>
          </div>
        </div>

        <div class="flex gap-3 pt-2">
          <InkiButton variant="secondary" class="flex-1" @click="cancelTermsModal"> Mégse </InkiButton>
          <InkiButton variant="primary" :disabled="!socialTermsAccepted" class="flex-1" @click="proceedWithSocialLogin">
            Folytatás
          </InkiButton>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import {
  ExclamationTriangleIcon,
  UserIcon,
  EnvelopeIcon,
  LockClosedIcon,
  PhoneIcon,
  CheckCircleIcon,
} from '@heroicons/vue/24/outline'

// Middleware: Guest only (redirects authenticated users)
definePageMeta({
  middleware: 'guest',
  layout: 'selling',
})

// Set page meta
useSeoMeta({
  title: 'Regisztráció - Inki',
  description: 'Hozz létre egy fiókot az Inkin és találd meg álmaid otthonát',
})

const { register } = useAuth()
const { isEnabled } = useFeatureFlags()

// Turnstile bot protection
const { token: turnstileToken, render: renderTurnstile } = useTurnstile('register')
const turnstileContainer = ref<HTMLElement | null>(null)
watch(
  () => turnstileContainer.value,
  (el) => {
    if (el) renderTurnstile(el)
  }
)
const route = useRoute()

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
  if (!r || typeof r !== 'string') return '/dashboard'
  try {
    const url = new URL(r, window.location.origin)
    return url.origin === window.location.origin ? url.pathname + url.search : '/dashboard'
  } catch {
    return '/dashboard'
  }
})

const currentStep = ref(1) // Multi-step: 1 = basic info, 2 = password

const form = ref({
  name: '',
  email: '',
  password: '',
  confirmPassword: '',
  phone: '',
  agreeToTerms: false,
  subscribeToNewsletter: false,
})

const loading = ref(false)
const error = ref('')
const errors = ref<Record<string, string>>({})
const successMessage = ref('')

// Clear field-specific error when user types
watch(
  () => form.value.name,
  () => {
    if (errors.value.name) delete errors.value.name
  }
)
watch(
  () => form.value.email,
  () => {
    if (errors.value.email) delete errors.value.email
  }
)
watch(
  () => form.value.phone,
  () => {
    if (errors.value.phone) delete errors.value.phone
  }
)
watch(
  () => form.value.password,
  () => {
    if (errors.value.password) delete errors.value.password
  }
)
watch(
  () => form.value.confirmPassword,
  () => {
    if (errors.value.confirmPassword) delete errors.value.confirmPassword
  }
)
watch(
  () => form.value.agreeToTerms,
  () => {
    if (errors.value.terms) delete errors.value.terms
  }
)

// Phone number input filter - only allow digits and formatting characters
const filterPhoneInput = (event: Event) => {
  const input = event.target as HTMLInputElement
  // Keep only digits, +, -, spaces
  input.value = input.value.replace(/[^\d+\-\s]/g, '')
  form.value.phone = input.value
}

const validateStep1 = () => {
  errors.value = {}

  // Név validáció
  const trimmedName = form.value.name.trim()
  if (trimmedName.length < 2) {
    errors.value.name = 'A névnek legalább 2 karakter hosszúnak kell lennie'
  } else if (trimmedName.length > 100) {
    errors.value.name = 'A név maximum 100 karakter lehet'
  } else if (!/^[\p{L}\s'-]+$/u.test(trimmedName)) {
    errors.value.name = 'A név csak betűket, szóközt, kötőjelet és aposztrófot tartalmazhat'
  }

  // Email validáció
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  if (!form.value.email.trim()) {
    errors.value.email = 'Az e-mail cím megadása kötelező'
  } else if (!emailRegex.test(form.value.email.trim())) {
    errors.value.email = 'Kérjük, adj meg egy érvényes e-mail címet'
  }

  // Telefonszám validáció (opcionális mező, de ha meg van adva, legyen valid)
  if (form.value.phone.trim()) {
    // Magyar telefonszám formátumok: +36..., 06..., vagy csak számok
    const phoneRegex = /^(\+36|06)?[\s-]?([0-9]{1,2})[\s-]?([0-9]{3})[\s-]?([0-9]{4})$/
    const cleanPhone = form.value.phone.replace(/[\s-]/g, '')
    if (cleanPhone.length < 9 || !phoneRegex.test(form.value.phone.trim())) {
      errors.value.phone = 'Kérjük, adj meg egy érvényes magyar telefonszámot (pl. +36 30 123 4567)'
    }
  }

  return Object.keys(errors.value).length === 0
}

const validateStep2 = () => {
  errors.value = {}

  // Jelszó validáció
  const password = form.value.password
  if (password.length < 8) {
    errors.value.password = 'A jelszónak legalább 8 karakter hosszúnak kell lennie'
  } else if (!/[A-Z]/.test(password)) {
    errors.value.password = 'A jelszónak tartalmaznia kell legalább egy nagybetűt'
  } else if (!/[a-z]/.test(password)) {
    errors.value.password = 'A jelszónak tartalmaznia kell legalább egy kisbetűt'
  } else if (!/[0-9]/.test(password)) {
    errors.value.password = 'A jelszónak tartalmaznia kell legalább egy számot'
  }

  // Jelszó megerősítés
  if (!form.value.confirmPassword) {
    errors.value.confirmPassword = 'A jelszó megerősítése kötelező'
  } else if (form.value.password !== form.value.confirmPassword) {
    errors.value.confirmPassword = 'A jelszavak nem egyeznek'
  }

  // ÁSZF elfogadása
  if (!form.value.agreeToTerms) {
    errors.value.terms = 'Az Általános Szerződési Feltételek elfogadása kötelező'
  }

  return Object.keys(errors.value).length === 0
}

const handleStep1 = () => {
  // Clear previous errors
  error.value = ''
  errors.value = {}

  // Validate step 1
  if (!validateStep1()) {
    return
  }

  // Move to step 2
  currentStep.value = 2
}

const handleRegister = async () => {
  // Clear previous errors
  error.value = ''
  errors.value = {}
  successMessage.value = ''

  // Validate step 2
  if (!validateStep2()) {
    return
  }

  loading.value = true

  try {
    const result = await register({
      name: form.value.name,
      email: form.value.email,
      password: form.value.password,
      password_confirmation: form.value.confirmPassword,
      phone: form.value.phone,
      subscribe_to_newsletter: form.value.subscribeToNewsletter,
      cf_turnstile_token: turnstileToken.value || undefined,
    })

    if (result.success) {
      // Show success message
      successMessage.value = 'Sikeres regisztráció! Átirányítás...'

      // Redirect after a short delay
      setTimeout(() => {
        navigateTo(redirectTo.value)
      }, 1000)
    } else {
      // Handle validation errors from API
      if (result.errors) {
        // Map Laravel validation errors to form fields
        errors.value = {}
        Object.keys(result.errors).forEach((key) => {
          // Take the first error message for each field
          errors.value[key] = result.errors[key][0]
        })
      }

      // Show general error message
      error.value = result.error || 'A regisztráció sikertelen volt. Kérjük, próbáld újra.'
    }
  } catch (_err: unknown) {
    error.value = 'Váratlan hiba történt. Kérjük, próbáld újra később.'
  } finally {
    loading.value = false
  }
}

// Social login handlers
const showTermsModal = ref(false)
const pendingSocialProvider = ref<'google' | 'facebook' | null>(null)
const socialTermsAccepted = ref(false)
const socialNewsletterSubscribe = ref(false)
let googlePopup: Window | null = null

const cancelTermsModal = () => {
  showTermsModal.value = false
  socialTermsAccepted.value = false
  socialNewsletterSubscribe.value = false
}

const handleGoogleLogin = async () => {
  // Show terms modal first
  pendingSocialProvider.value = 'google'
  showTermsModal.value = true
}

const proceedWithSocialLogin = async () => {
  if (!socialTermsAccepted.value) {
    error.value = 'Az ASZF elfogadása kötelező a regisztrációhoz'
    return
  }

  // Dispatch to the correct provider
  if (pendingSocialProvider.value === 'facebook') {
    await proceedWithFacebookLogin()
    return
  }

  // Google login flow
  // Close the modal
  showTermsModal.value = false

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

    // Store that this is coming from register page
    sessionStorage.setItem('auth_source', 'register')
    sessionStorage.setItem('social_newsletter', socialNewsletterSubscribe.value.toString())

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
    error.value = 'Google regisztráció sikertelen'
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
      successMessage.value = 'Sikeres regisztráció! Átirányítás...'

      // Redirect after a short delay
      setTimeout(() => {
        navigateTo(redirectTo.value)
      }, 1000)
    } else {
      error.value = authError || (isGoogle ? 'Google regisztráció sikertelen' : 'Facebook regisztráció sikertelen')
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
  // Show terms modal first (same as Google)
  pendingSocialProvider.value = 'facebook'
  showTermsModal.value = true
}

const proceedWithFacebookLogin = async () => {
  if (!socialTermsAccepted.value) {
    error.value = 'Az ASZF elfogadása kötelező a regisztrációhoz'
    return
  }

  // Close the modal
  showTermsModal.value = false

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

    // Store that this is coming from register page
    sessionStorage.setItem('auth_source', 'register')
    sessionStorage.setItem('social_newsletter', socialNewsletterSubscribe.value.toString())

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
    error.value = 'Facebook regisztráció sikertelen'
  }
}
</script>
