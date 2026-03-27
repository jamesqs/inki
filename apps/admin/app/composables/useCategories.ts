// stores/categories.ts
import { defineStore } from 'pinia'
import type { PaginatedResponse, PaginationMeta, PaginationLinks } from '~/types/api'

export interface Category {
  id: number
  name: string
  slug: string
  description?: string
  created_at?: string
  updated_at?: string
}

export interface Subcategory {
  id: number
  category_id: number
  name: string
  slug: string
  description?: string
  category?: {
    id: number
    name: string
    slug: string
  }
  created_at?: string
  updated_at?: string
}

export const useCategoriesStore = defineStore('categories', {
  state: () => ({
    categories: [] as Category[],
    loading: false,
    error: null as string | null,
    pagination: null as PaginationMeta | null,
    paginationLinks: null as PaginationLinks | null,
  }),

  actions: {
    async fetchCategories(raw = false, page = 1) {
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

        const response = await api<Record<string, unknown>>('/categories', { query })

        // Handle different response structures based on 'raw' parameter
        if (raw) {
          // Raw mode: try different response structures
          if (Array.isArray(response)) {
            // Response is directly an array
            this.categories = response
          } else if (response.data && Array.isArray(response.data)) {
            // Response is { data: [...] } or { success: true, data: [...] }
            this.categories = response.data
          } else {
            console.warn('Unexpected raw response structure:', response)
            this.categories = []
          }
          this.pagination = null
          this.paginationLinks = null
        } else {
          // Paginated mode: extract data, pagination info, and links
          const paginatedResponse = response as PaginatedResponse<Category>
          this.categories = paginatedResponse.data
          this.pagination = paginatedResponse.meta
          this.paginationLinks = paginatedResponse.links
        }
      } catch (err) {
        console.error('Error fetching categories:', err)
        this.error = err instanceof Error ? err.message : 'Failed to fetch categories'
      } finally {
        this.loading = false
      }
    },

    async goToPage(page: number) {
      if (this.pagination) {
        await this.fetchCategories(false, page)
      }
    },

    async nextPage() {
      if (this.pagination && this.pagination.current_page < this.pagination.last_page) {
        await this.fetchCategories(false, this.pagination.current_page + 1)
      }
    },

    async prevPage() {
      if (this.pagination && this.pagination.current_page > 1) {
        await this.fetchCategories(false, this.pagination.current_page - 1)
      }
    },
  },

  getters: {
    getCategoryById: (state) => (id: number) => {
      return state.categories.find((category) => category.id === id)
    },
    getCategoryBySlug: (state) => (slug: string) => {
      return state.categories.find((category) => category.slug === slug)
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

    totalItems: (state) => state.pagination?.total || state.categories.length,
  },
})
