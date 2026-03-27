<template>
  <div>
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Mentett keresések</h1>
        <p class="mt-1 text-sm text-gray-500">Mentett szűrők és AI keresések visszanézéshez</p>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex justify-center py-16">
      <svg class="h-10 w-10 animate-spin text-gray-400" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
      </svg>
    </div>

    <!-- Empty state -->
    <div v-else-if="searches.length === 0">
      <div class="flex min-h-[300px] flex-col items-center justify-center rounded-2xl bg-gray-50 p-8 text-center">
        <div class="mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-white shadow-sm">
          <svg class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="1.5"
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
            />
          </svg>
        </div>
        <h2 class="mb-2 text-xl font-bold text-gray-900">Még nincs mentett keresésed</h2>
        <p class="mb-6 max-w-md text-gray-600">
          Mentsd el a keresési feltételeidet vagy AI keresési eredményeidet, hogy bármikor visszanézhessd őket.
        </p>
        <NuxtLink to="/ingatlanok">
          <InkiButton variant="primary">Keresés indítása</InkiButton>
        </NuxtLink>
      </div>
    </div>

    <!-- Searches list -->
    <div v-else class="space-y-3">
      <!-- Filter type searches -->
      <div v-if="filterSearches.length > 0">
        <h2 class="mb-3 text-sm font-semibold uppercase tracking-wider text-gray-500">Szűrő alapú keresések</h2>
        <div class="space-y-3">
          <div
            v-for="item in filterSearches"
            :key="item.id"
            class="overflow-hidden rounded-2xl border border-gray-200 bg-white transition-shadow hover:shadow-md"
          >
            <div class="flex items-center gap-4 p-4">
              <!-- Icon -->
              <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-blue-50">
                <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                  />
                </svg>
              </div>

              <!-- Info -->
              <div class="min-w-0 flex-1">
                <p class="truncate font-semibold text-gray-900">{{ item.name }}</p>
                <div class="mt-1 flex flex-wrap gap-1.5">
                  <span
                    v-for="chip in getFilterChips(item.filters)"
                    :key="chip"
                    class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs text-gray-600"
                  >
                    {{ chip }}
                  </span>
                </div>
                <p class="mt-1 text-xs text-gray-400">{{ formatDate(item.created_at) }}</p>
              </div>

              <!-- Actions -->
              <div class="flex flex-shrink-0 items-center gap-2">
                <!-- Notification toggle -->
                <button
                  :title="item.notifications_enabled ? 'Értesítések bekapcsolva' : 'Értesítések kikapcsolva'"
                  :class="[
                    'flex h-9 w-9 items-center justify-center rounded-lg transition-colors',
                    item.notifications_enabled
                      ? 'bg-green-100 text-green-600 hover:bg-green-200'
                      : 'bg-gray-100 text-gray-400 hover:bg-gray-200',
                  ]"
                  @click="toggleNotifications(item)"
                >
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                    />
                  </svg>
                </button>

                <!-- Run search -->
                <NuxtLink
                  :to="buildSearchURLFromFilters(item.filters)"
                  class="flex h-9 items-center gap-1.5 rounded-lg bg-primary px-3 text-sm font-medium text-white transition-colors hover:bg-primary/90"
                >
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M14 5l7 7m0 0l-7 7m7-7H3"
                    />
                  </svg>
                  Futtatás
                </NuxtLink>

                <!-- Delete -->
                <button
                  class="flex h-9 w-9 items-center justify-center rounded-lg text-gray-400 transition-colors hover:bg-red-50 hover:text-red-500"
                  @click="deleteSearch(item.id)"
                >
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                    />
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- AI type searches -->
      <div v-if="aiSearches.length > 0" :class="filterSearches.length > 0 ? 'mt-6' : ''">
        <h2 class="mb-3 text-sm font-semibold uppercase tracking-wider text-gray-500">AI keresések</h2>
        <div class="space-y-3">
          <div
            v-for="item in aiSearches"
            :key="item.id"
            class="overflow-hidden rounded-2xl border border-violet-100 bg-white transition-shadow hover:shadow-md"
          >
            <!-- AI header row -->
            <div class="flex items-start gap-4 p-4">
              <!-- Icon -->
              <div class="mt-0.5 flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-violet-100">
                <svg class="h-5 w-5 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
                  />
                </svg>
              </div>

              <!-- Info -->
              <div class="min-w-0 flex-1">
                <p class="truncate font-semibold text-gray-900">{{ item.name }}</p>
                <p v-if="item.ai_query" class="mt-0.5 line-clamp-1 text-sm text-gray-500 italic">
                  "{{ item.ai_query }}"
                </p>
                <p v-if="item.ai_message" class="mt-1 line-clamp-2 text-sm text-gray-600">{{ item.ai_message }}</p>
                <p class="mt-1 text-xs text-gray-400">{{ formatDate(item.created_at) }}</p>
              </div>

              <!-- Actions -->
              <div class="flex flex-shrink-0 items-center gap-2">
                <NuxtLink
                  v-if="item.filters"
                  :to="buildSearchURLFromFilters(item.filters)"
                  class="flex h-9 items-center gap-1.5 rounded-lg bg-violet-600 px-3 text-sm font-medium text-white transition-colors hover:bg-violet-700"
                >
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M14 5l7 7m0 0l-7 7m7-7H3"
                    />
                  </svg>
                  Találatok
                </NuxtLink>
                <button
                  class="flex h-9 w-9 items-center justify-center rounded-lg text-gray-400 transition-colors hover:bg-red-50 hover:text-red-500"
                  @click="deleteSearch(item.id)"
                >
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                    />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Property snapshot thumbnails -->
            <div
              v-if="item.properties_snapshot?.length"
              class="flex gap-2 overflow-x-auto border-t border-gray-100 px-4 py-3"
            >
              <NuxtLink
                v-for="prop in item.properties_snapshot.slice(0, 4)"
                :key="(prop as any).id"
                :to="`/ingatlan/${(prop as any).slug || (prop as any).id}`"
                target="_blank"
                class="group flex-shrink-0"
              >
                <img
                  v-if="getFirstPhoto(prop)"
                  :src="getFirstPhoto(prop)!"
                  :alt="(prop as any).name"
                  class="h-16 w-24 rounded-lg object-cover opacity-90 transition-opacity group-hover:opacity-100"
                />
              </NuxtLink>
              <div
                v-if="(item.properties_snapshot?.length ?? 0) > 4"
                class="flex h-16 w-16 flex-shrink-0 items-center justify-center rounded-lg bg-gray-100 text-xs font-medium text-gray-500"
              >
                +{{ (item.properties_snapshot?.length ?? 0) - 4 }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { usePropertySearch } from '~/composables/usePropertySearch'
import { useToast } from '~/composables/useToast'

definePageMeta({ layout: 'dashboard' })

const { buildSearchURL } = usePropertySearch()
const toast = useToast()

interface SavedSearch {
  id: number
  type: 'filter' | 'ai'
  name: string
  filters: Record<string, unknown> | null
  ai_query: string | null
  ai_message: string | null
  properties_snapshot: unknown[] | null
  notifications_enabled: boolean
  created_at: string
}

const loading = ref(true)
const searches = ref<SavedSearch[]>([])

const filterSearches = computed(() => searches.value.filter((s) => s.type === 'filter'))
const aiSearches = computed(() => searches.value.filter((s) => s.type === 'ai'))

const fetchSearches = async () => {
  loading.value = true
  try {
    const data = await $fetch<{ data: SavedSearch[] }>('/api/saved-searches')
    searches.value = data.data || []
  } catch {
    toast.error('Nem sikerült betölteni a mentett kereséseket.')
  } finally {
    loading.value = false
  }
}

const deleteSearch = async (id: number) => {
  try {
    await $fetch(`/api/saved-searches/${id}`, { method: 'DELETE' })
    searches.value = searches.value.filter((s) => s.id !== id)
    toast.success('Keresés törölve.')
  } catch {
    toast.error('Nem sikerült törölni.')
  }
}

const toggleNotifications = async (item: SavedSearch) => {
  try {
    const data = await $fetch<{ notifications_enabled: boolean }>(`/api/saved-searches/${item.id}/notifications`, {
      method: 'PUT',
    })
    item.notifications_enabled = data.notifications_enabled
    toast.success(data.notifications_enabled ? 'Értesítések bekapcsolva.' : 'Értesítések kikapcsolva.')
  } catch {
    toast.error('Nem sikerült módosítani.')
  }
}

const buildSearchURLFromFilters = (filters: Record<string, unknown> | null): string => {
  if (!filters) return '/ingatlanok'
  return buildSearchURL({
    listing_type: filters.listing_type as string | undefined,
    category_slug: filters.category_slug as string | undefined,
    location_slugs: filters.location_slugs as string[] | undefined,
    price_min: filters.price_min as number | undefined,
    price_max: filters.price_max as number | undefined,
    area_min: filters.area_min as number | undefined,
    area_max: filters.area_max as number | undefined,
    bedrooms: filters.bedrooms as number | undefined,
    bathrooms: filters.bathrooms as number | undefined,
    is_new_building: filters.is_new_building ? '1' : undefined,
  })
}

const getFilterChips = (filters: Record<string, unknown> | null): string[] => {
  if (!filters) return []
  const chips: string[] = []
  const listingLabels: Record<string, string> = { sale: 'Eladó', rent: 'Kiadó' }
  const categoryLabels: Record<string, string> = {
    lakas: 'Lakás',
    haz: 'Ház',
    telek: 'Telek',
    garzo: 'Garzon',
    iroda: 'Iroda',
    uzlethelyiseg: 'Üzlethelyiség',
    nyaralo: 'Nyaraló',
    garazs: 'Garázs',
  }
  if (filters.listing_type) chips.push(listingLabels[filters.listing_type as string] || String(filters.listing_type))
  if (filters.category_slug)
    chips.push(categoryLabels[filters.category_slug as string] || String(filters.category_slug))
  if (Array.isArray(filters.location_slugs)) {
    chips.push(
      ...(filters.location_slugs as string[]).map((s) => s.charAt(0).toUpperCase() + s.slice(1).replace(/-/g, ' '))
    )
  }
  if (filters.price_max) {
    const p = Number(filters.price_max)
    chips.push(
      filters.listing_type === 'rent' ? `Max ${Math.round(p / 1000)}E Ft/hó` : `Max ${Math.round(p / 1000000)}M Ft`
    )
  }
  if (filters.bedrooms) chips.push(`Min. ${filters.bedrooms} szoba`)
  if (filters.area_min) chips.push(`Min. ${filters.area_min} m²`)
  return chips
}

const getFirstPhoto = (property: unknown): string | null => {
  const p = property as Record<string, unknown>
  if (Array.isArray(p.photos) && p.photos.length > 0) {
    const sorted = [...p.photos].sort((a: unknown, b: unknown) => {
      return ((a as Record<string, number>).order || 0) - ((b as Record<string, number>).order || 0)
    })
    return (sorted[0] as Record<string, string>).url || null
  }
  return null
}

const formatDate = (dateStr: string): string => {
  return new Date(dateStr).toLocaleDateString('hu-HU', { year: 'numeric', month: 'long', day: 'numeric' })
}

onMounted(fetchSearches)
</script>
