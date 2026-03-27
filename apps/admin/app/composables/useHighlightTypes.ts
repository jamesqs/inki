import type { Estate } from '~/types/estate'

export interface HighlightType {
  id: number
  name: string
  slug: string
  description: string
  active_estates_count?: number
  estates_count?: number
}

export interface HighlightPivot {
  highlight_type_id: number
  estate_id: number
  featured_from: string | null
  featured_until: string | null
  featured_order: number
  created_at: string
  updated_at: string
}

export interface EstateWithHighlights extends Estate {
  highlight_types?: Array<HighlightType & { pivot: HighlightPivot }>
}

export const useHighlightTypes = () => {
  const { api } = useApi()

  /**
   * Fetch all highlight types with statistics
   */
  const fetchHighlightTypes = async (): Promise<HighlightType[]> => {
    try {
      const response = await api<{ data: HighlightType[] }>('/highlights/statistics')
      return response.data
    } catch (error) {
      console.error('Error fetching highlight types:', error)
      throw error
    }
  }

  /**
   * Fetch estates by highlight type
   */
  const fetchEstatesByHighlightType = async (slug: string): Promise<Estate[]> => {
    try {
      const response = await api<{ data: Estate[] }>(`/highlights/${slug}/estates`)
      return response.data
    } catch (error) {
      console.error('Error fetching estates by highlight type:', error)
      throw error
    }
  }

  /**
   * Add highlight to estate
   */
  const addHighlight = async (
    estateId: number | string,
    highlightTypeId: number,
    featuredFrom?: string | null,
    featuredUntil?: string | null,
    featuredOrder: number = 0,
  ): Promise<void> => {
    try {
      // Prepare the request body
      const body: Record<string, string | number | null> = {
        highlight_type_id: highlightTypeId,
        featured_order: featuredOrder,
      }

      // Convert datetime-local format to ISO 8601 with seconds
      if (featuredFrom && featuredFrom.trim() !== '') {
        // datetime-local gives us: "2025-01-13T15:30"
        // Backend needs: "2025-01-13 15:30:00" or "2025-01-13T15:30:00"
        body.featured_from = featuredFrom.includes(':')
          ? `${featuredFrom}:00` // Add seconds
          : featuredFrom
      }

      if (featuredUntil && featuredUntil.trim() !== '') {
        body.featured_until = featuredUntil.includes(':')
          ? `${featuredUntil}:00` // Add seconds
          : featuredUntil
      }

      await api(`/estates/${estateId}/highlights`, {
        method: 'POST',
        body,
      })
    } catch (error) {
      console.error('Error adding highlight:', error)
      throw error
    }
  }

  /**
   * Remove highlight from estate
   */
  const removeHighlight = async (estateId: number | string, highlightTypeId: number): Promise<void> => {
    try {
      await api(`/estates/${estateId}/highlights/${highlightTypeId}`, {
        method: 'DELETE',
      })
    } catch (error) {
      console.error('Error removing highlight:', error)
      throw error
    }
  }

  /**
   * Update highlight order for a specific highlight type
   */
  const updateHighlightOrder = async (
    highlightTypeId: number,
    orders: Array<{ estate_id: number; order: number }>,
  ): Promise<void> => {
    try {
      await api(`/highlights/${highlightTypeId}/order`, {
        method: 'POST',
        body: { orders },
      })
    } catch (error) {
      console.error('Error updating highlight order:', error)
      throw error
    }
  }

  /**
   * Get highlight types for an estate
   */
  const getEstateHighlights = (estate: EstateWithHighlights): HighlightType[] => {
    return estate.highlight_types || []
  }

  /**
   * Check if estate has a specific highlight type
   */
  const hasHighlightType = (estate: EstateWithHighlights, slug: string): boolean => {
    return (estate.highlight_types || []).some((ht) => ht.slug === slug)
  }

  /**
   * Get highlight badge color by slug
   */
  const getHighlightBadgeColor = (slug: string): string => {
    const colors: Record<string, string> = {
      homepage: 'blue',
      central: 'purple',
      featured: 'amber',
    }
    return colors[slug] || 'gray'
  }

  /**
   * Get highlight badge label by slug
   */
  const getHighlightBadgeLabel = (slug: string): string => {
    const labels: Record<string, string> = {
      homepage: 'Főoldali',
      central: 'Központi',
      featured: 'Kiemelt',
    }
    return labels[slug] || slug
  }

  return {
    fetchHighlightTypes,
    fetchEstatesByHighlightType,
    addHighlight,
    removeHighlight,
    updateHighlightOrder,
    getEstateHighlights,
    hasHighlightType,
    getHighlightBadgeColor,
    getHighlightBadgeLabel,
  }
}
