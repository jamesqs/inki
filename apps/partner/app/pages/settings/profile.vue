<script setup lang="ts">
const auth = useAuthStore()
const { api } = useApi()
const { showToast } = useToast()
const config = useRuntimeConfig()
const storageBaseUrl = config.public.storageBaseUrl as string

const form = ref({
  first_name: '',
  last_name: '',
  phone: '',
  show_phone: false,
})

const saving = ref(false)
const uploadingPhoto = ref(false)
const deletingPhoto = ref(false)
const fileInput = ref<HTMLInputElement | null>(null)

onMounted(() => {
  if (auth.user) {
    form.value = {
      first_name: auth.user.first_name || '',
      last_name: auth.user.last_name || '',
      phone: auth.user.phone || '',
      show_phone: auth.user.show_phone || false,
    }
  }
})

const profilePictureUrl = computed(() => {
  const pic = auth.user?.profile_picture
  if (!pic?.url) return null
  if (pic.url.startsWith('http')) return pic.url
  return storageBaseUrl + pic.url
})

async function saveProfile() {
  saving.value = true
  try {
    const response = await api<{ user: { id: number; name: string; first_name: string; last_name: string; phone: string | null; show_phone: boolean; email: string } }>('/user/profile', {
      method: 'PUT',
      body: form.value,
    })
    auth.updateUser(response.user)
    showToast('Profil sikeresen mentve!', 'success')
  } catch (err: unknown) {
    const e = err as { data?: { message?: string } }
    showToast(e?.data?.message || 'Hiba történt a mentés során.', 'error')
  } finally {
    saving.value = false
  }
}

async function uploadPhoto(event: Event) {
  const target = event.target as HTMLInputElement
  const file = target.files?.[0]
  if (!file) return

  uploadingPhoto.value = true
  try {
    const formData = new FormData()
    formData.append('photo', file)

    const response = await api<{ user: { id: number; profile_picture: { id: number; url: string } | null } }>('/user/profile-picture', {
      method: 'POST',
      body: formData,
    })
    auth.updateUser({ profile_picture: response.user.profile_picture })
    showToast('Profilkép feltöltve!', 'success')
  } catch (err: unknown) {
    const e = err as { data?: { message?: string } }
    showToast(e?.data?.message || 'Hiba történt a feltöltés során.', 'error')
  } finally {
    uploadingPhoto.value = false
    if (fileInput.value) fileInput.value.value = ''
  }
}

async function deletePhoto() {
  deletingPhoto.value = true
  try {
    await api('/user/profile-picture', { method: 'DELETE' })
    auth.updateUser({ profile_picture: null })
    showToast('Profilkép törölve.', 'success')
  } catch {
    showToast('Hiba történt a törlés során.', 'error')
  } finally {
    deletingPhoto.value = false
  }
}
</script>

<template>
  <div class="mx-auto max-w-2xl">
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Profil beállítások</h1>
      <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Személyes adatok és profilkép kezelése</p>
    </div>

    <!-- Profile Picture -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Profilkép</h2>
      </div>
      <div class="flex items-center gap-6 p-6">
        <div class="relative">
          <img
            v-if="profilePictureUrl"
            :src="profilePictureUrl"
            alt="Profilkép"
            class="h-20 w-20 shrink-0 rounded-full object-cover"
          >
          <div
            v-else
            class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xl font-bold text-emerald-700 dark:bg-emerald-900 dark:text-emerald-300"
          >
            {{ auth.initials }}
          </div>
          <div
            v-if="uploadingPhoto"
            class="absolute inset-0 flex items-center justify-center rounded-full bg-black/50"
          >
            <svg class="h-6 w-6 animate-spin text-white" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
            </svg>
          </div>
        </div>
        <div class="space-y-2">
          <input
            ref="fileInput"
            type="file"
            accept="image/jpeg,image/png,image/webp"
            class="hidden"
            @change="uploadPhoto"
          >
          <button
            class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700 disabled:opacity-50"
            :disabled="uploadingPhoto"
            @click="fileInput?.click()"
          >
            {{ profilePictureUrl ? 'Kép cseréje' : 'Kép feltöltése' }}
          </button>
          <button
            v-if="profilePictureUrl"
            class="ml-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
            :disabled="deletingPhoto"
            @click="deletePhoto"
          >
            Törlés
          </button>
          <p class="text-xs text-gray-500 dark:text-gray-400">JPG, PNG vagy WebP. Max 10 MB.</p>
        </div>
      </div>
    </div>

    <!-- Profile Form -->
    <form class="mt-6 rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800" @submit.prevent="saveProfile">
      <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Személyes adatok</h2>
      </div>
      <div class="space-y-5 p-6">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Vezetéknév</label>
            <input
              v-model="form.last_name"
              type="text"
              required
              class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
            >
          </div>
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Keresztnév</label>
            <input
              v-model="form.first_name"
              type="text"
              required
              class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
            >
          </div>
        </div>

        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
          <input
            :value="auth.user?.email"
            type="email"
            disabled
            class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-500 dark:border-gray-600 dark:bg-gray-700/50 dark:text-gray-400"
          >
          <p class="mt-1 text-xs text-gray-400">Az email cím nem módosítható.</p>
        </div>

        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Telefonszám</label>
          <input
            v-model="form.phone"
            type="tel"
            placeholder="+36 30 123 4567"
            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
          >
        </div>

        <div>
          <label class="flex cursor-pointer items-center gap-3">
            <input
              v-model="form.show_phone"
              type="checkbox"
              class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
            >
            <div>
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Telefonszám megjelenítése</span>
              <p class="text-xs text-gray-500 dark:text-gray-400">Ha bekapcsolod, az érdeklődők láthatják a telefonszámodat a hirdetéseidnél.</p>
            </div>
          </label>
        </div>
      </div>

      <div class="flex justify-end border-t border-gray-200 px-6 py-4 dark:border-gray-700">
        <button
          type="submit"
          :disabled="saving"
          class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-emerald-700 disabled:opacity-50"
        >
          <svg v-if="saving" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
          </svg>
          {{ saving ? 'Mentés...' : 'Mentés' }}
        </button>
      </div>
    </form>
  </div>
</template>
