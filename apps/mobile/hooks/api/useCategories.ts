import { useQuery } from '@tanstack/react-query'
import apiClient, { normalizeResponse } from '@/lib/api/client'
import { Endpoints } from '@/constants/api'
import type { Category, Attribute } from '@inki/types'

export function useCategories() {
  return useQuery({
    queryKey: ['categories'],
    queryFn: async () => {
      const { data } = await apiClient.get(Endpoints.categories, {
        params: { raw: true, scope: 'minimal' },
      })
      return normalizeResponse<Category[]>(data)
    },
    staleTime: 1000 * 60 * 30, // 30 min - categories rarely change
  })
}

export function useCategoryAttributes(categoryId: number | string | undefined) {
  return useQuery({
    queryKey: ['category', categoryId, 'attributes'],
    queryFn: async () => {
      const { data } = await apiClient.get(Endpoints.categoryAttributes(categoryId!))
      return normalizeResponse<Attribute[]>(data)
    },
    enabled: !!categoryId,
    staleTime: 1000 * 60 * 30,
  })
}

export function useSubcategories(categoryId: number | string | undefined) {
  return useQuery({
    queryKey: ['category', categoryId, 'subcategories'],
    queryFn: async () => {
      const { data } = await apiClient.get(Endpoints.categorySubcategories(categoryId!))
      return normalizeResponse(data)
    },
    enabled: !!categoryId,
    staleTime: 1000 * 60 * 30,
  })
}
