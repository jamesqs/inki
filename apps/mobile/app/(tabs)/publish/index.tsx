import { useState } from 'react'
import { View, Text, ScrollView, Pressable, StyleSheet, Alert } from 'react-native'
import { router } from 'expo-router'
import { useSafeAreaInsets } from 'react-native-safe-area-context'
import { useTranslation } from 'react-i18next'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import { useAuthStore } from '@/stores/auth'
import { useCategories, useSubcategories } from '@/hooks/api/useCategories'
import apiClient from '@/lib/api/client'
import { Endpoints } from '@/constants/api'
import Input from '@/components/ui/Input'
import Button from '@/components/ui/Button'
import PhotoPicker, { type PhotoAsset } from '@/components/publish/PhotoPicker'

type Step = 1 | 2 | 3 | 4 | 5 | 6
const TOTAL_STEPS = 6

export default function PublishScreen() {
  const { t } = useTranslation()
  const insets = useSafeAreaInsets()
  const isAuthenticated = useAuthStore((s) => s.isAuthenticated)

  const [step, setStep] = useState<Step>(1)
  const [loading, setLoading] = useState(false)

  // Form data
  const [listingType, setListingType] = useState<'sale' | 'rent'>('sale')
  const [categoryId, setCategoryId] = useState<number | null>(null)
  const [subcategoryId, setSubcategoryId] = useState<number | null>(null)
  const [name, setName] = useState('')
  const [description, setDescription] = useState('')
  const [price, setPrice] = useState('')
  const [area, setArea] = useState('')
  const [rooms, setRooms] = useState('')
  const [address, setAddress] = useState('')
  const [locationQuery, setLocationQuery] = useState('')
  const [photos, setPhotos] = useState<PhotoAsset[]>([])

  const { data: categories } = useCategories()
  const { data: subcategories } = useSubcategories(categoryId ?? undefined)

  if (!isAuthenticated) {
    return (
      <View style={[styles.container, styles.center, { paddingTop: insets.top }]}>
        <Ionicons name="add-circle-outline" size={64} color={Colors.gray[300]} />
        <Text style={styles.guestTitle}>{t('publish.title')}</Text>
        <Text style={styles.guestText}>Jelentkezz be a hirdetes feladasahoz</Text>
        <Button
          title={t('auth.login')}
          onPress={() => router.push('/(auth)/login')}
          size="lg"
        />
      </View>
    )
  }

  const uploadPhotos = async (estateId: number | string) => {
    if (photos.length === 0) return

    const formData = new FormData()
    photos.forEach((photo, index) => {
      const fileExtension = photo.uri.split('.').pop() || 'jpg'
      const fileName = photo.fileName || `photo_${index}.${fileExtension}`
      const mimeType = photo.mimeType || `image/${fileExtension === 'png' ? 'png' : 'jpeg'}`

      formData.append('photos[]', {
        uri: photo.uri,
        name: fileName,
        type: mimeType,
      } as any)
    })

    await apiClient.post(Endpoints.userEstatePhotos(estateId), formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
      timeout: 60000,
    })
  }

  const handleSubmit = async () => {
    setLoading(true)
    try {
      const body = {
        listing_type: listingType,
        category_id: categoryId,
        subcategory_id: subcategoryId,
        name,
        description,
        price: Number(price),
        area: Number(area),
        rooms: rooms ? Number(rooms) : undefined,
        address,
      }
      const { data } = await apiClient.post(Endpoints.userEstates, body)
      const estateId = data.data?.id || data.id

      // Upload photos if any
      try {
        await uploadPhotos(estateId)
      } catch (photoErr: any) {
        console.warn('Photo upload failed:', photoErr.message)
        // Continue with submission even if photo upload fails
      }

      // Submit for review
      await apiClient.post(Endpoints.userEstateSubmit(estateId))
      Alert.alert(t('publish.success'), '', [
        { text: 'OK', onPress: () => router.replace('/(tabs)/profile/properties') },
      ])
    } catch (err: any) {
      Alert.alert('Hiba', err.response?.data?.message || 'Nem sikerult feladni a hirdetest')
    } finally {
      setLoading(false)
    }
  }

  const stepLabels = [
    t('publish.step1'),
    t('publish.step2'),
    t('publish.step3'),
    t('publish.step4'),
    t('publish.step5'),
    t('publish.step6'),
  ]

  return (
    <View style={[styles.container, { paddingTop: insets.top }]}>
      {/* Header */}
      <View style={styles.header}>
        <Text style={styles.title}>{t('publish.title')}</Text>
        <Text style={styles.stepText}>
          {step}/{TOTAL_STEPS} - {stepLabels[step - 1]}
        </Text>
      </View>

      {/* Progress bar */}
      <View style={styles.progressBar}>
        <View style={[styles.progressFill, { width: `${(step / TOTAL_STEPS) * 100}%` }]} />
      </View>

      <ScrollView
        contentContainerStyle={styles.content}
        keyboardShouldPersistTaps="handled"
      >
        {/* Step 1: Alapadatok */}
        {step === 1 && (
          <View style={styles.stepContent}>
            <Text style={styles.sectionLabel}>{t('search.listingType')}</Text>
            <View style={styles.toggleRow}>
              {(['sale', 'rent'] as const).map((type) => (
                <Pressable
                  key={type}
                  style={[styles.toggleBtn, listingType === type && styles.toggleBtnActive]}
                  onPress={() => setListingType(type)}
                >
                  <Text
                    style={[
                      styles.toggleText,
                      listingType === type && styles.toggleTextActive,
                    ]}
                  >
                    {type === 'sale' ? t('search.sale') : t('search.rent')}
                  </Text>
                </Pressable>
              ))}
            </View>

            <Text style={styles.sectionLabel}>{t('search.category')}</Text>
            <View style={styles.chipWrap}>
              {(categories || []).map((cat) => (
                <Pressable
                  key={cat.id}
                  style={[styles.chip, categoryId === cat.id && styles.chipActive]}
                  onPress={() => {
                    setCategoryId(cat.id)
                    setSubcategoryId(null)
                  }}
                >
                  <Text
                    style={[styles.chipText, categoryId === cat.id && styles.chipTextActive]}
                  >
                    {cat.name}
                  </Text>
                </Pressable>
              ))}
            </View>

            {subcategories && subcategories.length > 0 && (
              <>
                <Text style={styles.sectionLabel}>Alkategoria</Text>
                <View style={styles.chipWrap}>
                  {subcategories.map((sub: any) => (
                    <Pressable
                      key={sub.id}
                      style={[styles.chip, subcategoryId === sub.id && styles.chipActive]}
                      onPress={() => setSubcategoryId(sub.id)}
                    >
                      <Text
                        style={[
                          styles.chipText,
                          subcategoryId === sub.id && styles.chipTextActive,
                        ]}
                      >
                        {sub.name}
                      </Text>
                    </Pressable>
                  ))}
                </View>
              </>
            )}
          </View>
        )}

        {/* Step 2: Helyszin */}
        {step === 2 && (
          <View style={styles.stepContent}>
            <Input
              label={t('search.location')}
              placeholder="pl. Budapest, Debrecen..."
              value={locationQuery}
              onChangeText={setLocationQuery}
            />
            <Input
              label="Cim"
              placeholder="Utca, hazszam"
              value={address}
              onChangeText={setAddress}
            />
          </View>
        )}

        {/* Step 3: Reszletek */}
        {step === 3 && (
          <View style={styles.stepContent}>
            <Input
              label="Ar (Ft)"
              placeholder="pl. 45000000"
              value={price}
              onChangeText={setPrice}
              keyboardType="numeric"
              required
            />
            <Input
              label="Terulet (m²)"
              placeholder="pl. 75"
              value={area}
              onChangeText={setArea}
              keyboardType="numeric"
              required
            />
            <Input
              label="Szobak szama"
              placeholder="pl. 3"
              value={rooms}
              onChangeText={setRooms}
              keyboardType="numeric"
            />
          </View>
        )}

        {/* Step 4: Leiras */}
        {step === 4 && (
          <View style={styles.stepContent}>
            <Input
              label="Hirdetes neve"
              placeholder="pl. Napfenyes 3 szobas lakas a belvarosban"
              value={name}
              onChangeText={setName}
              required
            />
            <Input
              label={t('property.description')}
              placeholder="Reszletes leiras az ingatlanrol..."
              value={description}
              onChangeText={setDescription}
              multiline
              numberOfLines={6}
            />
          </View>
        )}

        {/* Step 5: Fotok */}
        {step === 5 && (
          <View style={styles.stepContent}>
            <PhotoPicker photos={photos} onChange={setPhotos} />
            <Text style={styles.photoHint}>
              A fotokat a kiadas utan is feltoltheted
            </Text>
          </View>
        )}

        {/* Step 6: Attekintes */}
        {step === 6 && (
          <View style={styles.stepContent}>
            <Text style={styles.reviewTitle}>Attekintes</Text>
            <View style={styles.reviewItem}>
              <Text style={styles.reviewLabel}>Tipus:</Text>
              <Text style={styles.reviewValue}>
                {listingType === 'sale' ? 'Elado' : 'Kiado'}
              </Text>
            </View>
            <View style={styles.reviewItem}>
              <Text style={styles.reviewLabel}>Nev:</Text>
              <Text style={styles.reviewValue}>{name || '-'}</Text>
            </View>
            <View style={styles.reviewItem}>
              <Text style={styles.reviewLabel}>Ar:</Text>
              <Text style={styles.reviewValue}>{price ? `${Number(price).toLocaleString('hu-HU')} Ft` : '-'}</Text>
            </View>
            <View style={styles.reviewItem}>
              <Text style={styles.reviewLabel}>Terulet:</Text>
              <Text style={styles.reviewValue}>{area ? `${area} m²` : '-'}</Text>
            </View>
            <View style={styles.reviewItem}>
              <Text style={styles.reviewLabel}>Cim:</Text>
              <Text style={styles.reviewValue}>{address || '-'}</Text>
            </View>
            <View style={styles.reviewItem}>
              <Text style={styles.reviewLabel}>Fotok:</Text>
              <Text style={styles.reviewValue}>{photos.length} db</Text>
            </View>
          </View>
        )}
      </ScrollView>

      {/* Navigation buttons */}
      <View style={styles.footer}>
        {step > 1 && (
          <Button
            title={t('common.back')}
            onPress={() => setStep((s) => (s - 1) as Step)}
            variant="outline"
            style={styles.footerButton}
          />
        )}
        {step < TOTAL_STEPS ? (
          <Button
            title={t('common.next')}
            onPress={() => setStep((s) => (s + 1) as Step)}
            style={styles.footerButton}
          />
        ) : (
          <Button
            title={t('publish.submit')}
            onPress={handleSubmit}
            loading={loading}
            style={styles.footerButton}
          />
        )}
      </View>
    </View>
  )
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: Colors.white,
  },
  center: {
    alignItems: 'center',
    justifyContent: 'center',
    gap: 12,
  },
  header: {
    paddingHorizontal: 16,
    paddingVertical: 12,
  },
  title: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 24,
    color: Colors.gray[900],
  },
  stepText: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.gray[500],
    marginTop: 4,
  },
  progressBar: {
    height: 4,
    backgroundColor: Colors.gray[100],
  },
  progressFill: {
    height: '100%',
    backgroundColor: Colors.primary.DEFAULT,
    borderRadius: 2,
  },
  content: {
    flexGrow: 1,
    padding: 20,
  },
  stepContent: {
    gap: 16,
  },
  sectionLabel: {
    fontFamily: 'Outfit_600SemiBold',
    fontSize: 15,
    color: Colors.gray[700],
  },
  toggleRow: {
    flexDirection: 'row',
    gap: 8,
  },
  toggleBtn: {
    flex: 1,
    paddingVertical: 10,
    borderRadius: 10,
    borderWidth: 1.5,
    borderColor: Colors.gray[300],
    alignItems: 'center',
  },
  toggleBtnActive: {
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
  chipWrap: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
  },
  chip: {
    paddingHorizontal: 16,
    paddingVertical: 8,
    borderRadius: 20,
    backgroundColor: Colors.gray[100],
  },
  chipActive: {
    backgroundColor: Colors.primary.DEFAULT,
  },
  chipText: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 14,
    color: Colors.gray[600],
  },
  chipTextActive: {
    color: Colors.white,
  },
  guestTitle: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 24,
    color: Colors.gray[900],
  },
  guestText: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 16,
    color: Colors.gray[500],
    textAlign: 'center',
    marginBottom: 8,
  },
  photoHint: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 13,
    color: Colors.gray[400],
    textAlign: 'center',
  },
  reviewTitle: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 20,
    color: Colors.gray[900],
    marginBottom: 8,
  },
  reviewItem: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 10,
    borderBottomWidth: 1,
    borderBottomColor: Colors.gray[100],
  },
  reviewLabel: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.gray[500],
  },
  reviewValue: {
    fontFamily: 'Outfit_600SemiBold',
    fontSize: 14,
    color: Colors.gray[900],
    flex: 1,
    textAlign: 'right',
  },
  footer: {
    flexDirection: 'row',
    gap: 12,
    paddingHorizontal: 20,
    paddingVertical: 16,
    borderTopWidth: 1,
    borderTopColor: Colors.gray[100],
  },
  footerButton: {
    flex: 1,
  },
})
