import type { Category } from '~/types'
import { ref } from 'vue'

const categories = ref<Category[]>([])
const categoriesLoading = ref(false)
const categoriesError = ref<string | null>(null)

export const useCategories = () => {
  const { fetchCategories } = useApi()

  const loadCategories = async () => {
    if (categories.value.length > 0) {
      return categories.value // Return cached categories
    }

    categoriesLoading.value = true
    categoriesError.value = null

    try {
      const response = await fetchCategories()
      categories.value = Array.isArray(response) ? response : response.data || []
      return categories.value
    } catch (error) {
      categoriesError.value = 'Failed to load categories'
      throw error
    } finally {
      categoriesLoading.value = false
    }
  }

  const getCategoryBySlug = (slug: string) => {
    return categories.value.find((category) => category.slug === slug)
  }

  const getCategoryById = (id: number) => {
    return categories.value.find((category) => category.id === id)
  }

  const categoryOptions = computed(() =>
    categories.value.map((category) => ({
      label: category.name,
      value: category.slug,
    }))
  )

  const categoryMenuItems = computed(() => [
    categories.value.map((category) => ({
      label: category.name,
      to: `/category/${category.slug}`,
    })),
  ])

  return {
    categories: readonly(categories),
    categoriesLoading: readonly(categoriesLoading),
    categoriesError: readonly(categoriesError),
    loadCategories,
    getCategoryBySlug,
    getCategoryById,
    categoryOptions,
    categoryMenuItems,
  }
}
