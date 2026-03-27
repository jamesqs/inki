export const useFavorites = () => {
  const { isAuthenticated } = useAuth()
  const router = useRouter()

  // Use a global state for favorites that persists across components
  const favorites = useState<number[]>('favorites', () => [])
  const isInitialized = useState<boolean>('favorites-initialized', () => false)

  // Initialize favorites from localStorage (only if authenticated)
  const initFavorites = () => {
    if (import.meta.client && !isInitialized.value) {
      try {
        // Only load favorites if user is authenticated
        if (isAuthenticated.value) {
          const stored = localStorage.getItem('favorites')
          if (stored) {
            try {
              const parsed = JSON.parse(stored)
              // Validate it's an array
              if (Array.isArray(parsed)) {
                favorites.value = parsed
              } else {
                localStorage.removeItem('favorites')
              }
            } catch (_parseError) {
              localStorage.removeItem('favorites')
            }
          }
        } else {
          // Clear favorites if not authenticated
          favorites.value = []
        }
        isInitialized.value = true
      } catch (_error) {
        favorites.value = []
        isInitialized.value = true
      }
    }
  }

  // Save favorites to localStorage
  const saveFavorites = () => {
    if (import.meta.client && isAuthenticated.value) {
      try {
        localStorage.setItem('favorites', JSON.stringify(favorites.value))
      } catch {
        // Failed to persist favorites to localStorage
      }
    }
  }

  // Check if property is favorited
  const isFavorite = (propertyId: number): boolean => {
    if (!isAuthenticated.value) return false
    return favorites.value.includes(propertyId)
  }

  // Add property to favorites
  const addFavorite = async (propertyId: number) => {
    // Require authentication
    if (!isAuthenticated.value) {
      if (import.meta.client) {
        router.push('/login')
      }
      return
    }

    if (favorites.value.includes(propertyId)) return

    favorites.value.push(propertyId)
    saveFavorites()

    // TODO: Call API when backend is ready
    // try {
    //   await $fetch('/api/favorites', {
    //     method: 'POST',
    //     body: { property_id: propertyId }
    //   })
    // } catch (error) {
    //   console.error('Failed to add favorite:', error)
    //   // Rollback on error
    //   favorites.value = favorites.value.filter(id => id !== propertyId)
    //   saveFavorites()
    // }
  }

  // Remove property from favorites
  const removeFavorite = async (propertyId: number) => {
    // Require authentication
    if (!isAuthenticated.value) {
      if (import.meta.client) {
        router.push('/login')
      }
      return
    }

    const index = favorites.value.indexOf(propertyId)
    if (index === -1) return

    favorites.value.splice(index, 1)
    saveFavorites()

    // TODO: Call API when backend is ready
    // try {
    //   await $fetch(`/api/favorites/${propertyId}`, {
    //     method: 'DELETE'
    //   })
    // } catch (error) {
    //   console.error('Failed to remove favorite:', error)
    //   // Rollback on error
    //   favorites.value.push(propertyId)
    //   saveFavorites()
    // }
  }

  // Toggle favorite status
  const toggleFavorite = async (propertyId: number) => {
    if (isFavorite(propertyId)) {
      await removeFavorite(propertyId)
    } else {
      await addFavorite(propertyId)
    }
  }

  // Get all favorite property IDs
  const getFavorites = (): number[] => {
    return [...favorites.value]
  }

  // Get favorites count
  const getFavoritesCount = (): number => {
    return favorites.value.length
  }

  // Clear all favorites (called on logout)
  const clearFavorites = () => {
    favorites.value = []
    if (import.meta.client) {
      try {
        localStorage.removeItem('favorites')
      } catch {
        // Failed to remove favorites from localStorage
      }
    }
    isInitialized.value = false
  }

  // Sync with backend (to be called after login or on app init)
  const syncFavorites = async () => {
    if (!isAuthenticated.value) return

    // TODO: Implement when backend is ready
    // try {
    //   const response = await $fetch('/api/favorites')
    //   if (response.success && response.data) {
    //     favorites.value = response.data.map((fav: any) => fav.property_id)
    //     saveFavorites()
    //   }
    // } catch (error) {
    //   console.error('Failed to sync favorites:', error)
    // }
  }

  // Initialize on first use
  initFavorites()

  // Watch for auth changes and clear favorites on logout
  if (import.meta.client) {
    watch(isAuthenticated, (newValue) => {
      if (!newValue) {
        clearFavorites()
      } else {
        // Reinitialize on login
        isInitialized.value = false
        initFavorites()
      }
    })
  }

  return {
    favorites: readonly(favorites),
    isFavorite,
    addFavorite,
    removeFavorite,
    toggleFavorite,
    getFavorites,
    getFavoritesCount,
    syncFavorites,
    clearFavorites,
  }
}
