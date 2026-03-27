import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query'
import apiClient, { normalizeResponse } from '@/lib/api/client'
import { Endpoints } from '@/constants/api'

export function useSavedSearches() {
  return useQuery({
    queryKey: ['savedSearches'],
    queryFn: async () => {
      const { data } = await apiClient.get(Endpoints.userSavedSearches)
      return normalizeResponse(data)
    },
  })
}

export function useSaveSearch() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: async (filters: Record<string, any>) => {
      const { data } = await apiClient.post(Endpoints.userSavedSearches, filters)
      return data
    },
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['savedSearches'] })
    },
  })
}

export function useDeleteSavedSearch() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: async (id: number) => {
      await apiClient.delete(`${Endpoints.userSavedSearches}/${id}`)
    },
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['savedSearches'] })
    },
  })
}

export function useToggleSavedSearchNotifications() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: async ({ id, enabled }: { id: number; enabled: boolean }) => {
      const { data } = await apiClient.put(
        `${Endpoints.userSavedSearches}/${id}/notifications`,
        { notifications: enabled }
      )
      return data
    },
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['savedSearches'] })
    },
  })
}
