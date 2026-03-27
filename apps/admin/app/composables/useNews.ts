import { defineStore } from 'pinia'
import type { PaginatedResponse, PaginationMeta, PaginationLinks } from '~/types/api'

export interface NewsArticle {
  id?: number
  title: string
  slug?: string
  content: string
  excerpt?: string
  category_id: number
  user_id: number
  published: boolean
  breaking: boolean
  meta_title?: string
  meta_description?: string
  published_at?: string
  source?: string
  created_at?: string
  updated_at?: string
  category?: {
    id: number
    name: string
  }
  user?: {
    id: number
    name: string
  }
}

export const useNewsStore = defineStore('news', {
  state: () => ({
    newsArticles: [] as NewsArticle[],
    currentNewsArticle: null as NewsArticle | null,
    loading: false,
    error: null as string | null,
    pagination: null as PaginationMeta | null,
    paginationLinks: null as PaginationLinks | null,
  }),

  actions: {
    async fetchNewsArticles(page = 1, filters: { published?: boolean; breaking?: boolean; title?: string } = {}) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        const query: Record<string, string | number> = { page }

        if (filters.published !== undefined) {
          query.published = filters.published.toString()
        }
        if (filters.breaking !== undefined) {
          query.breaking = filters.breaking.toString()
        }
        if (filters.title) {
          query.title = filters.title
        }

        const response = await api<PaginatedResponse<NewsArticle>>('/news', { query })
        const paginatedResponse = response as PaginatedResponse<NewsArticle>

        this.newsArticles = paginatedResponse.data
        this.pagination = paginatedResponse.meta
        this.paginationLinks = paginatedResponse.links
      } catch (err) {
        console.error('Error fetching news articles:', err)
        this.error = err instanceof Error ? err.message : 'Failed to fetch news articles'
      } finally {
        this.loading = false
      }
    },

    async fetchNewsArticle(id: number) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        const response = await api<NewsArticle>(`/news/${id}`)
        this.currentNewsArticle = response as NewsArticle
      } catch (err) {
        console.error('Error fetching news article:', err)
        this.error = err instanceof Error ? err.message : 'Failed to fetch news article'
      } finally {
        this.loading = false
      }
    },

    async createNewsArticle(newsArticle: Omit<NewsArticle, 'id' | 'created_at' | 'updated_at'>) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        const response = await api<NewsArticle>('/news', {
          method: 'POST',
          body: newsArticle,
        })

        const newNewsArticle = response as NewsArticle
        this.newsArticles.unshift(newNewsArticle)
        return newNewsArticle
      } catch (err) {
        console.error('Error creating news article:', err)
        this.error = err instanceof Error ? err.message : 'Failed to create news article'
        throw err
      } finally {
        this.loading = false
      }
    },

    async updateNewsArticle(id: number, newsArticle: Partial<NewsArticle>) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        const response = await api<NewsArticle>(`/news/${id}`, {
          method: 'PUT',
          body: newsArticle,
        })

        const updatedNewsArticle = response as NewsArticle
        const index = this.newsArticles.findIndex((a) => a.id === id)
        if (index > -1) {
          this.newsArticles[index] = updatedNewsArticle
        }
        if (this.currentNewsArticle?.id === id) {
          this.currentNewsArticle = updatedNewsArticle
        }
        return updatedNewsArticle
      } catch (err) {
        console.error('Error updating news article:', err)
        this.error = err instanceof Error ? err.message : 'Failed to update news article'
        throw err
      } finally {
        this.loading = false
      }
    },

    async deleteNewsArticle(id: number) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        await api(`/news/${id}`, {
          method: 'DELETE',
        })

        this.newsArticles = this.newsArticles.filter((a) => a.id !== id)
        if (this.currentNewsArticle?.id === id) {
          this.currentNewsArticle = null
        }
      } catch (err) {
        console.error('Error deleting news article:', err)
        this.error = err instanceof Error ? err.message : 'Failed to delete news article'
        throw err
      } finally {
        this.loading = false
      }
    },

    async goToPage(page: number) {
      if (this.pagination) {
        await this.fetchNewsArticles(page)
      }
    },

    async nextPage() {
      if (this.pagination && this.pagination.current_page < this.pagination.last_page) {
        await this.fetchNewsArticles(this.pagination.current_page + 1)
      }
    },

    async prevPage() {
      if (this.pagination && this.pagination.current_page > 1) {
        await this.fetchNewsArticles(this.pagination.current_page - 1)
      }
    },
  },

  getters: {
    getNewsArticleById: (state) => (id: number) => {
      return state.newsArticles.find((article) => article.id === id)
    },

    publishedNewsArticles: (state) => {
      return state.newsArticles.filter((article) => article.published)
    },

    breakingNewsArticles: (state) => {
      return state.newsArticles.filter((article) => article.breaking)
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

    totalItems: (state) => state.pagination?.total || state.newsArticles.length,
  },
})
