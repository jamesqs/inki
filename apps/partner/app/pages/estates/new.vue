<script setup lang="ts">
interface ApiDataWrapper<T> { data: T }
interface Photo { id: string; url: string; name: string; order: number; analysis?: { score: number; issues: string[]; suggestion: string } | null }
interface EstateResponse { id: number; photos: Photo[] }
interface Category { id: number; name: string; slug: string }
interface Subcategory { id: number; name: string; slug: string; category_id: number }
interface Attribute {
  id: number; name: string; slug: string; type: string
  options: string[] | null; unit: string | null; is_required: boolean
  pivot?: { required: boolean; order: number; group: string }
  conditional_fields_true?: number[]
  conditional_fields_false?: number[]
  conditional_fields_map?: Record<string, number[]>
  is_conditional?: boolean
}
interface Location { id: number; name: string; slug: string }

const { api } = useApi()
const router = useRouter()
const toast = useToast()
const { priceStats, loadingStats, fetchPriceStats, getPriceRating, formatHufPrice } = usePriceStats()

const step = ref(1)
const saving = ref(false)
const errors = ref<Record<string, string[]>>({})
const createdEstateId = ref<number | null>(null)

const categories = ref<Category[]>([])
const subcategories = ref<Subcategory[]>([])
const attributes = ref<Attribute[]>([])
const locationResults = ref<Location[]>([])
const locationSearch = ref('')
const locationSearching = ref(false)
const selectedLocation = ref<Location | null>(null)

const form = ref({
  category_id: null as number | null,
  subcategory_id: null as number | null,
  listing_type: 'sale' as 'sale' | 'rent',
  description: '',
  price: '' as string | number,
  price_type: 'fixed' as 'fixed' | 'auction',
  currency: 'HUF' as 'HUF' | 'EUR',
  is_new_building: false,
  location_id: null as number | null,
  address: {
    zip: '',
    street: '',
    house_number: '',
    display_mode: 'street' as 'exact' | 'street' | 'street_only' | 'city_only' | 'hidden',
  },
  attributes: {} as Record<string, string | number | boolean>,
  youtube_url: '',
  status: 'draft',
})

const estatePhotos = ref<Photo[]>([])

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
)

const currentPriceRating = computed(() => {
  if (!priceStats.value?.available || !priceStats.value.stats || !form.value.price) return null
  return getPriceRating(Number(form.value.price), priceStats.value.stats)
})

// --- Hungarian locative suffix ---
function addHungarianLocationSuffix(cityName: string): string {
  if (!cityName) return ''
  const name = cityName.trim()
  const lower = name.toLowerCase()
  const districtMatch = name.match(/budapest,?\s*(\d+)\.\s*kerület/i)
  if (districtMatch) return `Budapest ${districtMatch[1]}. kerületében`
  const special: Record<string, string> = {
    budapest: 'Budapesten', pécs: 'Pécsen', győr: 'Győrött', debrecen: 'Debrecenben',
    szeged: 'Szegeden', miskolc: 'Miskolcon', székesfehérvár: 'Székesfehérváron',
    kecskemét: 'Kecskeméten', nyíregyháza: 'Nyíregyházán', szombathely: 'Szombathelyen',
    sopron: 'Sopronban', veszprém: 'Veszprémben', eger: 'Egerben', zalaegerszeg: 'Zalaegerszegen',
    kaposvár: 'Kaposvárott', tatabánya: 'Tatabányán', szolnok: 'Szolnokon', érd: 'Érden',
    békéscsaba: 'Békéscsabán', dunaújváros: 'Dunaújvárosban', salgótarján: 'Salgótarjánban',
    szekszárd: 'Szekszárdon', nagykanizsa: 'Nagykanizsán', esztergom: 'Esztergomban',
  }
  if (special[lower]) return special[lower]
  const lastChar = name[name.length - 1].toLowerCase()
  const vowels = 'aáeéiíoóöőuúüű'
  if (vowels.includes(lastChar)) {
    if (lastChar === 'a') return `${name.slice(0, -1)}án`
    if (lastChar === 'e') return `${name.slice(0, -1)}én`
    return `${name}n`
  }
  const cv = name.toLowerCase().split('').filter((c) => vowels.includes(c))
  if (!cv.length) return `${name}en`
  const lv = cv[cv.length - 1]
  if ('aáoóuú'.includes(lv)) return `${name}on`
  if ('öőüű'.includes(lv)) return `${name}ön`
  return `${name}en`
}

const autoTitle = computed(() => {
  const listingText = form.value.listing_type === 'sale' ? 'Eladó' : 'Kiadó'
  const subcatName = subcategories.value.find((s) => s.id === form.value.subcategory_id)?.name || ''
  const catName = categories.value.find((c) => c.id === form.value.category_id)?.name || ''
  const locationName = selectedLocation.value?.name || ''
  if (!catName || !locationName) return ''
  let propertyType = subcatName || catName
  if (subcatName && catName && !subcatName.toLowerCase().includes(catName.toLowerCase())) {
    propertyType = `${subcatName} ${catName}`
  }
  const street = form.value.address.street
  const showStreet = street && form.value.address.display_mode !== 'hidden'
  const locationStr = showStreet ? `${locationName} ${street}` : addHungarianLocationSuffix(locationName)
  return `${listingText} ${propertyType} ${locationStr}`
})

function fieldError(field: string): string {
  return errors.value[field]?.[0] || ''
}

onMounted(async () => {
  try {
    const res = await api<Category[]>('/public/v1/category')
    categories.value = Array.isArray(res) ? res : (res as ApiDataWrapper<typeof res>).data ?? []
  } catch {
    toast.error('Kategóriák betöltése sikertelen.')
  }
})

async function onCategorySelect(categoryId: number) {
  form.value.category_id = categoryId
  form.value.subcategory_id = null
  subcategories.value = []
  attributes.value = []
  try {
    const [subRes, attrRes] = await Promise.all([
      api<Subcategory[]>(`/public/v1/category/${categoryId}/subcategories`),
      api<Attribute[]>(`/public/v1/category/${categoryId}/attributes`),
    ])
    subcategories.value = Array.isArray(subRes) ? subRes : (subRes as ApiDataWrapper<Subcategory[]>).data ?? []
    attributes.value = Array.isArray(attrRes) ? attrRes : (attrRes as ApiDataWrapper<Attribute[]>).data ?? []
    initVisibleFields()
  } catch {
    toast.error('Alkategóriák betöltése sikertelen.')
  }
  step.value = 2
}

async function onSubcategorySelect() {
  if (!form.value.subcategory_id) return
  try {
    const attrRes = await api<Attribute[]>(`/public/v1/subcategory/${form.value.subcategory_id}/attributes`)
    const subAttrs = Array.isArray(attrRes) ? attrRes : (attrRes as ApiDataWrapper<Attribute[]>).data ?? []
    const existingSlugs = new Set(subAttrs.map((a: Attribute) => a.slug))
    attributes.value = [...subAttrs, ...attributes.value.filter((a) => !existingSlugs.has(a.slug))]
    initVisibleFields()
  } catch {
    toast.error('Jellemzők betöltése sikertelen.')
  }
}

let locationTimeout: ReturnType<typeof setTimeout>
function onLocationSearch() {
  clearTimeout(locationTimeout)
  if (locationSearch.value.length < 2) { locationResults.value = []; return }
  locationTimeout = setTimeout(async () => {
    locationSearching.value = true
    try {
      const res = await api<Location[]>('/public/v1/location/search', { query: { q: locationSearch.value } })
      locationResults.value = Array.isArray(res) ? res : (res as ApiDataWrapper<typeof res>).data ?? []
    } catch { /* silent */ } finally {
      locationSearching.value = false
    }
  }, 300)
}

function selectLocation(loc: Location) {
  selectedLocation.value = loc
  form.value.location_id = loc.id
  locationSearch.value = loc.name
  locationResults.value = []
}

function validateDetails(): boolean {
  const errs: string[] = []
  if (!form.value.price) errs.push('Az ár megadása kötelező.')
  if (!form.value.location_id) errs.push('A helyszín kiválasztása kötelező.')
  if (!form.value.address.zip) errs.push('Az irányítószám kötelező.')
  if (!form.value.address.street) errs.push('Az utca megadása kötelező.')
  if (errs.length) {
    errs.forEach((e) => toast.error(e))
    return false
  }
  return true
}

async function saveEstate() {
  if (!validateDetails()) return
  saving.value = true
  errors.value = {}
  try {
    const res = await api<{ success: boolean; estate: EstateResponse; message: string }>(
      '/private/v1/partner/estate',
      { method: 'POST', body: { ...form.value, title: autoTitle.value || 'Ingatlan hirdetés' } },
    )
    createdEstateId.value = res.estate.id
    estatePhotos.value = res.estate.photos ?? []
    toast.success('Ingatlan piszkozat létrehozva!')
    step.value = 3
  } catch (e: unknown) {
    const err = e as { data?: { errors?: Record<string, string[]>; message?: string } }
    if (err?.data?.errors) errors.value = err.data.errors
    toast.error(err?.data?.message || 'Hiba történt a mentés során.')
  } finally {
    saving.value = false
  }
}

function onPhotosUploaded(photos: Photo[]) { estatePhotos.value = photos }
function onPhotoDeleted(photoId: string) { estatePhotos.value = estatePhotos.value.filter((p) => p.id !== photoId) }
function onPhotosReordered(photos: Photo[]) { estatePhotos.value = photos }

async function submitForReview() {
  if (!createdEstateId.value) return
  saving.value = true
  try {
    await api(`/private/v1/partner/estate/${createdEstateId.value}/submit`, { method: 'POST' })
    toast.success('Ingatlan közzétéve!')
    await router.push('/estates')
  } catch (e: unknown) {
    const err = e as { data?: { message?: string } }
    toast.error(err?.data?.message || 'Hiba a beküldés során.')
  } finally {
    saving.value = false
  }
}

async function saveDraftAndExit() { await router.push('/estates') }

const selectedCategory = computed(() => categories.value.find((c) => c.id === form.value.category_id))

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
  // Trigger conditionals for existing values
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

const inputClass = 'block w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 transition-colors focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 dark:placeholder:text-gray-500'
const inputErrorClass = 'border-red-300 focus:border-red-500 focus:ring-red-500/20'
const selectClass = 'block w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm transition-colors focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none appearance-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100'

provide('attrFormCtx', {
  attributes: form.value.attributes,
  handleFieldChange,
  getConditionalFieldsFor,
  disabled: false,
  inputClass,
  selectClass,
})
const labelClass = 'mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300'
</script>

<template>
  <div class="pb-12">
    <!-- Header -->
    <div class="mb-8 flex items-center gap-4">
      <NuxtLink to="/estates" class="flex h-10 w-10 items-center justify-center rounded-xl bg-gray-100 text-gray-500 transition hover:bg-gray-200 hover:text-gray-700 dark:bg-gray-700 dark:text-gray-400 dark:hover:bg-gray-600 dark:hover:text-gray-200">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
      </NuxtLink>
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Új ingatlan</h1>
        <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
          {{ step === 1 ? 'Válassz kategóriát' : step === 2 ? 'Töltsd ki az adatokat' : 'Tölts fel képeket' }}
        </p>
      </div>
    </div>

    <!-- Step indicator -->
    <div class="mb-8 flex items-center gap-3">
      <template v-for="s in 3" :key="s">
        <div class="flex items-center gap-2.5">
          <div
            class="flex h-9 w-9 items-center justify-center rounded-full text-sm font-semibold transition-all"
            :class="step >= s ? 'bg-emerald-600 text-white shadow-md shadow-emerald-200 dark:shadow-none' : 'bg-gray-100 text-gray-400 dark:bg-gray-700 dark:text-gray-500'"
          >
            <svg v-if="step > s" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
            </svg>
            <span v-else>{{ s }}</span>
          </div>
          <span class="hidden text-sm font-medium sm:inline" :class="step >= s ? 'text-gray-900 dark:text-gray-100' : 'text-gray-400 dark:text-gray-500'">
            {{ s === 1 ? 'Kategória' : s === 2 ? 'Adatok' : 'Képek' }}
          </span>
        </div>
        <div v-if="s < 3" class="h-px flex-1" :class="step > s ? 'bg-emerald-400' : 'bg-gray-200 dark:bg-gray-700'" />
      </template>
    </div>

    <!-- ======================== Step 1: Category ======================== -->
    <div v-if="step === 1">
      <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <h2 class="mb-1 text-lg font-semibold text-gray-900 dark:text-gray-100">Milyen ingatlant hirdetsz?</h2>
        <p class="mb-6 text-sm text-gray-500 dark:text-gray-400">Válaszd ki a kategóriát a folytatáshoz</p>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
          <button
            v-for="cat in categories"
            :key="cat.id"
            type="button"
            class="group rounded-xl border-2 p-5 text-center transition-all hover:border-emerald-500 hover:bg-emerald-50 hover:shadow-sm"
            :class="form.category_id === cat.id ? 'border-emerald-500 bg-emerald-50 shadow-sm dark:bg-emerald-900/30' : 'border-gray-100 bg-gray-50/50 dark:border-gray-600 dark:bg-gray-700/50'"
            @click="onCategorySelect(cat.id)"
          >
            <span class="text-sm font-semibold text-gray-800 group-hover:text-emerald-700 dark:text-gray-200">{{ cat.name }}</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ======================== Step 2: Details ======================== -->
    <div v-if="step === 2" class="space-y-5">
      <!-- Category badge -->
      <div class="flex items-center justify-between rounded-xl bg-emerald-50 px-5 py-3 dark:bg-emerald-900/30">
        <div class="flex items-center gap-2.5">
          <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-600 text-white">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
          </div>
          <span class="text-sm font-semibold text-emerald-800 dark:text-emerald-300">{{ selectedCategory?.name }}</span>
        </div>
        <button type="button" class="text-sm font-medium text-emerald-600 hover:text-emerald-700" @click="step = 1">Módosítás</button>
      </div>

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
                class="rounded-xl border-2 px-4 py-3 text-sm font-semibold transition-all"
                :class="form.listing_type === opt.val
                  ? 'border-emerald-500 bg-emerald-50 text-emerald-700 shadow-sm shadow-emerald-100 dark:bg-emerald-900/30 dark:text-emerald-300'
                  : 'border-gray-200 text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:border-gray-600 dark:text-gray-400 dark:hover:border-gray-500 dark:hover:text-gray-200'"
                @click="form.listing_type = opt.val as 'sale' | 'rent'"
              >
                {{ opt.label }}
              </button>
            </div>
          </div>

          <!-- Subcategory -->
          <div v-if="subcategories.length">
            <label :class="labelClass">Alkategória</label>
            <select v-model="form.subcategory_id" :class="selectClass" @change="onSubcategorySelect">
              <option :value="null">Válassz alkategóriát...</option>
              <option v-for="sub in subcategories" :key="sub.id" :value="sub.id">{{ sub.name }}</option>
            </select>
          </div>

          <!-- Description -->
          <div>
            <label :class="labelClass">Leírás</label>
            <textarea
              v-model="form.description"
              rows="5"
              placeholder="Írd le az ingatlant részletesen (min. 50 karakter)..."
              :class="[inputClass, fieldError('description') ? inputErrorClass : '']"
            />
            <div class="mt-1.5 flex items-center justify-between">
              <p v-if="fieldError('description')" class="text-xs text-red-500">{{ fieldError('description') }}</p>
              <span class="ml-auto text-xs text-gray-400">{{ form.description.length }} karakter</span>
            </div>
          </div>

          <!-- New building -->
          <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-gray-200 px-4 py-3 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700">
            <input
              v-model="form.is_new_building"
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
              <input v-model="form.address.zip" type="text" placeholder="1011" :class="inputClass">
            </div>
            <div class="col-span-3">
              <label :class="labelClass">Utca</label>
              <input v-model="form.address.street" type="text" placeholder="Fő utca" :class="inputClass">
            </div>
            <div class="col-span-1">
              <label :class="labelClass">Házszám</label>
              <input v-model="form.address.house_number" type="text" placeholder="12/A" :class="inputClass">
            </div>
          </div>

          <!-- Display mode -->
          <div>
            <label :class="labelClass">Cím megjelenítése a hirdetésben</label>
            <select v-model="form.address.display_mode" :class="selectClass">
              <option value="exact">Pontos cím megjelenítése</option>
              <option value="street">Utca szinten (házszám nélkül)</option>
              <option value="street_only">Csak az utcanév</option>
              <option value="city_only">Csak a település</option>
              <option value="hidden">Ne jelenjen meg</option>
            </select>
          </div>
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
                    :class="selectClass"
                    @change="handleFieldChange(attr.id, ($event.target as HTMLSelectElement).value)"
                  >
                    <option value="">Válassz...</option>
                    <option v-for="opt in attr.options" :key="opt" :value="opt">{{ opt }}</option>
                  </select>
                  <label v-else-if="attr.type === 'checkbox' || attr.type === 'boolean'" class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-gray-200 px-4 py-3 transition hover:bg-gray-50">
                    <input
                      :checked="form.attributes[attr.slug] as boolean"
                      type="checkbox"
                      class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                      @change="handleFieldChange(attr.id, ($event.target as HTMLInputElement).checked)"
                    >
                    <span class="text-sm text-gray-700 dark:text-gray-300">Igen</span>
                  </label>
                  <input
                    v-else-if="attr.type === 'number'"
                    :value="form.attributes[attr.slug]"
                    type="number"
                    :class="inputClass"
                    @input="handleFieldChange(attr.id, ($event.target as HTMLInputElement).value)"
                  >
                  <input
                    v-else
                    :value="form.attributes[attr.slug]"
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
              <input
                :value="formattedPrice"
                type="text"
                inputmode="numeric"
                placeholder="pl. 45 000 000"
                :class="[inputClass, fieldError('price') ? inputErrorClass : '']"
                @input="onPriceInput"
              >
            </div>
            <div>
              <label :class="labelClass">Pénznem</label>
              <select v-model="form.currency" :class="selectClass">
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

      <!-- === Videó === -->
      <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-700">
          <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Videó</h3>
          <p class="text-xs text-gray-500 dark:text-gray-400">Opcionális YouTube videó link</p>
        </div>
        <div class="p-6">
          <input v-model="form.youtube_url" type="url" placeholder="https://youtube.com/watch?v=..." :class="inputClass">
        </div>
      </div>

      <!-- Actions -->
      <div class="flex items-center gap-3 pt-2">
        <button
          type="button"
          class="rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
          @click="step = 1"
        >
          Vissza
        </button>
        <button
          type="button"
          :disabled="saving"
          class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-emerald-200 transition hover:bg-emerald-700 disabled:opacity-50 dark:shadow-none"
          @click="saveEstate"
        >
          <svg v-if="saving" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
          </svg>
          Mentés és tovább a képekhez
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </div>
    </div>

    <!-- ======================== Step 3: Photos ======================== -->
    <div v-if="step === 3" class="space-y-5">
      <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-700">
          <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Képek feltöltése</h3>
          <p class="text-xs text-gray-500 dark:text-gray-400">Tölts fel legalább 1 képet. Az első kép lesz a borítókép.</p>
        </div>
        <div class="p-6">
          <PhotoUploader
            :estate-id="createdEstateId ?? undefined"
            :existing-photos="estatePhotos"
            @uploaded="onPhotosUploaded"
            @deleted="onPhotoDeleted"
            @reordered="onPhotosReordered"
          />
        </div>
      </div>

      <!-- Actions -->
      <div class="flex items-center gap-3 pt-2">
        <button
          type="button"
          class="rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
          @click="saveDraftAndExit"
        >
          Mentés piszkozatként
        </button>
        <button
          type="button"
          :disabled="saving"
          class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-emerald-200 transition hover:bg-emerald-700 disabled:opacity-50 dark:shadow-none"
          @click="submitForReview"
        >
          <svg v-if="saving" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
          </svg>
          Közzététel
        </button>
      </div>
    </div>
  </div>
</template>
