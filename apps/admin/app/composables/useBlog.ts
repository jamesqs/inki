import { defineStore } from 'pinia'
import type { PaginationMeta, PaginationLinks } from '~/types/api'

export interface Media {
  id: number
  file_name: string
  file_path: string
  file_size: number
  mime_type: string
  disk: string
  mediable_type: string
  mediable_id: number
  created_at: string
  updated_at: string
}

export interface FaqItem {
  question: string
  answer: string
}

export interface BlogPost {
  id?: number
  title: string
  slug?: string
  content: string
  excerpt?: string
  category_id: number
  user_id: number
  published: boolean
  featured: boolean
  meta_title?: string
  meta_description?: string
  faqs?: FaqItem[]
  published_at?: string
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
  media?: Media[]
}

// Helper function to map API media response to our Media interface
const mapMediaFromApi = (apiMedia: Record<string, unknown>): Media => {
  return {
    id: apiMedia.id as number,
    file_name: (apiMedia.file_name || apiMedia.name) as string,
    file_path: (apiMedia.url || apiMedia.path) as string,
    file_size: (apiMedia.size || apiMedia.file_size) as number,
    mime_type: apiMedia.mime_type as string,
    disk: apiMedia.disk as string,
    mediable_type: apiMedia.mediable_type as string,
    mediable_id: apiMedia.mediable_id as number,
    created_at: apiMedia.created_at as string,
    updated_at: apiMedia.updated_at as string,
  }
}

// Helper function to map API blog post response to our BlogPost interface
const mapBlogPostFromApi = (apiPost: Record<string, unknown>): BlogPost => {
  return {
    ...apiPost,
    media: (apiPost.media as Record<string, unknown>[])?.map(mapMediaFromApi) || [],
  } as BlogPost
}

export const useBlogStore = defineStore('blog', {
  state: () => ({
    blogPosts: [] as BlogPost[],
    currentBlogPost: null as BlogPost | null,
    loading: false,
    error: null as string | null,
    pagination: null as PaginationMeta | null,
    paginationLinks: null as PaginationLinks | null,
  }),

  actions: {
    async fetchBlogPosts(page = 1, filters: { published?: boolean; title?: string } = {}) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        const query: Record<string, string | number | boolean> = {
          page,
          include: 'media',
        }

        if (filters.published !== undefined) {
          query.published = filters.published.toString()
        }
        if (filters.title) {
          query.title = filters.title
        }

        const response = await api<{ data: Record<string, unknown>[]; meta: PaginationMeta; links: PaginationLinks }>(
          '/blog',
          { query },
        )
        const paginatedResponse = response

        this.blogPosts = paginatedResponse.data.map(mapBlogPostFromApi)
        this.pagination = paginatedResponse.meta
        this.paginationLinks = paginatedResponse.links
      } catch (err) {
        console.error('Error fetching blog posts:', err)
        this.error = err instanceof Error ? err.message : 'Failed to fetch blog posts'
      } finally {
        this.loading = false
      }
    },

    async fetchBlogPost(id: number) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        const response = await api<{ data: Record<string, unknown> }>(`/blog/${id}`, {
          query: { include: 'media' },
        })
        const apiResponse = response
        this.currentBlogPost = mapBlogPostFromApi(
          apiResponse.data || (apiResponse as unknown as Record<string, unknown>),
        )
      } catch (err) {
        console.error('Error fetching blog post:', err)
        this.error = err instanceof Error ? err.message : 'Failed to fetch blog post'
      } finally {
        this.loading = false
      }
    },

    async createBlogPost(blogPost: Omit<BlogPost, 'id' | 'created_at' | 'updated_at'>) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        const response = await api<{ data?: Record<string, unknown> }>('/blog', {
          method: 'POST',
          body: blogPost,
        })

        // Handle API response structure {data: BlogPost} or just BlogPost
        const apiResponse = response
        const newBlogPost = apiResponse.data ? mapBlogPostFromApi(apiResponse.data) : (response as unknown as BlogPost)
        this.blogPosts.unshift(newBlogPost)
        return newBlogPost
      } catch (err) {
        console.error('Error creating blog post:', err)
        this.error = err instanceof Error ? err.message : 'Failed to create blog post'
        throw err
      } finally {
        this.loading = false
      }
    },

    async updateBlogPost(id: number, blogPost: Partial<BlogPost>) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        const response = await api<{ data?: Record<string, unknown> }>(`/blog/${id}`, {
          method: 'PUT',
          body: blogPost,
        })

        // Handle API response structure {data: BlogPost} or just BlogPost
        const apiResponse = response
        const updatedBlogPost = apiResponse.data
          ? mapBlogPostFromApi(apiResponse.data)
          : (response as unknown as BlogPost)
        const index = this.blogPosts.findIndex((p) => p.id === id)
        if (index > -1) {
          this.blogPosts[index] = updatedBlogPost
        }
        if (this.currentBlogPost?.id === id) {
          this.currentBlogPost = updatedBlogPost
        }
        return updatedBlogPost
      } catch (err) {
        console.error('Error updating blog post:', err)
        this.error = err instanceof Error ? err.message : 'Failed to update blog post'
        throw err
      } finally {
        this.loading = false
      }
    },

    async deleteBlogPost(id: number) {
      this.loading = true
      this.error = null

      try {
        const { api } = useApi()

        await api(`/blog/${id}`, {
          method: 'DELETE',
        })

        this.blogPosts = this.blogPosts.filter((p) => p.id !== id)
        if (this.currentBlogPost?.id === id) {
          this.currentBlogPost = null
        }
      } catch (err) {
        console.error('Error deleting blog post:', err)
        this.error = err instanceof Error ? err.message : 'Failed to delete blog post'
        throw err
      } finally {
        this.loading = false
      }
    },

    async goToPage(page: number) {
      if (this.pagination) {
        await this.fetchBlogPosts(page)
      }
    },

    async nextPage() {
      if (this.pagination && this.pagination.current_page < this.pagination.last_page) {
        await this.fetchBlogPosts(this.pagination.current_page + 1)
      }
    },

    async prevPage() {
      if (this.pagination && this.pagination.current_page > 1) {
        await this.fetchBlogPosts(this.pagination.current_page - 1)
      }
    },
  },

  getters: {
    getBlogPostById: (state) => (id: number) => {
      return state.blogPosts.find((post) => post.id === id)
    },

    publishedBlogPosts: (state) => {
      return state.blogPosts.filter((post) => post.published)
    },

    featuredBlogPosts: (state) => {
      return state.blogPosts.filter((post) => post.featured)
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

    totalItems: (state) => state.pagination?.total || state.blogPosts.length,
  },
})
