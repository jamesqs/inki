import { defineStore } from 'pinia'

export interface Company {
  id: number
  name: string
  address: string
  phone: string
  email: string
  city: string
  county: string
  zip: string
  website?: string
  description?: string
  vat_number: string
  registration_number: string
  created_at: string
  updated_at: string
}

interface PaginationMeta {
  current_page: number
  from: number
  last_page: number
  links: Array<{
    url: string | null
    label: string
    page: number | null
    active: boolean
  }>
  path: string
  per_page: number
  to: number
  total: number
}

interface PaginationLinks {
  first: string
  last: string
  prev: string | null
  next: string | null
}

export const useCompaniesStore = defineStore('companies', {
  state: () => ({
    companies: [] as Company[],
    loading: false,
    pagination: null as PaginationMeta | null,
    paginationLinks: null as PaginationLinks | null,
  }),

  actions: {
    async fetchCompanies(raw = false, page = 1) {
      this.loading = true
      try {
        const { api } = useApi()

        const query: Record<string, string | number | boolean> = {}
        if (raw) {
          query.raw = true
        } else {
          query.page = page
        }

        const data = await api<{ data: unknown[]; meta?: unknown; links?: unknown }>('/companies', { query })

        if (raw) {
          // Raw request returns just the array of companies
          this.companies = data.data || data
          this.pagination = null
          this.paginationLinks = null
        } else {
          // Paginated request returns data, meta, and links
          this.companies = data.data
          this.pagination = data.meta
          this.paginationLinks = data.links
        }
      } catch (err) {
        console.error('Error fetching companies:', err)
        throw err
      } finally {
        this.loading = false
      }
    },

    async goToPage(page: number) {
      await this.fetchCompanies(false, page)
    },

    async deleteCompany(id: number) {
      const { api } = useApi()

      await api(`/companies/${id}`, {
        method: 'DELETE',
      })

      // Refresh current page after deletion
      await this.fetchCompanies(false, this.currentPage)
    },
  },

  getters: {
    hasPagination: (state) => !!state.pagination,
    currentPage: (state) => state.pagination?.current_page || 1,
    totalPages: (state) => state.pagination?.last_page || 1,
    totalItems: (state) => state.pagination?.total || 0,
  },
})
