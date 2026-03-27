import { View, Text, ScrollView, Pressable, StyleSheet, Dimensions, Share } from 'react-native'
import { useLocalSearchParams, router } from 'expo-router'
import { Image } from 'expo-image'
import { useSafeAreaInsets } from 'react-native-safe-area-context'
import { useTranslation } from 'react-i18next'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import { useEstate } from '@/hooks/api/useEstates'
import { useFavoritesStore } from '@/stores/favorites'
import { useAuthStore } from '@/stores/auth'
import Badge from '@/components/ui/Badge'
import Button from '@/components/ui/Button'
import Card from '@/components/ui/Card'
import Avatar from '@/components/ui/Avatar'
import LoadingSpinner from '@/components/common/LoadingSpinner'
import { formatPrice } from '@inki/utils'
import { useState, useRef } from 'react'
import { FlatList } from 'react-native'

const { width: SCREEN_WIDTH } = Dimensions.get('window')

export default function PropertyDetailScreen() {
  const { id } = useLocalSearchParams<{ id: string }>()
  const { t } = useTranslation()
  const insets = useSafeAreaInsets()
  const { data: estate, isLoading } = useEstate(id)
  const isAuthenticated = useAuthStore((s) => s.isAuthenticated)
  const toggleFavorite = useFavoritesStore((s) => s.toggleFavorite)
  const isFavorite = useFavoritesStore((s) => s.isFavorite)
  const [activePhotoIndex, setActivePhotoIndex] = useState(0)

  if (isLoading || !estate) {
    return <LoadingSpinner fullScreen />
  }

  const photos = (estate.photos || []).map((p: any) => (typeof p === 'string' ? p : p.url || p.path))
  const listingLabel = estate.listing_type === 'sale' ? 'Elado' : 'Kiado'
  const locationName = typeof estate.location === 'object' ? estate.location?.name : estate.location
  const area = estate.area || (estate as any).custom_attributes?.area
  const rooms = estate.rooms || (estate as any).custom_attributes?.rooms
  const sellerName = typeof estate.user === 'object' ? estate.user?.name : undefined
  const sellerPicture = typeof estate.user === 'object' ? estate.user?.profile_picture?.url : undefined

  const handleShare = async () => {
    await Share.share({
      message: `${estate.name} - ${formatPrice(estate.price)} | Inki.hu`,
      url: `https://inki.hu/ingatlan/${estate.id}`,
    })
  }

  const handleFavorite = () => {
    if (!isAuthenticated) {
      router.push('/(auth)/login')
      return
    }
    toggleFavorite(estate.id)
  }

  return (
    <View style={[styles.container, { paddingTop: insets.top }]}>
      {/* Top bar */}
      <View style={styles.topBar}>
        <Pressable onPress={() => router.back()} style={styles.iconButton}>
          <Ionicons name="arrow-back" size={24} color={Colors.gray[800]} />
        </Pressable>
        <View style={styles.topBarRight}>
          <Pressable onPress={handleShare} style={styles.iconButton}>
            <Ionicons name="share-outline" size={22} color={Colors.gray[800]} />
          </Pressable>
          <Pressable onPress={handleFavorite} style={styles.iconButton}>
            <Ionicons
              name={isFavorite(estate.id) ? 'heart' : 'heart-outline'}
              size={22}
              color={isFavorite(estate.id) ? Colors.error : Colors.gray[800]}
            />
          </Pressable>
        </View>
      </View>

      <ScrollView showsVerticalScrollIndicator={false}>
        {/* Photo Gallery */}
        {photos.length > 0 && (
          <View>
            <FlatList
              horizontal
              pagingEnabled
              data={photos}
              keyExtractor={(_, i) => String(i)}
              onMomentumScrollEnd={(e) => {
                const index = Math.round(e.nativeEvent.contentOffset.x / SCREEN_WIDTH)
                setActivePhotoIndex(index)
              }}
              renderItem={({ item }) => (
                <Image
                  source={{ uri: item }}
                  style={styles.galleryImage}
                  contentFit="cover"
                  transition={200}
                />
              )}
              showsHorizontalScrollIndicator={false}
            />
            {photos.length > 1 && (
              <View style={styles.dots}>
                {photos.slice(0, 5).map((_: string, i: number) => (
                  <View
                    key={i}
                    style={[styles.dot, activePhotoIndex === i && styles.dotActive]}
                  />
                ))}
                {photos.length > 5 && (
                  <Text style={styles.morePhotos}>+{photos.length - 5}</Text>
                )}
              </View>
            )}
          </View>
        )}

        <View style={styles.content}>
          {/* Header */}
          <View style={styles.headerSection}>
            <Badge
              label={listingLabel}
              variant={estate.listing_type === 'sale' ? 'primary' : 'info'}
              size="md"
            />
            <Text style={styles.price}>{formatPrice(estate.price)}</Text>
            <Text style={styles.name}>{estate.name}</Text>
            {locationName && (
              <View style={styles.locationRow}>
                <Ionicons name="location-outline" size={16} color={Colors.gray[500]} />
                <Text style={styles.locationText}>{locationName}</Text>
                {estate.address && (
                  <Text style={styles.addressText}>, {estate.address}</Text>
                )}
              </View>
            )}
          </View>

          {/* Quick Stats */}
          <View style={styles.stats}>
            {area && (
              <View style={styles.stat}>
                <Text style={styles.statValue}>{area}</Text>
                <Text style={styles.statLabel}>m²</Text>
              </View>
            )}
            {rooms && (
              <View style={styles.stat}>
                <Text style={styles.statValue}>{rooms}</Text>
                <Text style={styles.statLabel}>szoba</Text>
              </View>
            )}
            {estate.price && area && (
              <View style={styles.stat}>
                <Text style={styles.statValue}>
                  {Math.round(estate.price / area).toLocaleString('hu-HU')}
                </Text>
                <Text style={styles.statLabel}>Ft/m²</Text>
              </View>
            )}
          </View>

          {/* Description */}
          {estate.description && (
            <View style={styles.section}>
              <Text style={styles.sectionTitle}>{t('property.description')}</Text>
              <Text style={styles.description}>{estate.description}</Text>
            </View>
          )}

          {/* Attributes */}
          {estate.attributes && estate.attributes.length > 0 && (
            <View style={styles.section}>
              <Text style={styles.sectionTitle}>{t('property.attributes')}</Text>
              <View style={styles.attributesGrid}>
                {estate.attributes.map((attr: any) => (
                  <View key={attr.id || attr.slug} style={styles.attribute}>
                    <Text style={styles.attrLabel}>{attr.name}</Text>
                    <Text style={styles.attrValue}>
                      {attr.pivot?.value || attr.value}
                      {attr.unit ? ` ${attr.unit}` : ''}
                    </Text>
                  </View>
                ))}
              </View>
            </View>
          )}

          {/* Seller */}
          <Card style={styles.sellerCard}>
            <View style={styles.sellerRow}>
              <Avatar uri={sellerPicture} name={sellerName} size={48} />
              <View style={styles.sellerInfo}>
                <Text style={styles.sellerLabel}>{t('property.seller')}</Text>
                <Text style={styles.sellerName}>{sellerName || 'Hirdeto'}</Text>
              </View>
            </View>
            <Button
              title={t('property.contact')}
              onPress={() => {
                if (!isAuthenticated) {
                  router.push('/(auth)/login')
                  return
                }
                router.push(`/(tabs)/profile/messages/${estate.id}`)
              }}
              fullWidth
              size="md"
            />
          </Card>
        </View>
      </ScrollView>
    </View>
  )
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: Colors.white,
  },
  topBar: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingHorizontal: 16,
    paddingVertical: 8,
    position: 'absolute',
    top: 0,
    left: 0,
    right: 0,
    zIndex: 10,
  },
  topBarRight: {
    flexDirection: 'row',
    gap: 8,
  },
  iconButton: {
    width: 40,
    height: 40,
    borderRadius: 20,
    backgroundColor: 'rgba(255,255,255,0.9)',
    alignItems: 'center',
    justifyContent: 'center',
  },
  galleryImage: {
    width: SCREEN_WIDTH,
    height: 300,
  },
  dots: {
    flexDirection: 'row',
    justifyContent: 'center',
    alignItems: 'center',
    gap: 6,
    paddingVertical: 12,
  },
  dot: {
    width: 8,
    height: 8,
    borderRadius: 4,
    backgroundColor: Colors.gray[300],
  },
  dotActive: {
    backgroundColor: Colors.primary.DEFAULT,
    width: 24,
  },
  morePhotos: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 12,
    color: Colors.gray[500],
    marginLeft: 4,
  },
  content: {
    padding: 20,
    gap: 24,
  },
  headerSection: {
    gap: 8,
  },
  price: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 28,
    color: Colors.gray[900],
  },
  name: {
    fontFamily: 'Outfit_600SemiBold',
    fontSize: 18,
    color: Colors.gray[800],
  },
  locationRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
  },
  locationText: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.gray[500],
  },
  addressText: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.gray[500],
  },
  stats: {
    flexDirection: 'row',
    gap: 16,
    paddingVertical: 16,
    borderTopWidth: 1,
    borderBottomWidth: 1,
    borderColor: Colors.gray[100],
  },
  stat: {
    flex: 1,
    alignItems: 'center',
    gap: 4,
  },
  statValue: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 18,
    color: Colors.gray[900],
  },
  statLabel: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 13,
    color: Colors.gray[500],
  },
  section: {
    gap: 12,
  },
  sectionTitle: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 18,
    color: Colors.gray[900],
  },
  description: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 15,
    color: Colors.gray[700],
    lineHeight: 24,
  },
  attributesGrid: {
    gap: 8,
  },
  attribute: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 8,
    borderBottomWidth: 1,
    borderBottomColor: Colors.gray[100],
  },
  attrLabel: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.gray[600],
    flex: 1,
  },
  attrValue: {
    fontFamily: 'Outfit_600SemiBold',
    fontSize: 14,
    color: Colors.gray[900],
  },
  sellerCard: {
    gap: 16,
    marginBottom: 32,
  },
  sellerRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
  },
  sellerInfo: {
    flex: 1,
  },
  sellerLabel: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 12,
    color: Colors.gray[500],
  },
  sellerName: {
    fontFamily: 'Outfit_600SemiBold',
    fontSize: 16,
    color: Colors.gray[900],
  },
})
