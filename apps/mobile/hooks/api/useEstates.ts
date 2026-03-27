import { useQuery, useInfiniteQuery } from '@tanstack/react-query'
import apiClient, { normalizeResponse } from '@/lib/api/client'
import { Endpoints } from '@/constants/api'
import type { SearchFilters } from '@/stores/search'
import type { Estate, PaginatedResponse } from '@inki/types'

export function useEstateSearch(filters: SearchFilters) {
  return useInfiniteQuery({
    queryKey: ['estates', 'search', filters],
    queryFn: async ({ pageParam = 1 }) => {
      const params: Record<string, any> = {
        scope: 'list',
        page: pageParam,
        listing_type: filters.listing_type,
        sort: filters.sort,
      }

      if (filters.category_slug) params.category_slug = filters.category_slug
      if (filters.subcategory_slug) params.subcategory_slug = filters.subcategory_slug
      if (filters.location_slugs?.length) params.location_slugs = filters.location_slugs.join(',')
      if (filters.price_min) params.price_min = filters.price_min
      if (filters.price_max) params.price_max = filters.price_max
      if (filters.area_min) params.area_min = filters.area_min
      if (filters.area_max) params.area_max = filters.area_max
      if (filters.rooms_min) params.rooms_min = filters.rooms_min
      if (filters.rooms_max) params.rooms_max = filters.rooms_max
      if (filters.is_new_building) params.is_new_building = 1

      if (filters.attributes) {
        Object.entries(filters.attributes).forEach(([key, value]) => {
          params[`attr_${key}`] = value
        })
      }

      const { data } = await apiClient.get(Endpoints.estates, { params })
      return data as PaginatedResponse<Estate>
    },
    initialPageParam: 1,
    getNextPageParam: (lastPage) => {
      const meta = lastPage.meta
      if (meta && meta.current_page < meta.last_page) {
        return meta.current_page + 1
      }
      return undefined
    },
  })
}

export function useEstate(id: number | string) {
  return useQuery({
    queryKey: ['estate', id],
    queryFn: async () => {
      const { data } = await apiClient.get(Endpoints.estate(id))
      return normalizeResponse<Estate>(data)
    },
    enabled: !!id,
  })
}

export function useFeaturedEstates(limit = 10) {
  return useQuery({
    queryKey: ['estates', 'featured', limit],
    queryFn: async () => {
      const { data } = await apiClient.get(Endpoints.estatesFeatured, {
        params: { limit, scope: 'list' },
      })
      return normalizeResponse<Estate[]>(data)
    },
  })
}

export function useHeatmapData(params?: Record<string, any>) {
  return useQuery({
    queryKey: ['estates', 'heatmap', params],
    queryFn: async () => {
      const { data } = await apiClient.get(Endpoints.estatesHeatmap, { params })
      return normalizeResponse(data)
    },
    enabled: false, // manually triggered
  })
}
