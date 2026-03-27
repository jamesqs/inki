import { defineStore } from 'pinia'

export interface EmailTemplate {
  id: number
  key: string
  name: string
  subject: string
  content: string
  variables: string[] | null
  description: string | null
  is_active: boolean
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

export const useEmailTemplatesStore = defineStore('emailTemplates', {
  state: () => ({
    templates: [] as EmailTemplate[],
    loading: false,
    pagination: null as PaginationMeta | null,
    paginationLinks: null as PaginationLinks | null,
  }),

  actions: {
    async fetchTemplates(raw = false, page = 1) {
      this.loading = true
      try {
        const { api } = useApi()

        const query: Record<string, string | number | boolean> = {}
        if (raw) {
          query.raw = true
        } else {
          query.page = page
        }

        const data = await api<{ data: EmailTemplate[]; meta?: PaginationMeta; links?: PaginationLinks }>(
          '/email-templates',
          { query },
        )

        if (raw) {
          // Raw request returns just the array of templates
          this.templates = data.data || data
          this.pagination = null
          this.paginationLinks = null
        } else {
          // Paginated request returns data, meta, and links
          this.templates = data.data
          this.pagination = data.meta
          this.paginationLinks = data.links
        }
      } catch (err) {
        console.error('Error fetching email templates:', err)
        throw err
      } finally {
        this.loading = false
      }
    },

    async goToPage(page: number) {
      await this.fetchTemplates(false, page)
    },

    async updateTemplate(id: number, data: Partial<EmailTemplate>) {
      const { api } = useApi()

      const result = await api<{ data: EmailTemplate }>(`/email-templates/${id}`, {
        method: 'PUT',
        body: data,
      })

      // Refresh current page after update
      await this.fetchTemplates(false, this.currentPage)

      return result
    },

    async getTemplate(id: number): Promise<EmailTemplate> {
      const { api } = useApi()

      const data = await api<{ data: EmailTemplate }>(`/email-templates/${id}`)

      return data.data
    },

    async previewTemplate(id: number): Promise<{ subject: string; content: string }> {
      const { api } = useApi()

      const result = await api<{ data: { subject: string; content: string } }>(`/email-templates/${id}/preview`)

      return result.data
    },

    async sendTestEmail(id: number, email: string): Promise<{ success: boolean; message: string }> {
      const { api } = useApi()

      const result = await api<{ success: boolean; message: string }>(`/email-templates/${id}/send-test`, {
        method: 'POST',
        body: { email },
      })

      return result
    },
  },

  getters: {
    hasPagination: (state) => !!state.pagination,
    currentPage: (state) => state.pagination?.current_page || 1,
    totalPages: (state) => state.pagination?.last_page || 1,
    totalItems: (state) => state.pagination?.total || 0,
  },
})
