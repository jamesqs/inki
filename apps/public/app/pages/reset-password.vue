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
    </div>

    <div class="flex items-center justify-center p-12 order-first md:order-last">
      <div class="w-full max-w-md">
        <NuxtLink to="/" class="absolute top-6 text-gray-500 hover:text-gray-800">Vissza a nyitólapra</NuxtLink>
        <NuxtLink to="/"><LogoWide class="h-8 mb-8 -ml-9" /></NuxtLink>

        <div class="mb-8">
          <h2 class="text-3xl font-black text-gray-900">Új jelszó beállítása</h2>
          <p class="text-gray-400 text-sm">Add meg az új jelszavad a fiókod visszaállításához.</p>
        </div>

        <!-- Success Message -->
        <div v-if="successMessage" class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
          <p class="text-green-800 text-sm">{{ successMessage }}</p>
          <NuxtLink to="/login" class="text-green-800 text-sm font-medium hover:underline mt-2 inline-block">
            Tovább a bejelentkezéshez →
          </NuxtLink>
        </div>

        <!-- Error Message -->
        <div v-if="errorMessage" class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
          <p class="text-red-800 text-sm">{{ errorMessage }}</p>
        </div>

        <form v-if="!successMessage" class="space-y-4" @submit.prevent="handleSubmit">
          <div>
            <label class="text-black text-sm mb-1 block">E-mail cím</label>
            <InkiInput
              v-model="form.email"
              type="email"
              placeholder="pelda@email.com"
              :prefix-icon="EnvelopeIcon"
              required
              disabled
              input-classes="!bg-gray-50 border-gray-100"
            />
          </div>

          <div>
            <label class="text-black text-sm mb-1 block">Új jelszó</label>
            <InkiInput
              v-model="form.password"
              type="password"
              placeholder="Minimum 8 karakter"
              :prefix-icon="LockClosedIcon"
              required
              input-classes="!bg-gray-50 border-gray-100"
            />
          </div>

          <div>
            <label class="text-black text-sm mb-1 block">Jelszó megerősítése</label>
            <InkiInput
              v-model="form.password_confirmation"
              type="password"
              placeholder="Add meg újra a jelszavad"
              :prefix-icon="LockClosedIcon"
              required
              input-classes="!bg-gray-50 border-gray-100"
            />
          </div>

          <div class="pt-2">
            <InkiButton variant="brand" type="submit" :disabled="loading" class="w-full">
              <span v-if="loading" class="loading-spinner mr-2" />
              {{ loading ? 'Jelszó módosítása...' : 'Jelszó módosítása' }}
            </InkiButton>
          </div>
        </form>

        <div class="mt-6 text-center">
          <NuxtLink to="/login" class="text-sm text-primary hover:underline"> Vissza a bejelentkezéshez </NuxtLink>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { EnvelopeIcon, LockClosedIcon } from '@heroicons/vue/24/outline'

const config = useRuntimeConfig()
const route = useRoute()

const form = ref({
  email: '',
  token: '',
  password: '',
  password_confirmation: '',
})

const loading = ref(false)
const successMessage = ref('')
const errorMessage = ref('')

const backgroundImage = ref(
  'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=2940&auto=format&fit=crop'
)

onMounted(() => {
  // Get email and token from URL parameters
  form.value.email = (route.query.email as string) || ''
  form.value.token = (route.query.token as string) || ''

  if (!form.value.email || !form.value.token) {
    errorMessage.value = 'Érvénytelen vagy hiányzó token. Kérj új jelszó visszaállítási linket.'
  }
})

const handleSubmit = async () => {
  if (form.value.password !== form.value.password_confirmation) {
    errorMessage.value = 'A két jelszó nem egyezik meg!'
    return
  }

  if (form.value.password.length < 8) {
    errorMessage.value = 'A jelszónak legalább 8 karakter hosszúnak kell lennie!'
    return
  }

  loading.value = true
  successMessage.value = ''
  errorMessage.value = ''

  try {
    const response = await $fetch(`${config.public.apiUrl}/reset-password`, {
      method: 'POST',
      body: {
        email: form.value.email,
        token: form.value.token,
        password: form.value.password,
        password_confirmation: form.value.password_confirmation,
      },
    })

    if (response.success) {
      successMessage.value = response.message
      form.value.password = ''
      form.value.password_confirmation = ''
    } else {
      errorMessage.value = response.message || 'Hiba történt. Kérlek próbáld újra!'
    }
  } catch (error: unknown) {
    const fetchError = error as { data?: { message?: string } }
    errorMessage.value = fetchError.data?.message || 'Hiba történt. Kérlek próbáld újra!'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.loading-spinner {
  display: inline-block;
  width: 14px;
  height: 14px;
  border: 2px solid rgba(255, 255, 255, 0.3);
  border-radius: 50%;
  border-top-color: white;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}
</style>
