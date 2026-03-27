<script setup lang="ts">
definePageMeta({
  layout: 'login',
})

const auth = useAuthStore()
const { token: turnstileToken, render: renderTurnstile, reset: resetTurnstile } = useTurnstile('login')
const turnstileContainer = ref<HTMLElement | null>(null)

const form = ref({
  email: '',
  password: '',
})

const loading = ref(false)
const error = ref('')
const showPassword = ref(false)
const rememberMe = ref(false)

onMounted(() => {
  if (turnstileContainer.value) {
    renderTurnstile(turnstileContainer.value)
  }
})

async function onSubmit() {
  loading.value = true
  error.value = ''

  try {
    await auth.login(form.value.email, form.value.password, turnstileToken.value)
  } catch (e: any) {
    error.value = e?.data?.message || 'Hibás email cím vagy jelszó'
    resetTurnstile()
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="w-full max-w-md">
    <!-- Mobile Logo -->
    <div class="mb-8 text-center lg:hidden">
      <div
        class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white shadow-lg"
      >
        <img src="~/assets/logo.svg" alt="Inki" class="h-10 w-10" />
      </div>
      <h1 class="text-2xl font-bold text-gray-900">Inki Partner</h1>
    </div>

    <!-- Login Card -->
    <div class="rounded-2xl border border-gray-100 bg-white p-8 shadow-xl">
      <!-- Header -->
      <div class="mb-8 text-center">
        <h2 class="mb-2 text-2xl font-bold text-gray-900">Bejelentkezés</h2>
        <p class="text-gray-500">Lépj be az irodai fiókodba</p>
      </div>

      <!-- Form -->
      <form class="space-y-6" @submit.prevent="onSubmit">
        <!-- Email Field -->
        <div>
          <label class="mb-2 block text-sm font-medium text-gray-700">Email cím</label>
          <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
              <svg
                class="h-5 w-5 text-gray-400"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"
                />
              </svg>
            </div>
            <input
              v-model="form.email"
              type="email"
              placeholder="email@iroda.hu"
              autocomplete="email"
              required
              class="w-full rounded-xl border bg-white py-3 pr-4 pl-10 text-gray-900 placeholder-gray-400 transition-all focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
              :class="error ? 'border-red-500' : 'border-gray-300'"
            />
          </div>
        </div>

        <!-- Password Field -->
        <div>
          <label class="mb-2 block text-sm font-medium text-gray-700">Jelszó</label>
          <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
              <svg
                class="h-5 w-5 text-gray-400"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                />
              </svg>
            </div>
            <input
              v-model="form.password"
              :type="showPassword ? 'text' : 'password'"
              placeholder="Jelszó megadása"
              autocomplete="current-password"
              required
              class="w-full rounded-xl border bg-white py-3 pr-12 pl-10 text-gray-900 placeholder-gray-400 transition-all focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
              :class="error ? 'border-red-500' : 'border-gray-300'"
            />
            <button
              type="button"
              class="absolute inset-y-0 right-0 flex items-center pr-3"
              @click="showPassword = !showPassword"
            >
              <svg
                v-if="!showPassword"
                class="h-5 w-5 text-gray-400 hover:text-gray-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                />
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                />
              </svg>
              <svg
                v-else
                class="h-5 w-5 text-gray-400 hover:text-gray-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"
                />
              </svg>
            </button>
          </div>
        </div>

        <!-- Error Message -->
        <div
          v-if="error"
          class="rounded-xl border border-red-200 bg-red-50 p-4"
        >
          <div class="flex items-center gap-3">
            <svg
              class="h-5 w-5 shrink-0 text-red-500"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
            <p class="text-sm text-red-700">{{ error }}</p>
          </div>
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
          <label class="flex cursor-pointer items-center gap-2">
            <input
              v-model="rememberMe"
              type="checkbox"
              class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
            />
            <span class="text-sm text-gray-600">Emlékezz rám</span>
          </label>
        </div>

        <!-- Turnstile -->
        <div ref="turnstileContainer" class="flex justify-center" />

        <!-- Submit Button -->
        <button
          type="submit"
          :disabled="loading"
          class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 font-medium text-white shadow-lg shadow-emerald-500/25 transition-all duration-200 hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50"
        >
          <svg v-if="loading" class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle
              class="opacity-25"
              cx="12"
              cy="12"
              r="10"
              stroke="currentColor"
              stroke-width="4"
            />
            <path
              class="opacity-75"
              fill="currentColor"
              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
            />
          </svg>
          <span>{{ loading ? 'Bejelentkezés...' : 'Bejelentkezés' }}</span>
        </button>
      </form>
    </div>

    <!-- Footer -->
    <div class="mt-6 text-center">
      <p class="text-sm text-gray-500">
        Még nincs irodád?
        <NuxtLink to="/register" class="font-medium text-emerald-600 hover:text-emerald-700">Regisztrálj</NuxtLink>
      </p>
    </div>
  </div>
</template>
