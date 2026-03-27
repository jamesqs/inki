import { duplicateLandingPage } from '../../../utils/landing-page-storage'

export default defineEventHandler(async (event) => {
  try {
    const id = getRouterParam(event, 'id')

    if (!id) {
      throw createError({
        statusCode: 400,
        statusMessage: 'Landing page ID is required',
      })
    }

    const body = await readBody<{ campaignName: string }>(event)

    if (!body.campaignName) {
      throw createError({
        statusCode: 400,
        statusMessage: 'Campaign name is required',
      })
    }

    const landingPage = await duplicateLandingPage(id, body.campaignName)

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
      statusMessage: err.message || 'Failed to duplicate landing page',
      data: error,
    })
  }
})
