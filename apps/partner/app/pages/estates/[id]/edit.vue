<script setup lang="ts">
interface ApiDataWrapper<T> {
  data: T
}

interface Photo {
  id: string
  url: string
  name: string
  order: number
  analysis?: { score: number; issues: string[]; suggestion: string } | null
}

interface Category {
  id: number
  name: string
  slug: string
}

interface Subcategory {
  id: number
  name: string
  slug: string
  category_id: number
}

interface Attribute {
  id: number
  name: string
  slug: string
  type: string
  options: string[] | null
  unit: string | null
  is_required: boolean
  pivot?: { required: boolean; order: number; group: string }
  conditional_fields_true?: number[]
  conditional_fields_false?: number[]
  conditional_fields_map?: Record<string, number[]>
  is_conditional?: boolean
}

interface Location {
  id: number
  name: string
  slug: string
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
  category_id: number
  subcategory_id: number | null
  location_id: number
  address_data: {
    zip?: string
    street?: string
    house_number?: string
    display_mode?: string
    coordinates?: { lat: number; lng: number } | null
  } | null
  custom_attributes: Record<string, string | number | boolean> | null
  owner_data: { name?: string; phone?: string; email?: string; notes?: string } | null
  photos: Photo[]
  youtube_url: string | null
  views: number
  rejection_reason: string | null
  created_at: string
  category?: Category
  subcategory?: Subcategory
  location?: Location
  user?: { id: number; first_name: string; last_name: string; email: string }
}

const route = useRoute()
const router = useRouter()
const { api } = useApi()
const toast = useToast()
const { priceStats, loadingStats, fetchPriceStats, getPriceRating, formatHufPrice } = usePriceStats()

const estateId = Number(route.params.id)
const estate = ref<Estate | null>(null)
const loading = ref(true)
const saving = ref(false)
const errors = ref<Record<string, string[]>>({})
const activeSection = ref('details') // details | photos
const coordinates = ref<{ lat: number; lng: number } | null>(null)
const mapContainer = ref<HTMLDivElement | null>(null)
let leafletMap: any = null
let leafletMarker: any = null

// Reference data
const categories = ref<Category[]>([])
const subcategories = ref<Subcategory[]>([])
const attributes = ref<Attribute[]>([])
const locationResults = ref<Location[]>([])
const locationSearch = ref('')
const selectedLocation = ref<Location | null>(null)

// Form
const form = ref({
  listing_type: 'sale',
  description: '',
  price: '' as string | number,
  price_type: 'fixed',
  currency: 'HUF',
  is_new_building: false,
  category_id: null as number | null,
  subcategory_id: null as number | null,
  location_id: null as number | null,
  address: {
    zip: '',
    street: '',
    house_number: '',
    display_mode: 'street',
  },
  attributes: {} as Record<string, string | number | boolean>,
  youtube_url: '',
  owner_data: {
    name: '',
    phone: '',
    email: '',
    notes: '',
  },
})

// Price formatting
const formattedPrice = ref('')
function formatPrice(value: string | number): string {
  const num = String(value).replace(/\s/g, '')
  if (!num || isNaN(Number(num))) return ''
  return Number(num).toLocaleString('hu-HU').replace(/,/g, ' ')
}
function onPriceInput(event: Event) {
  const raw = (event.target as HTMLInputElement).value.replace(/\s/g, '')
  const num = raw === '' ? '' : Number(raw)
  form.value.price = num
  formattedPrice.value = raw === '' ? '' : formatPrice(raw)
}
watch(() => form.value.price, (val) => {
  if (val !== '' && val !== null && val !== undefined) {
    formattedPrice.value = formatPrice(val)
  }
}, { immediate: true })

// Fetch price stats when relevant fields change
watch(
  () => [form.value.location_id, form.value.category_id, form.value.subcategory_id, form.value.listing_type, form.value.currency],
  ([locId, catId, subCatId, listingType, currency]) => {
    if (locId && catId) {
      fetchPriceStats({
        location_id: locId as number,
        category_id: catId as number,
        listing_type: listingType as string,
        subcategory_id: subCatId as number | null,
        currency: currency as string,
      })
    }
  },
  { immediate: true },
)

const currentPriceRating = computed(() => {
  if (!priceStats.value?.available || !priceStats.value.stats || !form.value.price) return null
  return getPriceRating(Number(form.value.price), priceStats.value.stats)
})

// Hungarian locative suffix for city names
function addHungarianLocationSuffix(cityName: string): string {
  if (!cityName) return ''
  const name = cityName.trim()
  const lower = name.toLowerCase()

  const districtMatch = name.match(/budapest,?\s*(\d+)\.\s*kerület/i)
  if (districtMatch) return `Budapest ${districtMatch[1]}. kerületében`

  const specialCases: Record<string, string> = {
    budapest: 'Budapesten', pécs: 'Pécsen', győr: 'Győrött', debrecen: 'Debrecenben',
    szeged: 'Szegeden', miskolc: 'Miskolcon', székesfehérvár: 'Székesfehérváron',
    kecskemét: 'Kecskeméten', nyíregyháza: 'Nyíregyházán', szombathely: 'Szombathelyen',
    sopron: 'Sopronban', veszprém: 'Veszprémben', eger: 'Egerben', zalaegerszeg: 'Zalaegerszegen',
    kaposvár: 'Kaposvárott', tatabánya: 'Tatabányán', szolnok: 'Szolnokon', érd: 'Érden',
    békéscsaba: 'Békéscsabán', dunaújváros: 'Dunaújvárosban', salgótarján: 'Salgótarjánban',
    szekszárd: 'Szekszárdon', nagykanizsa: 'Nagykanizsán', esztergom: 'Esztergomban',
  }
  if (specialCases[lower]) return specialCases[lower]

  const lastChar = name[name.length - 1].toLowerCase()
  const vowels = 'aáeéiíoóöőuúüű'
  if (vowels.includes(lastChar)) {
    if (lastChar === 'a') return `${name.slice(0, -1)}án`
    if (lastChar === 'e') return `${name.slice(0, -1)}én`
    return `${name}n`
  }

  const cityVowels = name.toLowerCase().split('').filter((c) => vowels.includes(c))
  if (!cityVowels.length) return `${name}en`
  const lastVowel = cityVowels[cityVowels.length - 1]
  if ('aáoóuú'.includes(lastVowel)) return `${name}on`
  if ('öőüű'.includes(lastVowel)) return `${name}ön`
  return `${name}en`
}

// Auto-generated title
const autoTitle = computed(() => {
  const listingText = form.value.listing_type === 'sale' ? 'Eladó' : 'Kiadó'
  const subcatName = subcategories.value.find((s) => s.id === form.value.subcategory_id)?.name || ''
  const catName = categories.value.find((c) => c.id === form.value.category_id)?.name || ''
  const locationName = selectedLocation.value?.name || ''

  if (!catName || !locationName) return estate.value?.name || ''

  let propertyType = subcatName || catName
  if (subcatName && catName && !subcatName.toLowerCase().includes(catName.toLowerCase())) {
    propertyType = `${subcatName} ${catName}`
  }

  const street = form.value.address.street
  const showStreet = street && form.value.address.display_mode !== 'hidden'
  const locationStr = showStreet ? `${locationName} ${street}` : addHungarianLocationSuffix(locationName)

  return `${listingText} ${propertyType} ${locationStr}`
})

const statusBadge: Record<string, { label: string; class: string }> = {
  draft: { label: 'Piszkozat', class: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300' },
  pending_review: { label: 'Elbírálás alatt', class: 'bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-300' },
  approved: { label: 'Aktív', class: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-300' },
  rejected: { label: 'Elutasított', class: 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300' },
  archived: { label: 'Archivált', class: 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400' },
}

const canEdit = computed(() => {
  const s = estate.value?.status
  return s === 'draft' || s === 'rejected' || s === 'approved'
})

const canSubmit = computed(() => {
  const s = estate.value?.status
  return s === 'draft' || s === 'rejected'
})

function fieldError(field: string): string {
  return errors.value[field]?.[0] || ''
}

async function loadEstate() {
  loading.value = true
  try {
    const res = await api<Estate>(`/private/v1/partner/estate/${estateId}`)
    estate.value = res

    // Populate form
    form.value.listing_type = res.listing_type
    form.value.description = res.description || ''
    form.value.price = res.price
    form.value.price_type = res.price_type
    form.value.currency = res.currency
    form.value.is_new_building = res.is_new_building
    form.value.category_id = res.category_id
    form.value.subcategory_id = res.subcategory_id
    form.value.location_id = res.location_id
    form.value.address = {
      zip: res.address_data?.zip || '',
      street: res.address_data?.street || '',
      house_number: res.address_data?.house_number || '',
      display_mode: res.address_data?.display_mode || 'street',
    }
    coordinates.value = res.address_data?.coordinates || null
    form.value.attributes = res.custom_attributes || {}
    form.value.youtube_url = res.youtube_url || ''
    form.value.owner_data = {
      name: res.owner_data?.name || '',
      phone: res.owner_data?.phone || '',
      email: res.owner_data?.email || '',
      notes: res.owner_data?.notes || '',
    }

    // Set location
    if (res.location) {
      selectedLocation.value = res.location
      locationSearch.value = res.location.name
    }

    // Load category data
    if (res.category_id) {
      await loadCategoryData(res.category_id)
    }
  } catch (e) {
    console.error('Estate load error:', e)
    toast.error('Az ingatlan betöltése sikertelen.')
  } finally {
    loading.value = false
  }
}

async function loadCategoryData(categoryId: number) {
  try {
    const [catRes, subRes, attrRes] = await Promise.all([
      api<Category[]>('/public/v1/category'),
      api<Subcategory[]>(`/public/v1/category/${categoryId}/subcategories`),
      api<Attribute[]>(`/public/v1/category/${categoryId}/attributes`),
    ])
    categories.value = Array.isArray(catRes) ? catRes : (catRes as ApiDataWrapper<Category[]>).data ?? []
    subcategories.value = Array.isArray(subRes) ? subRes : (subRes as ApiDataWrapper<Subcategory[]>).data ?? []
    attributes.value = Array.isArray(attrRes) ? attrRes : (attrRes as ApiDataWrapper<Attribute[]>).data ?? []

    // If subcategory selected, load its attributes too
    if (form.value.subcategory_id) {
      const subAttrRes = await api<Attribute[]>(`/public/v1/subcategory/${form.value.subcategory_id}/attributes`)
      const subAttrs = Array.isArray(subAttrRes) ? subAttrRes : (subAttrRes as ApiDataWrapper<Attribute[]>).data ?? []
      const existingSlugs = new Set(subAttrs.map((a: Attribute) => a.slug))
      attributes.value = [...subAttrs, ...attributes.value.filter((a) => !existingSlugs.has(a.slug))]
    }
    initVisibleFields()
  } catch (e) {
    console.error('Category data load error:', e)
  }
}

// Location search
let locationTimeout: ReturnType<typeof setTimeout>
function onLocationSearch() {
  clearTimeout(locationTimeout)
  if (locationSearch.value.length < 2) {
    locationResults.value = []
    return
  }
  locationTimeout = setTimeout(async () => {
    try {
      const res = await api<Location[]>('/public/v1/location/search', {
        query: { q: locationSearch.value },
      })
      locationResults.value = Array.isArray(res) ? res : (res as ApiDataWrapper<typeof res>).data ?? []
    } catch {
      // ignore
    }
  }, 300)
}

function selectLocation(loc: Location) {
  selectedLocation.value = loc
  form.value.location_id = loc.id
  locationSearch.value = loc.name
  locationResults.value = []
}

async function saveChanges() {
  saving.value = true
  errors.value = {}

  try {
    const res = await api<{ success: boolean; estate: Estate }>(`/private/v1/partner/estate/${estateId}`, {
      method: 'PUT',
      body: { ...form.value, title: autoTitle.value },
    })
    estate.value = res.estate
    toast.success('Változások mentve!')
  } catch (e: unknown) {
    const err = e as { data?: { errors?: Record<string, string[]>; message?: string } }
    if (err?.data?.errors) errors.value = err.data.errors
    toast.error(err?.data?.message || 'Hiba a mentés során.')
  } finally {
    saving.value = false
  }
}

async function submitForReview() {
  saving.value = true

  try {
    const res = await api<{ success: boolean; estate: Estate }>(
      `/private/v1/partner/estate/${estateId}/submit`,
      { method: 'POST' },
    )
    estate.value = res.estate
    toast.success('Ingatlan közzétéve!')
  } catch (e: unknown) {
    const err = e as { data?: { message?: string } }
    toast.error(err?.data?.message || 'Hiba a beküldés során.')
  } finally {
    saving.value = false
  }
}

async function deleteEstate() {
  if (!confirm('Biztosan törölni szeretnéd ezt az ingatlant?')) return

  try {
    await api(`/private/v1/partner/estate/${estateId}`, { method: 'DELETE' })
    toast.success('Ingatlan törölve!')
    await router.push('/estates')
  } catch (e: unknown) {
    const err = e as { data?: { message?: string } }
    toast.error(err?.data?.message || 'Hiba a törlés során.')
  }
}

function onPhotosUploaded(photos: Photo[]) {
  if (estate.value) {
    estate.value.photos = photos
  }
}

function onPhotoDeleted(photoId: string) {
  if (estate.value) {
    estate.value.photos = estate.value.photos.filter((p) => p.id !== photoId)
  }
}

function onPhotosReordered(photos: Photo[]) {
  if (estate.value) {
    estate.value.photos = photos
  }
}

function onPhotosAnalyzed() {
  // Reload estate to get updated photos with embedded analysis
  loadEstate()
}

// --- Conditional attribute visibility ---
type AttributeValue = string | number | boolean | null
const visibleFields = ref(new Set<number>())

const allConditionalFieldIds = computed(() => {
  const set = new Set<number>()
  attributes.value.forEach((attr) => {
    if (attr.is_conditional) set.add(Number(attr.id))
    attr.conditional_fields_true?.forEach((id) => set.add(Number(id)))
    attr.conditional_fields_false?.forEach((id) => set.add(Number(id)))
    if (attr.conditional_fields_map) {
      Object.values(attr.conditional_fields_map).forEach((ids) => {
        ids.forEach((id) => set.add(Number(id)))
      })
    }
  })
  return set
})

function initVisibleFields() {
  visibleFields.value.clear()
  attributes.value.forEach((attr) => {
    if (!allConditionalFieldIds.value.has(Number(attr.id))) {
      visibleFields.value.add(Number(attr.id))
    }
  })
  attributes.value.forEach((attr) => {
    if (allConditionalFieldIds.value.has(Number(attr.id))) return
    const val = form.value.attributes[attr.slug]
    if (val !== null && val !== undefined && val !== '') {
      handleFieldChange(attr.id, val, false)
    }
  })
}

const handleFieldChange = (fieldId: number, value: AttributeValue, updateAttributes = true) => {
  const attribute = attributes.value.find((a) => a.id === fieldId)
  if (!attribute) return
  if (updateAttributes) {
    form.value.attributes[attribute.slug] = value as string | number | boolean
  }
  if (attribute.type === 'boolean' || attribute.type === 'checkbox') {
    hideConditionalFields(attribute)
    if (value === true && attribute.conditional_fields_true) showFields(attribute.conditional_fields_true)
    else if (value === false && attribute.conditional_fields_false) showFields(attribute.conditional_fields_false)
  }
  if (attribute.type === 'select' && attribute.conditional_fields_map) {
    hideConditionalFields(attribute)
    const fieldsForOption = attribute.conditional_fields_map[value as string]
    if (fieldsForOption && Array.isArray(fieldsForOption)) showFields(fieldsForOption)
  }
}

const showFields = (fieldIds: number[]) => {
  fieldIds.forEach((rawId) => {
    const id = Number(rawId)
    visibleFields.value.add(id)
    const attr = attributes.value.find((a) => a.id === id)
    if (attr && form.value.attributes[attr.slug]) {
      handleFieldChange(id, form.value.attributes[attr.slug], false)
    }
  })
}

const hideConditionalFields = (attribute: Attribute) => {
  const hideIds = (ids?: number[]) => {
    ids?.forEach((rawId) => {
      const id = Number(rawId)
      visibleFields.value.delete(id)
      const nested = attributes.value.find((a) => a.id === id)
      if (nested) hideConditionalFields(nested)
    })
  }
  hideIds(attribute.conditional_fields_true)
  hideIds(attribute.conditional_fields_false)
  if (attribute.conditional_fields_map) {
    Object.values(attribute.conditional_fields_map).forEach((ids) => hideIds(ids))
  }
}

const getConditionalFieldsFor = (parentId: number): Attribute[] => {
  const parent = attributes.value.find((a) => a.id === parentId)
  if (!parent) return []
  const conditionalIds = new Set<number>()
  parent.conditional_fields_true?.forEach((id) => conditionalIds.add(Number(id)))
  parent.conditional_fields_false?.forEach((id) => conditionalIds.add(Number(id)))
  if (parent.conditional_fields_map) {
    Object.values(parent.conditional_fields_map).forEach((ids) => {
      ids.forEach((id) => conditionalIds.add(Number(id)))
    })
  }
  return attributes.value.filter((attr) => conditionalIds.has(attr.id) && visibleFields.value.has(attr.id))
}

const groupedAttributes = computed(() => {
  const groups: Record<string, Attribute[]> = {}
  for (const attr of attributes.value) {
    if (!visibleFields.value.has(attr.id)) continue
    if (allConditionalFieldIds.value.has(Number(attr.id))) continue
    const group = attr.pivot?.group || 'Általános'
    if (!groups[group]) groups[group] = []
    groups[group].push(attr)
  }
  return groups
})

const inputClass = 'block w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 transition-colors focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none disabled:bg-gray-50 disabled:text-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 dark:placeholder:text-gray-500 dark:disabled:bg-gray-800 dark:disabled:text-gray-500'
const selectClass = 'block w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm transition-colors focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none appearance-none disabled:bg-gray-50 disabled:text-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 dark:disabled:bg-gray-800 dark:disabled:text-gray-500'
const labelClass = 'mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300'

provide('attrFormCtx', {
  attributes: form.value.attributes,
  handleFieldChange,
  getConditionalFieldsFor,
  disabled: computed(() => !canEdit.value),
  inputClass,
  selectClass,
})

async function initMap() {
  if (!mapContainer.value || !coordinates.value) return
  const L = (await import('leaflet')).default
  await import('leaflet/dist/leaflet.css')

  if (leafletMap) {
    leafletMap.remove()
  }

  leafletMap = L.map(mapContainer.value, { scrollWheelZoom: false }).setView(
    [coordinates.value.lat, coordinates.value.lng],
    15,
  )

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap',
  }).addTo(leafletMap)

  leafletMarker = L.marker([coordinates.value.lat, coordinates.value.lng]).addTo(leafletMap)
}

watch(coordinates, (coords) => {
  if (coords) {
    nextTick(initMap)
  }
})

onMounted(() => {
  loadEstate()
})
</script>

<template>
  <div class="pb-12">
    <!-- Loading -->
    <div v-if="loading" class="flex items-center justify-center py-20">
      <svg class="h-8 w-8 animate-spin text-emerald-600" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
      </svg>
    </div>

    <template v-else-if="estate">
      <!-- Header -->
      <div class="mb-8 flex items-center gap-4">
        <NuxtLink :to="`/estates/${estateId}`" class="flex h-10 w-10 items-center justify-center rounded-xl bg-gray-100 text-gray-500 transition hover:bg-gray-200 hover:text-gray-700 dark:bg-gray-700 dark:text-gray-400 dark:hover:bg-gray-600 dark:hover:text-gray-200">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
        </NuxtLink>
        <div class="flex-1">
          <div class="flex items-center gap-3">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ estate.name }}</h1>
            <span
              class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold"
              :class="statusBadge[estate.status]?.class || 'bg-gray-100 text-gray-700'"
            >
              {{ statusBadge[estate.status]?.label || estate.status }}
            </span>
          </div>
          <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
            {{ estate.user ? `${estate.user.last_name} ${estate.user.first_name}` : '' }}
            · {{ estate.views ?? 0 }} megtekintés
          </p>
        </div>
      </div>

      <!-- Rejection reason -->
      <div v-if="estate.status === 'rejected' && estate.rejection_reason" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5 dark:border-red-800 dark:bg-red-900/30">
        <div class="flex items-start gap-3">
          <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <div>
            <p class="text-sm font-semibold text-red-700 dark:text-red-400">Elutasítás oka</p>
            <p class="mt-1 text-sm text-red-600 dark:text-red-300">{{ estate.rejection_reason }}</p>
          </div>
        </div>
      </div>

      <!-- Section tabs -->
      <div class="mb-6 flex gap-1 rounded-xl border border-gray-200 bg-gray-50 p-1 dark:border-gray-700 dark:bg-gray-800">
        <button
          class="flex-1 rounded-lg px-4 py-2.5 text-sm font-semibold transition-all"
          :class="activeSection === 'details' ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-700 dark:text-gray-100' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
          @click="activeSection = 'details'"
        >
          Adatok
        </button>
        <button
          class="flex-1 rounded-lg px-4 py-2.5 text-sm font-semibold transition-all"
          :class="activeSection === 'photos' ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-700 dark:text-gray-100' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
          @click="activeSection = 'photos'"
        >
          Képek ({{ estate.photos?.length ?? 0 }})
        </button>
      </div>

      <!-- Details section -->
      <div v-if="activeSection === 'details'" class="space-y-5">
        <!-- Auto title preview -->
        <div v-if="autoTitle" class="rounded-xl border border-emerald-100 bg-gradient-to-r from-emerald-50 to-teal-50 px-5 py-4 dark:border-emerald-800 dark:from-emerald-900/30 dark:to-teal-900/30">
          <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-600/70 dark:text-emerald-400/70">Hirdetés neve</p>
          <p class="mt-1 text-base font-semibold text-gray-900 dark:text-gray-100">{{ autoTitle }}</p>
        </div>

        <!-- === Alapadatok === -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
          <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-700">
            <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Alapadatok</h3>
          </div>
          <div class="space-y-5 p-6">
            <!-- Listing type -->
            <div>
              <label :class="labelClass">Hirdetés típusa</label>
              <div class="grid grid-cols-2 gap-3">
                <button
                  v-for="opt in [{ val: 'sale', label: 'Eladó' }, { val: 'rent', label: 'Kiadó' }]"
                  :key="opt.val"
                  type="button"
                  :disabled="!canEdit"
                  class="rounded-xl border-2 px-4 py-3 text-sm font-semibold transition-all disabled:opacity-50"
                  :class="form.listing_type === opt.val
                    ? 'border-emerald-500 bg-emerald-50 text-emerald-700 shadow-sm shadow-emerald-100 dark:bg-emerald-900/30 dark:text-emerald-300'
                    : 'border-gray-200 text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:border-gray-600 dark:text-gray-400 dark:hover:border-gray-500 dark:hover:text-gray-200'"
                  @click="form.listing_type = opt.val"
                >
                  {{ opt.label }}
                </button>
              </div>
            </div>

            <!-- Subcategory -->
            <div v-if="subcategories.length">
              <label :class="labelClass">Alkategória</label>
              <select v-model="form.subcategory_id" :disabled="!canEdit" :class="selectClass">
                <option :value="null">Válassz alkategóriát...</option>
                <option v-for="sub in subcategories" :key="sub.id" :value="sub.id">{{ sub.name }}</option>
              </select>
            </div>

            <!-- Description -->
            <div>
              <label :class="labelClass">Leírás</label>
              <textarea
                v-model="form.description"
                :disabled="!canEdit"
                rows="5"
                placeholder="Írd le az ingatlant részletesen..."
                :class="inputClass"
              />
              <div class="mt-1.5 flex items-center justify-between">
                <p v-if="fieldError('description')" class="text-xs text-red-500">{{ fieldError('description') }}</p>
                <span class="ml-auto text-xs text-gray-400">{{ form.description.length }} karakter</span>
              </div>
            </div>

            <!-- New building -->
            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-gray-200 px-4 py-3 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700" :class="{ 'opacity-50': !canEdit }">
              <input
                v-model="form.is_new_building"
                :disabled="!canEdit"
                type="checkbox"
                class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 focus:ring-offset-0"
              >
              <div>
                <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Újépítésű ingatlan</span>
                <p class="text-xs text-gray-500 dark:text-gray-400">Jelöld be, ha az ingatlan új építésű</p>
              </div>
            </label>
          </div>
        </div>

        <!-- === Helyszín === -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
          <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-700">
            <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Helyszín</h3>
          </div>
          <div class="space-y-5 p-6">
            <!-- Location search -->
            <div class="relative">
              <label :class="labelClass">Település</label>
              <div class="relative">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input
                  v-model="locationSearch"
                  :disabled="!canEdit"
                  type="text"
                  placeholder="Kezdj el gépelni a kereséshez..."
                  :class="inputClass"
                  class="!pl-10"
                  @input="onLocationSearch"
                >
              </div>
              <div
                v-if="locationResults.length"
                class="absolute z-20 mt-1.5 max-h-52 w-full overflow-y-auto rounded-xl border border-gray-200 bg-white py-1 shadow-xl dark:border-gray-600 dark:bg-gray-700"
              >
                <button
                  v-for="loc in locationResults"
                  :key="loc.id"
                  type="button"
                  class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 dark:text-gray-200 dark:hover:bg-emerald-900/30 dark:hover:text-emerald-300"
                  @click="selectLocation(loc)"
                >
                  <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  </svg>
                  {{ loc.name }}
                </button>
              </div>
              <p v-if="selectedLocation" class="mt-1.5 flex items-center gap-1 text-xs font-medium text-emerald-600">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ selectedLocation.name }}
              </p>
            </div>

            <!-- Address -->
            <div class="grid grid-cols-6 gap-3">
              <div class="col-span-2">
                <label :class="labelClass">Irányítószám</label>
                <input v-model="form.address.zip" :disabled="!canEdit" type="text" placeholder="1011" :class="inputClass">
              </div>
              <div class="col-span-3">
                <label :class="labelClass">Utca</label>
                <input v-model="form.address.street" :disabled="!canEdit" type="text" placeholder="Fő utca" :class="inputClass">
              </div>
              <div class="col-span-1">
                <label :class="labelClass">Házszám</label>
                <input v-model="form.address.house_number" :disabled="!canEdit" type="text" placeholder="12/A" :class="inputClass">
              </div>
            </div>

            <!-- Display mode -->
            <div>
              <label :class="labelClass">Cím megjelenítése a hirdetésben</label>
              <select v-model="form.address.display_mode" :disabled="!canEdit" :class="selectClass">
                <option value="exact">Pontos cím megjelenítése</option>
                <option value="street">Utca szinten (házszám nélkül)</option>
                <option value="street_only">Csak az utcanév</option>
                <option value="city_only">Csak a település</option>
                <option value="hidden">Ne jelenjen meg</option>
              </select>
            </div>

            <!-- Map preview -->
            <div v-if="coordinates" class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-600">
              <div ref="mapContainer" class="h-56 w-full" />
            </div>
            <p v-else class="text-xs text-gray-400">A térkép a mentés után jelenik meg, miután a cím geocódolva lett.</p>
          </div>
        </div>

        <!-- === Jellemzők === -->
        <div v-if="Object.keys(groupedAttributes).length" class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
          <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-700">
            <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Jellemzők</h3>
          </div>
          <div class="p-6">
            <template v-for="(attrs, group) in groupedAttributes" :key="group">
              <h4 v-if="Object.keys(groupedAttributes).length > 1" class="mb-3 mt-5 text-xs font-semibold uppercase tracking-wider text-gray-400 first:mt-0 dark:text-gray-500">
                {{ group }}
              </h4>
              <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                <template v-for="attr in attrs" :key="attr.id">
                  <div>
                    <label class="mb-1.5 block text-sm text-gray-700 dark:text-gray-300">
                      {{ attr.name }}
                      <span v-if="attr.unit" class="text-xs text-gray-400">({{ attr.unit }})</span>
                      <span v-if="attr.pivot?.required || attr.is_required" class="text-red-400">*</span>
                    </label>
                    <select
                      v-if="attr.type === 'select' && attr.options"
                      :value="form.attributes[attr.slug]"
                      :disabled="!canEdit"
                      :class="selectClass"
                      @change="handleFieldChange(attr.id, ($event.target as HTMLSelectElement).value)"
                    >
                      <option value="">Válassz...</option>
                      <option v-for="opt in attr.options" :key="opt" :value="opt">{{ opt }}</option>
                    </select>
                    <label v-else-if="attr.type === 'checkbox' || attr.type === 'boolean'" class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-gray-200 px-4 py-3 transition hover:bg-gray-50">
                      <input
                        :checked="form.attributes[attr.slug] as boolean"
                        :disabled="!canEdit"
                        type="checkbox"
                        class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                        @change="handleFieldChange(attr.id, ($event.target as HTMLInputElement).checked)"
                      >
                      <span class="text-sm text-gray-700 dark:text-gray-300">Igen</span>
                    </label>
                    <input
                      v-else-if="attr.type === 'number'"
                      :value="form.attributes[attr.slug]"
                      :disabled="!canEdit"
                      type="number"
                      :class="inputClass"
                      @input="handleFieldChange(attr.id, ($event.target as HTMLInputElement).value)"
                    >
                    <input
                      v-else
                      :value="form.attributes[attr.slug]"
                      :disabled="!canEdit"
                      type="text"
                      :class="inputClass"
                      @input="handleFieldChange(attr.id, ($event.target as HTMLInputElement).value)"
                    >
                  </div>
                  <!-- Conditional children: full-width row -->
                  <div
                    v-if="getConditionalFieldsFor(attr.id).length"
                    class="col-span-2 sm:col-span-3 rounded-xl bg-gray-50 p-4 dark:bg-gray-700/50"
                  >
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                      <AttributeConditionalField
                        v-for="child in getConditionalFieldsFor(attr.id)"
                        :key="child.id"
                        :attribute="child"
                      />
                    </div>
                  </div>
                </template>
              </div>
            </template>
          </div>
        </div>

        <!-- === Ár === -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
          <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-700">
            <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Ár</h3>
          </div>
          <div class="space-y-5 p-6">
            <div class="grid grid-cols-4 gap-3">
              <div class="col-span-3">
                <label :class="labelClass">Irányár</label>
                <input :value="formattedPrice" :disabled="!canEdit" type="text" inputmode="numeric" placeholder="pl. 45 000 000" :class="inputClass" @input="onPriceInput">
              </div>
              <div>
                <label :class="labelClass">Pénznem</label>
                <select v-model="form.currency" :disabled="!canEdit" :class="selectClass">
                  <option value="HUF">HUF (Ft)</option>
                  <option value="EUR">EUR</option>
                </select>
              </div>
            </div>

            <!-- Price stats -->
            <PriceStatsPanel
              v-if="selectedLocation && form.category_id"
              :stats="priceStats"
              :loading="loadingStats"
              :price="form.price"
              :rating="currentPriceRating"
              :format-price="formatHufPrice"
              :currency="form.currency"
            />
          </div>
        </div>

        <!-- === Tulajdonos adatai === -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
          <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-700">
            <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Tulajdonos adatai</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400">Az ingatlan tulajdonosának elérhetőségei (csak az iroda számára látható)</p>
          </div>
          <div class="space-y-5 p-6">
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label :class="labelClass">Név</label>
                <input v-model="form.owner_data.name" :disabled="!canEdit" type="text" placeholder="Tulajdonos neve" :class="inputClass">
              </div>
              <div>
                <label :class="labelClass">Telefonszám</label>
                <input v-model="form.owner_data.phone" :disabled="!canEdit" type="tel" placeholder="+36 30 123 4567" :class="inputClass">
              </div>
            </div>
            <div>
              <label :class="labelClass">E-mail cím</label>
              <input v-model="form.owner_data.email" :disabled="!canEdit" type="email" placeholder="tulajdonos@email.hu" :class="inputClass">
            </div>
            <div>
              <label :class="labelClass">Megjegyzések</label>
              <textarea
                v-model="form.owner_data.notes"
                :disabled="!canEdit"
                rows="3"
                placeholder="Belső megjegyzések a tulajdonossal kapcsolatban..."
                :class="inputClass"
              />
            </div>
          </div>
        </div>

        <!-- === Videó === -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
          <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-700">
            <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Videó</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400">Opcionális YouTube videó link</p>
          </div>
          <div class="p-6">
            <input v-model="form.youtube_url" :disabled="!canEdit" type="url" placeholder="https://youtube.com/watch?v=..." :class="inputClass">
          </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-3 pt-2">
          <button
            v-if="canEdit"
            type="button"
            :disabled="saving"
            class="flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-md shadow-emerald-200 transition hover:bg-emerald-700 disabled:opacity-50 dark:shadow-none"
            @click="saveChanges"
          >
            <svg v-if="saving" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
            </svg>
            Mentés
          </button>
          <button
            v-if="canSubmit"
            type="button"
            :disabled="saving"
            class="rounded-xl border-2 border-emerald-600 px-6 py-3 text-sm font-semibold text-emerald-600 transition hover:bg-emerald-50 disabled:opacity-50 dark:text-emerald-400 dark:border-emerald-400 dark:hover:bg-emerald-900/30"
            @click="submitForReview"
          >
            Közzététel
          </button>
          <div class="flex-1" />
          <button
            type="button"
            class="rounded-xl px-4 py-3 text-sm font-medium text-red-500 transition hover:bg-red-50 hover:text-red-700 dark:hover:bg-red-900/30 dark:hover:text-red-400"
            @click="deleteEstate"
          >
            Törlés
          </button>
        </div>
      </div>

      <!-- Photos section -->
      <div v-if="activeSection === 'photos'" class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-700">
          <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Képek kezelése</h3>
          <p class="text-xs text-gray-500 dark:text-gray-400">Az első kép lesz a borítókép.</p>
        </div>
        <div class="p-6">
          <PhotoUploader
            :estate-id="estate.id"
            :existing-photos="estate.photos"
            @uploaded="onPhotosUploaded"
            @deleted="onPhotoDeleted"
            @reordered="onPhotosReordered"
            @analyzed="onPhotosAnalyzed"
          />
        </div>
      </div>
    </template>
  </div>
</template>
