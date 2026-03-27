<script setup lang="ts">
interface Estate {
  id: number
  name: string
  slug: string
  price: number
  currency: string
  listing_type: 'sale' | 'rent'
  status: string
  views: number
  photos: { id: string; url: string; name: string; order: number }[]
  address_data?: { zip?: string; street?: string; house_number?: string; display_mode?: string; coordinates?: { lat: number; lng: number } | null } | null
  created_at: string
  category?: { id: number; name: string }
  subcategory?: { id: number; name: string }
  location?: { id: number; name: string }
  user?: { id: number; first_name: string; last_name: string; email: string; profile_picture_id?: number; profile_picture?: { url: string } }
  active_boost?: { id: number; daily_bid: number; starts_at: string; status: string } | null
}

interface PaginatedResponse {
  data: Estate[]
  current_page: number
  last_page: number
  per_page: number
  total: number
}

interface StatusCounts {
  all: number
  draft: number
  pending_review: number
  approved: number
  rejected: number
  archived: number
}

const { api } = useApi()
const config = useRuntimeConfig()
const storageBaseUrl = config.public.storageBaseUrl as string

const estates = ref<Estate[]>([])
const counts = ref<StatusCounts>({ all: 0, draft: 0, pending_review: 0, approved: 0, rejected: 0, archived: 0 })
const loading = ref(true)
const page = ref(1)
const lastPage = ref(1)
const total = ref(0)

const activeTab = ref('all')
const search = ref('')
const mineOnly = ref(false)
const sortField = ref('created_at')
const sortDir = ref<'asc' | 'desc'>('desc')
const viewMode = ref<'table' | 'map'>('table')

// Map
const mapContainer = ref<HTMLDivElement | null>(null)
let leafletMap: any = null
let leafletMarkers: any[] = []
let leafletL: any = null

const estatesWithCoords = computed(() => {
  return estates.value.filter(e => e.address_data?.coordinates?.lat && e.address_data?.coordinates?.lng)
})

async function initMap() {
  if (!mapContainer.value) return
  if (!leafletL) {
    leafletL = (await import('leaflet')).default
    await import('leaflet/dist/leaflet.css')
  }

  if (leafletMap) {
    leafletMap.remove()
    leafletMap = null
  }

  leafletMap = leafletL.map(mapContainer.value, { scrollWheelZoom: true }).setView([47.5, 19.04], 7)
  leafletL.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap',
  }).addTo(leafletMap)

  updateMarkers()
}

function updateMarkers() {
  if (!leafletMap || !leafletL) return

  leafletMarkers.forEach(m => m.remove())
  leafletMarkers = []

  const bounds: [number, number][] = []

  for (const estate of estatesWithCoords.value) {
    const coords = estate.address_data!.coordinates!
    const lat = coords.lat
    const lng = coords.lng
    bounds.push([lat, lng])

    const statusColor: Record<string, string> = {
      approved: '#10b981',
      draft: '#6b7280',
      pending_review: '#f59e0b',
      rejected: '#ef4444',
      archived: '#9ca3af',
    }
    const color = statusColor[estate.status] || '#6b7280'

    const icon = leafletL.divIcon({
      className: '',
      html: `<div style="background:${color};color:white;font-size:11px;font-weight:600;padding:4px 8px;border-radius:8px;white-space:nowrap;box-shadow:0 2px 6px rgba(0,0,0,.25);border:2px solid white;cursor:pointer;">${formatPrice(estate.price, estate.currency)}</div>`,
      iconAnchor: [40, 20],
    })

    const marker = leafletL.marker([lat, lng], { icon }).addTo(leafletMap)

    const photoHtml = photoUrl(estate)
      ? `<img src="${photoUrl(estate)}" style="width:100%;height:80px;object-fit:cover;border-radius:6px 6px 0 0;" />`
      : ''

    const badge = statusBadge[estate.status]
    const popupHtml = `
      <div style="width:220px;font-family:system-ui,sans-serif;">
        ${photoHtml}
        <div style="padding:8px 10px;">
          <div style="font-size:13px;font-weight:600;color:#111;margin-bottom:4px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${estate.name}</div>
          <div style="font-size:12px;color:#6b7280;margin-bottom:4px;">${estate.location?.name || ''}</div>
          <div style="font-size:14px;font-weight:700;color:#111;">${formatPrice(estate.price, estate.currency)}</div>
          <a href="/estates/${estate.id}" style="display:inline-block;margin-top:6px;font-size:11px;color:#2563eb;text-decoration:none;">Megtekintés &rarr;</a>
        </div>
      </div>
    `
    marker.bindPopup(popupHtml, { maxWidth: 240, minWidth: 220, closeButton: true })
    leafletMarkers.push(marker)
  }

  if (bounds.length > 1) {
    leafletMap.fitBounds(bounds, { padding: [40, 40] })
  } else if (bounds.length === 1) {
    leafletMap.setView(bounds[0], 14)
  }
}

async function switchToMap() {
  viewMode.value = 'map'
  await nextTick()
  await initMap()
}

function switchToTable() {
  viewMode.value = 'table'
}

watch(estates, () => {
  if (viewMode.value === 'map' && leafletMap) {
    nextTick(updateMarkers)
  }
})

const tabs = [
  { key: 'all', label: 'Összes' },
  { key: 'draft', label: 'Piszkozat' },
  { key: 'approved', label: 'Aktív' },
  { key: 'pending_review', label: 'Elbírálás alatt' },
  { key: 'rejected', label: 'Elutasított' },
  { key: 'archived', label: 'Archivált' },
]

const statusBadge: Record<string, { label: string; class: string }> = {
  draft: { label: 'Piszkozat', class: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300' },
  pending_review: { label: 'Elbírálás alatt', class: 'bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-300' },
  approved: { label: 'Aktív', class: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-300' },
  rejected: { label: 'Elutasított', class: 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300' },
  archived: { label: 'Archivált', class: 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400' },
}

function photoUrl(estate: Estate): string {
  if (!estate.photos?.length) return ''
  const url = estate.photos[0].url
  if (url.startsWith('http')) return url
  return storageBaseUrl + url
}

function formatPrice(price: number, currency: string): string {
  if (currency === 'EUR') {
    return new Intl.NumberFormat('hu-HU', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 }).format(price)
  }
  return new Intl.NumberFormat('hu-HU', { maximumFractionDigits: 0 }).format(price) + ' Ft'
}

function formatDate(dateStr: string): string {
  return new Date(dateStr).toLocaleDateString('hu-HU', { year: 'numeric', month: 'short', day: 'numeric' })
}

function daysRunning(startDate: string): number {
  const start = new Date(startDate)
  const now = new Date()
  return Math.max(1, Math.ceil((now.getTime() - start.getTime()) / (1000 * 60 * 60 * 24)))
}

let searchTimeout: ReturnType<typeof setTimeout>
function onSearchInput() {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    page.value = 1
    fetchEstates()
  }, 400)
}

async function fetchEstates() {
  loading.value = true
  try {
    const params: Record<string, string | number> = {
      page: page.value,
      sort: sortField.value,
      dir: sortDir.value,
    }
    if (activeTab.value !== 'all') params.status = activeTab.value
    if (search.value) params.search = search.value
    if (mineOnly.value) params.mine = 1

    const res = await api<PaginatedResponse>('/private/v1/partner/estate', { query: params })
    estates.value = res.data
    lastPage.value = res.last_page
    total.value = res.total
  } catch (e) {
    console.error('Estate fetch error:', e)
  } finally {
    loading.value = false
  }
}

async function fetchCounts() {
  try {
    counts.value = await api<StatusCounts>('/private/v1/partner/estate/counts')
  } catch (e) {
    console.error('Counts fetch error:', e)
  }
}

function switchTab(key: string) {
  activeTab.value = key
  page.value = 1
  fetchEstates()
}

function toggleSort(field: string) {
  if (sortField.value === field) {
    sortDir.value = sortDir.value === 'asc' ? 'desc' : 'asc'
  } else {
    sortField.value = field
    sortDir.value = field === 'price' ? 'asc' : 'desc'
  }
  page.value = 1
  fetchEstates()
}

function goToPage(p: number) {
  if (p < 1 || p > lastPage.value) return
  page.value = p
  fetchEstates()
}

onMounted(async () => {
  await Promise.all([fetchEstates(), fetchCounts()])
})
</script>

<template>
  <div>
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Ingatlanok</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Az iroda összes ingatlanja</p>
      </div>
      <NuxtLink
        to="/estates/new"
        class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-emerald-700"
      >
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Új ingatlan
      </NuxtLink>
    </div>

    <!-- Status tabs -->
    <div class="mt-6 flex gap-1 overflow-x-auto rounded-lg border border-gray-200 bg-gray-50 p-1 dark:border-gray-700 dark:bg-gray-800">
      <button
        v-for="tab in tabs"
        :key="tab.key"
        class="whitespace-nowrap rounded-md px-3 py-2 text-sm font-medium transition-colors"
        :class="activeTab === tab.key ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-700 dark:text-gray-100' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
        @click="switchTab(tab.key)"
      >
        {{ tab.label }}
        <span
          class="ml-1.5 inline-flex items-center rounded-full px-2 py-0.5 text-xs"
          :class="activeTab === tab.key ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-300' : 'bg-gray-200 text-gray-600 dark:bg-gray-600 dark:text-gray-300'"
        >
          {{ counts[tab.key as keyof StatusCounts] ?? 0 }}
        </span>
      </button>
    </div>

    <!-- Filters -->
    <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
      <div class="relative flex-1">
        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input
          v-model="search"
          type="text"
          placeholder="Keresés név alapján..."
          class="w-full rounded-lg border border-gray-300 py-2 pl-10 pr-4 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 dark:placeholder-gray-400"
          @input="onSearchInput"
        >
      </div>
      <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
        <input
          v-model="mineOnly"
          type="checkbox"
          class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
          @change="page = 1; fetchEstates()"
        >
        Csak a sajátjaim
      </label>
      <!-- View toggle -->
      <div class="flex rounded-lg border border-gray-200 bg-gray-50 p-0.5 dark:border-gray-600 dark:bg-gray-700">
        <button
          class="rounded-md px-3 py-1.5 text-sm font-medium transition-colors"
          :class="viewMode === 'table' ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-600 dark:text-gray-100' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400'"
          @click="switchToTable"
        >
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
          </svg>
        </button>
        <button
          class="rounded-md px-3 py-1.5 text-sm font-medium transition-colors"
          :class="viewMode === 'map' ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-600 dark:text-gray-100' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400'"
          @click="switchToMap"
        >
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Map view -->
    <div v-if="viewMode === 'map'" class="mt-4 overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
      <div v-if="loading" class="flex items-center justify-center py-20">
        <svg class="h-8 w-8 animate-spin text-emerald-600" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
        </svg>
      </div>
      <template v-else>
        <div class="relative">
          <div ref="mapContainer" class="h-[600px] w-full" />
          <div v-if="!estatesWithCoords.length" class="absolute inset-0 flex items-center justify-center bg-white/80 dark:bg-gray-800/80">
          <p class="text-sm text-gray-500 dark:text-gray-400">Nincs geocódolt ingatlan a szűrésben.</p>
          </div>
        </div>
        <div class="border-t border-gray-200 px-4 py-2.5 dark:border-gray-700">
          <p class="text-xs text-gray-500 dark:text-gray-400">
            {{ estatesWithCoords.length }} / {{ estates.length }} ingatlan megjelenítve a térképen
          </p>
        </div>
      </template>
    </div>

    <!-- Table view -->
    <div v-else class="mt-4 overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
      <!-- Loading -->
      <div v-if="loading" class="flex items-center justify-center py-20">
        <svg class="h-8 w-8 animate-spin text-emerald-600" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
        </svg>
      </div>

      <!-- Empty state -->
      <div v-else-if="!estates.length" class="py-20 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
        </svg>
        <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Nincs megjeleníthető ingatlan.</p>
        <NuxtLink
          to="/estates/new"
          class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-emerald-600 hover:text-emerald-700"
        >
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Új ingatlan létrehozása
        </NuxtLink>
      </div>

      <!-- Table content -->
      <table v-else class="w-full">
        <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800/50">
          <tr>
            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Ingatlan</th>
            <th
              class="hidden cursor-pointer px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 md:table-cell"
              @click="toggleSort('price')"
            >
              Ár
              <span v-if="sortField === 'price'" class="ml-1">{{ sortDir === 'asc' ? '↑' : '↓' }}</span>
            </th>
            <th class="hidden px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400 lg:table-cell">Státusz</th>
            <th class="hidden px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400 lg:table-cell">Referens</th>
            <th
              class="hidden cursor-pointer px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 sm:table-cell"
              @click="toggleSort('created_at')"
            >
              Létrehozva
              <span v-if="sortField === 'created_at'" class="ml-1">{{ sortDir === 'asc' ? '↑' : '↓' }}</span>
            </th>
            <th class="hidden px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400 sm:table-cell">Megtek.</th>
            <th class="px-4 py-3" />
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
          <tr
            v-for="estate in estates"
            :key="estate.id"
            class="hover:bg-gray-50 dark:hover:bg-gray-700/50"
          >
            <!-- Estate info -->
            <td class="px-4 py-3">
              <div class="flex items-center gap-3">
                <div class="h-12 w-16 shrink-0 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-700">
                  <img
                    v-if="photoUrl(estate)"
                    :src="photoUrl(estate)"
                    :alt="estate.name"
                    class="h-full w-full object-cover"
                  >
                  <div v-else class="flex h-full w-full items-center justify-center">
                    <svg class="h-5 w-5 text-gray-300 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                  </div>
                </div>
                <div class="min-w-0">
                  <NuxtLink
                    :to="`/estates/${estate.id}`"
                    class="block truncate text-sm font-medium text-gray-900 hover:text-emerald-600 dark:text-gray-100"
                  >
                    {{ estate.name }}
                  </NuxtLink>
                  <div class="mt-0.5 flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                    <span v-if="estate.location">{{ estate.location.name }}</span>
                    <span v-if="estate.category" class="text-gray-300 dark:text-gray-600">·</span>
                    <span v-if="estate.category">{{ estate.category.name }}</span>
                  </div>
                  <!-- Mobile badges -->
                  <div class="mt-1 flex items-center gap-2 lg:hidden">
                    <span
                      class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium"
                      :class="statusBadge[estate.status]?.class || 'bg-gray-100 text-gray-700'"
                    >
                      {{ statusBadge[estate.status]?.label || estate.status }}
                    </span>
                    <span v-if="estate.active_boost" class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">
                      {{ estate.active_boost.daily_bid }} kr/nap · {{ daysRunning(estate.active_boost.starts_at) }} napja
                    </span>
                    <span class="text-xs text-gray-400 md:hidden">{{ formatPrice(estate.price, estate.currency) }}</span>
                  </div>
                </div>
              </div>
            </td>

            <!-- Price -->
            <td class="hidden whitespace-nowrap px-4 py-3 text-sm text-gray-900 dark:text-gray-100 md:table-cell">
              {{ formatPrice(estate.price, estate.currency) }}
              <div class="text-xs text-gray-400">{{ estate.listing_type === 'rent' ? 'bérleti díj' : 'eladó' }}</div>
            </td>

            <!-- Status -->
            <td class="hidden px-4 py-3 lg:table-cell">
              <span
                class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium"
                :class="statusBadge[estate.status]?.class || 'bg-gray-100 text-gray-700'"
              >
                {{ statusBadge[estate.status]?.label || estate.status }}
              </span>
              <span v-if="estate.active_boost" class="mt-1 flex items-center gap-1 text-xs text-amber-600 dark:text-amber-400">
                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" /></svg>
                {{ estate.active_boost.daily_bid }} kr/nap · {{ daysRunning(estate.active_boost.starts_at) }} napja
              </span>
            </td>

            <!-- Agent -->
            <td class="hidden whitespace-nowrap px-4 py-3 text-sm text-gray-500 dark:text-gray-400 lg:table-cell">
              <div v-if="estate.user" class="flex items-center gap-2">
                <img
                  v-if="estate.user.profile_picture?.url"
                  :src="estate.user.profile_picture.url"
                  :alt="`${estate.user.last_name} ${estate.user.first_name}`"
                  class="h-7 w-7 shrink-0 rounded-full object-cover"
                >
                <div
                  v-else
                  class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-700 dark:bg-emerald-900 dark:text-emerald-300"
                >
                  {{ estate.user.last_name?.[0] || '' }}{{ estate.user.first_name?.[0] || '' }}
                </div>
                <span>{{ estate.user.last_name }} {{ estate.user.first_name }}</span>
              </div>
              <span v-else>-</span>
            </td>

            <!-- Date -->
            <td class="hidden whitespace-nowrap px-4 py-3 text-sm text-gray-500 dark:text-gray-400 sm:table-cell">
              {{ formatDate(estate.created_at) }}
            </td>

            <!-- Views -->
            <td class="hidden whitespace-nowrap px-4 py-3 text-right text-sm text-gray-500 dark:text-gray-400 sm:table-cell">
              {{ estate.views ?? 0 }}
            </td>

            <!-- Actions -->
            <td class="px-2 py-3 text-right">
              <NuxtLink
                :to="`/estates/${estate.id}`"
                class="inline-flex rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-emerald-600 dark:hover:bg-gray-700"
                title="Megtekintés"
              >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </NuxtLink>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Pagination -->
      <div v-if="lastPage > 1" class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 dark:border-gray-700 dark:bg-gray-800">
        <div class="text-sm text-gray-500 dark:text-gray-400">
          {{ total }} ingatlan összesen
        </div>
        <div class="flex gap-1">
          <button
            :disabled="page <= 1"
            class="rounded-md border border-gray-300 px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-50 disabled:opacity-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="goToPage(page - 1)"
          >
            Előző
          </button>
          <template v-for="p in lastPage" :key="p">
            <button
              v-if="p === 1 || p === lastPage || (p >= page - 1 && p <= page + 1)"
              class="rounded-md border px-3 py-1.5 text-sm"
              :class="p === page ? 'border-emerald-500 bg-emerald-50 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300' : 'border-gray-300 text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700'"
              @click="goToPage(p)"
            >
              {{ p }}
            </button>
            <span
              v-else-if="p === 2 || p === lastPage - 1"
              class="px-1 py-1.5 text-sm text-gray-400"
            >...</span>
          </template>
          <button
            :disabled="page >= lastPage"
            class="rounded-md border border-gray-300 px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-50 disabled:opacity-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="goToPage(page + 1)"
          >
            Következő
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
