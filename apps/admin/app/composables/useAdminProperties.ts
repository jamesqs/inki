import type { Estate, EstateApiResponse, EstateStatus } from '~/types/estate'

export const useAdminProperties = () => {
  const { api } = useApi()

  /**
   * Fetch properties with optional status filter and search filters
   */
  const fetchAdminProperties = async (
    status?: EstateStatus,
    page: number = 1,
    filters: Record<string, string | number | boolean> = {},
    perPage: number = 50, // Increased to 50 for better UX
  ): Promise<EstateApiResponse> => {
    try {
      // Use specific endpoint based on status
      let endpoint = '/estates/pending-review'
      const query: Record<string, string | number | boolean> = {
        page,
        per_page: perPage,
        ...filters,
      }

      if (status === 'archived') {
        // For archived/deleted items, use trashed query parameter (soft deletes)
        endpoint = '/estates/admin'
        query.trashed = 'only'
      } else if (status && status !== 'pending_admin_review') {
        // For other statuses, use the general endpoint with status filter
        endpoint = '/estates/admin'
        query.status = status
      } else if (!status) {
        // For "all", use general endpoint without status filter
        endpoint = '/estates/admin'
      }

      const response = await api<{ success: boolean; data: Estate[]; total?: number; per_page?: number }>(endpoint, {
        query,
      })

      // Handle response structure: { success: true, data: [...], total: X }
      if (response.success && response.data) {
        const total = response.total || response.data.length
        const actualPerPage = response.per_page || perPage

        return {
          data: response.data,
          meta: {
            total: total,
            current_page: page,
            per_page: actualPerPage,
            last_page: Math.ceil(total / actualPerPage),
            from: (page - 1) * actualPerPage + 1,
            to: Math.min(page * actualPerPage, total),
          },
          links: { first: '', last: '', prev: null, next: null },
        } as EstateApiResponse
      }

      // Fallback: if response doesn't match expected structure
      console.warn('⚠️ Unexpected response structure:', response)
      return {
        data: [],
        meta: {
          total: 0,
          current_page: 1,
          per_page: perPage,
          last_page: 1,
          from: 0,
          to: 0,
        },
        links: { first: '', last: '', prev: null, next: null },
      } as EstateApiResponse
    } catch (error) {
      console.error('❌ Error fetching admin properties:', error)
      throw error
    }
  }

  /**
   * Fetch pending properties (shortcut)
   */
  const fetchPendingProperties = async (page: number = 1): Promise<EstateApiResponse> => {
    try {
      const response = await api<EstateApiResponse>('/estates/pending', {
        query: { page },
      })
      return response
    } catch (error) {
      console.error('Error fetching pending properties:', error)
      throw error
    }
  }

  /**
   * Get single property details
   */
  const fetchAdminProperty = async (id: number | string): Promise<Estate> => {
    try {
      // Request with all relationships needed for editing
      const response = await api<{ success: boolean; data: Estate; estate?: Estate }>(`/estates/${id}`, {
        query: {
          with: 'highlight_types,photos,location,category,attributes',
        },
      })
      return response.data || response.estate || (response as unknown as Estate)
    } catch (error) {
      console.error('Error fetching admin property:', error)
      throw error
    }
  }

  /**
   * Approve a property
   */
  const approveProperty = async (id: number | string): Promise<Estate> => {
    try {
      const response = await api<{ success: boolean; message: string; property: Estate }>(
        `/estates/${id}/admin-review/approve`,
        {
          method: 'POST',
        },
      )
      return response.property
    } catch (error) {
      console.error('❌ Error approving property:', error)
      throw error
    }
  }

  /**
   * Reject a property with reason
   */
  const rejectProperty = async (id: number | string, reason: string): Promise<Estate> => {
    try {
      const response = await api<{ success: boolean; message: string; property: Estate }>(`/estates/${id}/reject`, {
        method: 'POST',
        body: { rejection_reason: reason },
      })
      return response.property
    } catch (error) {
      console.error('❌ Error rejecting property:', error)
      throw error
    }
  }

  /**
   * Get property counts by status
   */
  const getPropertyCounts = async (): Promise<Record<string, number>> => {
    try {
      // Use dedicated counts endpoint if available, otherwise fetch all properties
      const response = await api<{ success: boolean; counts?: Record<string, number> }>('/estates/counts')

      if (response.success && response.counts) {
        return response.counts
      }

      // Fallback: Fetch ALL properties (no status filter, high pagination limit)
      const allProperties = await fetchAdminProperties(undefined, 1, {}, 1000)

      const counts: Record<string, number> = {
        all: 0,
        pending_admin_review: 0,
        approved: 0,
        returned_to_draft: 0,
        archived: 0,
      }

      allProperties.data.forEach((estate) => {
        // Only count non-deleted items for status counts (except archived which IS deleted)
        const isDeleted = !!estate.deleted_at

        if (isDeleted) {
          // Deleted items only count towards archived
          counts.archived++
        } else {
          // Non-deleted items count towards all and their specific status
          counts.all++
          if (estate.status) {
            counts[estate.status] = (counts[estate.status] || 0) + 1
          }
        }
      })

      return counts
    } catch (error) {
      console.error('Error getting property counts:', error)
      return {
        all: 0,
        pending_admin_review: 0,
        approved: 0,
        returned_to_draft: 0,
        archived: 0,
      }
    }
  }

  /**
   * Fetch featured properties
   */
  const fetchFeaturedProperties = async (
    activeOnly: boolean = false,
    page: number = 1,
    perPage: number = 50,
    type?: string, // 'homepage', 'central', etc.
  ): Promise<EstateApiResponse> => {
    try {
      const query: Record<string, string | number | boolean> = {
        page,
        per_page: perPage,
      }

      if (activeOnly) {
        query.active_only = true
      }

      if (type) {
        query.type = type
      }

      const response = await api<{
        success?: boolean
        data: Estate[]
        meta?: EstateApiResponse['meta']
        links?: EstateApiResponse['links']
        total?: number
      }>('/estates/featured', { query })

      // Handle Laravel Resource Collection format (has data, links, meta directly)
      if (response.data && response.meta) {
        return {
          data: response.data,
          meta: response.meta,
          links: response.links || { first: '', last: '', prev: null, next: null },
        } as EstateApiResponse
      }

      // Handle custom success format (backward compatibility)
      if (response.success && response.data) {
        return {
          data: response.data,
          meta: {
            total: response.total || response.data.length,
            current_page: page,
            per_page: perPage,
            last_page: Math.ceil((response.total || response.data.length) / perPage),
            from: (page - 1) * perPage + 1,
            to: Math.min(page * perPage, response.total || response.data.length),
          },
          links: { first: '', last: '', prev: null, next: null },
        } as EstateApiResponse
      }

      return {
        data: [],
        meta: {
          total: 0,
          current_page: 1,
          per_page: perPage,
          last_page: 1,
          from: 0,
          to: 0,
        },
        links: { first: '', last: '', prev: null, next: null },
      } as EstateApiResponse
    } catch (error) {
      console.error('❌ Error fetching featured properties:', error)
      throw error
    }
  }

  /**
   * Set property as featured (adds highlight type)
   */
  const setFeatured = async (
    id: number | string,
    featuredFrom?: string,
    featuredUntil?: string,
    featuredOrder: number = 0,
    highlightTypeSlug: string = 'homepage',
  ): Promise<Estate> => {
    try {
      const body: Record<string, string | number> = {
        highlight_type_slug: highlightTypeSlug,
        featured_order: featuredOrder,
      }

      if (featuredFrom) {
        body.featured_from = featuredFrom
      }

      if (featuredUntil) {
        body.featured_until = featuredUntil
      }

      const response = await api<{ data?: Estate } & Estate>(`/estates/${id}/highlights`, {
        method: 'POST',
        body,
      })
      // Handle both formats: { data: Estate } or { success: true, data: Estate }
      return response.data || response
    } catch (error) {
      console.error('❌ Error setting featured:', error)
      throw error
    }
  }

  /**
   * Remove featured status from property (removes highlight type)
   */
  const removeFeatured = async (id: number | string, highlightTypeSlug: string = 'homepage'): Promise<Estate> => {
    try {
      const response = await api<{ data?: Estate } & Estate>(`/estates/${id}/highlights/${highlightTypeSlug}`, {
        method: 'DELETE',
      })
      // Handle both formats: { data: Estate } or { success: true, data: Estate }
      return response.data || response
    } catch (error) {
      console.error('❌ Error removing featured:', error)
      throw error
    }
  }

  /**
   * Update featured properties order
   */
  const updateFeaturedOrder = async (
    orders: Array<{ id: number; order: number }>,
    type: string = 'homepage',
  ): Promise<void> => {
    try {
      await api<{ success: boolean }>('/estates/featured/order', {
        method: 'POST',
        body: { orders, type },
      })
    } catch (error) {
      console.error('❌ Error updating featured order:', error)
      throw error
    }
  }

  return {
    fetchAdminProperties,
    fetchPendingProperties,
    fetchAdminProperty,
    approveProperty,
    rejectProperty,
    getPropertyCounts,
    fetchFeaturedProperties,
    setFeatured,
    removeFeatured,
    updateFeaturedOrder,
  }
}
