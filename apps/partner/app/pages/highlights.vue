<script setup lang="ts">
interface EstateBoost {
  id: number
  estate_id: number
  user_id: number
  daily_bid: number
  starts_at: string
  ends_at: string | null
  status: 'active' | 'paused' | 'scheduled' | 'ended' | 'depleted'
  estate?: { id: number; name: string; slug: string; status: string; thumbnail?: string | null }
}

interface Estate {
  id: number
  title: string
  slug: string
  status: string
}

const { api } = useApi()
const auth = useAuthStore()
const config = useRuntimeConfig()
const storageBaseUrl = config.public.storageBaseUrl as string

const boosts = ref<EstateBoost[]>([])
const estates = ref<Estate[]>([])
const loading = ref(true)
const creditBalance = ref(0)

// New boost form
const showNewBoost = ref(false)
const newBoostEstateId = ref<number | null>(null)
const newBoostBid = ref(5)
const newBoostStartsAt = ref('')
const newBoostEndsAt = ref('')
const creating = ref(false)

const todayStr = computed(() => new Date().toISOString().split('T')[0])

// Edit bid
const editingBoostId = ref<number | null>(null)
const editBidValue = ref(0)
const updating = ref(false)

async function loadData() {
  loading.value = true
  try {
    const [boostRes, balRes] = await Promise.all([
      api<EstateBoost[]>('/private/v1/partner/boosts'),
      api<{ credit_balance: number }>('/private/v1/partner/credits/balance'),
    ])
    boosts.value = boostRes
    creditBalance.value = balRes.credit_balance

    // Load estates for the dropdown
    const estateRes = await api<{ data: Estate[] }>('/private/v1/partner/estate')
    estates.value = estateRes.data
  } catch (e) {
    console.error('Failed to load boosts:', e)
  } finally {
    loading.value = false
  }
}

const activeBoosts = computed(() => boosts.value.filter(b => ['active', 'paused', 'scheduled'].includes(b.status)))
const pastBoosts = computed(() => boosts.value.filter(b => b.status === 'ended' || b.status === 'depleted'))
const dailySpend = computed(() => activeBoosts.value.filter(b => b.status === 'active').reduce((sum, b) => sum + b.daily_bid, 0))
const boostedEstateIds = computed(() => new Set(activeBoosts.value.map(b => b.estate_id)))
const availableEstates = computed(() => estates.value.filter(e => e.status === 'approved' && !boostedEstateIds.value.has(e.id)))
const estimatedDays = computed(() => dailySpend.value > 0 ? Math.floor(creditBalance.value / dailySpend.value) : null)

async function createBoost() {
  if (!newBoostEstateId.value || newBoostBid.value < 1) return
  creating.value = true
  try {
    await api('/private/v1/partner/boosts', {
      method: 'POST',
      body: {
        estate_id: newBoostEstateId.value,
        daily_bid: newBoostBid.value,
        starts_at: newBoostStartsAt.value || undefined,
        ends_at: newBoostEndsAt.value || undefined,
      },
    })
    showNewBoost.value = false
    newBoostEstateId.value = null
    newBoostBid.value = 5
    newBoostStartsAt.value = ''
    newBoostEndsAt.value = ''
    await loadData()
  } catch (e: unknown) {
    const msg = (e as { data?: { message?: string } })?.data?.message
    alert(msg || 'Hiba történt')
  } finally {
    creating.value = false
  }
}

async function updateBid(boost: EstateBoost) {
  if (editBidValue.value < 1) return
  updating.value = true
  try {
    await api(`/private/v1/partner/boosts/${boost.id}`, {
      method: 'PUT',
      body: { daily_bid: editBidValue.value },
    })
    editingBoostId.value = null
    await loadData()
  } catch (e) {
    console.error('Update failed:', e)
  } finally {
    updating.value = false
  }
}

async function pauseBoost(id: number) {
  await api(`/private/v1/partner/boosts/${id}/pause`, { method: 'POST' })
  await loadData()
}

async function resumeBoost(id: number) {
  await api(`/private/v1/partner/boosts/${id}/resume`, { method: 'POST' })
  await loadData()
}

async function stopBoost(id: number) {
  if (!confirm('Biztosan leállítod a kiemelést?')) return
  await api(`/private/v1/partner/boosts/${id}/stop`, { method: 'POST' })
  await loadData()
}

function startEdit(boost: EstateBoost) {
  editingBoostId.value = boost.id
  editBidValue.value = boost.daily_bid
}

function statusLabel(status: string): string {
  const labels: Record<string, string> = { active: 'Aktív', paused: 'Szüneteltetve', scheduled: 'Időzítve', ended: 'Leállítva', depleted: 'Elfogyott a kredit' }
  return labels[status] || status
}

function statusColor(status: string): string {
  if (status === 'active') return 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400'
  if (status === 'paused') return 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400'
  if (status === 'scheduled') return 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400'
  return 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400'
}

function formatDate(date: string): string {
  return new Date(date).toLocaleDateString('hu-HU', { year: 'numeric', month: '2-digit', day: '2-digit' })
}

onMounted(loadData)
</script>

<template>
  <div>
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Kiemelések</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ingatlan kiemelések kezelése — licitálj kredittel a jobb pozícióért</p>
      </div>
      <button
        class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700"
        @click="showNewBoost = true"
      >
        + Új kiemelés
      </button>
    </div>

    <div v-if="loading" class="mt-6 text-center text-sm text-gray-400">Betöltés...</div>

    <template v-else>
      <!-- Stats -->
      <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
          <p class="text-sm text-gray-500 dark:text-gray-400">Aktív kiemelések</p>
          <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ activeBoosts.filter(b => b.status === 'active').length }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
          <p class="text-sm text-gray-500 dark:text-gray-400">Napi költés</p>
          <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ dailySpend }} <span class="text-sm font-normal text-gray-400">kredit/nap</span></p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
          <p class="text-sm text-gray-500 dark:text-gray-400">Egyenleg</p>
          <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-gray-100">
            {{ creditBalance }}
            <span v-if="estimatedDays !== null" class="text-sm font-normal text-gray-400">(~{{ estimatedDays }} nap)</span>
          </p>
        </div>
      </div>

      <!-- Active boosts -->
      <div class="mt-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Aktív kiemelések</h2>
        <div v-if="activeBoosts.length === 0" class="mt-3 rounded-xl border border-gray-200 bg-white p-6 text-center text-sm text-gray-400 dark:border-gray-700 dark:bg-gray-800">
          Nincs aktív kiemelés. Kattints az "Új kiemelés" gombra!
        </div>
        <div v-else class="mt-3 space-y-3">
          <div
            v-for="boost in activeBoosts"
            :key="boost.id"
            class="flex items-center justify-between rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800"
          >
            <div class="flex min-w-0 flex-1 items-center gap-3">
              <div class="h-12 w-16 shrink-0 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-700">
                <img
                  v-if="boost.estate?.thumbnail"
                  :src="boost.estate.thumbnail.startsWith('http') ? boost.estate.thumbnail : storageBaseUrl + boost.estate.thumbnail"
                  :alt="boost.estate?.name"
                  class="h-full w-full object-cover"
                >
                <div v-else class="flex h-full w-full items-center justify-center">
                  <svg class="h-5 w-5 text-gray-300 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                </div>
              </div>
              <div class="min-w-0">
                <NuxtLink :to="`/estates/${boost.estate_id}`" class="font-medium text-gray-900 hover:text-blue-600 dark:text-gray-100">
                  {{ boost.estate?.name || `Ingatlan #${boost.estate_id}` }}
                </NuxtLink>
                <div class="mt-1 flex items-center gap-3 text-xs text-gray-500 dark:text-gray-400">
                  <span :class="statusColor(boost.status)" class="rounded-full px-2 py-0.5 text-xs font-medium">
                    {{ statusLabel(boost.status) }}
                  </span>
                  <span>{{ boost.status === 'scheduled' ? 'Indul' : 'Indítva' }}: {{ formatDate(boost.starts_at) }}</span>
                  <span v-if="boost.ends_at">Lejár: {{ formatDate(boost.ends_at) }}</span>
                </div>
              </div>
            </div>

            <div class="flex items-center gap-4">
              <!-- Bid display/edit -->
              <div v-if="editingBoostId === boost.id" class="flex items-center gap-2">
                <input
                  v-model.number="editBidValue"
                  type="number"
                  min="1"
                  class="w-20 rounded-lg border border-gray-300 bg-white px-2 py-1 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
                >
                <button
                  :disabled="updating"
                  class="rounded-lg bg-blue-600 px-3 py-1 text-xs font-medium text-white hover:bg-blue-700 disabled:opacity-50"
                  @click="updateBid(boost)"
                >
                  OK
                </button>
                <button class="text-xs text-gray-400 hover:text-gray-600" @click="editingBoostId = null">Mégse</button>
              </div>
              <div v-else class="text-right">
                <p class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ boost.daily_bid }}</p>
                <p class="text-xs text-gray-400">kredit/nap</p>
              </div>

              <!-- Actions -->
              <div class="flex items-center gap-1">
                <button
                  v-if="editingBoostId !== boost.id"
                  class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700"
                  title="Licit módosítás"
                  @click="startEdit(boost)"
                >
                  <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button
                  v-if="boost.status === 'active'"
                  class="rounded-lg p-2 text-yellow-500 hover:bg-yellow-50 dark:hover:bg-yellow-900/20"
                  title="Szüneteltetés"
                  @click="pauseBoost(boost.id)"
                >
                  <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z" />
                  </svg>
                </button>
                <button
                  v-if="boost.status === 'paused'"
                  class="rounded-lg p-2 text-emerald-500 hover:bg-emerald-50 dark:hover:bg-emerald-900/20"
                  title="Folytatás"
                  @click="resumeBoost(boost.id)"
                >
                  <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M8 5v14l11-7z" />
                  </svg>
                </button>
                <button
                  class="rounded-lg p-2 text-red-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-900/20"
                  title="Leállítás"
                  @click="stopBoost(boost.id)"
                >
                  <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M6 6h12v12H6V6z" />
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Past boosts -->
      <div v-if="pastBoosts.length" class="mt-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Korábbi kiemelések</h2>
        <div class="mt-3 space-y-2">
          <div
            v-for="boost in pastBoosts"
            :key="boost.id"
            class="flex items-center justify-between rounded-xl border border-gray-200 bg-white p-3 opacity-60 dark:border-gray-700 dark:bg-gray-800"
          >
            <div class="flex items-center gap-3">
              <div class="h-10 w-14 shrink-0 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-700">
                <img
                  v-if="boost.estate?.thumbnail"
                  :src="boost.estate.thumbnail.startsWith('http') ? boost.estate.thumbnail : storageBaseUrl + boost.estate.thumbnail"
                  :alt="boost.estate?.name"
                  class="h-full w-full object-cover"
                >
                <div v-else class="flex h-full w-full items-center justify-center">
                  <svg class="h-4 w-4 text-gray-300 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                </div>
              </div>
              <div>
                <span class="text-sm text-gray-700 dark:text-gray-300">{{ boost.estate?.name || `Ingatlan #${boost.estate_id}` }}</span>
                <span :class="statusColor(boost.status)" class="ml-2 rounded-full px-2 py-0.5 text-xs font-medium">
                  {{ statusLabel(boost.status) }}
                </span>
              </div>
            </div>
            <span class="text-sm text-gray-400">{{ boost.daily_bid }} kredit/nap</span>
          </div>
        </div>
      </div>
    </template>

    <!-- New boost modal -->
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
          v-if="showNewBoost"
          class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
          @click.self="showNewBoost = false"
        >
          <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-800">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Új kiemelés</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Válassz ingatlant és adj meg napi licitet</p>

            <div class="mt-4 space-y-4">
              <div>
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Ingatlan</label>
                <select
                  v-model.number="newBoostEstateId"
                  class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
                >
                  <option :value="null" disabled>Válassz...</option>
                  <option v-for="estate in availableEstates" :key="estate.id" :value="estate.id">
                    {{ estate.name }}
                  </option>
                </select>
                <p v-if="availableEstates.length === 0" class="mt-1 text-xs text-yellow-600">Nincs kiemelhető ingatlan (csak jóváhagyott ingatlanok emelhetők ki).</p>
              </div>

              <div>
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Napi licit (kredit)</label>
                <input
                  v-model.number="newBoostBid"
                  type="number"
                  min="1"
                  class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
                >
                <p class="mt-1 text-xs text-gray-400">
                  Elérhető: {{ creditBalance }} kredit
                  <span v-if="newBoostBid > 0"> · Becsült futamidő: ~{{ Math.floor(creditBalance / newBoostBid) }} nap</span>
                </p>
              </div>

              <div class="grid grid-cols-2 gap-3">
                <div>
                  <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Indulás</label>
                  <input
                    v-model="newBoostStartsAt"
                    type="date"
                    :min="todayStr"
                    class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
                  >
                  <p class="mt-1 text-xs text-gray-400">{{ newBoostStartsAt ? '' : 'Azonnal indul' }}</p>
                </div>
                <div>
                  <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Lejárat</label>
                  <input
                    v-model="newBoostEndsAt"
                    type="date"
                    :min="newBoostStartsAt || todayStr"
                    class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
                  >
                  <p class="mt-1 text-xs text-gray-400">{{ newBoostEndsAt ? '' : 'Nincs lejárat' }}</p>
                </div>
              </div>
            </div>

            <div class="mt-6 flex justify-end gap-2">
              <button
                class="rounded-lg px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                @click="showNewBoost = false"
              >
                Mégse
              </button>
              <button
                :disabled="creating || !newBoostEstateId || newBoostBid < 1 || newBoostBid > creditBalance"
                class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700 disabled:opacity-50"
                @click="createBoost"
              >
                {{ creating ? 'Folyamatban...' : 'Kiemelés indítása' }}
              </button>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>
