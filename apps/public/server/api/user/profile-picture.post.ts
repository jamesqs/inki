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

  try {
    // Get the form data from the request
    const formData = await readMultipartFormData(event)

    if (!formData) {
      throw createError({
        statusCode: 400,
        statusMessage: 'No file uploaded',
      })
    }

    // Create a new FormData to forward to Laravel
    const apiFormData = new FormData()

    // Find the photo field and append it
    const photoField = formData.find((field) => field.name === 'photo')
    if (photoField && photoField.data) {
      const blob = new Blob([photoField.data], { type: photoField.type })
      apiFormData.append('photo', blob, photoField.filename || 'photo.jpg')
    }

    const response = await $fetch<unknown>(`${config.public.apiUrl}/user/profile-picture`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
      },
      body: apiFormData,
    })

    return response
  } catch (error: unknown) {
    const statusCode = error && typeof error === 'object' && 'statusCode' in error ? (error.statusCode as number) : 500
    const message = error instanceof Error ? error.message : 'Failed to upload profile picture'
    throw createError({
      statusCode,
      statusMessage: message,
    })
  }
})
