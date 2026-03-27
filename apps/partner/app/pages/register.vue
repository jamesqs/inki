<script setup lang="ts">
definePageMeta({
  layout: 'login',
})

const config = useRuntimeConfig()
const apiUrl = config.public.apiUrl
const router = useRouter()
const { token: turnstileToken, render: renderTurnstile, reset: resetTurnstile } = useTurnstile('register')
const turnstileContainer = ref<HTMLElement | null>(null)

const step = ref(1)
const loading = ref(false)
const error = ref('')
const errors = ref<Record<string, string[]>>({})
const showPassword = ref(false)

const form = ref({
  // User
  first_name: '',
  last_name: '',
  email: '',
  phone: '',
  password: '',
  password_confirmation: '',
  // Company
  company_name: '',
  company_city: '',
  company_county: '',
  company_zip: '',
  company_address: '',
  company_phone: '',
  company_email: '',
  company_website: '',
  company_vat_number: '',
  company_registration_number: '',
})

function fieldError(field: string): string {
  return errors.value[field]?.[0] || ''
}

function nextStep() {
  // Basic client-side validation for step 1
  if (!form.value.first_name || !form.value.last_name || !form.value.email || !form.value.phone) {
    error.value = 'Kérjük töltsd ki az összes kötelező mezőt.'
    return
  }
  if (!form.value.password || form.value.password.length < 8) {
    error.value = 'A jelszónak legalább 8 karakter hosszúnak kell lennie.'
    return
  }
  if (form.value.password !== form.value.password_confirmation) {
    error.value = 'A jelszavak nem egyeznek.'
    return
  }
  error.value = ''
  step.value = 2

  nextTick(() => {
    if (turnstileContainer.value) {
      renderTurnstile(turnstileContainer.value)
    }
  })
}

async function onSubmit() {
  error.value = ''
  errors.value = {}
  loading.value = true

  try {
    const response = await $fetch<{ token: string; user: any; message: string }>(
      `${apiUrl}/partner/register`,
      {
        method: 'POST',
        body: { ...form.value, cf_turnstile_token: turnstileToken.value },
      },
    )

    // Store token and redirect
    if (import.meta.client) {
      localStorage.setItem('partner_token', response.token)
    }

    await router.push('/pending')
  } catch (err: any) {
    if (err?.data?.errors) {
      errors.value = err.data.errors
      // If company field errors, stay on step 2; if user field errors, go to step 1
      const userFields = ['first_name', 'last_name', 'email', 'phone', 'password']
      const hasUserError = Object.keys(err.data.errors).some((k) => userFields.includes(k))
      if (hasUserError) step.value = 1
    }
    error.value = err?.data?.message || 'Hiba történt a regisztráció során.'
    resetTurnstile()
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="w-full max-w-lg">
    <!-- Mobile Logo -->
    <div class="mb-6 text-center lg:hidden">
      <div
        class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-white shadow-lg"
      >
        <img src="~/assets/logo.svg" alt="Inki" class="h-8 w-8" />
      </div>
      <h1 class="text-xl font-bold text-gray-900">Inki Partner</h1>
    </div>

    <!-- Register Card -->
    <div class="rounded-2xl border border-gray-100 bg-white p-8 shadow-xl">
      <!-- Header -->
      <div class="mb-6 text-center">
        <h2 class="mb-1 text-2xl font-bold text-gray-900">Iroda regisztráció</h2>
        <p class="text-sm text-gray-500">
          {{ step === 1 ? 'Személyes adatok' : 'Cég adatok' }}
        </p>
      </div>

      <!-- Step indicator -->
      <div class="mb-6 flex items-center justify-center gap-2">
        <div
          class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-medium"
          :class="step >= 1 ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-500'"
        >
          1
        </div>
        <div class="h-0.5 w-12" :class="step >= 2 ? 'bg-emerald-600' : 'bg-gray-200'" />
        <div
          class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-medium"
          :class="step >= 2 ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-500'"
        >
          2
        </div>
      </div>

      <form @submit.prevent="step === 1 ? nextStep() : onSubmit()">
        <!-- Step 1: Personal -->
        <div v-show="step === 1" class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700">Vezetéknév *</label>
              <input
                v-model="form.last_name"
                type="text"
                required
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
                :class="fieldError('last_name') ? 'border-red-500' : ''"
              />
              <p v-if="fieldError('last_name')" class="mt-1 text-xs text-red-600">{{ fieldError('last_name') }}</p>
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700">Keresztnév *</label>
              <input
                v-model="form.first_name"
                type="text"
                required
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
                :class="fieldError('first_name') ? 'border-red-500' : ''"
              />
              <p v-if="fieldError('first_name')" class="mt-1 text-xs text-red-600">{{ fieldError('first_name') }}</p>
            </div>
          </div>

          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Email cím *</label>
            <input
              v-model="form.email"
              type="email"
              required
              placeholder="nev@iroda.hu"
              class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
              :class="fieldError('email') ? 'border-red-500' : ''"
            />
            <p v-if="fieldError('email')" class="mt-1 text-xs text-red-600">{{ fieldError('email') }}</p>
          </div>

          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Telefonszám *</label>
            <input
              v-model="form.phone"
              type="tel"
              required
              placeholder="+36 30 123 4567"
              class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
              :class="fieldError('phone') ? 'border-red-500' : ''"
            />
            <p v-if="fieldError('phone')" class="mt-1 text-xs text-red-600">{{ fieldError('phone') }}</p>
          </div>

          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Jelszó *</label>
            <div class="relative">
              <input
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                required
                minlength="8"
                placeholder="Min. 8 karakter"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 pr-10 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
              />
              <button
                type="button"
                class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600"
                @click="showPassword = !showPassword"
              >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    v-if="!showPassword"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                  />
                  <path
                    v-if="!showPassword"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                  />
                  <path
                    v-if="showPassword"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M3 3l18 18"
                  />
                </svg>
              </button>
            </div>
          </div>

          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Jelszó megerősítése *</label>
            <input
              v-model="form.password_confirmation"
              type="password"
              required
              minlength="8"
              class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
            />
          </div>
        </div>

        <!-- Step 2: Company -->
        <div v-show="step === 2" class="space-y-4">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Cégnév *</label>
            <input
              v-model="form.company_name"
              type="text"
              required
              placeholder="Példa Ingatlan Kft."
              class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
              :class="fieldError('company_name') ? 'border-red-500' : ''"
            />
            <p v-if="fieldError('company_name')" class="mt-1 text-xs text-red-600">{{ fieldError('company_name') }}</p>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700">Adószám *</label>
              <input
                v-model="form.company_vat_number"
                type="text"
                required
                placeholder="12345678-2-42"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
                :class="fieldError('company_vat_number') ? 'border-red-500' : ''"
              />
              <p v-if="fieldError('company_vat_number')" class="mt-1 text-xs text-red-600">{{ fieldError('company_vat_number') }}</p>
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700">Cégjegyzékszám</label>
              <input
                v-model="form.company_registration_number"
                type="text"
                placeholder="01-09-123456"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
                :class="fieldError('company_registration_number') ? 'border-red-500' : ''"
              />
              <p v-if="fieldError('company_registration_number')" class="mt-1 text-xs text-red-600">{{ fieldError('company_registration_number') }}</p>
            </div>
          </div>

          <div class="grid grid-cols-3 gap-4">
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700">Irányítószám *</label>
              <input
                v-model="form.company_zip"
                type="text"
                required
                placeholder="1011"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
                :class="fieldError('company_zip') ? 'border-red-500' : ''"
              />
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700">Város *</label>
              <input
                v-model="form.company_city"
                type="text"
                required
                placeholder="Budapest"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
                :class="fieldError('company_city') ? 'border-red-500' : ''"
              />
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700">Megye *</label>
              <input
                v-model="form.company_county"
                type="text"
                required
                placeholder="Pest"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
                :class="fieldError('company_county') ? 'border-red-500' : ''"
              />
            </div>
          </div>

          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Cím *</label>
            <input
              v-model="form.company_address"
              type="text"
              required
              placeholder="Fő utca 1."
              class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
              :class="fieldError('company_address') ? 'border-red-500' : ''"
            />
            <p v-if="fieldError('company_address')" class="mt-1 text-xs text-red-600">{{ fieldError('company_address') }}</p>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700">Cég telefon *</label>
              <input
                v-model="form.company_phone"
                type="tel"
                required
                placeholder="+36 1 234 5678"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
                :class="fieldError('company_phone') ? 'border-red-500' : ''"
              />
              <p v-if="fieldError('company_phone')" class="mt-1 text-xs text-red-600">{{ fieldError('company_phone') }}</p>
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700">Cég email *</label>
              <input
                v-model="form.company_email"
                type="email"
                required
                placeholder="info@iroda.hu"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
                :class="fieldError('company_email') ? 'border-red-500' : ''"
              />
              <p v-if="fieldError('company_email')" class="mt-1 text-xs text-red-600">{{ fieldError('company_email') }}</p>
            </div>
          </div>

          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Weboldal</label>
            <input
              v-model="form.company_website"
              type="url"
              placeholder="https://iroda.hu"
              class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none"
              :class="fieldError('company_website') ? 'border-red-500' : ''"
            />
            <p v-if="fieldError('company_website')" class="mt-1 text-xs text-red-600">{{ fieldError('company_website') }}</p>
          </div>
        </div>

        <!-- Error -->
        <div v-if="error" class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3">
          <p class="text-sm text-red-700">{{ error }}</p>
        </div>

        <!-- Turnstile -->
        <div v-show="step === 2" ref="turnstileContainer" class="mt-4 flex justify-center" />

        <!-- Buttons -->
        <div class="mt-6 flex gap-3">
          <button
            v-if="step === 2"
            type="button"
            class="flex-1 rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50"
            @click="step = 1"
          >
            Vissza
          </button>
          <button
            type="submit"
            :disabled="loading"
            class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white shadow-lg shadow-emerald-500/25 hover:bg-emerald-700 disabled:opacity-50"
          >
            <svg v-if="loading" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
            </svg>
            {{ step === 1 ? 'Tovább' : loading ? 'Regisztráció...' : 'Regisztráció' }}
          </button>
        </div>
      </form>
    </div>

    <!-- Footer links -->
    <div class="mt-6 text-center">
      <p class="text-sm text-gray-500">
        Már van fiókod?
        <NuxtLink to="/login" class="font-medium text-emerald-600 hover:text-emerald-700">Bejelentkezés</NuxtLink>
      </p>
    </div>
  </div>
</template>
