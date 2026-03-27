import { useState, useCallback } from 'react'
import {
  View,
  Text,
  Pressable,
  StyleSheet,
  Alert,
  Platform,
  ActionSheetIOS,
  Dimensions,
} from 'react-native'
import { Image } from 'expo-image'
import * as ImagePicker from 'expo-image-picker'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'

const MAX_PHOTOS = 20
const GRID_GAP = 8
const GRID_COLUMNS = 3
const screenWidth = Dimensions.get('window').width
const ITEM_SIZE = (screenWidth - 40 - GRID_GAP * (GRID_COLUMNS - 1)) / GRID_COLUMNS

export interface PhotoAsset {
  uri: string
  width: number
  height: number
  fileName?: string | null
  mimeType?: string
}

interface PhotoPickerProps {
  photos: PhotoAsset[]
  onChange: (photos: PhotoAsset[]) => void
}

export default function PhotoPicker({ photos, onChange }: PhotoPickerProps) {
  const [requestingPermission, setRequestingPermission] = useState(false)

  const pickFromGallery = useCallback(async () => {
    const { status } = await ImagePicker.requestMediaLibraryPermissionsAsync()
    if (status !== 'granted') {
      Alert.alert('Engedly szukseges', 'A fotok kivalasztasahoz engedelyezd a galeria hozzaferest a beallitasokban.')
      return
    }

    const remaining = MAX_PHOTOS - photos.length
    if (remaining <= 0) {
      Alert.alert('Limit', `Maximum ${MAX_PHOTOS} fotot tolthetsz fel.`)
      return
    }

    const result = await ImagePicker.launchImageLibraryAsync({
      mediaTypes: ['images'],
      allowsMultipleSelection: true,
      selectionLimit: remaining,
      quality: 0.8,
    })

    if (!result.canceled && result.assets.length > 0) {
      const newPhotos: PhotoAsset[] = result.assets.map((asset) => ({
        uri: asset.uri,
        width: asset.width,
        height: asset.height,
        fileName: asset.fileName,
        mimeType: asset.mimeType,
      }))
      onChange([...photos, ...newPhotos].slice(0, MAX_PHOTOS))
    }
  }, [photos, onChange])

  const pickFromCamera = useCallback(async () => {
    const { status } = await ImagePicker.requestCameraPermissionsAsync()
    if (status !== 'granted') {
      Alert.alert('Engedly szukseges', 'A foto keszitesehez engedelyezd a kamera hozzaferest a beallitasokban.')
      return
    }

    if (photos.length >= MAX_PHOTOS) {
      Alert.alert('Limit', `Maximum ${MAX_PHOTOS} fotot tolthetsz fel.`)
      return
    }

    const result = await ImagePicker.launchCameraAsync({
      quality: 0.8,
    })

    if (!result.canceled && result.assets.length > 0) {
      const asset = result.assets[0]
      const newPhoto: PhotoAsset = {
        uri: asset.uri,
        width: asset.width,
        height: asset.height,
        fileName: asset.fileName,
        mimeType: asset.mimeType,
      }
      onChange([...photos, newPhoto])
    }
  }, [photos, onChange])

  const showPicker = useCallback(() => {
    if (requestingPermission) return
    setRequestingPermission(true)

    const options = ['Kamera', 'Galeria', 'Megse']
    const cancelIndex = 2

    if (Platform.OS === 'ios') {
      ActionSheetIOS.showActionSheetWithOptions(
        {
          options,
          cancelButtonIndex: cancelIndex,
          title: 'Foto hozzaadasa',
        },
        async (buttonIndex) => {
          if (buttonIndex === 0) await pickFromCamera()
          else if (buttonIndex === 1) await pickFromGallery()
          setRequestingPermission(false)
        }
      )
    } else {
      Alert.alert('Foto hozzaadasa', '', [
        { text: 'Kamera', onPress: async () => { await pickFromCamera(); setRequestingPermission(false) } },
        { text: 'Galeria', onPress: async () => { await pickFromGallery(); setRequestingPermission(false) } },
        { text: 'Megse', style: 'cancel', onPress: () => setRequestingPermission(false) },
      ])
    }
  }, [pickFromCamera, pickFromGallery, requestingPermission])

  const removePhoto = useCallback(
    (index: number) => {
      Alert.alert('Foto torlese', 'Biztosan torlod ezt a fotot?', [
        { text: 'Megse', style: 'cancel' },
        {
          text: 'Torles',
          style: 'destructive',
          onPress: () => {
            const updated = [...photos]
            updated.splice(index, 1)
            onChange(updated)
          },
        },
      ])
    },
    [photos, onChange]
  )

  const movePhoto = useCallback(
    (index: number, direction: 'up' | 'down') => {
      const newIndex = direction === 'up' ? index - 1 : index + 1
      if (newIndex < 0 || newIndex >= photos.length) return

      const updated = [...photos]
      const [moved] = updated.splice(index, 1)
      updated.splice(newIndex, 0, moved)
      onChange(updated)
    },
    [photos, onChange]
  )

  return (
    <View style={styles.container}>
      <View style={styles.headerRow}>
        <Text style={styles.label}>Fotok</Text>
        <Text style={styles.counter}>
          {photos.length}/{MAX_PHOTOS}
        </Text>
      </View>

      {photos.length === 0 ? (
        <Pressable style={styles.emptyState} onPress={showPicker}>
          <Ionicons name="images-outline" size={48} color={Colors.gray[300]} />
          <Text style={styles.emptyTitle}>Adj hozza fotokat</Text>
          <Text style={styles.emptyHint}>
            Koppints ide a fotok kivalasztasahoz vagy foto keszitesehez
          </Text>
        </Pressable>
      ) : (
        <View style={styles.grid}>
          {photos.map((photo, index) => (
            <View key={`${photo.uri}-${index}`} style={styles.photoItem}>
              <Image
                source={{ uri: photo.uri }}
                style={styles.thumbnail}
                contentFit="cover"
                transition={200}
              />
              {index === 0 && (
                <View style={styles.coverBadge}>
                  <Text style={styles.coverBadgeText}>Boritokep</Text>
                </View>
              )}
              {/* Delete button */}
              <Pressable
                style={styles.deleteBtn}
                onPress={() => removePhoto(index)}
                hitSlop={8}
              >
                <Ionicons name="close-circle" size={24} color={Colors.error} />
              </Pressable>
              {/* Reorder buttons */}
              <View style={styles.reorderRow}>
                {index > 0 && (
                  <Pressable
                    style={styles.reorderBtn}
                    onPress={() => movePhoto(index, 'up')}
                    hitSlop={4}
                  >
                    <Ionicons name="arrow-back" size={14} color={Colors.white} />
                  </Pressable>
                )}
                {index < photos.length - 1 && (
                  <Pressable
                    style={styles.reorderBtn}
                    onPress={() => movePhoto(index, 'down')}
                    hitSlop={4}
                  >
                    <Ionicons name="arrow-forward" size={14} color={Colors.white} />
                  </Pressable>
                )}
              </View>
            </View>
          ))}

          {/* Add button in grid */}
          {photos.length < MAX_PHOTOS && (
            <Pressable style={styles.addTile} onPress={showPicker}>
              <Ionicons name="add" size={32} color={Colors.primary.DEFAULT} />
              <Text style={styles.addTileText}>Hozzaadas</Text>
            </Pressable>
          )}
        </View>
      )}
    </View>
  )
}

const styles = StyleSheet.create({
  container: {
    gap: 12,
  },
  headerRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  label: {
    fontFamily: 'Outfit_600SemiBold',
    fontSize: 15,
    color: Colors.gray[700],
  },
  counter: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 13,
    color: Colors.gray[400],
  },
  emptyState: {
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 40,
    paddingHorizontal: 24,
    borderWidth: 2,
    borderColor: Colors.gray[200],
    borderStyle: 'dashed',
    borderRadius: 16,
    gap: 8,
  },
  emptyTitle: {
    fontFamily: 'Outfit_600SemiBold',
    fontSize: 16,
    color: Colors.gray[700],
  },
  emptyHint: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 13,
    color: Colors.gray[400],
    textAlign: 'center',
  },
  grid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: GRID_GAP,
  },
  photoItem: {
    width: ITEM_SIZE,
    height: ITEM_SIZE,
    borderRadius: 12,
    overflow: 'hidden',
    position: 'relative',
  },
  thumbnail: {
    width: '100%',
    height: '100%',
    borderRadius: 12,
  },
  coverBadge: {
    position: 'absolute',
    top: 4,
    left: 4,
    backgroundColor: Colors.primary.DEFAULT,
    borderRadius: 6,
    paddingHorizontal: 6,
    paddingVertical: 2,
  },
  coverBadgeText: {
    fontFamily: 'Outfit_600SemiBold',
    fontSize: 10,
    color: Colors.white,
  },
  deleteBtn: {
    position: 'absolute',
    top: 2,
    right: 2,
    backgroundColor: 'rgba(255,255,255,0.85)',
    borderRadius: 12,
  },
  reorderRow: {
    position: 'absolute',
    bottom: 4,
    left: 4,
    right: 4,
    flexDirection: 'row',
    justifyContent: 'space-between',
  },
  reorderBtn: {
    backgroundColor: 'rgba(0,0,0,0.5)',
    borderRadius: 10,
    width: 24,
    height: 24,
    alignItems: 'center',
    justifyContent: 'center',
  },
  addTile: {
    width: ITEM_SIZE,
    height: ITEM_SIZE,
    borderRadius: 12,
    borderWidth: 2,
    borderColor: Colors.gray[200],
    borderStyle: 'dashed',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 4,
  },
  addTileText: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 11,
    color: Colors.primary.DEFAULT,
  },
})
