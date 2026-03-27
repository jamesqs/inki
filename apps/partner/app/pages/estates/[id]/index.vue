<script setup lang="ts">
interface Photo {
  id: string
  url: string
  name: string
  order: number
  analysis?: { score: number; issues: string[]; suggestion: string } | null
}

interface Estate {
  id: number
  name: string
  slug: string
  description: string
  price: number
  price_type: string
  currency: string
  listing_type: string
  status: string
  is_new_building: boolean
  location_id: number
  address_data: {
    zip?: string
    street?: string
    house_number?: string
    display_mode?: string
  } | null
  custom_attributes: Record<string, string | number | boolean> | null
  owner_data: { name?: string; phone?: string; email?: string; notes?: string } | null
  photos: Photo[]
  youtube_url: string | null
  views: number
  created_at: string
  category?: { id: number; name: string; slug: string }
  subcategory?: { id: number; name: string; slug: string }
  location?: { id: number; name: string; slug: string }
  user?: { id: number; first_name: string; last_name: string; email: string }
}

interface EstateBoost {
  id: number
  estate_id: number
  daily_bid: number
  status: 'active' | 'paused' | 'scheduled' | 'ended' | 'depleted'
  starts_at: string
  ends_at: string | null
}

interface SuggestedPosition {
  position: number
  bid_needed: number
}

interface PositionPreview {
  position: number
  worst_position: number
  page: number
  total_boosted: number
  top_bids: number[]
  suggested_positions: SuggestedPosition[]
}

const route = useRoute()
const { api } = useApi()
const auth = useAuthStore()
const config = useRuntimeConfig()
const storageBaseUrl = config.public.storageBaseUrl as string

const estateId = Number(route.params.id)
const estate = ref<Estate | null>(null)
const loading = ref(true)
const activeBoost = ref<EstateBoost | null>(null)
const creditBalance = ref(0)

// Boost form
const showBoostModal = ref(false)
const boostBid = ref(5)
const creatingBoost = ref(false)
const positionPreview = ref<PositionPreview | null>(null)
const loadingPosition = ref(false)
const boostStartsAt = ref('')
const boostEndsAt = ref('')

// Current boost position
const currentPosition = ref<PositionPreview | null>(null)
const loadingCurrentPosition = ref(false)
const updatingBid = ref(false)

// Photo lightbox
const lightboxOpen = ref(false)
const lightboxIndex = ref(0)

async function loadEstate() {
  loading.value = true
  try {
    estate.value = await api<Estate>(`/private/v1/partner/estate/${estateId}`)
    await loadBoostData()
  } catch {
    estate.value = null
  } finally {
    loading.value = false
  }
}

async function loadBoostData() {
  try {
    const [boosts, bal] = await Promise.all([
      api<EstateBoost[]>('/private/v1/partner/boosts'),
      api<{ credit_balance: number }>('/private/v1/partner/credits/balance'),
    ])
    activeBoost.value = boosts.find(b => b.estate_id === estateId && ['active', 'paused', 'scheduled'].includes(b.status)) || null
    creditBalance.value = bal.credit_balance
    if (activeBoost.value) {
      fetchCurrentPosition()
    }
  } catch {
    // silent
  }
}

async function fetchCurrentPosition() {
  if (!activeBoost.value) return
  loadingCurrentPosition.value = true
  try {
    currentPosition.value = await api<PositionPreview>('/private/v1/partner/boosts/preview-position', {
      method: 'POST',
      body: {
        daily_bid: activeBoost.value.daily_bid,
        location_id: estate.value?.location_id,
        exclude_boost_id: activeBoost.value.id,
      },
    })
  } catch {
    currentPosition.value = null
  } finally {
    loadingCurrentPosition.value = false
  }
}

async function updateBoostBid(newBid: number) {
  if (!activeBoost.value || updatingBid.value) return
  updatingBid.value = true
  try {
    await api(`/private/v1/partner/boosts/${activeBoost.value.id}`, {
      method: 'PUT',
      body: { daily_bid: newBid },
    })
    await loadBoostData()
  } catch (e: unknown) {
    const msg = (e as { data?: { message?: string } })?.data?.message
    alert(msg || 'Hiba történt')
  } finally {
    updatingBid.value = false
  }
}

let positionDebounce: ReturnType<typeof setTimeout> | null = null

function onBidChange() {
  if (positionDebounce) clearTimeout(positionDebounce)
  positionDebounce = setTimeout(() => fetchPositionPreview(), 300)
}

async function fetchPositionPreview() {
  if (boostBid.value < 1) return
  loadingPosition.value = true
  try {
    positionPreview.value = await api<PositionPreview>('/private/v1/partner/boosts/preview-position', {
      method: 'POST',
      body: {
        daily_bid: boostBid.value,
        location_id: estate.value?.location_id,
      },
    })
  } catch {
    positionPreview.value = null
  } finally {
    loadingPosition.value = false
  }
}

async function createBoost() {
  if (boostBid.value < 1) return
  creatingBoost.value = true
  try {
    await api('/private/v1/partner/boosts', {
      method: 'POST',
      body: {
        estate_id: estateId,
        daily_bid: boostBid.value,
        starts_at: boostStartsAt.value || undefined,
        ends_at: boostEndsAt.value || undefined,
      },
    })
    showBoostModal.value = false
    await loadBoostData()
  } catch (e: unknown) {
    const msg = (e as { data?: { message?: string } })?.data?.message
    alert(msg || 'Hiba történt')
  } finally {
    creatingBoost.value = false
  }
}

async function stopBoost() {
  if (!activeBoost.value || !confirm('Biztosan leállítod a kiemelést?')) return
  await api(`/private/v1/partner/boosts/${activeBoost.value.id}/stop`, { method: 'POST' })
  await loadBoostData()
}

async function pauseBoost() {
  if (!activeBoost.value) return
  await api(`/private/v1/partner/boosts/${activeBoost.value.id}/pause`, { method: 'POST' })
  await loadBoostData()
}

async function resumeBoost() {
  if (!activeBoost.value) return
  await api(`/private/v1/partner/boosts/${activeBoost.value.id}/resume`, { method: 'POST' })
  await loadBoostData()
}

function photoUrl(photo: Photo): string {
  if (photo.url.startsWith('http')) return photo.url
  return storageBaseUrl + photo.url
}

function openLightbox(index: number) {
  lightboxIndex.value = index
  lightboxOpen.value = true
}

function scoreColorClass(score: number): string {
  if (score >= 4) return 'text-emerald-400'
  if (score === 3) return 'text-yellow-400'
  return 'text-red-400'
}

function scoreEmptyClass(score: number): string {
  if (score >= 4) return 'text-emerald-800/30'
  if (score === 3) return 'text-yellow-800/30'
  return 'text-red-800/30'
}

function formatPrice(price: number): string {
  return new Intl.NumberFormat('hu-HU').format(price)
}

function formatDate(date: string): string {
  return new Date(date).toLocaleDateString('hu-HU', { year: 'numeric', month: 'long', day: 'numeric' })
}

const attributeLabels: Record<string, string> = {
  'alapterulet': 'Alapterület (m²)',
  'epites-eve': 'Építés éve',
  'egesz-szobak-szama': 'Szobák',
  'fel-szobak-szama': 'Félszobák',
  'erkely-terasz': 'Erkély/terasz',
  'erkely-terasz-merete': 'Erkély mérete (m²)',
  'futesrendszer': 'Fűtés',
  'masodlagos-futes': 'Másodlagos fűtés',
  'legkondicionalo': 'Légkondicionáló',
  'komfort': 'Komfort',
  'parkolas': 'Parkolás',
  'kilatas': 'Kilátás',
  'szigeteles': 'Szigetelés',
  'napelem-van': 'Napelem',
  'napelem-teljesitmenye-kwh': 'Napelem (kWh)',
  'epulet-szintjei': 'Szintek',
  'ingatlan-allapota': 'Állapot',
  'akadalymentesitett': 'Akadálymentesített',
  'garazs-merete': 'Garázs mérete (m²)',
  'kert-merete': 'Kert mérete (m²)',
  'energetikai-tanusitvany': 'Energetikai tanúsítvány',
  'butorozottsag': 'Bútorozottság',
  'kozoskoltseg': 'Közös költség',
  'rezsikoltseg': 'Rezsiköltség',
  'telek-alapterulete': 'Telek (m²)',
  'tetoter-beepithetosege': 'Tetőtér beépíthető',
  'kozmuvek-kivalasztasa': 'Közművek',
  'kut': 'Kút',
  'falazat': 'Falazat',
  'kozmuvek': 'Közművek',
  'pince-van': 'Pince',
  'alagsor-van': 'Alagsor',
  'kertkapcsolat': 'Kertkapcsolat',
  'lift': 'Lift',
  'hanyadik-emeleten': 'Emelet',
  'ingatlanhoz-tartozo-parkolohely': 'Parkolóhely',
  'parkolohely-ara': 'Parkolóhely ára',
}

function attributeLabel(key: string): string {
  return attributeLabels[key] || key.replace(/-/g, ' ').replace(/^\w/, c => c.toUpperCase())
}

const filteredAttributes = computed(() => {
  if (!estate.value?.custom_attributes) return {}
  return Object.fromEntries(
    Object.entries(estate.value.custom_attributes).filter(([, v]) => {
      if (v === null || v === undefined || v === '' || v === 'null') return false
      if (typeof v === 'boolean') return true
      if (typeof v === 'number') return v !== 0
      if (typeof v === 'string') return v !== '0'
      return true
    })
  )
})

const statusLabels: Record<string, string> = {
  draft: 'Piszkozat',
  pending_review: 'Elbírálás alatt',
  approved: 'Aktív',
  rejected: 'Elutasított',
  archived: 'Archivált',
}

const statusColors: Record<string, string> = {
  draft: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
  pending_review: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400',
  approved: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
  rejected: 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
  archived: 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400',
}

const addressDisplay = computed(() => {
  if (!estate.value?.address_data) return estate.value?.location?.name || ''
  const a = estate.value.address_data
  const parts = [a.zip, estate.value.location?.name, a.street, a.house_number].filter(Boolean)
  return parts.join(' ') || estate.value.location?.name || ''
})

function openBoostModal() {
  boostBid.value = 5
  boostStartsAt.value = ''
  boostEndsAt.value = ''
  positionPreview.value = null
  showBoostModal.value = true
  fetchPositionPreview()
}

const todayStr = computed(() => new Date().toISOString().split('T')[0])

onMounted(loadEstate)

watch(boostBid, onBidChange)
</script>

<template>
  <div>
    <div v-if="loading" class="py-12 text-center text-gray-400">Betöltés...</div>

    <div v-else-if="!estate" class="py-12 text-center text-gray-400">Az ingatlan nem található.</div>

    <template v-else>
      <!-- Header -->
      <div class="mb-6 flex items-start justify-between">
        <div>
          <div class="mb-2 flex items-center gap-3">
            <NuxtLink to="/estates" class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
            </NuxtLink>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ estate.name }}</h1>
            <span :class="statusColors[estate.status]" class="rounded-full px-3 py-1 text-xs font-medium">
              {{ statusLabels[estate.status] || estate.status }}
            </span>
          </div>
          <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
            <span v-if="estate.user">{{ estate.user.last_name }} {{ estate.user.first_name }}</span>
            <span>{{ estate.views }} megtekintés</span>
            <span>{{ formatDate(estate.created_at) }}</span>
          </div>
        </div>
        <NuxtLink
          :to="`/estates/${estate.id}/edit`"
          class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
        >
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
          </svg>
          Szerkesztés
        </NuxtLink>
      </div>

      <div class="grid gap-6 lg:grid-cols-3">
        <!-- Main content (2 cols) -->
        <div class="space-y-6 lg:col-span-2">
          <!-- Photos -->
          <div v-if="estate.photos.length" class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <!-- Main photo -->
            <div class="relative cursor-pointer" @click="openLightbox(0)">
              <img
                :src="photoUrl(estate.photos[0])"
                :alt="estate.name"
                class="h-72 w-full object-cover sm:h-96"
              >
              <div v-if="estate.photos[0].analysis" class="absolute bottom-3 left-3 flex gap-0.5 rounded-full bg-black/60 px-2 py-1 backdrop-blur-sm">
                <svg v-for="s in 5" :key="s" class="h-4 w-4" :class="s <= estate.photos[0].analysis.score ? scoreColorClass(estate.photos[0].analysis.score) : scoreEmptyClass(estate.photos[0].analysis.score)" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
              </div>
            </div>
            <!-- Photo grid -->
            <div v-if="estate.photos.length > 1" class="grid grid-cols-4 gap-1 p-1 sm:grid-cols-6">
              <div
                v-for="(photo, i) in estate.photos.slice(1, 7)"
                :key="photo.id"
                class="relative cursor-pointer overflow-hidden rounded"
                @click="openLightbox(i + 1)"
              >
                <img :src="photoUrl(photo)" :alt="photo.name" class="aspect-square h-full w-full object-cover transition hover:opacity-80">
                <div v-if="photo.analysis" class="absolute bottom-0.5 left-0.5 flex gap-px rounded-full bg-black/60 px-1 py-0.5 backdrop-blur-sm">
                  <svg v-for="s in 5" :key="s" class="h-2.5 w-2.5" :class="s <= photo.analysis.score ? scoreColorClass(photo.analysis.score) : scoreEmptyClass(photo.analysis.score)" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                  </svg>
                </div>
              </div>
              <div
                v-if="estate.photos.length > 7"
                class="flex cursor-pointer items-center justify-center rounded bg-gray-100 text-sm font-medium text-gray-600 dark:bg-gray-700 dark:text-gray-300"
                @click="openLightbox(7)"
              >
                +{{ estate.photos.length - 7 }}
              </div>
            </div>
          </div>

          <!-- Description -->
          <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <h2 class="mb-3 text-lg font-semibold text-gray-900 dark:text-gray-100">Leírás</h2>
            <p class="whitespace-pre-line text-sm leading-relaxed text-gray-700 dark:text-gray-300">
              {{ estate.description || 'Nincs leírás.' }}
            </p>
          </div>

          <!-- Attributes -->
          <div v-if="Object.keys(filteredAttributes).length" class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <h2 class="mb-3 text-lg font-semibold text-gray-900 dark:text-gray-100">Jellemzők</h2>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
              <div
                v-for="(value, key) in filteredAttributes"
                :key="key"
                class="flex flex-col"
              >
                <span class="text-xs text-gray-500 dark:text-gray-400">{{ attributeLabel(key as string) }}</span>
                <span v-if="value === true" class="text-sm font-medium text-emerald-600 dark:text-emerald-400">
                  <svg class="inline h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                </span>
                <span v-else-if="value === false" class="text-sm font-medium text-red-500">
                  <svg class="inline h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg>
                </span>
                <span v-else class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ value }}</span>
              </div>
            </div>
          </div>

          <!-- Owner data -->
          <div v-if="estate.owner_data && (estate.owner_data.name || estate.owner_data.phone || estate.owner_data.email || estate.owner_data.notes)" class="rounded-xl border border-amber-200 bg-amber-50 p-6 dark:border-amber-800 dark:bg-amber-900/20">
            <h2 class="mb-3 flex items-center gap-2 text-lg font-semibold text-amber-800 dark:text-amber-200">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
              Tulajdonos adatai
            </h2>
            <div class="space-y-2 text-sm">
              <div v-if="estate.owner_data.name" class="flex items-center gap-2">
                <span class="text-amber-600 dark:text-amber-400">Név:</span>
                <span class="font-medium text-gray-900 dark:text-gray-100">{{ estate.owner_data.name }}</span>
              </div>
              <div v-if="estate.owner_data.phone" class="flex items-center gap-2">
                <span class="text-amber-600 dark:text-amber-400">Telefon:</span>
                <a :href="`tel:${estate.owner_data.phone}`" class="font-medium text-blue-600 hover:underline dark:text-blue-400">{{ estate.owner_data.phone }}</a>
              </div>
              <div v-if="estate.owner_data.email" class="flex items-center gap-2">
                <span class="text-amber-600 dark:text-amber-400">E-mail:</span>
                <a :href="`mailto:${estate.owner_data.email}`" class="font-medium text-blue-600 hover:underline dark:text-blue-400">{{ estate.owner_data.email }}</a>
              </div>
              <div v-if="estate.owner_data.notes" class="mt-2 border-t border-amber-200 pt-2 dark:border-amber-700">
                <span class="text-xs text-amber-600 dark:text-amber-400">Megjegyzések:</span>
                <p class="mt-1 whitespace-pre-line text-gray-700 dark:text-gray-300">{{ estate.owner_data.notes }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar (1 col) -->
        <div class="space-y-4">
          <!-- Price card -->
          <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
            <p class="text-sm text-gray-500 dark:text-gray-400">
              {{ estate.listing_type === 'sale' ? 'Eladási ár' : 'Bérleti díj' }}
            </p>
            <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-gray-100">
              {{ formatPrice(estate.price) }} {{ estate.currency }}
            </p>
          </div>

          <!-- Details card -->
          <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
            <div class="space-y-3 text-sm">
              <div class="flex justify-between">
                <span class="text-gray-500 dark:text-gray-400">Típus</span>
                <span class="font-medium text-gray-900 dark:text-gray-100">{{ estate.listing_type === 'sale' ? 'Eladó' : 'Kiadó' }}</span>
              </div>
              <div v-if="estate.category" class="flex justify-between">
                <span class="text-gray-500 dark:text-gray-400">Kategória</span>
                <span class="font-medium text-gray-900 dark:text-gray-100">{{ estate.category.name }}</span>
              </div>
              <div v-if="estate.subcategory" class="flex justify-between">
                <span class="text-gray-500 dark:text-gray-400">Alkategória</span>
                <span class="font-medium text-gray-900 dark:text-gray-100">{{ estate.subcategory.name }}</span>
              </div>
              <div v-if="addressDisplay" class="flex justify-between">
                <span class="text-gray-500 dark:text-gray-400">Helyszín</span>
                <span class="text-right font-medium text-gray-900 dark:text-gray-100">{{ addressDisplay }}</span>
              </div>
              <div v-if="estate.is_new_building" class="flex justify-between">
                <span class="text-gray-500 dark:text-gray-400">Újépítésű</span>
                <span class="font-medium text-emerald-600">Igen</span>
              </div>
            </div>
          </div>

          <!-- Boost card -->
          <div class="rounded-xl border border-violet-200 bg-violet-50 p-5 dark:border-violet-700 dark:bg-violet-900/20">
            <h3 class="flex items-center gap-2 text-sm font-semibold text-violet-800 dark:text-violet-200">
              <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
              </svg>
              Kiemelés
            </h3>

            <template v-if="activeBoost">
              <div class="mt-3 space-y-2">
                <div class="flex items-center justify-between">
                  <span class="text-xs text-violet-600 dark:text-violet-400">Státusz</span>
                  <span
                    class="rounded-full px-2 py-0.5 text-xs font-medium"
                    :class="{
                      'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400': activeBoost.status === 'active',
                      'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400': activeBoost.status === 'paused',
                      'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400': activeBoost.status === 'scheduled',
                    }"
                  >
                    {{ activeBoost.status === 'active' ? 'Aktív' : activeBoost.status === 'paused' ? 'Szüneteltetve' : 'Időzítve' }}
                  </span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-xs text-violet-600 dark:text-violet-400">Napi licit</span>
                  <span class="text-lg font-bold text-violet-800 dark:text-violet-200">{{ activeBoost.daily_bid }} kredit</span>
                </div>
                <div v-if="activeBoost.status === 'scheduled'" class="flex items-center justify-between">
                  <span class="text-xs text-violet-600 dark:text-violet-400">Indulás</span>
                  <span class="text-xs font-medium text-violet-800 dark:text-violet-200">{{ formatDate(activeBoost.starts_at) }}</span>
                </div>
                <div v-if="activeBoost.ends_at" class="flex items-center justify-between">
                  <span class="text-xs text-violet-600 dark:text-violet-400">Lejárat</span>
                  <span class="text-xs font-medium text-violet-800 dark:text-violet-200">{{ formatDate(activeBoost.ends_at) }}</span>
                </div>
              </div>

              <!-- Current position -->
              <div v-if="loadingCurrentPosition" class="mt-3 text-center text-xs text-violet-500">Pozíció számítás...</div>
              <div v-else-if="currentPosition" class="mt-3 rounded-lg bg-violet-100 p-3 dark:bg-violet-800/30">
                <div class="flex items-center gap-2">
                  <div class="flex h-8 w-8 items-center justify-center rounded-full bg-violet-600 text-sm font-bold text-white">
                    {{ currentPosition.position }}
                  </div>
                  <div>
                    <p class="text-sm font-semibold text-violet-800 dark:text-violet-200">{{ currentPosition.position }}. hely</p>
                    <p class="text-xs text-violet-600 dark:text-violet-400">{{ currentPosition.page }}. oldal</p>
                  </div>
                </div>

                <!-- Suggested upgrades -->
                <div v-if="currentPosition.suggested_positions.length" class="mt-3 space-y-1.5 border-t border-violet-200 pt-3 dark:border-violet-700">
                  <p class="text-xs font-medium text-violet-700 dark:text-violet-300">Pozíció javítása:</p>
                  <button
                    v-for="sp in currentPosition.suggested_positions"
                    :key="sp.position"
                    :disabled="updatingBid || sp.bid_needed > creditBalance"
                    class="flex w-full items-center justify-between rounded-lg bg-violet-600 px-3 py-2 text-left text-sm font-medium text-white hover:bg-violet-700 disabled:opacity-50"
                    @click="updateBoostBid(sp.bid_needed)"
                  >
                    <span>{{ sp.position }}. helyre</span>
                    <span class="rounded-full bg-white/20 px-2 py-0.5 text-xs">{{ sp.bid_needed }} kredit/nap</span>
                  </button>
                </div>
              </div>

              <div class="mt-3 flex gap-2">
                <button
                  v-if="activeBoost.status === 'active'"
                  class="flex-1 rounded-lg bg-yellow-500 px-3 py-1.5 text-xs font-medium text-white hover:bg-yellow-600"
                  @click="pauseBoost"
                >
                  Szünet
                </button>
                <button
                  v-if="activeBoost.status === 'paused'"
                  class="flex-1 rounded-lg bg-emerald-500 px-3 py-1.5 text-xs font-medium text-white hover:bg-emerald-600"
                  @click="resumeBoost"
                >
                  Folytatás
                </button>
                <button
                  class="flex-1 rounded-lg bg-red-500 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-600"
                  @click="stopBoost"
                >
                  Leállítás
                </button>
              </div>
            </template>

            <template v-else>
              <p class="mt-2 text-xs text-violet-600 dark:text-violet-400">
                Emeld ki az ingatlanodat, hogy előrébb kerüljön a listában!
              </p>
              <button
                class="mt-3 w-full rounded-lg bg-violet-600 px-4 py-2 text-sm font-medium text-white hover:bg-violet-700"
                @click="openBoostModal"
              >
                Kiemelés indítása
              </button>
              <p class="mt-2 text-center text-xs text-violet-500 dark:text-violet-400">
                Egyenleg: {{ creditBalance }} kredit
              </p>
            </template>
          </div>
        </div>
      </div>

      <!-- Photo lightbox -->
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
            v-if="lightboxOpen"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4"
            @click.self="lightboxOpen = false"
            @keydown.left="lightboxIndex = Math.max(0, lightboxIndex - 1)"
            @keydown.right="lightboxIndex = Math.min(estate.photos.length - 1, lightboxIndex + 1)"
            @keydown.escape="lightboxOpen = false"
            tabindex="0"
          >
            <img
              :src="photoUrl(estate.photos[lightboxIndex])"
              :alt="estate.photos[lightboxIndex].name"
              class="max-h-[85vh] max-w-[90vw] rounded-lg object-contain"
            >
            <!-- Nav -->
            <button
              v-if="lightboxIndex > 0"
              class="absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-black/50 p-3 text-white hover:bg-black/70"
              @click="lightboxIndex--"
            >
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
            </button>
            <button
              v-if="lightboxIndex < estate.photos.length - 1"
              class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-black/50 p-3 text-white hover:bg-black/70"
              @click="lightboxIndex++"
            >
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </button>
            <!-- Close -->
            <button
              class="absolute right-4 top-4 rounded-full bg-black/50 p-2 text-white hover:bg-black/70"
              @click="lightboxOpen = false"
            >
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
            <!-- Counter -->
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-black/50 px-3 py-1 text-sm text-white">
              {{ lightboxIndex + 1 }} / {{ estate.photos.length }}
            </div>
          </div>
        </Transition>
      </Teleport>

      <!-- Boost modal -->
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
            v-if="showBoostModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
            @click.self="showBoostModal = false"
          >
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-800">
              <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Kiemelés indítása</h3>
              <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ estate.name }}</p>

              <div class="mt-4 space-y-4">
                <div>
                  <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Napi licit (kredit)</label>
                  <input
                    v-model.number="boostBid"
                    type="number"
                    min="1"
                    class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
                  >
                  <p class="mt-1 text-xs text-gray-400">
                    Egyenleg: {{ creditBalance }} kredit · Becsült futamidő: ~{{ boostBid > 0 ? Math.floor(creditBalance / boostBid) : '∞' }} nap
                  </p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                  <div>
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Indulás</label>
                    <input
                      v-model="boostStartsAt"
                      type="date"
                      :min="todayStr"
                      class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
                    >
                    <p class="mt-1 text-xs text-gray-400">{{ boostStartsAt ? '' : 'Azonnal indul' }}</p>
                  </div>
                  <div>
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Lejárat</label>
                    <input
                      v-model="boostEndsAt"
                      type="date"
                      :min="boostStartsAt || todayStr"
                      class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
                    >
                    <p class="mt-1 text-xs text-gray-400">{{ boostEndsAt ? '' : 'Nincs lejárat' }}</p>
                  </div>
                </div>
              </div>

              <!-- Position preview -->
              <div class="mt-4 rounded-lg border border-violet-200 bg-violet-50 p-4 dark:border-violet-700 dark:bg-violet-900/20">
                <div v-if="loadingPosition" class="text-center text-xs text-violet-500">Pozíció számítás...</div>
                <template v-else-if="positionPreview">
                  <div class="flex items-center gap-2">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-violet-600 text-lg font-bold text-white">
                      {{ positionPreview.position }}
                    </div>
                    <div>
                      <p class="text-sm font-semibold text-violet-800 dark:text-violet-200">
                        {{ positionPreview.position }}. hely
                        <span v-if="positionPreview.position !== positionPreview.worst_position" class="font-normal text-violet-500">
                          (legrosszabb: {{ positionPreview.worst_position }}.)
                        </span>
                      </p>
                      <p class="text-xs text-violet-600 dark:text-violet-400">
                        {{ positionPreview.page }}. oldal · {{ positionPreview.position }}. hely
                      </p>
                    </div>
                  </div>
                  <div v-if="positionPreview.top_bids.length" class="mt-3 border-t border-violet-200 pt-3 dark:border-violet-700">
                    <p class="text-xs text-violet-500 dark:text-violet-400">Jelenlegi top licitek:</p>
                    <div class="mt-1 flex flex-wrap gap-1.5">
                      <span
                        v-for="(bid, i) in positionPreview.top_bids"
                        :key="i"
                        class="rounded-full px-2 py-0.5 text-xs font-medium"
                        :class="bid <= boostBid ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400'"
                      >
                        {{ bid }}
                      </span>
                    </div>
                  </div>
                </template>
              </div>

              <div class="mt-5 flex justify-end gap-2">
                <button
                  class="rounded-lg px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                  @click="showBoostModal = false"
                >
                  Mégse
                </button>
                <button
                  :disabled="creatingBoost || boostBid < 1 || boostBid > creditBalance"
                  class="rounded-lg bg-violet-600 px-4 py-2 text-sm font-medium text-white hover:bg-violet-700 disabled:opacity-50"
                  @click="createBoost"
                >
                  {{ creatingBoost ? 'Folyamatban...' : 'Kiemelés indítása' }}
                </button>
              </div>
            </div>
          </div>
        </Transition>
      </Teleport>
    </template>
  </div>
</template>
