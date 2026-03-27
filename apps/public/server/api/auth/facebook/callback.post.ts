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

    // Exchange the authorization code for access token
    const tokenUrl = new URL('https://graph.facebook.com/v18.0/oauth/access_token')
    tokenUrl.searchParams.append('client_id', config.public.facebookAppId)
    tokenUrl.searchParams.append('client_secret', config.facebookAppSecret)
    tokenUrl.searchParams.append('redirect_uri', redirect_uri)
    tokenUrl.searchParams.append('code', code)

    const tokenResponse = await $fetch<{ access_token: string; token_type: string; expires_in: number }>(
      tokenUrl.toString()
    )

    if (!tokenResponse.access_token) {
      throw createError({
        statusCode: 400,
        message: 'Failed to get access token from Facebook',
      })
    }

    // Get user information from Facebook
    const userInfo = await $fetch<{
      id: string
      name: string
      email?: string
      picture?: { data: { url: string } }
    }>('https://graph.facebook.com/me', {
      query: {
        fields: 'id,name,email,picture.type(large)',
        access_token: tokenResponse.access_token,
      },
    })

    // Check if email is available (user might not have granted email permission)
    if (!userInfo.email) {
      throw createError({
        statusCode: 400,
        message: 'Email permission is required. Please try again and grant email access.',
      })
    }

    // Send the user info to your Laravel backend to register/login
    const laravelResponse = await $fetch<{
      token: string
      user: { email?: string; name?: string; id?: number; [key: string]: unknown }
    }>(`${config.public.apiUrl}/auth/facebook`, {
      method: 'POST',
      body: {
        access_token: tokenResponse.access_token,
        email: userInfo.email,
        name: userInfo.name,
        facebook_id: userInfo.id,
        picture: userInfo.picture?.data?.url,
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
          : 'Failed to authenticate with Facebook'
    throw createError({
      statusCode,
      message: errorMessage,
    })
  }
})
