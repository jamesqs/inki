import type { LandingPage, LandingPageCreateInput, LandingPageUpdateInput } from '~/types/landing-page'

export const useLandingPages = () => {
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchLandingPages = async (): Promise<LandingPage[]> => {
    loading.value = true
    error.value = null

    try {
      const response = await $fetch<{ success: boolean; data: LandingPage[] }>('/api/landing-pages', { method: 'GET' })
      return response.data
    } catch (err) {
      error.value = (err as Error).message || 'Failed to fetch landing pages'
      throw err
    } finally {
      loading.value = false
    }
  }

  const fetchLandingPage = async (id: string): Promise<LandingPage> => {
    loading.value = true
    error.value = null

    try {
      const response = await $fetch<{ success: boolean; data: LandingPage }>(`/api/landing-pages/${id}`, {
        method: 'GET',
      })
      return response.data
    } catch (err) {
      error.value = (err as Error).message || 'Failed to fetch landing page'
      throw err
    } finally {
      loading.value = false
    }
  }

  const fetchLandingPageBySlug = async (slug: string): Promise<LandingPage> => {
    loading.value = true
    error.value = null

    try {
      const response = await $fetch<{ success: boolean; data: LandingPage }>(`/api/landing-pages/slug/${slug}`, {
        method: 'GET',
      })
      return response.data
    } catch (err) {
      error.value = (err as Error).message || 'Failed to fetch landing page'
      throw err
    } finally {
      loading.value = false
    }
  }

  const createLandingPage = async (input: LandingPageCreateInput): Promise<LandingPage> => {
    loading.value = true
    error.value = null

    try {
      const response = await $fetch<{ success: boolean; data: LandingPage }>('/api/landing-pages', {
        method: 'POST',
        body: input,
      })
      return response.data
    } catch (err) {
      error.value = (err as Error).message || 'Failed to create landing page'
      throw err
    } finally {
      loading.value = false
    }
  }

  const updateLandingPage = async (id: string, input: LandingPageUpdateInput): Promise<LandingPage> => {
    loading.value = true
    error.value = null

    try {
      const response = await $fetch<{ success: boolean; data: LandingPage }>(`/api/landing-pages/${id}`, {
        method: 'PUT',
        body: input,
      })
      return response.data
    } catch (err) {
      error.value = (err as Error).message || 'Failed to update landing page'
      throw err
    } finally {
      loading.value = false
    }
  }

  const deleteLandingPage = async (id: string): Promise<void> => {
    loading.value = true
    error.value = null

    try {
      await $fetch(`/api/landing-pages/${id}`, {
        method: 'DELETE',
      })
    } catch (err) {
      error.value = (err as Error).message || 'Failed to delete landing page'
      throw err
    } finally {
      loading.value = false
    }
  }

  const duplicateLandingPage = async (id: string, campaignName: string): Promise<LandingPage> => {
    loading.value = true
    error.value = null

    try {
      const response = await $fetch<{ success: boolean; data: LandingPage }>(`/api/landing-pages/${id}/duplicate`, {
        method: 'POST',
        body: { campaignName },
      })
      return response.data
    } catch (err) {
      error.value = (err as Error).message || 'Failed to duplicate landing page'
      throw err
    } finally {
      loading.value = false
    }
  }

  const publishLandingPage = async (id: string): Promise<LandingPage> => {
    return await updateLandingPage(id, { status: 'published' })
  }

  const unpublishLandingPage = async (id: string): Promise<LandingPage> => {
    return await updateLandingPage(id, { status: 'draft' })
  }

  const archiveLandingPage = async (id: string): Promise<LandingPage> => {
    return await updateLandingPage(id, { status: 'archived' })
  }

  return {
    loading: readonly(loading),
    error: readonly(error),
    fetchLandingPages,
    fetchLandingPage,
    fetchLandingPageBySlug,
    createLandingPage,
    updateLandingPage,
    deleteLandingPage,
    duplicateLandingPage,
    publishLandingPage,
    unpublishLandingPage,
    archiveLandingPage,
  }
}
