import { defineStore } from 'pinia'
import type { Subcategory } from './useCategories'
import type { PaginatedResponse, PaginationMeta, PaginationLinks } from '~/types/api'

export const useSubcategoriesStore = defineStore('subcategories', {
  state: () => ({
    subcategories: [] as Subcategory[],
    loading: false,
    error: null as string | null,
    pagination: null as PaginationMeta | null,
    paginationLinks: null as PaginationLinks | null,
  }),

  actions: {
    async fetchSubcategories(raw = false, page = 1, categoryId?: number) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        const query: Record<string, string | number> = {}
        if (raw) {
          query.raw = 'true'
        } else {
          query.page = page
        }
        if (categoryId) {
          query.category_id = categoryId
        }

        const response = await api<PaginatedResponse<Subcategory> & { data: Subcategory[] }>('/subcategories', {
          query,
        })

        if (raw) {
          this.subcategories = response.data || response
          this.pagination = null
          this.paginationLinks = null
        } else {
          const paginatedResponse = response as PaginatedResponse<Subcategory>
          this.subcategories = paginatedResponse.data
          this.pagination = paginatedResponse.meta
          this.paginationLinks = paginatedResponse.links
        }
      } catch (err) {
        console.error('Error fetching subcategories:', err)
        this.error = err instanceof Error ? err.message : 'Failed to fetch subcategories'
      } finally {
        this.loading = false
      }
    },

    async fetchSubcategoriesByCategory(categoryId: number) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        const response = await api<{ data: Subcategory[] }>(`/categories/${categoryId}/subcategories`)
        this.subcategories = response.data || response
        this.pagination = null
        this.paginationLinks = null
      } catch (err) {
        console.error('Error fetching subcategories by category:', err)
        this.error = err instanceof Error ? err.message : 'Failed to fetch subcategories'
      } finally {
        this.loading = false
      }
    },

    async createSubcategory(data: Partial<Subcategory>) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        const response = await api('/subcategories', {
          method: 'POST',
          body: data,
        })
        return response
      } catch (err) {
        console.error('Error creating subcategory:', err)
        this.error = err instanceof Error ? err.message : 'Failed to create subcategory'
        throw err
      } finally {
        this.loading = false
      }
    },

    async updateSubcategory(id: number, data: Partial<Subcategory>) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        const response = await api(`/subcategories/${id}`, {
          method: 'PUT',
          body: data,
        })
        return response
      } catch (err) {
        console.error('Error updating subcategory:', err)
        this.error = err instanceof Error ? err.message : 'Failed to update subcategory'
        throw err
      } finally {
        this.loading = false
      }
    },

    async deleteSubcategory(id: number) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        await api(`/subcategories/${id}`, {
          method: 'DELETE',
        })
      } catch (err) {
        console.error('Error deleting subcategory:', err)
        this.error = err instanceof Error ? err.message : 'Failed to delete subcategory'
        throw err
      } finally {
        this.loading = false
      }
    },

    async getSubcategoryAttributes(subcategoryId: number) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        const response = await api(`/subcategories/${subcategoryId}/attributes`)
        return response
      } catch (err) {
        console.error('Error fetching subcategory attributes:', err)
        this.error = err instanceof Error ? err.message : 'Failed to fetch attributes'
        throw err
      } finally {
        this.loading = false
      }
    },

    async syncSubcategoryAttributes(
      subcategoryId: number,
      attributes: { id: number; order?: number; group?: string }[],
    ) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        const response = await api(`/subcategories/${subcategoryId}/attributes`, {
          method: 'PUT',
          body: { attributes },
        })
        return response
      } catch (err) {
        console.error('Error syncing subcategory attributes:', err)
        this.error = err instanceof Error ? err.message : 'Failed to sync attributes'
        throw err
      } finally {
        this.loading = false
      }
    },

    async goToPage(page: number) {
      if (this.pagination) {
        await this.fetchSubcategories(false, page)
      }
    },

    async nextPage() {
      if (this.pagination && this.pagination.current_page < this.pagination.last_page) {
        await this.fetchSubcategories(false, this.pagination.current_page + 1)
      }
    },

    async prevPage() {
      if (this.pagination && this.pagination.current_page > 1) {
        await this.fetchSubcategories(false, this.pagination.current_page - 1)
      }
    },
  },

  getters: {
    getSubcategoryById: (state) => (id: number) => {
      return state.subcategories.find((subcategory) => subcategory.id === id)
    },
    getSubcategoryBySlug: (state) => (slug: string) => {
      return state.subcategories.find((subcategory) => subcategory.slug === slug)
    },
    getSubcategoriesByCategoryId: (state) => (categoryId: number) => {
      return state.subcategories.filter((subcategory) => subcategory.category_id === categoryId)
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

    totalItems: (state) => state.pagination?.total || state.subcategories.length,
  },
})
