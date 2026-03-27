import { getLandingPageBySlug } from '../../../utils/landing-page-storage'

export default defineEventHandler(async (event) => {
  try {
    const slug = getRouterParam(event, 'slug')

    if (!slug) {
      throw createError({
        statusCode: 400,
        statusMessage: 'Slug is required',
      })
    }

    const landingPage = await getLandingPageBySlug(slug)

    if (!landingPage) {
      throw createError({
        statusCode: 404,
        statusMessage: 'Landing page not found',
      })
    }

    return {
      success: true,
      data: landingPage,
    }
  } catch (error) {
    const err = error as { statusCode?: number; message?: string }
    throw createError({
      statusCode: err.statusCode || 500,
      statusMessage: err.message || 'Failed to get landing page',
      data: error,
    })
  }
})
