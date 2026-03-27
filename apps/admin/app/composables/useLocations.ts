// stores/locations.ts
import { defineStore } from 'pinia'
import type { PaginatedResponse, PaginationMeta, PaginationLinks } from '~/types/api'

export interface Location {
  id: string
  name: string
  slug?: string
  importance?: number
  county_id?: number | null
  county?: {
    id: number
    name: string
    country_code?: string
  }
  type?: string
  lat?: number | null
  lng?: number | null
  zip_codes?: { id: number; code: string }[]
  created_at?: string
  updated_at?: string
}

export const useLocationsStore = defineStore('locations', {
  state: () => ({
    locations: [] as Location[],
    loading: false,
    error: null as string | null,
    pagination: null as PaginationMeta | null,
    paginationLinks: null as PaginationLinks | null,
  }),

  actions: {
    async fetchLocations(raw = false, page = 1) {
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

        const response = await api<Record<string, unknown>>('/locations', { query })

        // Handle different response structures based on 'raw' parameter
        if (raw) {
          // Raw mode: try different response structures
          if (Array.isArray(response)) {
            // Response is directly an array
            this.locations = response
          } else if (response.data && Array.isArray(response.data)) {
            // Response is { data: [...] } or { success: true, data: [...] }
            this.locations = response.data
          } else {
            console.warn('Unexpected raw response structure:', response)
            this.locations = []
          }
          this.pagination = null
          this.paginationLinks = null
        } else {
          // Paginated mode: extract data, pagination info, and links
          const paginatedResponse = response as PaginatedResponse<Location>
          this.locations = paginatedResponse.data
          this.pagination = paginatedResponse.meta
          this.paginationLinks = paginatedResponse.links
        }
      } catch (err) {
        console.error('Error fetching locations:', err)
        this.error = err instanceof Error ? err.message : 'Failed to fetch locations'
      } finally {
        this.loading = false
      }
    },

    async goToPage(page: number) {
      if (this.pagination) {
        await this.fetchLocations(false, page)
      }
    },

    async nextPage() {
      if (this.pagination && this.pagination.current_page < this.pagination.last_page) {
        await this.fetchLocations(false, this.pagination.current_page + 1)
      }
    },

    async prevPage() {
      if (this.pagination && this.pagination.current_page > 1) {
        await this.fetchLocations(false, this.pagination.current_page - 1)
      }
    },
  },

  getters: {
    getLocationById: (state) => (id: string) => {
      return state.locations.find((location) => location.id === id)
    },
    getLocationByName: (state) => (name: string) => {
      return state.locations.find((location) => location.name === name)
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

    totalItems: (state) => state.pagination?.total || state.locations.length,
  },
})
