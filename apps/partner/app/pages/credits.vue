<script setup lang="ts">
interface CreditTransaction {
  id: number
  type: 'purchase' | 'allocation' | 'boost_charge' | 'refund' | 'revoke'
  amount: number
  balance_after: number
  description: string | null
  created_at: string
}

interface TeamMember {
  id: number
  name: string
  first_name: string
  last_name: string
  email: string
  credit_balance: number
}

const { api } = useApi()
const auth = useAuthStore()

const balance = ref(0)
const transactions = ref<CreditTransaction[]>([])
const teamMembers = ref<TeamMember[]>([])
const loading = ref(true)

// Purchase modal
const purchaseModal = ref(false)
const purchaseAmount = ref(100)
const purchasing = ref(false)
const selectedPackage = ref<number | null>(null)

const creditPackages = [
  { id: 1, amount: 50, price: 2500, label: 'Alap', perCredit: 50, popular: false },
  { id: 2, amount: 100, price: 4500, label: 'Népszerű', perCredit: 45, popular: true },
  { id: 3, amount: 250, price: 10000, label: 'Profi', perCredit: 40, popular: false },
  { id: 4, amount: 500, price: 17500, label: 'Iroda', perCredit: 35, popular: false },
]

function selectPackage(pkg: typeof creditPackages[0]) {
  selectedPackage.value = pkg.id
  purchaseAmount.value = pkg.amount
}

function openPurchaseModal() {
  selectedPackage.value = 2 // Default to popular
  purchaseAmount.value = 100
  purchaseModal.value = true
}

// Allocate
const allocateModal = ref(false)
const allocateUserId = ref<number | null>(null)
const allocateAmount = ref(10)
const allocating = ref(false)

async function loadData() {
  loading.value = true
  try {
    const [balRes, txRes] = await Promise.all([
      api<{ credit_balance: number }>('/private/v1/partner/credits/balance'),
      api<{ data: CreditTransaction[] }>('/private/v1/partner/credits/transactions'),
    ])
    balance.value = balRes.credit_balance
    transactions.value = txRes.data

    if (auth.isOwner) {
      const team = await api<TeamMember[]>('/private/v1/partner/credits/team')
      teamMembers.value = team
    }
  } catch (e) {
    console.error('Failed to load credits:', e)
  } finally {
    loading.value = false
  }
}

async function purchaseCredits() {
  if (purchaseAmount.value < 1) return
  purchasing.value = true
  try {
    await api('/private/v1/partner/credits/purchase', {
      method: 'POST',
      body: { amount: purchaseAmount.value },
    })
    await loadData()
  } catch (e) {
    console.error('Purchase failed:', e)
  } finally {
    purchasing.value = false
  }
}

async function allocateCredits() {
  if (!allocateUserId.value || allocateAmount.value < 1) return
  allocating.value = true
  try {
    await api('/private/v1/partner/credits/allocate', {
      method: 'POST',
      body: { user_id: allocateUserId.value, amount: allocateAmount.value },
    })
    allocateModal.value = false
    allocateAmount.value = 10
    allocateUserId.value = null
    await loadData()
  } catch (e) {
    console.error('Allocate failed:', e)
  } finally {
    allocating.value = false
  }
}

function typeLabel(type: string): string {
  const labels: Record<string, string> = {
    purchase: 'Vásárlás',
    allocation: 'Kiosztás',
    boost_charge: 'Kiemelés',
    refund: 'Visszatérítés',
    revoke: 'Visszavonás',
  }
  return labels[type] || type
}

function typeColor(type: string): string {
  if (type === 'purchase' || type === 'refund') return 'text-emerald-600 dark:text-emerald-400'
  if (type === 'boost_charge' || type === 'revoke') return 'text-red-600 dark:text-red-400'
  return 'text-blue-600 dark:text-blue-400'
}

function formatDate(date: string): string {
  return new Date(date).toLocaleDateString('hu-HU', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
  })
}

onMounted(loadData)
</script>

<template>
  <div>
    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Kreditek</h1>
    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kredit egyenleg és kezelés</p>

    <div v-if="loading" class="mt-6 text-center text-sm text-gray-400">Betöltés...</div>

    <template v-else>
      <!-- Balance card -->
      <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Egyenleg</p>
          <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-gray-100">{{ balance }}</p>
          <p class="mt-1 text-xs text-gray-400">kredit</p>
        </div>

        <!-- Purchase button (owner only) -->
        <div v-if="auth.isOwner" class="flex items-center rounded-xl border border-emerald-200 bg-gradient-to-br from-emerald-50 to-teal-50 p-6 dark:border-emerald-800 dark:from-emerald-900/20 dark:to-teal-900/20">
          <div class="flex-1">
            <p class="text-sm font-medium text-emerald-700 dark:text-emerald-400">Kredit feltöltés</p>
            <p class="mt-1 text-xs text-emerald-600/70 dark:text-emerald-500/70">Válassz a kredit csomagok közül</p>
          </div>
          <button
            class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-medium text-white shadow-lg shadow-emerald-500/25 transition-all hover:bg-emerald-700 hover:shadow-emerald-500/40"
            @click="openPurchaseModal"
          >
            Vásárlás
          </button>
        </div>
      </div>

      <!-- Team credits (owner only) -->
      <div v-if="auth.isOwner && teamMembers.length > 1" class="mt-6">
        <div class="flex items-center justify-between">
          <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Csapat kreditek</h2>
        </div>
        <div class="mt-3 overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700">
          <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 dark:bg-gray-800">
              <tr>
                <th class="px-4 py-3 font-medium text-gray-500 dark:text-gray-400">Név</th>
                <th class="px-4 py-3 font-medium text-gray-500 dark:text-gray-400">Egyenleg</th>
                <th class="px-4 py-3 font-medium text-gray-500 dark:text-gray-400" />
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
              <tr v-for="member in teamMembers" :key="member.id">
                <td class="px-4 py-3 text-gray-900 dark:text-gray-100">
                  {{ member.last_name }} {{ member.first_name }}
                  <span v-if="member.id === auth.user?.id" class="ml-1 text-xs text-gray-400">(te)</span>
                </td>
                <td class="px-4 py-3 font-medium text-gray-900 dark:text-gray-100">{{ member.credit_balance }}</td>
                <td class="px-4 py-3">
                  <button
                    v-if="member.id !== auth.user?.id"
                    class="text-xs font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400"
                    @click="allocateUserId = member.id; allocateModal = true"
                  >
                    Kredit kiosztás
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Transactions -->
      <div class="mt-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Tranzakciók</h2>
        <div v-if="transactions.length === 0" class="mt-3 rounded-xl border border-gray-200 bg-white p-6 text-center text-sm text-gray-400 dark:border-gray-700 dark:bg-gray-800">
          Még nincs tranzakció.
        </div>
        <div v-else class="mt-3 overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700">
          <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 dark:bg-gray-800">
              <tr>
                <th class="px-4 py-3 font-medium text-gray-500 dark:text-gray-400">Dátum</th>
                <th class="px-4 py-3 font-medium text-gray-500 dark:text-gray-400">Típus</th>
                <th class="px-4 py-3 font-medium text-gray-500 dark:text-gray-400">Leírás</th>
                <th class="px-4 py-3 text-right font-medium text-gray-500 dark:text-gray-400">Összeg</th>
                <th class="px-4 py-3 text-right font-medium text-gray-500 dark:text-gray-400">Egyenleg</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
              <tr v-for="tx in transactions" :key="tx.id">
                <td class="whitespace-nowrap px-4 py-3 text-gray-500 dark:text-gray-400">{{ formatDate(tx.created_at) }}</td>
                <td class="px-4 py-3">
                  <span class="rounded-full px-2 py-0.5 text-xs font-medium" :class="typeColor(tx.type)">
                    {{ typeLabel(tx.type) }}
                  </span>
                </td>
                <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ tx.description || '—' }}</td>
                <td class="whitespace-nowrap px-4 py-3 text-right font-medium" :class="tx.amount > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400'">
                  {{ tx.amount > 0 ? '+' : '' }}{{ tx.amount }}
                </td>
                <td class="whitespace-nowrap px-4 py-3 text-right text-gray-500 dark:text-gray-400">{{ tx.balance_after }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </template>

    <!-- Purchase modal -->
    <Teleport to="body">
      <Transition
        enter-active-class="transition-all duration-200 ease-out"
        leave-active-class="transition-all duration-150 ease-in"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div
          v-if="purchaseModal"
          class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
          @click.self="purchaseModal = false"
        >
          <Transition
            enter-active-class="transition-all duration-200 ease-out"
            enter-from-class="scale-95 opacity-0"
            enter-to-class="scale-100 opacity-100"
            appear
          >
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-800">
              <!-- Header -->
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Kredit vásárlás</h3>
                  <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Válassz egy csomagot vagy adj meg egyedi mennyiséget</p>
                </div>
                <button class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700" @click="purchaseModal = false">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>

              <!-- Packages -->
              <div class="mt-5 grid grid-cols-2 gap-3">
                <button
                  v-for="pkg in creditPackages"
                  :key="pkg.id"
                  class="relative rounded-xl border-2 p-4 text-left transition-all"
                  :class="selectedPackage === pkg.id
                    ? 'border-emerald-500 bg-emerald-50 ring-1 ring-emerald-500 dark:border-emerald-400 dark:bg-emerald-900/20 dark:ring-emerald-400'
                    : 'border-gray-200 bg-white hover:border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:hover:border-gray-500'"
                  @click="selectPackage(pkg)"
                >
                  <!-- Popular badge -->
                  <span
                    v-if="pkg.popular"
                    class="absolute -top-2.5 right-3 rounded-full bg-emerald-500 px-2.5 py-0.5 text-[10px] font-bold tracking-wide text-white uppercase"
                  >
                    Népszerű
                  </span>

                  <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ pkg.label }}</p>
                  <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ pkg.amount }}</p>
                  <p class="text-xs text-gray-500 dark:text-gray-400">kredit</p>
                  <div class="mt-2 border-t border-gray-100 pt-2 dark:border-gray-600">
                    <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ pkg.price.toLocaleString('hu-HU') }} Ft</p>
                    <p class="text-[11px] text-gray-400">{{ pkg.perCredit }} Ft / kredit</p>
                  </div>
                </button>
              </div>

              <!-- Custom amount -->
              <div class="mt-4 flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-gray-600 dark:bg-gray-700/50">
                <span class="text-sm text-gray-500 dark:text-gray-400">Egyedi:</span>
                <input
                  v-model.number="purchaseAmount"
                  type="number"
                  min="1"
                  class="w-24 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
                  @input="selectedPackage = null"
                >
                <span class="text-sm text-gray-500 dark:text-gray-400">kredit</span>
              </div>

              <!-- Footer -->
              <div class="mt-5 flex items-center justify-between">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                  Jelenlegi egyenleg: <span class="font-semibold text-gray-900 dark:text-gray-100">{{ balance }}</span> kredit
                </p>
                <div class="flex gap-2">
                  <button
                    class="rounded-xl px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                    @click="purchaseModal = false"
                  >
                    Mégse
                  </button>
                  <button
                    :disabled="purchasing || purchaseAmount < 1"
                    class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-medium text-white shadow-lg shadow-emerald-500/25 transition-all hover:bg-emerald-700 disabled:opacity-50"
                    @click="purchaseCredits(); purchaseModal = false"
                  >
                    <span v-if="purchasing">Folyamatban...</span>
                    <span v-else>{{ purchaseAmount }} kredit vásárlása</span>
                  </button>
                </div>
              </div>
            </div>
          </Transition>
        </div>
      </Transition>
    </Teleport>

    <!-- Allocate modal -->
    <Teleport to="body">
      <Transition
        enter-active-class="transition-all duration-200 ease-out"
        leave-active-class="transition-all duration-150 ease-in"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div
          v-if="allocateModal"
          class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
          @click.self="allocateModal = false"
        >
          <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-800">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Kredit kiosztás</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
              {{ teamMembers.find(m => m.id === allocateUserId)?.last_name }}
              {{ teamMembers.find(m => m.id === allocateUserId)?.first_name }}
              részére
            </p>
            <div class="mt-4">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Mennyiség</label>
              <input
                v-model.number="allocateAmount"
                type="number"
                min="1"
                :max="balance"
                class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
              >
              <p class="mt-1 text-xs text-gray-400">Elérhető: {{ balance }} kredit</p>
            </div>
            <div class="mt-4 flex justify-end gap-2">
              <button
                class="rounded-lg px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                @click="allocateModal = false"
              >
                Mégse
              </button>
              <button
                :disabled="allocating || allocateAmount < 1 || allocateAmount > balance"
                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
                @click="allocateCredits"
              >
                {{ allocating ? 'Folyamatban...' : 'Kiosztás' }}
              </button>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>
