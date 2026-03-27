<template>
  <TransitionRoot appear :show="modelValue" as="template">
    <Dialog as="div" class="relative z-50" @close="closeModal">
      <TransitionChild
        as="template"
        enter="duration-300 ease-out"
        enter-from="opacity-0"
        enter-to="opacity-100"
        leave="duration-200 ease-in"
        leave-from="opacity-100"
        leave-to="opacity-0"
      >
        <div class="fixed inset-0 bg-black/50" />
      </TransitionChild>

      <div class="fixed inset-0 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
          <TransitionChild
            as="template"
            enter="duration-300 ease-out"
            enter-from="opacity-0 scale-95"
            enter-to="opacity-100 scale-100"
            leave="duration-200 ease-in"
            leave-from="opacity-100 scale-100"
            leave-to="opacity-0 scale-95"
          >
            <DialogPanel
              class="w-full max-w-3xl transform rounded-[2rem] bg-white shadow-xl transition-all overflow-hidden"
            >
              <!-- Header -->
              <div class="bg-gray-100 px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                  <div>
                    <DialogTitle class="text-xl font-bold text-gray-900"> Részletes keresés </DialogTitle>
                    <p class="text-sm text-gray-500 mt-1">Válassz kategóriát és alkategóriát a további szűrőkhöz</p>
                  </div>
                  <button
                    class="text-gray-400 hover:text-gray-600 transition-colors p-2 hover:bg-gray-200 rounded-full"
                    @click="closeModal"
                  >
                    <XMarkIcon class="w-5 h-5" />
                  </button>
                </div>
              </div>

              <!-- Content -->
              <div class="p-6 lg:p-8 max-h-[70vh] overflow-y-auto">
                <!-- Listing Type & Location -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                  <div>
                    <label class="text-gray-700 text-sm font-medium mb-1.5 block">Értékesítés módja</label>
                    <InkiSelect
                      v-model="localFilters.listing_type"
                      :options="listingTypeOptions"
                      placeholder="Eladó vagy kiadó?"
                      custom-classes="bg-white border-gray-200 shadow-sm"
                      :clearable="true"
                    />
                  </div>
                  <div>
                    <label class="text-gray-700 text-sm font-medium mb-1.5 block">Helyszín</label>
                    <LocationSelector
                      v-model="selectedLocations"
                      placeholder="Válassz helyszínt"
                      :max-visible-badges="2"
                      custom-classes="bg-white border-gray-200 shadow-sm"
                    />
                  </div>
                </div>

                <!-- Category & Subcategory Selection -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                  <div>
                    <label class="text-gray-700 text-sm font-medium mb-1.5 block">Kategória</label>
                    <InkiSelect
                      v-model="localFilters.category_slug"
                      :options="categoryOptions"
                      placeholder="Válassz kategóriát"
                      custom-classes="bg-white border-gray-200 shadow-sm"
                      @update:model-value="handleCategoryChange"
                    />
                  </div>
                  <div>
                    <label class="text-gray-700 text-sm font-medium mb-1.5 block">Alkategória</label>
                    <InkiSelect
                      v-model="localFilters.subcategory_id"
                      :options="subcategorySelectOptions"
                      placeholder="Válassz alkategóriát"
                      custom-classes="bg-white border-gray-200 shadow-sm"
                      :disabled="!localFilters.category_slug || subcategoriesLoading"
                      @update:model-value="handleSubcategoryChange"
                    />
                  </div>
                </div>

                <!-- Loading state -->
                <div v-if="attributesLoading" class="flex items-center justify-center py-8">
                  <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary" />
                  <span class="ml-3 text-gray-500">Mezők betöltése...</span>
                </div>

                <!-- No subcategory selected -->
                <div v-else-if="!localFilters.subcategory_id" class="text-center py-8 text-gray-500">
                  <AdjustmentsHorizontalIcon class="w-12 h-12 mx-auto mb-3 text-gray-300" />
                  <p>Válassz kategóriát és alkategóriát a részletes szűrőkhöz</p>
                </div>

                <!-- Attribute Filters -->
                <div v-else-if="groupedAttributes.groupOrder.length > 0 || groupedAttributes.ungrouped.length > 0">
                  <!-- Grouped Attributes -->
                  <div v-for="groupName in groupedAttributes.groupOrder" :key="groupName" class="mb-8">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4 pb-2 border-b border-gray-200">
                      {{ groupName }}
                    </h3>
                    <div class="space-y-6">
                      <div v-for="attribute in groupedAttributes.grouped[groupName]" :key="attribute.id">
                        <AttributeInput v-model="attributeValues[attribute.slug]" :attribute="attribute" />
                      </div>
                    </div>
                  </div>

                  <!-- Ungrouped Attributes -->
                  <div v-if="groupedAttributes.ungrouped.length > 0" class="mb-8">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4 pb-2 border-b border-gray-200">Egyéb szűrők</h3>
                    <div class="space-y-6">
                      <div v-for="attribute in groupedAttributes.ungrouped" :key="attribute.id">
                        <AttributeInput v-model="attributeValues[attribute.slug]" :attribute="attribute" />
                      </div>
                    </div>
                  </div>
                </div>

                <!-- No searchable attributes available -->
                <div v-else class="text-center py-8 text-gray-500">
                  <AdjustmentsHorizontalIcon class="w-12 h-12 mx-auto mb-3 text-gray-300" />
                  <p>Ehhez az alkategóriához nincs kereshető mező beállítva</p>
                </div>
              </div>

              <!-- Footer -->
              <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                <button
                  class="text-gray-600 hover:text-gray-800 font-medium text-sm transition-colors"
                  @click="resetFilters"
                >
                  Szűrők törlése
                </button>
                <div class="flex items-center gap-3">
                  <button
                    class="px-4 py-2 text-gray-600 hover:text-gray-800 font-medium transition-colors"
                    @click="closeModal"
                  >
                    Mégse
                  </button>
                  <InkiButton variant="primary" @click="applyFilters"> Keresés alkalmazása </InkiButton>
                </div>
              </div>
            </DialogPanel>
          </TransitionChild>
        </div>
      </div>
    </Dialog>
  </TransitionRoot>
</template>

<script setup lang="ts">
import { ref, watch, computed } from 'vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon, AdjustmentsHorizontalIcon } from '@heroicons/vue/24/outline'
import type { Attribute, GroupedAttributes } from '~/types'

interface Props {
  modelValue: boolean
  initialFilters?: {
    listing_type?: string | null
    locations?: Array<{ label: string; value: string }>
    category_slug?: string | null
    subcategory_id?: number | null
    attributes?: Record<string, string | number | boolean | string[] | { min: number | null; max: number | null }>
  }
}

const props = withDefaults(defineProps<Props>(), {
  initialFilters: () => ({}),
})

const emit = defineEmits<{
  (e: 'update:modelValue', value: boolean): void
  (
    e: 'apply',
    filters: {
      listing_type: string | null
      location_slugs: string[]
      category_slug: string | null
      subcategory_slug: string | null
      attributes: Record<string, string | number | boolean | string[] | { min: number | null; max: number | null }>
    }
  ): void
}>()

// Composables
const { loadCategories, categoryOptions, getCategoryBySlug } = useCategories()
const { getSubcategoriesByCategory, getSubcategoryAttributes, groupAttributes, subcategoriesLoading } =
  useSubcategories()

type AttributeValue = string | number | boolean | string[] | { min: number | null; max: number | null } | null

interface SubcategoryOption {
  id: number
  name: string
  slug: string
}

// Listing type options
const listingTypeOptions = [
  { label: 'Eladó', value: 'sale' },
  { label: 'Kiadó', value: 'rent' },
]

// State
const localFilters = ref({
  listing_type: props.initialFilters.listing_type || null,
  category_slug: props.initialFilters.category_slug || null,
  subcategory_id: props.initialFilters.subcategory_id || null,
})

// Location selection (array of badge objects with value property)
const selectedLocations = ref<Array<{ label: string; value: string }>>(props.initialFilters.locations || [])

const subcategories = ref<SubcategoryOption[]>([])
const attributes = ref<Attribute[]>([])
const attributeValues = ref<Record<string, AttributeValue>>(props.initialFilters.attributes || {})
const attributesLoading = ref(false)

// Computed
const subcategorySelectOptions = computed(() =>
  subcategories.value.map((sub) => ({
    label: sub.name,
    value: sub.id,
  }))
)

const groupedAttributes = computed<GroupedAttributes>(() => {
  if (attributes.value.length === 0) {
    return { grouped: {}, ungrouped: [], groupOrder: [] }
  }
  return groupAttributes(attributes.value)
})

const selectedSubcategory = computed(() => subcategories.value.find((s) => s.id === localFilters.value.subcategory_id))

// Load categories on mount
await loadCategories()

// Watch for initial filters - sync when modal opens or filters change
watch(
  () => props.initialFilters,
  (newFilters) => {
    if (newFilters.listing_type !== undefined) {
      localFilters.value.listing_type = newFilters.listing_type
    }
    if (newFilters.locations && newFilters.locations.length > 0) {
      selectedLocations.value = [...newFilters.locations]
    }
    if (newFilters.category_slug) {
      localFilters.value.category_slug = newFilters.category_slug
    }
    if (newFilters.subcategory_id) {
      localFilters.value.subcategory_id = newFilters.subcategory_id
    }
    if (newFilters.attributes) {
      attributeValues.value = { ...newFilters.attributes }
    }
  },
  { deep: true, immediate: true }
)

// Handle category change
const handleCategoryChange = async (categorySlug: string | null) => {
  localFilters.value.subcategory_id = null
  attributes.value = []
  attributeValues.value = {}
  subcategories.value = []

  if (!categorySlug) return

  const category = getCategoryBySlug(categorySlug)
  if (!category) return

  try {
    subcategories.value = await getSubcategoriesByCategory(category.id)
  } catch {
    // Subcategory loading failed silently - UI shows empty list
  }
}

// Handle subcategory change
const handleSubcategoryChange = async (subcategoryId: number | null) => {
  attributes.value = []
  attributeValues.value = {}

  if (!subcategoryId) return

  attributesLoading.value = true
  try {
    const allAttributes = await getSubcategoryAttributes(subcategoryId)
    // Filter only searchable attributes (pivot.searchable === true)
    const searchableAttributes = allAttributes.filter((attr) => attr.pivot?.searchable === true)
    // If no searchable attributes are set, show all attributes as fallback
    attributes.value = searchableAttributes.length > 0 ? searchableAttributes : allAttributes
  } catch {
    // Attribute loading failed silently - UI shows empty state
  } finally {
    attributesLoading.value = false
  }
}

// Load subcategories if category is pre-selected
watch(
  () => props.modelValue,
  async (isOpen) => {
    if (isOpen && localFilters.value.category_slug && subcategories.value.length === 0) {
      await handleCategoryChange(localFilters.value.category_slug)
      if (localFilters.value.subcategory_id) {
        await handleSubcategoryChange(localFilters.value.subcategory_id)
      }
    }
  },
  { immediate: true }
)

// Methods
const closeModal = () => {
  emit('update:modelValue', false)
}

const resetFilters = () => {
  localFilters.value.listing_type = null
  selectedLocations.value = []
  attributeValues.value = {}
}

const applyFilters = () => {
  // Filter out empty values and handle range objects
  const cleanAttributes: Record<
    string,
    string | number | boolean | string[] | { min: number | null; max: number | null }
  > = {}
  for (const [key, value] of Object.entries(attributeValues.value)) {
    if (value === null || value === undefined || value === '' || value === false) {
      continue
    }

    // Handle range objects from RangeSlider
    if (typeof value === 'object' && 'min' in value && 'max' in value) {
      // Only include if at least one value is set
      if (value.min !== null || value.max !== null) {
        cleanAttributes[key] = value
      }
    } else if (Array.isArray(value) && value.length > 0) {
      // Handle multiselect arrays
      cleanAttributes[key] = value
    } else {
      // Handle other values
      cleanAttributes[key] = value
    }
  }

  // Extract location slugs from selected locations
  const locationSlugs = selectedLocations.value.map((loc) => loc.value)

  emit('apply', {
    listing_type: localFilters.value.listing_type,
    location_slugs: locationSlugs,
    locations: [...selectedLocations.value], // Full objects for SearchBar display
    category_slug: localFilters.value.category_slug,
    subcategory_slug: selectedSubcategory.value?.slug || null,
    attributes: cleanAttributes,
  })
  closeModal()
}
</script>
