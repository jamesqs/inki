import { useQuery } from '@tanstack/react-query'
import apiClient, { normalizeResponse } from '@/lib/api/client'
import { Endpoints } from '@/constants/api'
import type { Location } from '@inki/types'

export function useLocations() {
  return useQuery({
    queryKey: ['locations'],
    queryFn: async () => {
      const { data } = await apiClient.get(Endpoints.locations, {
        params: { raw: true, scope: 'minimal' },
      })
      return normalizeResponse<Location[]>(data)
    },
    staleTime: 1000 * 60 * 60, // 1 hour
  })
}

export function useLocationSearch(query: string) {
  return useQuery({
    queryKey: ['locations', 'search', query],
    queryFn: async () => {
      const { data } = await apiClient.get(Endpoints.locationSearch, {
        params: { q: query, limit: 50, scope: 'minimal' },
      })
      return normalizeResponse<Location[]>(data)
    },
    enabled: query.length >= 2,
  })
}
