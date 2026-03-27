export default defineEventHandler(async (event) => {
  const config = useRuntimeConfig()
  const estateId = getRouterParam(event, 'estateId')
  const userId = getRouterParam(event, 'userId')

  // Get auth token
  const token = getCookie(event, 'auth_token') || getHeader(event, 'authorization')?.replace('Bearer ', '')

  if (!token) {
    throw createError({
      statusCode: 401,
      statusMessage: 'Unauthorized',
    })
  }

  try {
    const response = await $fetch<unknown>(
      `${config.public.apiUrl}/private/v1/user/messages/estate/${estateId}/user/${userId}`,
      {
        headers: {
          Authorization: `Bearer ${token}`,
          Accept: 'application/json',
        },
      }
    )

    return response
  } catch (error: unknown) {
    const statusCode = error && typeof error === 'object' && 'statusCode' in error ? (error.statusCode as number) : 500
    const message = error instanceof Error ? error.message : 'Failed to fetch messages'
    throw createError({
      statusCode,
      statusMessage: message,
    })
  }
})
