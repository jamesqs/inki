import { listLandingPages } from '../../utils/landing-page-storage'

export default defineEventHandler(async (_event) => {
  try {
    const pages = await listLandingPages()
    return {
      success: true,
      data: pages,
    }
  } catch (error) {
    throw createError({
      statusCode: 500,
      statusMessage: 'Failed to list landing pages',
      data: error,
    })
  }
})
