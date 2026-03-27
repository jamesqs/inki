export default defineEventHandler(async (event) => {
  const config = useRuntimeConfig()

  // Get auth token
  const token = getCookie(event, 'auth_token') || getHeader(event, 'authorization')?.replace('Bearer ', '')

  if (!token) {
    throw createError({
      statusCode: 401,
      statusMessage: 'Unauthorized',
    })
  }

  const body = await readBody(event)

  try {
    const response = await $fetch<unknown>(`${config.public.apiUrl}/private/v1/newsletter-preferences`, {
      method: 'PUT',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
        'Content-Type': 'application/json',
      },
      body,
    })

    return response
  } catch (error: unknown) {
    const statusCode = error && typeof error === 'object' && 'statusCode' in error ? (error.statusCode as number) : 500
    const message = error instanceof Error ? error.message : 'Failed to update newsletter preferences'
    throw createError({
      statusCode,
      statusMessage: message,
    })
  }
})
