export default defineEventHandler(async (event) => {
  const config = useRuntimeConfig()
  const query = getQuery(event)
  const limit = query.limit ? parseInt(query.limit as string) : 3

  try {
    // Fetch latest blog posts from Laravel API
    const response = await $fetch<{ data: unknown[]; total: number; success: boolean }>(
      `${config.public.apiUrl}/public/v1/blog`,
      {
        params: {
          limit: limit,
          sort: 'created_at',
          order: 'desc',
          include: 'media,featuredImage,author,category',
        },
      }
    )

    return response
  } catch {
    // Return empty data on error
    return {
      data: [],
      total: 0,
      success: false,
    }
  }
})
