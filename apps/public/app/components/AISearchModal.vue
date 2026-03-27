<template>
  <Teleport to="body">
    <!-- Backdrop -->
    <Transition name="ai-backdrop">
      <div v-if="modelValue" class="fixed inset-0 z-[100] bg-black/40 backdrop-blur-sm" @click="close" />
    </Transition>

    <!-- Drawer -->
    <Transition name="ai-drawer">
      <div
        v-if="modelValue"
        class="fixed inset-y-0 right-0 z-[101] flex w-full flex-col bg-white shadow-2xl sm:max-w-xl"
        @click.stop
      >
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
          <div class="flex items-center gap-2.5">
            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-violet-100">
              <svg class="h-4 w-4 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
                />
              </svg>
            </div>
            <div>
              <h2 class="text-base font-semibold text-gray-900">AI Keresés</h2>
              <p class="text-xs text-gray-400">Írj le mit keresel természetes nyelven</p>
            </div>
          </div>
          <button
            class="rounded-lg p-1.5 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600"
            @click="close"
          >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Content -->
        <div ref="contentRef" class="flex-1 overflow-y-auto px-5 py-5">
          <!-- Welcome state -->
          <div v-if="!hasSearched && !isLoading" class="flex h-full flex-col items-center justify-center gap-6 py-12">
            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-50">
              <svg class="h-8 w-8 text-violet-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                  d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
                />
              </svg>
            </div>
            <div class="max-w-xs text-center">
              <p class="mb-4 text-sm text-gray-500">Például:</p>
              <div class="space-y-2">
                <button
                  v-for="example in examples"
                  :key="example"
                  class="block w-full rounded-xl border border-gray-200 px-4 py-2.5 text-left text-sm text-gray-700 transition-colors hover:border-violet-300 hover:bg-violet-50 hover:text-violet-700"
                  @click="useExample(example)"
                >
                  "{{ example }}"
                </button>
              </div>
            </div>
          </div>

          <!-- Loading state -->
          <div v-if="isLoading" class="flex h-full flex-col items-center justify-center gap-4 py-12">
            <div class="flex gap-1.5">
              <div class="h-2.5 w-2.5 animate-bounce rounded-full bg-violet-500 [animation-delay:-0.3s]" />
              <div class="h-2.5 w-2.5 animate-bounce rounded-full bg-violet-400 [animation-delay:-0.15s]" />
              <div class="h-2.5 w-2.5 animate-bounce rounded-full bg-violet-300" />
            </div>
            <p class="text-sm text-gray-400">Keresek...</p>
          </div>

          <!-- Results state -->
          <div v-if="hasSearched && !isLoading" class="space-y-5">
            <!-- Active filters chips (if any from previous context) -->
            <div v-if="activeFilterChips.length > 0" class="flex flex-wrap gap-1.5">
              <span
                v-for="chip in activeFilterChips"
                :key="chip"
                class="inline-flex items-center rounded-full bg-violet-100 px-2.5 py-1 text-xs font-medium text-violet-700"
              >
                {{ chip }}
              </span>
            </div>

            <!-- AI message bubble -->
            <div class="flex gap-3">
              <div class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full bg-violet-100">
                <svg class="h-3.5 w-3.5 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
                  />
                </svg>
              </div>
              <div
                :class="[
                  'rounded-2xl rounded-tl-sm px-4 py-3 text-sm',
                  result?.needsRefinement ? 'bg-amber-50 text-amber-900' : 'bg-gray-100 text-gray-800',
                ]"
              >
                {{ result?.message }}
              </div>
            </div>

            <!-- Property mini-cards (only when not needing refinement) -->
            <div v-if="!result?.needsRefinement && result?.properties?.length" class="grid grid-cols-2 gap-3">
              <NuxtLink
                v-for="property in result.properties"
                :key="(property as any).id"
                :to="`/ingatlan/${(property as any).slug || (property as any).id}`"
                target="_blank"
                class="group overflow-hidden rounded-xl border border-gray-200 bg-white transition-all hover:border-violet-300 hover:shadow-md"
              >
                <!-- Image -->
                <div class="relative aspect-[4/3] overflow-hidden bg-gray-100">
                  <img
                    v-if="getPropertyPhoto(property)"
                    :src="getPropertyPhoto(property)!"
                    :alt="(property as any).name"
                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                    loading="lazy"
                  />
                  <div v-else class="flex h-full items-center justify-center">
                    <svg class="h-8 w-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.5"
                        d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"
                      />
                    </svg>
                  </div>
                  <div
                    v-if="(property as any).listing_type"
                    :class="[
                      'absolute left-2 top-2 rounded-full px-2 py-0.5 text-xs font-semibold',
                      (property as any).listing_type === 'sale' ? 'bg-blue-600 text-white' : 'bg-green-600 text-white',
                    ]"
                  >
                    {{ (property as any).listing_type === 'sale' ? 'Eladó' : 'Kiadó' }}
                  </div>
                </div>

                <!-- Info -->
                <div class="p-3">
                  <div class="mb-0.5 text-sm font-bold text-gray-900">
                    {{ formatPrice((property as any).price, (property as any).listing_type) }}
                  </div>
                  <div class="mb-1.5 line-clamp-1 text-xs font-medium text-gray-700">
                    {{ (property as any).name }}
                  </div>
                  <div class="flex flex-wrap gap-x-2 gap-y-0.5 text-xs text-gray-500">
                    <span v-if="getPropertyArea(property)">{{ getPropertyArea(property) }} m²</span>
                    <span v-if="getPropertyRooms(property)">{{ getPropertyRooms(property) }} szoba</span>
                  </div>
                </div>
              </NuxtLink>
            </div>

            <!-- View all + Save buttons -->
            <div v-if="!result?.needsRefinement && result?.total && result.total > 0" class="flex gap-2">
              <NuxtLink
                :to="resultUrl"
                class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-violet-600 px-4 py-3 text-sm font-semibold text-white transition-colors hover:bg-violet-700"
                @click="close"
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                  />
                </svg>
                Összes {{ result.total }} találat
              </NuxtLink>

              <!-- Save button — only for logged-in users -->
              <button
                v-if="user"
                :disabled="isSaved"
                :class="[
                  'flex flex-shrink-0 items-center gap-1.5 rounded-xl px-3 py-3 text-sm font-semibold transition-colors',
                  isSaved
                    ? 'bg-green-100 text-green-700 cursor-default'
                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                ]"
                :title="isSaved ? 'Elmentve' : 'Keresés mentése'"
                @click="saveSearch"
              >
                <svg v-if="isSaved" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                  <path
                    fill-rule="evenodd"
                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                    clip-rule="evenodd"
                  />
                </svg>
                <svg v-else class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"
                  />
                </svg>
                {{ isSaved ? 'Mentve' : 'Mentés' }}
              </button>
            </div>
          </div>

          <!-- Error state -->
          <div v-if="errorMessage" class="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ errorMessage }}
          </div>
        </div>

        <!-- Input bar -->
        <div class="border-t border-gray-100 p-4">
          <!-- New search hint if we have context -->
          <div v-if="hasSearched && !isLoading" class="mb-2 flex items-center justify-between">
            <p class="text-xs text-gray-400">
              {{ result?.needsRefinement ? 'Pontosítsd a keresést:' : 'Finomíthatod a keresést:' }}
            </p>
            <button class="text-xs text-gray-400 underline hover:text-gray-600" @click="resetSearch">Új keresés</button>
          </div>

          <div class="flex gap-2">
            <textarea
              ref="inputRef"
              v-model="query"
              rows="2"
              :placeholder="
                hasSearched
                  ? 'Pl: csak a 4 szobásakat mutasd, max 80 millióért...'
                  : 'Pl: Keresek 3 szobás házat Budapest II. kerületében, max 80 millió forintért...'
              "
              class="flex-1 resize-none rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-400/20"
              :disabled="isLoading"
              @keydown="handleKeydown"
            />
            <button
              :disabled="isLoading || !query.trim()"
              class="flex h-full items-center justify-center rounded-xl bg-violet-600 px-4 text-white transition-colors hover:bg-violet-700 disabled:cursor-not-allowed disabled:opacity-50"
              @click="search"
            >
              <svg v-if="!isLoading" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"
                />
              </svg>
              <svg v-else class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
              </svg>
            </button>
          </div>
          <p class="mt-2 text-center text-xs text-gray-400">Shift+Enter = keresés</p>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import { usePropertySearch } from '~/composables/usePropertySearch'
import { useAuth } from '~/composables/useAuth'
import { useToast } from '~/composables/useToast'

const props = defineProps<{
  modelValue: boolean
}>()

const emit = defineEmits<{
  'update:modelValue': [value: boolean]
}>()

const { buildSearchURL } = usePropertySearch()
const { user } = useAuth()
const toast = useToast()

const query = ref('')
const isLoading = ref(false)
const hasSearched = ref(false)
const errorMessage = ref('')
const contentRef = ref<HTMLElement | null>(null)
const inputRef = ref<HTMLTextAreaElement | null>(null)
const lastQuery = ref('') // the submitted query text (for saving)
const isSaved = ref(false) // after successful save

// Accumulated filters from the last successful search — passed as context to next query
const previousFilters = ref<Record<string, unknown>>({})

interface SearchResult {
  message: string
  properties: unknown[]
  total: number
  filters: Record<string, unknown>
  needsRefinement: boolean
}

const result = ref<SearchResult | null>(null)

const examples = [
  'Keresek 3 szobás lakást Budapesten, legfeljebb 60 millió forintért',
  'Kiadó garzon Budapest belvárosában, max 200 ezer Ft/hó',
  'Újépítésű házat keresek Pest megyében, 150m² felett',
]

const resultUrl = computed(() => {
  if (!result.value?.filters) return '/ingatlanok'

  const f = result.value.filters
  return buildSearchURL({
    listing_type: f.listing_type as string | undefined,
    category_slug: f.category_slug as string | undefined,
    location_slugs: f.location_slugs as string[] | undefined,
    price_min: f.price_min as number | undefined,
    price_max: f.price_max as number | undefined,
    area_min: f.area_min as number | undefined,
    area_max: f.area_max as number | undefined,
    bedrooms: f.bedrooms as number | undefined,
    bathrooms: f.bathrooms as number | undefined,
    is_new_building: f.is_new_building ? '1' : undefined,
  })
})

// Human-readable chips showing active filters
const activeFilterChips = computed(() => {
  const f = result.value?.filters
  if (!f) return []

  const chips: string[] = []

  if (f.listing_type === 'sale') chips.push('Eladó')
  else if (f.listing_type === 'rent') chips.push('Kiadó')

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
  if (f.category_slug && typeof f.category_slug === 'string') {
    chips.push(categoryLabels[f.category_slug] || f.category_slug)
  }

  if (Array.isArray(f.location_slugs) && f.location_slugs.length > 0) {
    chips.push(...(f.location_slugs as string[]).map((s) => s.charAt(0).toUpperCase() + s.slice(1).replace(/-/g, ' ')))
  }

  if (f.price_max) {
    const price = Number(f.price_max)
    if (f.listing_type === 'rent') {
      chips.push(`Max ${Math.round(price / 1000)}E Ft/hó`)
    } else {
      chips.push(`Max ${Math.round(price / 1000000)}M Ft`)
    }
  }

  if (f.bedrooms) chips.push(`Min. ${f.bedrooms} szoba`)
  if (f.area_min) chips.push(`Min. ${f.area_min} m²`)

  return chips
})

const getPropertyPhoto = (property: unknown): string | null => {
  const p = property as Record<string, unknown>
  if (Array.isArray(p.photos) && p.photos.length > 0) {
    const sorted = [...p.photos].sort((a: unknown, b: unknown) => {
      const ao = (a as Record<string, number>).order || 0
      const bo = (b as Record<string, number>).order || 0
      return ao - bo
    })
    return (sorted[0] as Record<string, string>).url || null
  }
  return null
}

const getPropertyArea = (property: unknown): string | null => {
  const p = property as Record<string, unknown>
  const attrs = p.custom_attributes as Record<string, unknown> | null
  if (!attrs) return null
  const area = attrs['alapterulet'] ?? attrs['area']
  return area ? String(area) : null
}

const getPropertyRooms = (property: unknown): string | null => {
  const p = property as Record<string, unknown>
  const attrs = p.custom_attributes as Record<string, unknown> | null
  if (!attrs) return null
  const rooms = attrs['egesz-szobak-szama'] ?? attrs['rooms']
  return rooms ? String(rooms) : null
}

const formatPrice = (price: unknown, listingType: unknown): string => {
  if (!price) return ''
  const numPrice = Number(price)
  if (isNaN(numPrice)) return ''

  if (listingType === 'rent') {
    if (numPrice >= 1000) return `${Math.round(numPrice / 1000)} E Ft/hó`
    return `${new Intl.NumberFormat('hu-HU').format(numPrice)} Ft/hó`
  }

  if (numPrice >= 1000000) {
    return `${(numPrice / 1000000).toFixed(numPrice % 1000000 === 0 ? 0 : 1)} M Ft`
  }
  return `${new Intl.NumberFormat('hu-HU').format(numPrice)} Ft`
}

const useExample = (example: string) => {
  query.value = example
  nextTick(() => {
    search()
  })
}

const handleKeydown = (e: KeyboardEvent) => {
  if (e.key === 'Enter' && e.shiftKey) {
    e.preventDefault()
    search()
  }
}

const search = async () => {
  const trimmed = query.value.trim()
  if (!trimmed || isLoading.value) return

  isLoading.value = true
  hasSearched.value = true
  errorMessage.value = ''
  isSaved.value = false

  lastQuery.value = trimmed
  // Clear the input for the next refinement
  query.value = ''

  try {
    const data = await $fetch<SearchResult>('/api/ai/search', {
      method: 'POST',
      body: {
        query: trimmed,
        // Send accumulated filters as context for follow-up queries
        previousFilters: Object.keys(previousFilters.value).length > 0 ? previousFilters.value : undefined,
      },
    })

    result.value = data

    // Update accumulated filters for next turn (even on refinement request, keep the new filters)
    previousFilters.value = data.filters

    nextTick(() => {
      if (contentRef.value) {
        contentRef.value.scrollTop = 0
      }
      inputRef.value?.focus()
    })
  } catch {
    errorMessage.value = 'Nem sikerült a keresés elvégzése. Kérjük próbálja újra.'
    hasSearched.value = false
    query.value = trimmed // restore query on error
  } finally {
    isLoading.value = false
  }
}

const saveSearch = async () => {
  if (!lastQuery.value || !result.value) return
  try {
    await $fetch('/api/saved-searches', {
      method: 'POST',
      body: {
        type: 'ai',
        name: lastQuery.value.slice(0, 80),
        filters: result.value.filters,
        ai_query: lastQuery.value,
        ai_message: result.value.message,
        properties_snapshot: result.value.properties?.slice(0, 6),
      },
    })
    isSaved.value = true
    toast.success('Keresés elmentve!', 'A Mentett keresések oldalon visszanézheted.')
  } catch {
    toast.error('Mentés sikertelen.', 'Kérjük próbálja újra.')
  }
}

const resetSearch = () => {
  result.value = null
  hasSearched.value = false
  previousFilters.value = {}
  query.value = ''
  lastQuery.value = ''
  isSaved.value = false
  errorMessage.value = ''
  nextTick(() => inputRef.value?.focus())
}

const close = () => {
  emit('update:modelValue', false)
}

// Focus input when modal opens; reset state when it closes
watch(
  () => props.modelValue,
  (val) => {
    if (val) {
      nextTick(() => inputRef.value?.focus())
    } else {
      // Reset to clean state when drawer closes
      result.value = null
      hasSearched.value = false
      previousFilters.value = {}
      query.value = ''
      lastQuery.value = ''
      isSaved.value = false
      errorMessage.value = ''
    }
  }
)
</script>

<style scoped>
.ai-backdrop-enter-active,
.ai-backdrop-leave-active {
  transition: opacity 0.2s ease;
}
.ai-backdrop-enter-from,
.ai-backdrop-leave-to {
  opacity: 0;
}

.ai-drawer-enter-active,
.ai-drawer-leave-active {
  transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.ai-drawer-enter-from,
.ai-drawer-leave-to {
  transform: translateX(100%);
}
</style>
