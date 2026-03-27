import { defineStore } from 'pinia'

export interface Newsletter {
  id: number
  title: string
  subject: string
  content: string
  type: 'weekly' | 'monthly' | 'featured' | 'new_listings' | 'price_alert' | 'manual'
  status: 'draft' | 'scheduled' | 'sending' | 'sent' | 'failed'
  scheduled_at: string | null
  sent_at: string | null
  created_by: number
  recipient_filters: Record<string, unknown> | null
  recipients_count: number
  sent_count: number
  failed_count: number
  opened_count: number
  clicked_count: number
  created_at: string
  updated_at: string
  creator?: {
    id: number
    name: string
    email: string
  }
}

export interface NewsletterStatistics {
  recipients_count: number
  sent_count: number
  failed_count: number
  opened_count: number
  clicked_count: number
  open_rate: number
  click_rate: number
  click_through_rate: number
  analytics: Record<string, number>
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

export const useNewslettersStore = defineStore('newsletters', {
  state: () => ({
    newsletters: [] as Newsletter[],
    currentNewsletter: null as Newsletter | null,
    loading: false,
    pagination: null as PaginationMeta | null,
    paginationLinks: null as PaginationLinks | null,
  }),

  actions: {
    async fetchNewsletters(page = 1, filters: { status?: string; type?: string } = {}) {
      this.loading = true
      try {
        const { api } = useApi()

        const query: Record<string, string | number> = { page }
        if (filters.status) query.status = filters.status
        if (filters.type) query.type = filters.type

        const data = await api<{
          data: { data?: Newsletter[]; meta?: PaginationMeta; links?: PaginationLinks } & Newsletter[]
        }>('/newsletters', { query })

        this.newsletters = data.data.data || data.data
        this.pagination = data.data.meta || null
        this.paginationLinks = data.data.links || null
      } catch (err) {
        console.error('Error fetching newsletters:', err)
        throw err
      } finally {
        this.loading = false
      }
    },

    async getNewsletter(id: number): Promise<Newsletter> {
      const { api } = useApi()

      const data = await api<{ data: Newsletter }>(`/newsletters/${id}`)

      this.currentNewsletter = data.data
      return data.data
    },

    async createNewsletter(newsletter: Partial<Newsletter>): Promise<Newsletter> {
      const { api } = useApi()

      const result = await api<{ data: Newsletter }>('/newsletters', {
        method: 'POST',
        body: newsletter,
      })

      await this.fetchNewsletters(this.currentPage)
      return result.data
    },

    async updateNewsletter(id: number, newsletter: Partial<Newsletter>): Promise<Newsletter> {
      const { api } = useApi()

      const result = await api<{ data: Newsletter }>(`/newsletters/${id}`, {
        method: 'PUT',
        body: newsletter,
      })

      await this.fetchNewsletters(this.currentPage)
      return result.data
    },

    async deleteNewsletter(id: number): Promise<void> {
      const { api } = useApi()

      await api(`/newsletters/${id}`, {
        method: 'DELETE',
      })

      await this.fetchNewsletters(this.currentPage)
    },

    async sendNewsletter(id: number): Promise<{ success: boolean; message?: string }> {
      const { api } = useApi()

      const result = await api<{ data: { success: boolean; message?: string } }>(`/newsletters/${id}/send`, {
        method: 'POST',
      })

      await this.fetchNewsletters(this.currentPage)
      return result.data
    },

    async sendTestNewsletter(id: number, email: string): Promise<{ success: boolean; message: string }> {
      const { api } = useApi()

      const result = await api<{ success: boolean; message: string }>(`/newsletters/${id}/send-test`, {
        method: 'POST',
        body: { email },
      })

      return result
    },

    async getStatistics(id: number): Promise<NewsletterStatistics> {
      const { api } = useApi()

      const data = await api<{ data: NewsletterStatistics }>(`/newsletters/${id}/statistics`)

      return data.data
    },

    async getRecipients(id: number): Promise<{ count: number; recipients: { email: string; name?: string }[] }> {
      const { api } = useApi()

      const data = await api<{ data: { count: number; recipients: { email: string; name?: string }[] } }>(
        `/newsletters/${id}/recipients`,
      )

      return data.data
    },

    async goToPage(page: number) {
      await this.fetchNewsletters(page)
    },
  },

  getters: {
    hasPagination: (state) => !!state.pagination,
    currentPage: (state) => state.pagination?.current_page || 1,
    totalPages: (state) => state.pagination?.last_page || 1,
    totalItems: (state) => state.pagination?.total || 0,
  },
})
