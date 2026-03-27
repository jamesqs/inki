<script setup lang="ts">
const route = useRoute()
const { api } = useApi()
const auth = useAuthStore()
const router = useRouter()

const token = route.params.token as string

const loading = ref(true)
const accepting = ref(false)
const error = ref('')
const inviteData = ref<{ company_name: string; email: string } | null>(null)
const success = ref(false)

async function loadInvitation() {
  loading.value = true
  try {
    inviteData.value = await api<{ company_name: string; email: string }>(`/invitation/${token}`)
  } catch {
    error.value = 'A meghívó érvénytelen vagy lejárt.'
  } finally {
    loading.value = false
  }
}

async function acceptInvitation() {
  if (!auth.isAuthenticated) {
    // Redirect to login with return URL
    router.push(`/login?redirect=/invite/${token}`)
    return
  }

  accepting.value = true
  error.value = ''
  try {
    await api('/invitation/accept', {
      method: 'POST',
      body: { token },
    })
    success.value = true
    // Refresh user data
    await auth.fetchUser()
    setTimeout(() => router.push('/'), 2000)
  } catch (err: unknown) {
    const e = err as { data?: { message?: string } }
    error.value = e?.data?.message || 'Hiba történt a meghívó elfogadásakor.'
  } finally {
    accepting.value = false
  }
}

onMounted(loadInvitation)
</script>

<template>
  <div class="flex min-h-[60vh] items-center justify-center">
    <div class="mx-4 w-full max-w-md">
      <!-- Loading -->
      <div v-if="loading" class="text-center text-gray-400">Betöltés...</div>

      <!-- Error -->
      <div v-else-if="error && !inviteData" class="rounded-xl border border-red-200 bg-red-50 p-8 text-center dark:border-red-800 dark:bg-red-900/20">
        <svg class="mx-auto h-12 w-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <p class="mt-4 text-sm text-red-600 dark:text-red-400">{{ error }}</p>
        <NuxtLink to="/" class="mt-4 inline-block text-sm text-blue-600 hover:underline">Vissza a főoldalra</NuxtLink>
      </div>

      <!-- Success -->
      <div v-else-if="success" class="rounded-xl border border-green-200 bg-green-50 p-8 text-center dark:border-green-800 dark:bg-green-900/20">
        <svg class="mx-auto h-12 w-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <h2 class="mt-4 text-lg font-bold text-gray-900 dark:text-white">Sikeresen csatlakoztál!</h2>
        <p class="mt-1 text-sm text-gray-500">Átirányítás...</p>
      </div>

      <!-- Invitation card -->
      <div v-else-if="inviteData" class="rounded-xl border border-gray-200 bg-white p-8 text-center shadow-lg dark:border-gray-700 dark:bg-gray-800">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900/30">
          <svg class="h-8 w-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
        </div>

        <h2 class="mt-4 text-xl font-bold text-gray-900 dark:text-white">Meghívó</h2>
        <p class="mt-2 text-gray-600 dark:text-gray-400">
          Meghívtak a <strong class="text-gray-900 dark:text-white">{{ inviteData.company_name }}</strong> irodájába.
        </p>

        <p v-if="error" class="mt-3 text-sm text-red-500">{{ error }}</p>

        <div class="mt-6">
          <button
            v-if="auth.isAuthenticated"
            class="w-full rounded-lg bg-blue-600 px-4 py-3 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
            :disabled="accepting"
            @click="acceptInvitation"
          >
            {{ accepting ? 'Elfogadás...' : 'Meghívó elfogadása' }}
          </button>
          <div v-else class="space-y-3">
            <p class="text-sm text-gray-500">Jelentkezz be vagy regisztrálj az elfogadáshoz.</p>
            <NuxtLink
              :to="`/login?redirect=/invite/${token}`"
              class="block w-full rounded-lg bg-blue-600 px-4 py-3 text-center text-sm font-medium text-white hover:bg-blue-700"
            >
              Bejelentkezés
            </NuxtLink>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
