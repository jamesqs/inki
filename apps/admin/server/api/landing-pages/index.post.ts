import { createLandingPage } from '../../utils/landing-page-storage'
import type { LandingPageCreateInput } from '~/types/landing-page'

export default defineEventHandler(async (event) => {
  const body = await readBody<LandingPageCreateInput>(event)

  if (!body.campaignName) {
    throw createError({
      statusCode: 400,
      statusMessage: 'Campaign name is required',
    })
  }

  try {
    const landingPage = await createLandingPage(body)

    return {
      success: true,
      data: landingPage,
    }
  } catch (error) {
    const err = error as { statusCode?: number; message?: string }
    throw createError({
      statusCode: err.statusCode || 500,
      statusMessage: err.message || 'Failed to create landing page',
      data: error,
    })
  }
})
