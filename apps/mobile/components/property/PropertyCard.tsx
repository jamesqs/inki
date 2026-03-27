import { View, Text, Pressable, StyleSheet, Dimensions } from 'react-native'
import { Image } from 'expo-image'
import { router } from 'expo-router'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import { useFavoritesStore } from '@/stores/favorites'
import { useAuthStore } from '@/stores/auth'
import Badge from '@/components/ui/Badge'
import type { Estate } from '@inki/types'
import { formatPrice } from '@inki/utils'

const { width: SCREEN_WIDTH } = Dimensions.get('window')
const CARD_WIDTH = (SCREEN_WIDTH - 48) / 2 // 2 columns with padding

interface PropertyCardProps {
  property: Estate
  fullWidth?: boolean
}

export default function PropertyCard({ property, fullWidth = false }: PropertyCardProps) {
  const isAuthenticated = useAuthStore((s) => s.isAuthenticated)
  const toggleFavorite = useFavoritesStore((s) => s.toggleFavorite)
  const isFavorite = useFavoritesStore((s) => s.isFavorite)

  const photo = property.photos?.[0]
  const photoUrl = typeof photo === 'string' ? photo : photo?.url || photo?.path
  const listingLabel = property.listing_type === 'sale' ? 'Elado' : 'Kiado'
  const locationName =
    typeof property.location === 'object'
      ? property.location?.name
      : property.location

  const handlePress = () => {
    router.push(`/(tabs)/search/property/${property.id}`)
  }

  const handleFavorite = () => {
    if (!isAuthenticated) {
      router.push('/(auth)/login')
      return
    }
    toggleFavorite(property.id)
  }

  const area = property.area || (property as any).custom_attributes?.area
  const rooms = property.rooms || (property as any).custom_attributes?.rooms

  return (
    <Pressable
      onPress={handlePress}
      style={[styles.card, fullWidth && styles.fullWidth]}
    >
      {/* Image */}
      <View style={styles.imageContainer}>
        {photoUrl ? (
          <Image
            source={{ uri: photoUrl }}
            style={styles.image}
            contentFit="cover"
            transition={200}
          />
        ) : (
          <View style={[styles.image, styles.imagePlaceholder]}>
            <Ionicons name="image-outline" size={32} color={Colors.gray[300]} />
          </View>
        )}

        {/* Listing type badge */}
        <Badge
          label={listingLabel}
          variant={property.listing_type === 'sale' ? 'primary' : 'info'}
          style={styles.typeBadge}
        />

        {/* Favorite button */}
        <Pressable onPress={handleFavorite} style={styles.favoriteButton}>
          <Ionicons
            name={isFavorite(property.id) ? 'heart' : 'heart-outline'}
            size={22}
            color={isFavorite(property.id) ? Colors.error : Colors.white}
          />
        </Pressable>

        {/* Photo count */}
        {property.photos && property.photos.length > 1 && (
          <View style={styles.photoCount}>
            <Ionicons name="images-outline" size={12} color={Colors.white} />
            <Text style={styles.photoCountText}>{property.photos.length}</Text>
          </View>
        )}
      </View>

      {/* Info */}
      <View style={styles.info}>
        <Text style={styles.price} numberOfLines={1}>
          {formatPrice(property.price)}
        </Text>

        <Text style={styles.title} numberOfLines={2}>
          {property.name}
        </Text>

        {locationName && (
          <View style={styles.locationRow}>
            <Ionicons name="location-outline" size={14} color={Colors.gray[400]} />
            <Text style={styles.location} numberOfLines={1}>
              {locationName}
            </Text>
          </View>
        )}

        <View style={styles.features}>
          {area && (
            <Text style={styles.feature}>{area} m²</Text>
          )}
          {rooms && (
            <Text style={styles.feature}>{rooms} szoba</Text>
          )}
        </View>
      </View>
    </Pressable>
  )
}

const styles = StyleSheet.create({
  card: {
    width: CARD_WIDTH,
    backgroundColor: Colors.white,
    borderRadius: 16,
    borderWidth: 1,
    borderColor: Colors.gray[200],
    overflow: 'hidden',
  },
  fullWidth: {
    width: '100%',
  },
  imageContainer: {
    position: 'relative',
    height: 160,
  },
  image: {
    width: '100%',
    height: '100%',
  },
  imagePlaceholder: {
    backgroundColor: Colors.gray[100],
    alignItems: 'center',
    justifyContent: 'center',
  },
  typeBadge: {
    position: 'absolute',
    top: 8,
    left: 8,
  },
  favoriteButton: {
    position: 'absolute',
    top: 8,
    right: 8,
    width: 36,
    height: 36,
    borderRadius: 18,
    backgroundColor: 'rgba(0,0,0,0.3)',
    alignItems: 'center',
    justifyContent: 'center',
  },
  photoCount: {
    position: 'absolute',
    bottom: 8,
    right: 8,
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
    backgroundColor: 'rgba(0,0,0,0.5)',
    paddingHorizontal: 8,
    paddingVertical: 4,
    borderRadius: 8,
  },
  photoCountText: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 12,
    color: Colors.white,
  },
  info: {
    padding: 12,
    gap: 4,
  },
  price: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 18,
    color: Colors.gray[900],
  },
  title: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 14,
    color: Colors.gray[700],
    lineHeight: 20,
  },
  locationRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
  },
  location: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 13,
    color: Colors.gray[500],
    flex: 1,
  },
  features: {
    flexDirection: 'row',
    gap: 12,
    marginTop: 4,
  },
  feature: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 12,
    color: Colors.primary.DEFAULT,
  },
})
