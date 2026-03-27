import type { H3Event } from 'h3'

/**
 * Proxy request to Laravel API with authentication
 */
export async function proxyToLaravel(event: H3Event, method: string, path: string, options?: { body?: unknown }) {
  const authHeader = getHeader(event, 'authorization')

  if (!authHeader) {
    throw createError({
      statusCode: 401,
      statusMessage: 'Authorization header is required',
    })
  }

  return baseLaravelFetch(event, method, path, {
    body: options?.body,
    headers: { Authorization: authHeader },
  })
}

/**
 * Proxy request to Laravel API without authentication (public endpoints)
 */
export async function proxyToLaravelPublic(event: H3Event, method: string, path: string) {
  return baseLaravelFetch(event, method, path)
}

/**
 * Base fetch to Laravel API
 */
async function baseLaravelFetch(
  event: H3Event,
  method: string,
  path: string,
  options?: { body?: unknown; headers?: Record<string, string> },
) {
  const config = useRuntimeConfig()
  const query = getQuery(event)

  const queryString = Object.keys(query).length
    ? '?' + new URLSearchParams(query as Record<string, string>).toString()
    : ''

  const url = `${config.laravelApiBaseUrl}${path}${queryString}`

  const fetchOptions: RequestInit = {
    method,
    headers: {
      'Content-Type': 'application/json',
      Accept: 'application/json',
      ...options?.headers,
    },
  }

  if (method !== 'GET') {
    const body = options?.body ?? (await readBody(event).catch(() => null))
    if (body) {
      fetchOptions.body = JSON.stringify(body)
    }
  }

  const response = await fetch(url, fetchOptions).catch((err) => {
    throw createError({
      statusCode: 502,
      statusMessage: `Laravel API not reachable: ${err.message}`,
    })
  })

  if (!response.ok) {
    const errorData = await response.json().catch(() => ({}))
    throw createError({
      statusCode: response.status,
      statusMessage: errorData.message || response.statusText,
      data: errorData,
    })
  }

  if (response.status === 204 || response.headers.get('content-length') === '0') {
    return null
  }

  return response.json()
}

/**
 * Proxy multipart/form-data request to Laravel API (for file uploads)
 * Uses proxyRequest to stream the body without size limits
 */
export async function proxyFormDataToLaravel(event: H3Event, _method: string, path: string) {
  const authHeader = getHeader(event, 'authorization')

  if (!authHeader) {
    throw createError({
      statusCode: 401,
      statusMessage: 'Authorization header is required',
    })
  }

  const config = useRuntimeConfig()
  const query = getQuery(event)
  const queryString = Object.keys(query).length
    ? '?' + new URLSearchParams(query as Record<string, string>).toString()
    : ''
  const url = `${config.laravelApiBaseUrl}${path}${queryString}`

  return proxyRequest(event, url, {
    headers: {
      Authorization: authHeader,
      Accept: 'application/json',
    },
  })
}
