export default defineEventHandler(async (event) => {
  const query = getQuery(event)
  const config = useRuntimeConfig()

  try {
    const params = new URLSearchParams()

    if (query.location_id) {
      params.append('location_id', String(query.location_id))
    }

    if (query.category_id) {
      params.append('category_id', String(query.category_id))
    }

    const response = await $fetch<unknown>(
      `${config.public.apiUrl}/public/v1/statistics/market-insights?${params.toString()}`,
      {
        headers: {
          Accept: 'application/json',
        },
      }
    )

    return response
  } catch (error: unknown) {
    const statusCode = error && typeof error === 'object' && 'statusCode' in error ? (error.statusCode as number) : 500
    const message = error instanceof Error ? error.message : 'Failed to fetch market insights'
    throw createError({
      statusCode,
      statusMessage: message,
    })
  }
})
