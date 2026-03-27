export default defineEventHandler(async (event) => {
  try {
    const body = await readBody(event)
    const { code, redirect_uri, subscribe_to_newsletter } = body

    if (!code) {
      throw createError({
        statusCode: 400,
        message: 'Authorization code is required',
      })
    }

    const config = useRuntimeConfig()

    // Exchange the authorization code for tokens
    const tokenResponse = await $fetch<{
      access_token: string
      token_type: string
      expires_in: number
      id_token?: string
    }>('https://oauth2.googleapis.com/token', {
      method: 'POST',
      body: {
        code: code,
        client_id: config.public.googleClientId,
        client_secret: config.googleClientSecret,
        redirect_uri: redirect_uri,
        grant_type: 'authorization_code',
      },
    })

    if (!tokenResponse.access_token) {
      throw createError({
        statusCode: 400,
        message: 'Failed to get access token from Google',
      })
    }

    // Get user information from Google
    const userInfo = await $fetch<{
      id: string
      email: string
      name: string
      picture?: string
      verified_email?: boolean
    }>('https://www.googleapis.com/oauth2/v2/userinfo', {
      headers: {
        Authorization: `Bearer ${tokenResponse.access_token}`,
      },
    })

    // Send the user info to your Laravel backend to register/login
    const laravelResponse = await $fetch<{
      token: string
      user: { email?: string; name?: string; id?: number; [key: string]: unknown }
    }>(`${config.public.apiUrl}/auth/google`, {
      method: 'POST',
      body: {
        access_token: tokenResponse.access_token,
        email: userInfo.email,
        name: userInfo.name,
        google_id: userInfo.id,
        picture: userInfo.picture,
        email_verified: userInfo.verified_email,
        subscribe_to_newsletter: subscribe_to_newsletter,
      },
    }).catch((err) => {
      throw createError({
        statusCode: err.statusCode || 500,
        message: err.data?.message || 'Laravel backend authentication failed',
      })
    })

    // Return the Laravel response (which should include token and user)
    return {
      success: true,
      token: laravelResponse.token,
      user: laravelResponse.user,
    }
  } catch (error: unknown) {
    const statusCode = error && typeof error === 'object' && 'statusCode' in error ? (error.statusCode as number) : 500
    const errorMessage =
      error &&
      typeof error === 'object' &&
      'data' in error &&
      error.data &&
      typeof error.data === 'object' &&
      'message' in error.data
        ? String((error.data as { message: string }).message)
        : error instanceof Error
          ? error.message
          : 'Failed to authenticate with Google'
    throw createError({
      statusCode,
      message: errorMessage,
    })
  }
})
