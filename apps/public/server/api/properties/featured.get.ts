import { defineEventHandler } from '#imports'

export default defineEventHandler(async (_event) => {
  const config = useRuntimeConfig()
  const apiUrl = config.public.apiUrl

  try {
    // First try to get featured properties
    let allProperties: Array<{ id: number | string; [key: string]: unknown }> = []

    try {
      const featuredResponse = await $fetch<{
        data?: Array<{ id: number | string; [key: string]: unknown }>
      }>(`${apiUrl}/public/v1/estate/featured`, {
        query: {
          limit: 100, // Get as many featured as possible
          scope: 'list', // Use list scope for better performance
        },
      })

      if (featuredResponse.data && Array.isArray(featuredResponse.data) && featuredResponse.data.length > 0) {
        allProperties = featuredResponse.data
      }
    } catch {
      // Featured endpoint failed, trying all properties
    }

    // If we don't have enough properties, get from general listing
    if (allProperties.length < 20) {
      try {
        const allResponse = await $fetch<{
          data?: Array<{ id: number | string; [key: string]: unknown }>
        }>(`${apiUrl}/public/v1/estate`, {
          query: {
            limit: 100,
            status: 'active',
            scope: 'list', // Use list scope for better performance
          },
        })

        if (allResponse.data && Array.isArray(allResponse.data)) {
          // Combine with featured (remove duplicates)
          const featuredIds = new Set(allProperties.map((p) => p.id))
          const additionalProps = allResponse.data.filter((p) => !featuredIds.has(p.id))
          allProperties = [...allProperties, ...additionalProps]
        }
      } catch {
        // Error handled by response
      }
    }

    // Randomize using Fisher-Yates shuffle
    const shuffled = [...allProperties]
    for (let i = shuffled.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * (i + 1))
      ;[shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]]
    }

    // Return only 6 random items
    const randomProperties = shuffled.slice(0, 6)

    return {
      data: randomProperties,
      total: randomProperties.length,
      success: true,
    }
  } catch {
    // Return empty array on error
    return {
      data: [],
      total: 0,
      success: false,
      message: 'Failed to fetch featured properties',
    }
  }
})
