import { create } from 'zustand'
import { persist, createJSONStorage } from 'zustand/middleware'
import { zustandStorage } from '@/lib/storage'
import apiClient from '@/lib/api/client'
import { Endpoints } from '@/constants/api'

interface FavoritesState {
  favoriteIds: number[]
  isLoading: boolean

  fetchFavorites: () => Promise<void>
  addFavorite: (estateId: number) => Promise<void>
  removeFavorite: (estateId: number) => Promise<void>
  toggleFavorite: (estateId: number) => Promise<void>
  isFavorite: (estateId: number) => boolean
  clearFavorites: () => void
}

export const useFavoritesStore = create<FavoritesState>()(
  persist(
    (set, get) => ({
      favoriteIds: [],
      isLoading: false,

      fetchFavorites: async () => {
        set({ isLoading: true })
        try {
          const { data } = await apiClient.get(Endpoints.userFavorites)
          const ids = (data.data || data || []).map((e: any) => e.id)
          set({ favoriteIds: ids })
        } catch {
          // silently fail
        } finally {
          set({ isLoading: false })
        }
      },

      addFavorite: async (estateId) => {
        set((state) => ({
          favoriteIds: [...state.favoriteIds, estateId],
        }))
        try {
          await apiClient.post(Endpoints.userFavorites, { estate_id: estateId })
        } catch {
          // Revert optimistic update
          set((state) => ({
            favoriteIds: state.favoriteIds.filter((id) => id !== estateId),
          }))
        }
      },

      removeFavorite: async (estateId) => {
        const prev = get().favoriteIds
        set((state) => ({
          favoriteIds: state.favoriteIds.filter((id) => id !== estateId),
        }))
        try {
          await apiClient.delete(`${Endpoints.userFavorites}/${estateId}`)
        } catch {
          set({ favoriteIds: prev })
        }
      },

      toggleFavorite: async (estateId) => {
        if (get().isFavorite(estateId)) {
          await get().removeFavorite(estateId)
        } else {
          await get().addFavorite(estateId)
        }
      },

      isFavorite: (estateId) => {
        return get().favoriteIds.includes(estateId)
      },

      clearFavorites: () => set({ favoriteIds: [] }),
    }),
    {
      name: 'favorites-storage',
      storage: createJSONStorage(() => zustandStorage),
      partialize: (state) => ({ favoriteIds: state.favoriteIds }),
    }
  )
)
