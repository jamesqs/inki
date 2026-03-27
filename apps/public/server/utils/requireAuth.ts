import type { H3Event } from 'h3'

/**
 * Require auth token for server API endpoints.
 * Throws 401 if no token is present.
 */
export function requireAuth(event: H3Event): string {
  const token = getCookie(event, 'auth_token') || getHeader(event, 'authorization')?.replace('Bearer ', '')

  if (!token) {
    throw createError({
      statusCode: 401,
      statusMessage: 'Unauthorized',
    })
  }

  return token
}
