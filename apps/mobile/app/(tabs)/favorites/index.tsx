import { useEffect, useCallback } from 'react'
import { View, Text, FlatList, StyleSheet } from 'react-native'
import { router } from 'expo-router'
import { useSafeAreaInsets } from 'react-native-safe-area-context'
import { useTranslation } from 'react-i18next'
import { Colors } from '@/constants/colors'
import { useAuthStore } from '@/stores/auth'
import { useFavoritesStore } from '@/stores/favorites'
import { useEstate } from '@/hooks/api/useEstates'
import PropertyCard from '@/components/property/PropertyCard'
import EmptyState from '@/components/common/EmptyState'
import LoadingSpinner from '@/components/common/LoadingSpinner'
import Button from '@/components/ui/Button'

export default function FavoritesScreen() {
  const { t } = useTranslation()
  const insets = useSafeAreaInsets()
  const isAuthenticated = useAuthStore((s) => s.isAuthenticated)
  const favoriteIds = useFavoritesStore((s) => s.favoriteIds)
  const fetchFavorites = useFavoritesStore((s) => s.fetchFavorites)
  const isLoading = useFavoritesStore((s) => s.isLoading)

  useEffect(() => {
    if (isAuthenticated) {
      fetchFavorites()
    }
  }, [isAuthenticated])

  if (!isAuthenticated) {
    return (
      <View style={[styles.container, { paddingTop: insets.top }]}>
        <EmptyState
          icon="heart-outline"
          title={t('favorites.title')}
          message="Jelentkezz be a kedvenceid megtekintéséhez"
          actionLabel={t('auth.login')}
          onAction={() => router.push('/(auth)/login')}
        />
      </View>
    )
  }

  if (isLoading) {
    return (
      <View style={[styles.container, { paddingTop: insets.top }]}>
        <LoadingSpinner fullScreen />
      </View>
    )
  }

  return (
    <View style={[styles.container, { paddingTop: insets.top }]}>
      <Text style={styles.title}>{t('favorites.title')}</Text>

      {favoriteIds.length === 0 ? (
        <EmptyState
          icon="heart-outline"
          title={t('favorites.empty')}
          message={t('favorites.emptyAction')}
          actionLabel={t('common.search')}
          onAction={() => router.push('/(tabs)/search')}
        />
      ) : (
        <FlatList
          data={favoriteIds}
          keyExtractor={(item) => String(item)}
          numColumns={2}
          columnWrapperStyle={styles.row}
          contentContainerStyle={styles.list}
          renderItem={({ item: estateId }) => <FavoriteItem estateId={estateId} />}
        />
      )}
    </View>
  )
}

function FavoriteItem({ estateId }: { estateId: number }) {
  const { data: estate, isLoading } = useEstate(estateId)

  if (isLoading || !estate) {
    return <View style={styles.placeholder} />
  }

  return <PropertyCard property={estate} />
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: Colors.white,
  },
  title: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 24,
    color: Colors.gray[900],
    paddingHorizontal: 16,
    paddingVertical: 12,
  },
  list: {
    padding: 16,
    paddingBottom: 32,
  },
  row: {
    gap: 16,
    marginBottom: 16,
  },
  placeholder: {
    flex: 1,
    height: 200,
    borderRadius: 16,
    backgroundColor: Colors.gray[100],
  },
})
