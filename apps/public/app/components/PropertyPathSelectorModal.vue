<template>
  <TransitionRoot :show="isOpen" as="template">
    <Dialog as="div" class="relative z-50" @close="handleClose">
      <TransitionChild
        as="template"
        enter="ease-out duration-300"
        enter-from="opacity-0"
        enter-to="opacity-100"
        leave="ease-in duration-200"
        leave-from="opacity-100"
        leave-to="opacity-0"
      >
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" />
      </TransitionChild>

      <div class="fixed inset-0 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
          <TransitionChild
            as="template"
            enter="ease-out duration-300"
            enter-from="opacity-0 scale-95 translate-y-4"
            enter-to="opacity-100 scale-100 translate-y-0"
            leave="ease-in duration-200"
            leave-from="opacity-100 scale-100 translate-y-0"
            leave-to="opacity-0 scale-95 translate-y-4"
          >
            <DialogPanel
              class="w-full max-w-3xl transform overflow-hidden rounded-3xl bg-white shadow-2xl transition-all"
            >
              <!-- Screen 1: Path Selection -->
              <div v-if="screen === 'choice'">
                <!-- Header -->
                <div
                  class="relative bg-gradient-to-br from-gray-900 to-gray-800 px-8 py-10 text-center overflow-hidden"
                >
                  <div class="absolute inset-0 bg-grid-white/[0.03] bg-[size:20px_20px]" />
                  <div class="relative">
                    <div
                      class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/20 px-4 py-1.5 mb-4"
                    >
                      <span class="relative flex h-2 w-2">
                        <span
                          class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"
                        />
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500" />
                      </span>
                      <span class="text-xs font-semibold text-white/80 uppercase tracking-wider"
                        >Hirdetés feladása</span
                      >
                    </div>
                    <DialogTitle class="text-2xl md:text-3xl font-black text-white mb-2">
                      Hogyan szeretnéd<br />
                      <span class="bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent"
                        >értékesíteni az ingatlanodat?</span
                      >
                    </DialogTitle>
                    <p class="text-white/60 text-sm">Válaszd ki a számodra megfelelő módot</p>
                  </div>
                </div>

                <!-- Cards -->
                <div class="p-6 md:p-8 grid md:grid-cols-2 gap-4 md:gap-6 bg-gray-50">
                  <!-- Option 1: Self-service -->
                  <button
                    class="group relative text-left rounded-2xl border-2 border-gray-200 bg-white p-6 hover:border-blue-500 hover:shadow-xl hover:shadow-blue-500/10 transition-all duration-300 overflow-hidden"
                    @click="selectSelf"
                  >
                    <div
                      class="absolute inset-0 bg-gradient-to-br from-blue-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                    />
                    <div class="relative">
                      <!-- Icon -->
                      <div
                        class="w-12 h-12 rounded-2xl bg-blue-100 group-hover:bg-blue-500 flex items-center justify-center mb-4 transition-colors duration-300"
                      >
                        <svg
                          class="w-6 h-6 text-blue-500 group-hover:text-white transition-colors duration-300"
                          fill="none"
                          stroke="currentColor"
                          viewBox="0 0 24 24"
                        >
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                          />
                        </svg>
                      </div>
                      <h3 class="text-lg font-bold text-gray-900 mb-1">Saját hirdetés</h3>
                      <p class="text-sm text-gray-500 mb-5">
                        Te töltöd fel az adatokat, fényképeket, és közvetlenül kommunikálsz az érdeklődőkkel.
                      </p>
                      <ul class="space-y-2 mb-6">
                        <li
                          v-for="item in selfFeatures"
                          :key="item"
                          class="flex items-center gap-2 text-sm text-gray-600"
                        >
                          <svg
                            class="w-4 h-4 text-blue-500 flex-shrink-0"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                          >
                            <path
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2.5"
                              d="M5 13l4 4L19 7"
                            />
                          </svg>
                          {{ item }}
                        </li>
                      </ul>
                      <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-3 py-1 rounded-full"
                          >Ingyenes</span
                        >
                        <svg
                          class="w-5 h-5 text-gray-400 group-hover:text-blue-500 group-hover:translate-x-1 transition-all duration-300"
                          fill="none"
                          stroke="currentColor"
                          viewBox="0 0 24 24"
                        >
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"
                          />
                        </svg>
                      </div>
                    </div>
                  </button>

                  <!-- Option 2: Pro broker -->
                  <button
                    class="group relative text-left rounded-2xl border-2 border-gray-200 bg-white p-6 hover:border-indigo-500 hover:shadow-xl hover:shadow-indigo-500/10 transition-all duration-300 overflow-hidden"
                    @click="screen = 'lead'"
                  >
                    <div
                      class="absolute inset-0 bg-gradient-to-br from-indigo-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                    />
                    <!-- Popular badge -->
                    <div
                      class="absolute top-4 right-4 bg-gradient-to-r from-indigo-500 to-purple-500 text-white text-xs font-bold px-2.5 py-1 rounded-full"
                    >
                      Ajánlott
                    </div>
                    <div class="relative">
                      <!-- Icon -->
                      <div
                        class="w-12 h-12 rounded-2xl bg-indigo-100 group-hover:bg-indigo-500 flex items-center justify-center mb-4 transition-colors duration-300"
                      >
                        <svg
                          class="w-6 h-6 text-indigo-500 group-hover:text-white transition-colors duration-300"
                          fill="none"
                          stroke="currentColor"
                          viewBox="0 0 24 24"
                        >
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                          />
                        </svg>
                      </div>
                      <h3 class="text-lg font-bold text-gray-900 mb-1">Profi közvetítő</h3>
                      <p class="text-sm text-gray-500 mb-5">
                        Ingatlan irodák versenyeznek a te hirdetésedért – te csak az ajánlatokat fogadod.
                      </p>
                      <ul class="space-y-2 mb-6">
                        <li
                          v-for="item in brokerFeatures"
                          :key="item"
                          class="flex items-center gap-2 text-sm text-gray-600"
                        >
                          <svg
                            class="w-4 h-4 text-indigo-500 flex-shrink-0"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                          >
                            <path
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2.5"
                              d="M5 13l4 4L19 7"
                            />
                          </svg>
                          {{ item }}
                        </li>
                      </ul>
                      <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full"
                          >Gyors & egyszerű</span
                        >
                        <svg
                          class="w-5 h-5 text-gray-400 group-hover:text-indigo-500 group-hover:translate-x-1 transition-all duration-300"
                          fill="none"
                          stroke="currentColor"
                          viewBox="0 0 24 24"
                        >
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"
                          />
                        </svg>
                      </div>
                    </div>
                  </button>
                </div>
              </div>

              <!-- Screen 2: Lead Form -->
              <div v-else-if="screen === 'lead'">
                <!-- Header -->
                <div class="relative bg-gradient-to-br from-indigo-900 to-purple-900 px-8 py-8 overflow-hidden">
                  <div class="absolute inset-0 bg-grid-white/[0.03] bg-[size:20px_20px]" />
                  <div class="relative flex items-center gap-4">
                    <button
                      class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center transition-colors flex-shrink-0"
                      @click="screen = 'choice'"
                    >
                      <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                      </svg>
                    </button>
                    <div>
                      <DialogTitle class="text-xl font-black text-white">Ajánlatkérés profi közvetítőtől</DialogTitle>
                      <p class="text-indigo-200 text-sm mt-0.5">Néhány alapadat és irodák fognak megkeresni</p>
                    </div>
                  </div>
                </div>

                <!-- Form -->
                <div class="p-6 md:p-8">
                  <form class="space-y-5" @submit.prevent="submitLead">
                    <!-- Eladás módja -->
                    <div>
                      <label class="block text-sm font-semibold text-gray-700 mb-2">Eladás módja</label>
                      <div class="grid grid-cols-2 gap-3">
                        <button
                          type="button"
                          :class="[
                            'py-3 px-4 rounded-xl border-2 font-semibold text-sm transition-all',
                            leadForm.listingType === 'sale'
                              ? 'border-indigo-500 bg-indigo-50 text-indigo-700'
                              : 'border-gray-200 text-gray-600 hover:border-gray-300',
                          ]"
                          @click="leadForm.listingType = 'sale'"
                        >
                          Eladó
                        </button>
                        <button
                          type="button"
                          :class="[
                            'py-3 px-4 rounded-xl border-2 font-semibold text-sm transition-all',
                            leadForm.listingType === 'rent'
                              ? 'border-indigo-500 bg-indigo-50 text-indigo-700'
                              : 'border-gray-200 text-gray-600 hover:border-gray-300',
                          ]"
                          @click="leadForm.listingType = 'rent'"
                        >
                          Kiadó
                        </button>
                      </div>
                    </div>

                    <!-- Ingatlan típusa -->
                    <div>
                      <label class="block text-sm font-semibold text-gray-700 mb-2">Ingatlan típusa</label>
                      <div class="relative">
                        <select
                          v-model="leadForm.categoryId"
                          class="w-full appearance-none border-2 border-gray-200 rounded-xl px-4 py-3 pr-10 text-sm font-medium text-gray-900 focus:outline-none focus:border-indigo-500 transition-colors bg-white"
                          :class="{ 'text-gray-400': !leadForm.categoryId }"
                        >
                          <option value="" disabled>Válassz típust...</option>
                          <option v-for="cat in categoryOptions" :key="cat.id" :value="cat.id">{{ cat.label }}</option>
                        </select>
                        <svg
                          class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none"
                          fill="none"
                          stroke="currentColor"
                          viewBox="0 0 24 24"
                        >
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                      </div>
                    </div>

                    <!-- Név és telefonszám -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                      <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Neved</label>
                        <input
                          v-model="leadForm.name"
                          type="text"
                          placeholder="Teljes neved"
                          class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 transition-colors"
                        />
                      </div>
                      <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Telefonszám</label>
                        <input
                          v-model="leadForm.phone"
                          type="tel"
                          placeholder="+36 30 123 4567"
                          class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 transition-colors"
                        />
                      </div>
                    </div>

                    <!-- Cím -->
                    <div>
                      <label class="block text-sm font-semibold text-gray-700 mb-2">Ingatlan címe</label>
                      <input
                        v-model="leadForm.address"
                        type="text"
                        placeholder="pl. Budapest, XI. kerület, Bartók Béla út"
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 transition-colors"
                      />
                    </div>

                    <!-- Irányár -->
                    <div>
                      <label class="block text-sm font-semibold text-gray-700 mb-2">Irányár (Ft)</label>
                      <div class="relative">
                        <input
                          v-model="leadForm.price"
                          type="number"
                          placeholder="pl. 45000000"
                          min="0"
                          class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 pr-16 text-sm focus:outline-none focus:border-indigo-500 transition-colors"
                        />
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-gray-400"
                          >Ft</span
                        >
                      </div>
                      <p v-if="leadForm.price" class="text-xs text-gray-500 mt-1.5">
                        ≈ {{ formatPrice(leadForm.price) }}
                      </p>
                    </div>

                    <!-- Error -->
                    <div
                      v-if="submitError"
                      class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 text-sm text-red-700"
                    >
                      {{ submitError }}
                    </div>

                    <!-- Turnstile -->
                    <div ref="turnstileLeadContainer" />

                    <!-- Submit -->
                    <button
                      type="submit"
                      :disabled="!isLeadFormValid || submitting"
                      class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-indigo-500/25 flex items-center justify-center gap-2"
                    >
                      <svg v-if="submitting" class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path
                          class="opacity-75"
                          fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                        />
                      </svg>
                      <span>{{ submitting ? 'Küldés...' : 'Ajánlatkérés elküldése' }}</span>
                      <svg v-if="!submitting" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M17 8l4 4m0 0l-4 4m4-4H3"
                        />
                      </svg>
                    </button>
                    <p class="text-xs text-center text-gray-400">
                      Az adataidat bizalmasan kezeljük. Irodák csak az ajánlat elfogadása után kapják meg az
                      elérhetőségeidet.
                    </p>
                  </form>
                </div>
              </div>

              <!-- Screen 3: Success -->
              <div v-else-if="screen === 'success'" class="p-10 text-center">
                <div
                  class="w-20 h-20 rounded-full bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center mx-auto mb-6 shadow-lg shadow-green-500/30"
                >
                  <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-2">Ajánlatkérés elküldve!</h3>
                <p class="text-gray-500 mb-2">Hamarosan ingatlan irodák fognak megkeresni az ajánlatukkal.</p>
                <p class="text-sm text-gray-400 mb-8">Értesítünk e-mailben, ahogy az első ajánlat megérkezik.</p>
                <button
                  class="bg-gray-900 hover:bg-gray-800 text-white font-bold px-8 py-3 rounded-xl transition-colors"
                  @click="handleClose"
                >
                  Bezárás
                </button>
              </div>
            </DialogPanel>
          </TransitionChild>
        </div>
      </div>
    </Dialog>
  </TransitionRoot>
</template>

<script setup lang="ts">
import { TransitionRoot, TransitionChild, Dialog, DialogPanel, DialogTitle } from '@headlessui/vue'

const props = defineProps<{
  isOpen: boolean
  categoryOptions: Array<{ id: number | string; label: string }>
}>()

const emit = defineEmits<{
  close: []
  selectSelf: []
}>()

const screen = ref<'choice' | 'lead' | 'success'>('choice')

const selfFeatures = [
  'Teljes kontroll az adatok felett',
  'AI-segített leírás és cím',
  'Közvetlenül kezeled az érdeklődőket',
]

const brokerFeatures = [
  'Csak 4 adatot kell megadnod',
  'Irodák versenyeznek a megbízásodért',
  'Elérhetőséged csak beleegyezéssel kapják meg',
]

const leadForm = ref({
  listingType: '' as 'sale' | 'rent' | '',
  categoryId: '' as number | string,
  address: '',
  price: '' as number | string,
  name: '',
  phone: '',
})

const submitting = ref(false)
const submitError = ref('')

const isLeadFormValid = computed(
  () =>
    leadForm.value.listingType &&
    leadForm.value.categoryId &&
    leadForm.value.address.trim() &&
    leadForm.value.price &&
    leadForm.value.name.trim() &&
    leadForm.value.phone.trim()
)

const formatPrice = (price: number | string) => {
  const num = Number(price)
  if (!num) return ''
  if (num >= 1_000_000) return `${(num / 1_000_000).toFixed(1).replace('.0', '')} millió Ft`
  if (num >= 1_000) return `${(num / 1_000).toFixed(0)} ezer Ft`
  return `${num} Ft`
}

const { token, user } = useAuth()

// Turnstile bot protection
const { token: turnstileToken, render: renderTurnstile, reset: resetTurnstile } = useTurnstile('lead-submit')
const turnstileLeadContainer = ref<HTMLElement | null>(null)

watch(
  () => turnstileLeadContainer.value,
  (el) => {
    if (el) renderTurnstile(el)
  }
)

const submitLead = async () => {
  if (!isLeadFormValid.value) return
  submitting.value = true
  submitError.value = ''

  try {
    await $fetch('/api/leads/submit', {
      method: 'POST',
      headers: { Authorization: `Bearer ${token.value}` },
      body: {
        listing_type: leadForm.value.listingType,
        category_id: leadForm.value.categoryId,
        address: leadForm.value.address,
        price: Number(leadForm.value.price),
        name: leadForm.value.name,
        phone: leadForm.value.phone,
        cf_turnstile_token: turnstileToken.value || undefined,
      },
    })
    screen.value = 'success'
    resetTurnstile()
  } catch {
    submitError.value = 'Hiba történt a küldés során. Kérlek, próbáld újra.'
    resetTurnstile()
  } finally {
    submitting.value = false
  }
}

const selectSelf = () => {
  emit('selectSelf')
}

const handleClose = () => {
  emit('close')
}

watch(
  () => props.isOpen,
  (val) => {
    if (val) {
      screen.value = 'choice'
      leadForm.value = {
        listingType: '',
        categoryId: '',
        address: '',
        price: '',
        name: user.value?.name || '',
        phone: user.value?.phone || '',
      }
      submitError.value = ''
    }
  }
)
</script>
