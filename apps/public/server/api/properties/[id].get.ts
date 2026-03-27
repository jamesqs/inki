import { defineEventHandler } from '#imports'

export default defineEventHandler(async (event) => {
  const propertyId = getRouterParam(event, 'id')
  const config = useRuntimeConfig()

  try {
    const response = await $fetch<unknown>(`${config.public.apiUrl}/public/v1/estate/${propertyId}`, {
      headers: {
        Accept: 'application/json',
      },
    })

    return response
  } catch {
    throw createError({
      statusCode: 404,
      statusMessage: 'Property not found',
    })
  }
})
