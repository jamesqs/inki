export default defineEventHandler(async (event) => {
  const config = useRuntimeConfig()
  const token = getCookie(event, 'auth_token') || getHeader(event, 'authorization')?.replace('Bearer ', '')

  if (!token) {
    throw createError({ statusCode: 401, statusMessage: 'Unauthorized' })
  }

  try {
    const response = await $fetch<unknown>(`${config.public.apiUrl}/private/v1/user/saved-searches`, {
      headers: { Authorization: `Bearer ${token}`, Accept: 'application/json' },
    })
    return response
  } catch (error: unknown) {
    const statusCode = error && typeof error === 'object' && 'statusCode' in error ? (error.statusCode as number) : 500
    throw createError({ statusCode, statusMessage: 'Failed to fetch saved searches' })
  }
})
