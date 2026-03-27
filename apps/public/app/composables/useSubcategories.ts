import type { Subcategory, Attribute, GroupedAttributes } from '~/types'
import { ref } from 'vue'

interface ApiDataResponse<T> {
  data?: T
}

const subcategories = ref<Subcategory[]>([])
const subcategoriesLoading = ref(false)
const subcategoriesError = ref<string | null>(null)

export const useSubcategories = () => {
  const config = useRuntimeConfig()

  /**
   * Fetch subcategories for a specific category
   */
  const getSubcategoriesByCategory = async (categoryId: number): Promise<Subcategory[]> => {
    subcategoriesLoading.value = true
    subcategoriesError.value = null

    try {
      const response = await $fetch<ApiDataResponse<Subcategory[]> | Subcategory[]>(
        `${config.public.apiUrl}/public/v1/category/${categoryId}/subcategories`
      )
      const subcats = (response as ApiDataResponse<Subcategory[]>).data || (response as Subcategory[]) || []

      // Cache subcategories
      subcategories.value = subcats
      return subcats
    } catch (error) {
      subcategoriesError.value = 'Failed to load subcategories'
      throw error
    } finally {
      subcategoriesLoading.value = false
    }
  }

  /**
   * Fetch attributes for a specific subcategory
   */
  const getSubcategoryAttributes = async (subcategoryId: number): Promise<Attribute[]> => {
    subcategoriesLoading.value = true
    subcategoriesError.value = null

    try {
      const response = await $fetch<ApiDataResponse<Attribute[]> | Attribute[]>(
        `${config.public.apiUrl}/public/v1/subcategory/${subcategoryId}/attributes`
      )
      return (response as ApiDataResponse<Attribute[]>).data || (response as Attribute[]) || []
    } catch (error) {
      subcategoriesError.value = 'Failed to load attributes'
      throw error
    } finally {
      subcategoriesLoading.value = false
    }
  }

  /**
   * Get subcategory by ID
   */
  const getSubcategoryById = async (subcategoryId: number): Promise<Subcategory | null> => {
    try {
      const response = await $fetch(`${config.public.apiUrl}/public/v1/subcategory/${subcategoryId}`)
      return response as Subcategory
    } catch {
      return null
    }
  }

  /**
   * Get subcategory by slug
   */
  const getSubcategoryBySlug = (slug: string): Subcategory | undefined => {
    return subcategories.value.find((sub) => sub.slug === slug)
  }

  /**
   * Group attributes by their group field and sort by order
   */
  const groupAttributes = (attributes: Attribute[]): GroupedAttributes => {
    const grouped: Record<string, Attribute[]> = {}
    const ungrouped: Attribute[] = []

    // Sort by order first
    const sorted = [...attributes].sort((a, b) => (a.pivot?.order || 0) - (b.pivot?.order || 0))

    sorted.forEach((attr) => {
      if (attr.pivot?.group) {
        if (!grouped[attr.pivot.group]) {
          grouped[attr.pivot.group] = []
        }
        grouped[attr.pivot.group].push(attr)
      } else {
        ungrouped.push(attr)
      }
    })

    // Sort groups by the order of their first attribute
    const groupOrder = Object.keys(grouped).sort((a, b) => {
      const aFirst = grouped[a][0]?.pivot?.order || 0
      const bFirst = grouped[b][0]?.pivot?.order || 0
      return aFirst - bFirst
    })

    return { grouped, ungrouped, groupOrder }
  }

  /**
   * Get subcategory options for select dropdown
   */
  const subcategoryOptions = computed(() =>
    subcategories.value.map((sub) => ({
      label: sub.name,
      value: sub.id,
      slug: sub.slug,
    }))
  )

  return {
    subcategories: readonly(subcategories),
    subcategoriesLoading: readonly(subcategoriesLoading),
    subcategoriesError: readonly(subcategoriesError),
    getSubcategoriesByCategory,
    getSubcategoryAttributes,
    getSubcategoryById,
    getSubcategoryBySlug,
    groupAttributes,
    subcategoryOptions,
  }
}
