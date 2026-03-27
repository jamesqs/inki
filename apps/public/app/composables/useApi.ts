import { useRuntimeConfig } from '#app'

interface PropertySearchParams {
  listing_type?: string
  category_slug?: string
  subcategory_slug?: string
  location_slugs?: string[]
  location_slug?: string
  price_min?: string | number
  price_max?: string | number
  area_min?: string | number
  area_max?: string | number
  bedrooms?: string | number
  bathrooms?: string | number
  rooms?: string | number
  is_new_building?: string | boolean
  sort?: string
  page?: number
  scope?: string
  [key: string]: string | number | boolean | string[] | undefined
}

interface BlogPostParams {
  page?: number
  limit?: number
  category?: string
  tag?: string
  scope?: string
}

export const useApi = () => {
  const config = useRuntimeConfig()
  const apiUrl = config.public.apiUrl

  // Debug: Log the actual API URL being used

  const fetchCategories = async () => {
    const response = await $fetch(`${apiUrl}/public/v1/category?raw&scope=minimal`)
    return response.data || response
  }

  const fetchLocations = async () => {
    const response = await $fetch(`${apiUrl}/public/v1/location?raw&scope=minimal`)
    return response.data || response
  }

  const searchLocations = async (query: string) => {
    const response = await $fetch(`${apiUrl}/public/v1/location/search`, {
      query: { q: query, limit: 50, scope: 'minimal' },
    })
    return response.data || response
  }

  const fetchCategoryAttributes = async (categoryId: string | number) => {
    const response = await $fetch(`${apiUrl}/public/v1/category/${categoryId}/attributes`)
    return response.data || response
  }

  const searchProperties = async (params: PropertySearchParams) => {
    const response = await $fetch(`${apiUrl}/public/v1/estate`, {
      query: {
        ...params,
        scope: params.scope || 'list', // Use list scope by default for better performance
      },
    })
    return response
  }

  const fetchFeaturedProperties = async (params?: { type?: string; limit?: number; scope?: string }) => {
    const response = await $fetch(`${apiUrl}/public/v1/estate/featured`, {
      query: {
        ...params,
        scope: params?.scope || 'list', // Use list scope by default for better performance
      },
    })
    return response
  }

  const fetchProperty = async (id: string | number) => {
    const { isAuthenticated, token } = useAuth()

    const headers: Record<string, string> = {}
    if (token.value) {
      headers['Authorization'] = `Bearer ${token.value}`
    }

    // If authenticated, try endpoints in order: ADMIN → USER → PUBLIC
    if (isAuthenticated.value && token.value) {
      // 1. Try ADMIN endpoint first (works for admin users)
      try {
        const adminEndpoint = `${apiUrl}/private/v1/admin/estate/${id}`
        const response = await $fetch(adminEndpoint, { headers })
        return response.data || response
      } catch {
        // Admin endpoint failed, try next
      }

      // 2. Try USER endpoint (for own properties, including draft/pending_review)
      try {
        const userEndpoint = `${apiUrl}/private/v1/user/estate/${id}`
        const response = await $fetch(userEndpoint, { headers })
        return response
      } catch {
        // User endpoint failed, try public
      }
    }

    // 3. Try PUBLIC endpoint (works for: guests, regular users, published properties)
    const publicEndpoint = `${apiUrl}/public/v1/estate/${id}`
    const response = await $fetch(publicEndpoint, { headers })
    return response.data || response
  }

  const fetchBlogPosts = async (params?: BlogPostParams) => {
    const response = await $fetch(`${apiUrl}/public/v1/blog`, {
      query: {
        ...params,
        include: 'media,featuredImage,author,category',
        raw: true, // Get all posts without pagination
        published: 1, // Only get published posts
      },
    })
    return response
  }

  const fetchBlogPost = async (slug: string) => {
    const response = await $fetch(`${apiUrl}/public/v1/blog/${slug}`, {
      query: {
        include: 'media,featuredImage,author,category',
      },
    })
    return response.data || response
  }

  const fetchLatestBlogPosts = async (limit: number = 3) => {
    const response = await $fetch(`${apiUrl}/public/v1/blog/latest`, {
      query: {
        limit,
        include: 'media,featuredImage,author,category',
      },
    })
    return response.data || response
  }

  const fetchSeller = async (sellerId: string | number) => {
    const response = await $fetch(`${apiUrl}/public/v1/seller/${sellerId}`, {
      query: {
        include: 'properties,profile_picture',
      },
    })
    return response.data || response
  }

  return {
    fetchCategories,
    fetchLocations,
    searchLocations,
    fetchCategoryAttributes,
    searchProperties,
    fetchFeaturedProperties,
    fetchProperty,
    fetchBlogPosts,
    fetchBlogPost,
    fetchLatestBlogPosts,
    fetchSeller,
  }
}
