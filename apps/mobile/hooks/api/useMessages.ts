import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query'
import apiClient, { normalizeResponse } from '@/lib/api/client'
import { Endpoints } from '@/constants/api'

export function useConversations() {
  return useQuery({
    queryKey: ['conversations'],
    queryFn: async () => {
      const { data } = await apiClient.get(Endpoints.userConversations)
      return normalizeResponse(data)
    },
  })
}

export function useConversationMessages(estateId: number | string, userId: number | string) {
  return useQuery({
    queryKey: ['messages', estateId, userId],
    queryFn: async () => {
      const { data } = await apiClient.get(
        `${Endpoints.userMessages}/estate/${estateId}/user/${userId}`
      )
      return normalizeResponse(data)
    },
    enabled: !!estateId && !!userId,
    refetchInterval: 30000, // Poll every 30s
  })
}

export function useUnreadCount() {
  return useQuery({
    queryKey: ['unreadCount'],
    queryFn: async () => {
      const { data } = await apiClient.get(Endpoints.userUnreadCount)
      return data.count ?? data ?? 0
    },
    refetchInterval: 60000, // Poll every minute
  })
}

export function useSendMessage() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: async (body: { estate_id: number; receiver_id: number; message: string }) => {
      const { data } = await apiClient.post(Endpoints.userSendMessage, body)
      return data
    },
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['conversations'] })
      queryClient.invalidateQueries({ queryKey: ['messages'] })
      queryClient.invalidateQueries({ queryKey: ['unreadCount'] })
    },
  })
}
