import { View, Text, FlatList, StyleSheet } from 'react-native'
import { router } from 'expo-router'
import { useSafeAreaInsets } from 'react-native-safe-area-context'
import { useTranslation } from 'react-i18next'
import { useQuery } from '@tanstack/react-query'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import apiClient, { normalizeResponse } from '@/lib/api/client'
import { Endpoints } from '@/constants/api'
import PropertyCard from '@/components/property/PropertyCard'
import LoadingSpinner from '@/components/common/LoadingSpinner'
import EmptyState from '@/components/common/EmptyState'
import Badge from '@/components/ui/Badge'
import type { Estate } from '@inki/types'
import { Pressable } from 'react-native'

const statusBadgeVariant: Record<string, 'success' | 'warning' | 'error' | 'gray' | 'info'> = {
  approved: 'success',
  pending_review: 'warning',
  pending_admin_review: 'warning',
  draft: 'gray',
  rejected: 'error',
  archived: 'gray',
}

const statusLabel: Record<string, string> = {
  approved: 'Aktiv',
  pending_review: 'Elbiralasra var',
  pending_admin_review: 'Admin elbiralasr',
  draft: 'Piszkozat',
  rejected: 'Elutasitva',
  archived: 'Archivalt',
}

export default function MyPropertiesScreen() {
  const { t } = useTranslation()
  const insets = useSafeAreaInsets()

  const { data, isLoading } = useQuery({
    queryKey: ['myEstates'],
    queryFn: async () => {
      const { data } = await apiClient.get(Endpoints.userMyEstates)
      return normalizeResponse<Estate[]>(data)
    },
  })

  return (
    <View style={[styles.container, { paddingTop: insets.top }]}>
      {/* Header */}
      <View style={styles.header}>
        <Pressable onPress={() => router.back()} style={styles.backButton}>
          <Ionicons name="arrow-back" size={24} color={Colors.gray[800]} />
        </Pressable>
        <Text style={styles.title}>{t('profile.myProperties')}</Text>
      </View>

      {isLoading ? (
        <LoadingSpinner fullScreen />
      ) : !data || data.length === 0 ? (
        <EmptyState
          icon="business-outline"
          title="Meg nincsenek hirdeteseid"
          message="Add fel elso ingatlanodat!"
          actionLabel="Hirdetes feladasa"
          onAction={() => router.push('/(tabs)/publish')}
        />
      ) : (
        <FlatList
          data={data}
          keyExtractor={(item) => String(item.id)}
          contentContainerStyle={styles.list}
          renderItem={({ item }) => (
            <View style={styles.propertyItem}>
              <PropertyCard property={item} fullWidth />
              <Badge
                label={statusLabel[item.status] || item.status}
                variant={statusBadgeVariant[item.status] || 'gray'}
                style={styles.statusBadge}
              />
            </View>
          )}
        />
      )}
    </View>
  )
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: Colors.white,
  },
  header: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    paddingHorizontal: 16,
    paddingVertical: 12,
    borderBottomWidth: 1,
    borderBottomColor: Colors.gray[100],
  },
  backButton: {
    padding: 4,
  },
  title: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 20,
    color: Colors.gray[900],
  },
  list: {
    padding: 16,
    gap: 16,
  },
  propertyItem: {
    position: 'relative',
  },
  statusBadge: {
    position: 'absolute',
    top: 8,
    right: 8,
    zIndex: 5,
  },
})
