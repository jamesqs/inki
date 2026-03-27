export interface BlockSettings {
  [key: string]: unknown
}

export interface Block {
  id: string
  type: string
  order: number
  visible: boolean
  settings?: BlockSettings
}

export interface HomepageBlocksResponse {
  success: boolean
  data: {
    blocks: Block[]
    published_at: string
  }
}

export const useHomepageBlocks = () => {
  const loadBlocks = async () => {
    try {
      const { data, error } = await useFetch<HomepageBlocksResponse>('/api/homepage/blocks')

      if (error.value) {
        return { blocks: [] }
      }

      return {
        blocks: data.value?.data?.blocks || [],
      }
    } catch {
      return { blocks: [] }
    }
  }

  return {
    loadBlocks,
  }
}
