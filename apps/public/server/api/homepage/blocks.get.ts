export default defineEventHandler(async (_event) => {
  const config = useRuntimeConfig()

  try {
    // Fetch homepage blocks from Laravel API
    const response = await $fetch<{ success: boolean; data: { blocks: unknown[]; published_at: string | null } }>(
      `${config.public.apiUrl}/public/v1/homepage/blocks`
    )

    return response
  } catch {
    // Return empty blocks on error (fallback to defaults)
    return {
      success: false,
      data: {
        blocks: [],
        published_at: null,
      },
    }
  }
})
