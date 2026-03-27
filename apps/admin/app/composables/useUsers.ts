import { defineStore } from 'pinia'

export interface User {
  id: number
  first_name: string
  last_name: string
  name: string
  email: string
  role: string
  company_id: number | null
  email_verified_at: string
  created_at: string
  updated_at: string
  deleted_at: string | null
  created_by: number | null
  updated_by: number | null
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

export const useUsersStore = defineStore('users', {
  state: () => ({
    users: [] as User[],
    loading: false,
    pagination: null as PaginationMeta | null,
    paginationLinks: null as PaginationLinks | null,
    searchTerm: '',
  }),

  actions: {
    async fetchUsers(raw = false, page = 1, search = '') {
      this.loading = true
      this.searchTerm = search
      try {
        const { api } = useApi()

        const query: Record<string, string | number> = {}

        if (raw) {
          query.raw = '1'
        } else {
          query.page = page
        }

        if (search) {
          query.search = search
        }

        const data = await api<{ data: unknown[]; meta?: unknown; links?: unknown }>('/users', { query })

        if (raw) {
          // Raw request returns just the array of users
          this.users = data.data || data
          this.pagination = null
          this.paginationLinks = null
        } else {
          // Paginated request returns data, meta, and links
          this.users = data.data
          this.pagination = data.meta
          this.paginationLinks = data.links
        }
      } catch (err) {
        console.error('Error fetching users:', err)
        throw err
      } finally {
        this.loading = false
      }
    },

    async goToPage(page: number) {
      await this.fetchUsers(false, page, this.searchTerm)
    },

    async searchUsers(search: string) {
      await this.fetchUsers(false, 1, search)
    },

    async deleteUser(id: number) {
      const { api } = useApi()

      await api(`/users/${id}`, {
        method: 'DELETE',
      })

      // Refresh current page after deletion, preserving search
      await this.fetchUsers(false, this.currentPage, this.searchTerm)
    },
  },

  getters: {
    hasPagination: (state) => !!state.pagination,
    currentPage: (state) => state.pagination?.current_page || 1,
    totalPages: (state) => state.pagination?.last_page || 1,
    totalItems: (state) => state.pagination?.total || 0,
  },
})
