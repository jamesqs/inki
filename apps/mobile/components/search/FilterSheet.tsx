import { useCallback, useMemo, useRef } from 'react'
import { View, Text, Pressable, StyleSheet, Switch } from 'react-native'
import BottomSheet, { BottomSheetScrollView } from '@gorhom/bottom-sheet'
import { useTranslation } from 'react-i18next'
import { Colors } from '@/constants/colors'
import { useSearchStore, type ListingType } from '@/stores/search'
import Input from '@/components/ui/Input'
import Button from '@/components/ui/Button'
import CategorySelector from '@/components/search/CategorySelector'
import LocationSearch from '@/components/search/LocationSearch'

interface FilterSheetProps {
  isOpen: boolean
  onClose: () => void
}

export default function FilterSheet({ isOpen, onClose }: FilterSheetProps) {
  const { t } = useTranslation()
  const bottomSheetRef = useRef<BottomSheet>(null)
  const snapPoints = useMemo(() => ['85%'], [])

  const filters = useSearchStore((s) => s.filters)
  const setFilter = useSearchStore((s) => s.setFilter)
  const resetFilters = useSearchStore((s) => s.resetFilters)

  const handleSheetChange = useCallback(
    (index: number) => {
      if (index === -1) onClose()
    },
    [onClose]
  )

  if (!isOpen) return null

  return (
    <BottomSheet
      ref={bottomSheetRef}
      snapPoints={snapPoints}
      onChange={handleSheetChange}
      enablePanDownToClose
      backgroundStyle={styles.sheetBackground}
      handleIndicatorStyle={styles.handleIndicator}
    >
      <View style={styles.header}>
        <Text style={styles.headerTitle}>{t('search.filters')}</Text>
        <Pressable onPress={() => resetFilters()}>
          <Text style={styles.clearText}>{t('search.clearFilters')}</Text>
        </Pressable>
      </View>

      <BottomSheetScrollView contentContainerStyle={styles.content}>
        {/* Listing Type */}
        <View style={styles.filterGroup}>
          <Text style={styles.filterLabel}>{t('search.listingType')}</Text>
          <View style={styles.toggleRow}>
            {(['sale', 'rent'] as ListingType[]).map((type) => (
              <Pressable
                key={type}
                style={[
                  styles.toggleButton,
                  filters.listing_type === type && styles.toggleButtonActive,
                ]}
                onPress={() => setFilter('listing_type', type)}
              >
                <Text
                  style={[
                    styles.toggleText,
                    filters.listing_type === type && styles.toggleTextActive,
                  ]}
                >
                  {type === 'sale' ? t('search.sale') : t('search.rent')}
                </Text>
              </Pressable>
            ))}
          </View>
        </View>

        {/* Category & Subcategory */}
        <View style={styles.filterGroup}>
          <Text style={styles.filterLabel}>{t('search.category')}</Text>
          <CategorySelector
            selectedCategory={filters.category_slug}
            selectedSubcategory={filters.subcategory_slug}
            onCategoryChange={(slug) => setFilter('category_slug', slug)}
            onSubcategoryChange={(slug) => setFilter('subcategory_slug', slug)}
          />
        </View>

        {/* Location */}
        <View style={styles.filterGroup}>
          <Text style={styles.filterLabel}>{t('search.location')}</Text>
          <LocationSearch
            selectedLocations={filters.location_slugs || []}
            onLocationsChange={(locations) => setFilter('location_slugs', locations.length > 0 ? locations : undefined)}
          />
        </View>

        {/* Price Range */}
        <View style={styles.filterGroup}>
          <Text style={styles.filterLabel}>{t('search.priceRange')}</Text>
          <View style={styles.rangeRow}>
            <Input
              placeholder={t('search.priceMin')}
              value={filters.price_min?.toString() || ''}
              onChangeText={(v) => setFilter('price_min', v ? Number(v) : undefined)}
              keyboardType="numeric"
              containerStyle={styles.rangeInput}
            />
            <Text style={styles.rangeSeparator}>-</Text>
            <Input
              placeholder={t('search.priceMax')}
              value={filters.price_max?.toString() || ''}
              onChangeText={(v) => setFilter('price_max', v ? Number(v) : undefined)}
              keyboardType="numeric"
              containerStyle={styles.rangeInput}
            />
          </View>
        </View>

        {/* Area Range */}
        <View style={styles.filterGroup}>
          <Text style={styles.filterLabel}>{t('search.areaRange')}</Text>
          <View style={styles.rangeRow}>
            <Input
              placeholder={t('search.areaMin')}
              value={filters.area_min?.toString() || ''}
              onChangeText={(v) => setFilter('area_min', v ? Number(v) : undefined)}
              keyboardType="numeric"
              containerStyle={styles.rangeInput}
            />
            <Text style={styles.rangeSeparator}>-</Text>
            <Input
              placeholder={t('search.areaMax')}
              value={filters.area_max?.toString() || ''}
              onChangeText={(v) => setFilter('area_max', v ? Number(v) : undefined)}
              keyboardType="numeric"
              containerStyle={styles.rangeInput}
            />
          </View>
        </View>

        {/* New Building */}
        <View style={[styles.filterGroup, styles.switchRow]}>
          <Text style={styles.filterLabel}>{t('search.newBuilding')}</Text>
          <Switch
            value={filters.is_new_building || false}
            onValueChange={(v) => setFilter('is_new_building', v || undefined)}
            trackColor={{ true: Colors.primary.DEFAULT, false: Colors.gray[200] }}
          />
        </View>
      </BottomSheetScrollView>

      {/* Apply button */}
      <View style={styles.footer}>
        <Button
          title={t('search.applyFilters')}
          onPress={onClose}
          fullWidth
          size="lg"
        />
      </View>
    </BottomSheet>
  )
}

const styles = StyleSheet.create({
  sheetBackground: {
    backgroundColor: Colors.white,
    borderTopLeftRadius: 24,
    borderTopRightRadius: 24,
  },
  handleIndicator: {
    backgroundColor: Colors.gray[300],
    width: 40,
  },
  header: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingHorizontal: 20,
    paddingVertical: 12,
    borderBottomWidth: 1,
    borderBottomColor: Colors.gray[100],
  },
  headerTitle: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 20,
    color: Colors.gray[900],
  },
  clearText: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 14,
    color: Colors.error,
  },
  content: {
    padding: 20,
    gap: 24,
    paddingBottom: 100,
  },
  filterGroup: {
    gap: 10,
  },
  filterLabel: {
    fontFamily: 'Outfit_600SemiBold',
    fontSize: 15,
    color: Colors.gray[700],
  },
  toggleRow: {
    flexDirection: 'row',
    gap: 8,
  },
  toggleButton: {
    flex: 1,
    paddingVertical: 10,
    borderRadius: 10,
    borderWidth: 1.5,
    borderColor: Colors.gray[300],
    alignItems: 'center',
  },
  toggleButtonActive: {
    backgroundColor: Colors.primary.DEFAULT,
    borderColor: Colors.primary.DEFAULT,
  },
  toggleText: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 15,
    color: Colors.gray[600],
  },
  toggleTextActive: {
    color: Colors.white,
  },
  rangeRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  rangeInput: {
    flex: 1,
  },
  rangeSeparator: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 16,
    color: Colors.gray[400],
  },
  switchRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  footer: {
    position: 'absolute',
    bottom: 0,
    left: 0,
    right: 0,
    padding: 20,
    paddingBottom: 36,
    backgroundColor: Colors.white,
    borderTopWidth: 1,
    borderTopColor: Colors.gray[100],
  },
})
