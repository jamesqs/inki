import { useState, useCallback } from 'react'
import { View, Text, FlatList, Pressable, StyleSheet } from 'react-native'
import { useSafeAreaInsets } from 'react-native-safe-area-context'
import { useTranslation } from 'react-i18next'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import { useSearchStore } from '@/stores/search'
import { useEstateSearch } from '@/hooks/api/useEstates'
import PropertyCard from '@/components/property/PropertyCard'
import FilterSheet from '@/components/search/FilterSheet'
import LoadingSpinner from '@/components/common/LoadingSpinner'
import EmptyState from '@/components/common/EmptyState'
import type { Estate } from '@inki/types'

export default function SearchScreen() {
  const { t } = useTranslation()
  const insets = useSafeAreaInsets()
  const [showFilters, setShowFilters] = useState(false)

  const filters = useSearchStore((s) => s.filters)
  const setFilter = useSearchStore((s) => s.setFilter)

  const { data, isLoading, fetchNextPage, hasNextPage, isFetchingNextPage } =
    useEstateSearch(filters)

  const estates: Estate[] = data?.pages.flatMap((p) => p.data) || []
  const totalCount = data?.pages[0]?.meta?.total || 0

  const handleEndReached = useCallback(() => {
    if (hasNextPage && !isFetchingNextPage) {
      fetchNextPage()
    }
  }, [hasNextPage, isFetchingNextPage, fetchNextPage])

  const renderItem = useCallback(
    ({ item }: { item: Estate }) => <PropertyCard property={item} />,
    []
  )

  return (
    <View style={[styles.container, { paddingTop: insets.top }]}>
      {/* Header */}
      <View style={styles.header}>
        <Text style={styles.title}>{t('search.title')}</Text>

        {/* Listing type toggle */}
        <View style={styles.toggleRow}>
          <Pressable
            style={[
              styles.toggleBtn,
              filters.listing_type === 'sale' && styles.toggleBtnActive,
            ]}
            onPress={() => setFilter('listing_type', 'sale')}
          >
            <Text
              style={[
                styles.toggleText,
                filters.listing_type === 'sale' && styles.toggleTextActive,
              ]}
            >
              {t('search.sale')}
            </Text>
          </Pressable>
          <Pressable
            style={[
              styles.toggleBtn,
              filters.listing_type === 'rent' && styles.toggleBtnActive,
            ]}
            onPress={() => setFilter('listing_type', 'rent')}
          >
            <Text
              style={[
                styles.toggleText,
                filters.listing_type === 'rent' && styles.toggleTextActive,
              ]}
            >
              {t('search.rent')}
            </Text>
          </Pressable>
        </View>

        {/* Filter + sort bar */}
        <View style={styles.actionBar}>
          <Pressable style={styles.filterButton} onPress={() => setShowFilters(true)}>
            <Ionicons name="options-outline" size={18} color={Colors.primary.DEFAULT} />
            <Text style={styles.filterButtonText}>{t('search.filters')}</Text>
          </Pressable>

          <Text style={styles.resultCount}>
            {t('search.results', { count: totalCount })}
          </Text>
        </View>
      </View>

      {/* Results */}
      {isLoading && !data ? (
        <LoadingSpinner fullScreen />
      ) : estates.length === 0 ? (
        <EmptyState
          icon="search-outline"
          title={t('common.noResults')}
          message="Probald modositani a szuroket"
          actionLabel={t('search.clearFilters')}
          onAction={() => useSearchStore.getState().resetFilters()}
        />
      ) : (
        <FlatList
          data={estates}
          keyExtractor={(item) => String(item.id)}
          renderItem={renderItem}
          numColumns={2}
          columnWrapperStyle={styles.row}
          contentContainerStyle={styles.list}
          showsVerticalScrollIndicator={false}
          onEndReached={handleEndReached}
          onEndReachedThreshold={0.5}
          ListFooterComponent={
            isFetchingNextPage ? <LoadingSpinner size="small" /> : null
          }
        />
      )}

      {/* Filter Sheet */}
      <FilterSheet isOpen={showFilters} onClose={() => setShowFilters(false)} />
    </View>
  )
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: Colors.white,
  },
  header: {
    paddingHorizontal: 16,
    paddingBottom: 12,
    borderBottomWidth: 1,
    borderBottomColor: Colors.gray[100],
  },
  title: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 24,
    color: Colors.gray[900],
    marginBottom: 12,
  },
  toggleRow: {
    flexDirection: 'row',
    gap: 8,
    marginBottom: 12,
  },
  toggleBtn: {
    flex: 1,
    paddingVertical: 8,
    borderRadius: 8,
    backgroundColor: Colors.gray[100],
    alignItems: 'center',
  },
  toggleBtnActive: {
    backgroundColor: Colors.primary.DEFAULT,
  },
  toggleText: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 14,
    color: Colors.gray[600],
  },
  toggleTextActive: {
    color: Colors.white,
  },
  actionBar: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  filterButton: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    paddingHorizontal: 12,
    paddingVertical: 8,
    borderRadius: 8,
    borderWidth: 1,
    borderColor: Colors.primary[200],
    backgroundColor: Colors.primary[50],
  },
  filterButtonText: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 14,
    color: Colors.primary.DEFAULT,
  },
  resultCount: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 13,
    color: Colors.gray[500],
  },
  list: {
    padding: 16,
    paddingBottom: 32,
  },
  row: {
    gap: 16,
    marginBottom: 16,
  },
})
