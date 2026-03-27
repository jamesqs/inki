import { useQuery, useInfiniteQuery } from '@tanstack/react-query'
import apiClient, { normalizeResponse } from '@/lib/api/client'
import { Endpoints } from '@/constants/api'

export function useBlogPosts() {
  return useInfiniteQuery({
    queryKey: ['blog'],
    queryFn: async ({ pageParam = 1 }) => {
      const { data } = await apiClient.get(Endpoints.blog, {
        params: {
          page: pageParam,
          include: 'media,featuredImage,author,category',
          raw: true,
          published: 1,
        },
      })
      return data
    },
    initialPageParam: 1,
    getNextPageParam: (lastPage: any) => {
      const meta = lastPage.meta
      if (meta && meta.current_page < meta.last_page) {
        return meta.current_page + 1
      }
      return undefined
    },
  })
}

export function useBlogPost(id: number | string) {
  return useQuery({
    queryKey: ['blog', id],
    queryFn: async () => {
      const { data } = await apiClient.get(Endpoints.blogPost(id))
      return normalizeResponse(data)
    },
    enabled: !!id,
  })
}
