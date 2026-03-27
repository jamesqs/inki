import { deleteLandingPage } from '../../utils/landing-page-storage'

export default defineEventHandler(async (event) => {
  try {
    const id = getRouterParam(event, 'id')

    if (!id) {
      throw createError({
        statusCode: 400,
        statusMessage: 'Landing page ID is required',
      })
    }

    const success = await deleteLandingPage(id)

    if (!success) {
      throw createError({
        statusCode: 404,
        statusMessage: 'Landing page not found',
      })
    }

    return {
      success: true,
      message: 'Landing page deleted successfully',
    }
  } catch (error) {
    const err = error as { statusCode?: number; message?: string }
    throw createError({
      statusCode: err.statusCode || 500,
      statusMessage: err.message || 'Failed to delete landing page',
      data: error,
    })
  }
})
