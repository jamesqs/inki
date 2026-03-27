import { useSubcategoriesStore } from './useSubcategories'

export const useSubcategoryHelpers = () => {
  const subcategoriesStore = useSubcategoriesStore()

  /**
   * Fetch subcategory attributes
   */
  const getSubcategoryAttributes = async (subcategoryId: number) => {
    try {
      const response = await subcategoriesStore.getSubcategoryAttributes(subcategoryId)
      return response.data || response || []
    } catch (error) {
      console.error('Error fetching subcategory attributes:', error)
      return []
    }
  }

  /**
   * Group attributes by their pivot.group field
   */
  const groupAttributes = (attributes: { pivot?: { order?: number; group?: string }; [key: string]: unknown }[]) => {
    if (!attributes || attributes.length === 0) {
      return {
        grouped: {} as Record<string, typeof attributes>,
        ungrouped: [] as typeof attributes,
        groupOrder: [] as string[],
      }
    }

    // Sort all attributes by pivot.order first
    const sortedAttributes = [...attributes].sort((a, b) => {
      const orderA = a.pivot?.order || 999
      const orderB = b.pivot?.order || 999
      return orderA - orderB
    })

    const grouped: Record<string, typeof attributes> = {}
    const ungrouped: typeof attributes = []
    const groupOrderMap: Record<string, number> = {}

    sortedAttributes.forEach((attr) => {
      const group = attr.pivot?.group

      if (group && group.trim() !== '') {
        // Has a group
        if (!grouped[group]) {
          grouped[group] = []
          // Store the minimum order for this group (for group ordering)
          groupOrderMap[group] = attr.pivot?.order || 999
        }
        grouped[group].push(attr)
      } else {
        // No group - add to ungrouped
        ungrouped.push(attr)
      }
    })

    // Create ordered list of group names based on their minimum order
    const groupOrder = Object.keys(grouped).sort((a, b) => {
      return groupOrderMap[a] - groupOrderMap[b]
    })

    return {
      grouped,
      ungrouped,
      groupOrder,
    }
  }

  return {
    getSubcategoryAttributes,
    groupAttributes,
  }
}
