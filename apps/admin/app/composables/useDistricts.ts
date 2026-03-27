import { defineStore } from 'pinia'
import type { PaginatedResponse, PaginationMeta, PaginationLinks } from '~/types/api'

export interface District {
  id: number
  name: string
  slug?: string
  location_id: number
  location?: {
    id: number
    name: string
    slug?: string
  }
  importance?: number
  lat?: number | null
  lng?: number | null
  created_at?: string
  updated_at?: string
}

export const useDistrictsStore = defineStore('districts', {
  state: () => ({
    districts: [] as District[],
    loading: false,
    error: null as string | null,
    pagination: null as PaginationMeta | null,
    paginationLinks: null as PaginationLinks | null,
  }),

  actions: {
    async fetchDistricts(raw = false, page = 1, locationId?: number) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        const query: Record<string, string | number | boolean> = {}
        if (raw) {
          query.raw = true
        } else {
          query.page = page
        }
        if (locationId) {
          query.location_id = locationId
        }

        const response = await api<Record<string, unknown>>('/districts', { query })

        if (raw) {
          if (Array.isArray(response)) {
            this.districts = response
          } else if (response.data && Array.isArray(response.data)) {
            this.districts = response.data
          } else {
            this.districts = []
          }
          this.pagination = null
          this.paginationLinks = null
        } else {
          const paginatedResponse = response as PaginatedResponse<District>
          this.districts = paginatedResponse.data
          this.pagination = paginatedResponse.meta
          this.paginationLinks = paginatedResponse.links
        }
      } catch (err) {
        console.error('Error fetching districts:', err)
        this.error = err instanceof Error ? err.message : 'Failed to fetch districts'
      } finally {
        this.loading = false
      }
    },

    async goToPage(page: number) {
      if (this.pagination) {
        await this.fetchDistricts(false, page)
      }
    },

    async nextPage() {
      if (this.pagination && this.pagination.current_page < this.pagination.last_page) {
        await this.fetchDistricts(false, this.pagination.current_page + 1)
      }
    },

    async prevPage() {
      if (this.pagination && this.pagination.current_page > 1) {
        await this.fetchDistricts(false, this.pagination.current_page - 1)
      }
    },
  },

  getters: {
    getDistrictById: (state) => (id: number) => {
      return state.districts.find((d) => d.id === id)
    },

    hasPagination: (state) => !!state.pagination,

    hasNextPage: (state) => {
      return state.pagination ? state.pagination.current_page < state.pagination.last_page : false
    },

    hasPrevPage: (state) => {
      return state.pagination ? state.pagination.current_page > 1 : false
    },

    currentPage: (state) => state.pagination?.current_page || 1,

    totalPages: (state) => state.pagination?.last_page || 1,

    totalItems: (state) => state.pagination?.total || state.districts.length,
  },
})
