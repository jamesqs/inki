// stores/attributes.ts
import { defineStore } from 'pinia'
import type { PaginatedResponse, PaginationMeta, PaginationLinks } from '~/types/api'

export interface Attribute {
  id: number
  name: string
  type: string
  slug: string
  options: string[] | object
  created_at?: string
  updated_at?: string
}

export const useAttributesStore = defineStore('attributes', {
  state: () => ({
    attributes: [] as Attribute[],
    loading: false,
    error: null as string | null,
    pagination: null as PaginationMeta | null,
    paginationLinks: null as PaginationLinks | null,
  }),

  actions: {
    async fetchAttributes(raw = false, page = 1) {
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

        const response = await api<PaginatedResponse<Attribute> & { data: Attribute[] }>('/attributes', { query })

        // Handle different response structures based on 'raw' parameter
        if (raw) {
          // Raw mode: response contains data property
          this.attributes = response.data || response
          this.pagination = null
          this.paginationLinks = null
        } else {
          // Paginated mode: extract data, pagination info, and links
          const paginatedResponse = response as PaginatedResponse<Attribute>
          this.attributes = paginatedResponse.data
          this.pagination = paginatedResponse.meta
          this.paginationLinks = paginatedResponse.links
        }
      } catch (err) {
        console.error('Error fetching attributes:', err)
        this.error = err instanceof Error ? err.message : 'Failed to fetch attributes'
      } finally {
        this.loading = false
      }
    },

    async goToPage(page: number) {
      if (this.pagination) {
        await this.fetchAttributes(false, page)
      }
    },

    async nextPage() {
      if (this.pagination && this.pagination.current_page < this.pagination.last_page) {
        await this.fetchAttributes(false, this.pagination.current_page + 1)
      }
    },

    async prevPage() {
      if (this.pagination && this.pagination.current_page > 1) {
        await this.fetchAttributes(false, this.pagination.current_page - 1)
      }
    },
  },

  getters: {
    getAttributeById: (state) => (id: number) => {
      return state.attributes.find((attribute) => attribute.id === id)
    },
    getAttributeBySlug: (state) => (slug: string) => {
      return state.attributes.find((attribute) => attribute.slug === slug)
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

    totalItems: (state) => state.pagination?.total || state.attributes.length,
  },
})
