<script setup lang="ts">
const auth = useAuthStore()
const { api } = useApi()
const { showToast } = useToast()

interface Company {
  id: number
  name: string
  address: string
  city: string
  county: string
  zip: string
  phone: string
  email: string
  website: string | null
  vat_number: string
  registration_number: string | null
  status: string
}

const company = ref<Company | null>(null)
const loading = ref(true)
const saving = ref(false)

const form = ref({
  name: '',
  address: '',
  city: '',
  county: '',
  zip: '',
  phone: '',
  email: '',
  website: '',
  vat_number: '',
  registration_number: '',
})

onMounted(async () => {
  try {
    const res = await api<{ company: Company }>('/private/v1/partner/company')
    company.value = res.company
    form.value = {
      name: res.company.name || '',
      address: res.company.address || '',
      city: res.company.city || '',
      county: res.company.county || '',
      zip: res.company.zip || '',
      phone: res.company.phone || '',
      email: res.company.email || '',
      website: res.company.website || '',
      vat_number: res.company.vat_number || '',
      registration_number: res.company.registration_number || '',
    }
  } catch {
    showToast('Nem sikerült betölteni az iroda adatait.', 'error')
  } finally {
    loading.value = false
  }
})

async function saveCompany() {
  saving.value = true
  try {
    const res = await api<{ company: Company }>('/private/v1/partner/company', {
      method: 'PUT',
      body: form.value,
    })
    company.value = res.company
    showToast('Iroda adatai sikeresen mentve!', 'success')
  } catch (err: unknown) {
    const e = err as { data?: { message?: string } }
    showToast(e?.data?.message || 'Hiba történt a mentés során.', 'error')
  } finally {
    saving.value = false
  }
}

const statusBadge: Record<string, { label: string; class: string }> = {
  pending: { label: 'Jóváhagyásra vár', class: 'bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-300' },
  approved: { label: 'Jóváhagyva', class: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-300' },
  rejected: { label: 'Elutasítva', class: 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300' },
  suspended: { label: 'Felfüggesztve', class: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300' },
}

const inputClass = 'w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100'
const labelClass = 'mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300'
</script>

<template>
  <div>
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Iroda beállítások</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Irodai adatok kezelése</p>
      </div>
      <span
        v-if="company"
        class="inline-flex rounded-full px-3 py-1 text-xs font-medium"
        :class="statusBadge[company.status]?.class || 'bg-gray-100 text-gray-700'"
      >
        {{ statusBadge[company.status]?.label || company.status }}
      </span>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex items-center justify-center py-20">
      <svg class="h-8 w-8 animate-spin text-emerald-600" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
      </svg>
    </div>

    <form v-else-if="company" class="space-y-6" @submit.prevent="saveCompany">
      <!-- Basic Info -->
      <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
          <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Alapadatok</h2>
        </div>
        <div class="space-y-5 p-6">
          <div>
            <label :class="labelClass">Iroda neve</label>
            <input v-model="form.name" type="text" required :class="inputClass" :disabled="!auth.isOwner">
          </div>
          <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
              <label :class="labelClass">Adószám</label>
              <input v-model="form.vat_number" type="text" :class="inputClass" :disabled="!auth.isOwner">
            </div>
            <div>
              <label :class="labelClass">Cégjegyzékszám</label>
              <input v-model="form.registration_number" type="text" :class="inputClass" :disabled="!auth.isOwner">
            </div>
          </div>
        </div>
      </div>

      <!-- Contact -->
      <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
          <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Elérhetőség</h2>
        </div>
        <div class="space-y-5 p-6">
          <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
              <label :class="labelClass">Email</label>
              <input v-model="form.email" type="email" :class="inputClass" :disabled="!auth.isOwner">
            </div>
            <div>
              <label :class="labelClass">Telefon</label>
              <input v-model="form.phone" type="tel" :class="inputClass" :disabled="!auth.isOwner">
            </div>
          </div>
          <div>
            <label :class="labelClass">Weboldal</label>
            <input v-model="form.website" type="url" placeholder="https://" :class="inputClass" :disabled="!auth.isOwner">
          </div>
        </div>
      </div>

      <!-- Address -->
      <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
          <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Székhely</h2>
        </div>
        <div class="space-y-5 p-6">
          <div>
            <label :class="labelClass">Cím</label>
            <input v-model="form.address" type="text" :class="inputClass" :disabled="!auth.isOwner">
          </div>
          <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div>
              <label :class="labelClass">Irányítószám</label>
              <input v-model="form.zip" type="text" :class="inputClass" :disabled="!auth.isOwner">
            </div>
            <div>
              <label :class="labelClass">Város</label>
              <input v-model="form.city" type="text" :class="inputClass" :disabled="!auth.isOwner">
            </div>
            <div>
              <label :class="labelClass">Megye</label>
              <input v-model="form.county" type="text" :class="inputClass" :disabled="!auth.isOwner">
            </div>
          </div>
        </div>
      </div>

      <!-- Save button (owner only) -->
      <div v-if="auth.isOwner" class="flex justify-end">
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
      <p v-else class="text-center text-sm text-gray-500 dark:text-gray-400">
        Az iroda adatait csak az iroda tulajdonosa módosíthatja.
      </p>
    </form>
  </div>
</template>
