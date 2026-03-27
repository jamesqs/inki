<template>
  <div class="relative">
    <!-- Trigger Button -->
    <button
      class="w-full flex items-center justify-between px-4 py-2.5 text-sm rounded-xl transition-colors text-left"
      :class="customClasses"
      @click="isOpen = !isOpen"
    >
      <div class="flex items-center gap-2 min-w-0">
        <component :is="selectedIcon" class="w-5 h-5 text-gray-400 flex-shrink-0" />
        <span class="truncate text-gray-900">
          {{ displayLabel }}
        </span>
      </div>
      <ChevronDownIcon
        class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200"
        :class="{ 'rotate-180': isOpen }"
      />
    </button>

    <!-- Dropdown Panel -->
    <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0 scale-95"
      enter-to-class="opacity-100 scale-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="opacity-100 scale-100"
      leave-to-class="opacity-0 scale-95"
    >
      <div
        v-if="isOpen"
        class="absolute z-50 mt-2 w-full min-w-[280px] bg-white rounded-xl shadow-lg ring-1 ring-gray-200 overflow-hidden"
      >
        <!-- Sliding Container -->
        <div class="relative overflow-hidden">
          <div
            class="flex transition-transform duration-300 ease-out"
            :style="{ transform: `translateX(${showSubcategories ? '-100%' : '0'})` }"
          >
            <!-- Panel 1: Categories -->
            <div class="w-full flex-shrink-0">
              <div class="p-2 max-h-[320px] overflow-y-auto">
                <!-- "All" Option -->
                <button
                  class="w-full flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-colors hover:bg-gray-50"
                  :class="!selectedCategorySlug ? 'bg-primary/10 text-primary' : 'text-gray-700'"
                  @click="selectAll"
                >
                  Minden
                </button>

                <!-- Divider -->
                <div class="border-b border-gray-100 mx-2 my-1" />

                <button
                  v-for="category in categories"
                  :key="category.id"
                  class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-sm transition-colors hover:bg-gray-50"
                  :class="
                    selectedCategorySlug === category.slug ? 'bg-primary/10 text-primary font-medium' : 'text-gray-700'
                  "
                  @click="openSubcategories(category)"
                >
                  <span class="font-medium">{{ category.name }}</span>
                  <ChevronRightIcon class="w-4 h-4 text-gray-400" />
                </button>
              </div>
            </div>

            <!-- Panel 2: Subcategories -->
            <div class="w-full flex-shrink-0">
              <div class="p-2 max-h-[320px] overflow-y-auto">
                <!-- Back Button -->
                <button
                  class="w-full flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm text-gray-500 hover:bg-gray-50 transition-colors mb-1"
                  @click="goBack"
                >
                  <ChevronLeftIcon class="w-4 h-4" />
                  <span>Vissza</span>
                </button>

                <!-- Divider -->
                <div class="border-b border-gray-100 mx-2 mb-1" />

                <!-- Loading State -->
                <div v-if="subcategoriesLoading" class="flex items-center justify-center py-6">
                  <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-primary" />
                </div>

                <template v-else>
                  <!-- "All" Option for this category -->
                  <button
                    class="w-full flex items-center px-3 py-2.5 rounded-lg text-sm font-medium transition-colors hover:bg-gray-50"
                    :class="
                      selectedCategorySlug === pendingCategory?.slug && !selectedSubcategorySlug
                        ? 'bg-primary/10 text-primary'
                        : 'text-gray-700'
                    "
                    @click="selectCategoryOnly"
                  >
                    Összes {{ pendingCategory?.name?.toLowerCase() }}
                  </button>

                  <!-- Subcategories -->
                  <button
                    v-for="sub in loadedSubcategories"
                    :key="sub.id"
                    class="w-full flex items-center px-3 py-2.5 rounded-lg text-sm transition-colors hover:bg-gray-50"
                    :class="
                      selectedSubcategorySlug === sub.slug ? 'bg-primary/10 text-primary font-medium' : 'text-gray-700'
                    "
                    @click="selectSubcategory(sub)"
                  >
                    {{ sub.name }}
                  </button>
                </template>
              </div>
            </div>
          </div>
        </div>
      </div>
    </Transition>

    <!-- Click Outside Handler -->
    <div v-if="isOpen" class="fixed inset-0 z-40" @click="handleClickOutside" />
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { ChevronDownIcon, ChevronRightIcon, ChevronLeftIcon } from '@heroicons/vue/20/solid'
import { Squares2X2Icon } from '@heroicons/vue/24/outline'
import type { Category, Subcategory } from '~/types'

interface Props {
  modelValue?: {
    categorySlug: string | null
    subcategorySlug: string | null
  }
  placeholder?: string
  customClasses?: string
}

const props = withDefaults(defineProps<Props>(), {
  modelValue: () => ({ categorySlug: null, subcategorySlug: null }),
  placeholder: 'Ingatlan típusa',
  customClasses: '',
})

const emit = defineEmits<{
  (e: 'update:modelValue', value: { categorySlug: string | null; subcategorySlug: string | null }): void
}>()

// Composables
const { categories, loadCategories, getCategoryBySlug } = useCategories()
const { getSubcategoriesByCategory, subcategoriesLoading } = useSubcategories()

// State
const isOpen = ref(false)
const showSubcategories = ref(false)
const pendingCategory = ref<Category | null>(null)
const loadedSubcategories = ref<Subcategory[]>([])

// Selected values (synced with modelValue)
const selectedCategorySlug = ref<string | null>(props.modelValue?.categorySlug || null)
const selectedSubcategorySlug = ref<string | null>(props.modelValue?.subcategorySlug || null)

// Load categories on mount
await loadCategories()

// Computed
const displayLabel = computed(() => {
  if (selectedSubcategorySlug.value) {
    const sub = loadedSubcategories.value.find((s) => s.slug === selectedSubcategorySlug.value)
    if (sub) return sub.name
  }
  if (selectedCategorySlug.value) {
    const cat = getCategoryBySlug(selectedCategorySlug.value)
    return cat ? cat.name : 'Minden'
  }
  return 'Minden'
})

const selectedIcon = computed(() => Squares2X2Icon)

// Watch for external modelValue changes
watch(
  () => props.modelValue,
  (newVal) => {
    if (newVal) {
      selectedCategorySlug.value = newVal.categorySlug
      selectedSubcategorySlug.value = newVal.subcategorySlug
    }
  },
  { deep: true }
)

// Methods
const openSubcategories = async (category: Category) => {
  pendingCategory.value = category
  showSubcategories.value = true

  // Load subcategories
  try {
    loadedSubcategories.value = await getSubcategoriesByCategory(category.id)
  } catch {
    loadedSubcategories.value = []
  }
}

const selectCategoryOnly = () => {
  if (pendingCategory.value) {
    selectedCategorySlug.value = pendingCategory.value.slug
    selectedSubcategorySlug.value = null

    emit('update:modelValue', {
      categorySlug: pendingCategory.value.slug,
      subcategorySlug: null,
    })
  }

  closeDropdown()
}

const selectSubcategory = (subcategory: Subcategory) => {
  if (pendingCategory.value) {
    selectedCategorySlug.value = pendingCategory.value.slug
    selectedSubcategorySlug.value = subcategory.slug

    emit('update:modelValue', {
      categorySlug: pendingCategory.value.slug,
      subcategorySlug: subcategory.slug,
    })
  }

  closeDropdown()
}

const selectAll = () => {
  selectedCategorySlug.value = null
  selectedSubcategorySlug.value = null

  emit('update:modelValue', {
    categorySlug: null,
    subcategorySlug: null,
  })

  closeDropdown()
}

const goBack = () => {
  showSubcategories.value = false
  pendingCategory.value = null
}

const handleClickOutside = () => {
  // If we're in subcategories view, select "all" for that category
  if (showSubcategories.value && pendingCategory.value) {
    selectedCategorySlug.value = pendingCategory.value.slug
    selectedSubcategorySlug.value = null

    emit('update:modelValue', {
      categorySlug: pendingCategory.value.slug,
      subcategorySlug: null,
    })
  }

  closeDropdown()
}

const closeDropdown = () => {
  isOpen.value = false
  // Reset after animation
  setTimeout(() => {
    showSubcategories.value = false
    pendingCategory.value = null
  }, 200)
}
</script>
