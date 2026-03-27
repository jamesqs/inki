import { View, Text, ScrollView, Pressable, StyleSheet } from 'react-native'
import { useLocalSearchParams, router } from 'expo-router'
import { useSafeAreaInsets } from 'react-native-safe-area-context'
import { useQuery } from '@tanstack/react-query'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import apiClient, { normalizeResponse } from '@/lib/api/client'
import { Endpoints } from '@/constants/api'
import Avatar from '@/components/ui/Avatar'
import LoadingSpinner from '@/components/common/LoadingSpinner'

export default function SellerScreen() {
  const { id } = useLocalSearchParams<{ id: string }>()
  const insets = useSafeAreaInsets()

  const { data: seller, isLoading } = useQuery({
    queryKey: ['seller', id],
    queryFn: async () => {
      const { data } = await apiClient.get(Endpoints.seller(id))
      return normalizeResponse(data)
    },
    enabled: !!id,
  })

  if (isLoading || !seller) {
    return <LoadingSpinner fullScreen />
  }

  return (
    <ScrollView
      style={[styles.container, { paddingTop: insets.top }]}
      contentContainerStyle={styles.content}
    >
      <Pressable onPress={() => router.back()} style={styles.backButton}>
        <Ionicons name="arrow-back" size={24} color={Colors.gray[800]} />
      </Pressable>

      <View style={styles.profileSection}>
        <Avatar
          uri={(seller as any).profile_picture?.url}
          name={(seller as any).name}
          size={80}
        />
        <Text style={styles.name}>{(seller as any).name || 'Hirdeto'}</Text>
      </View>
    </ScrollView>
  )
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: Colors.white,
  },
  content: {
    padding: 16,
  },
  backButton: {
    padding: 4,
    marginBottom: 16,
  },
  profileSection: {
    alignItems: 'center',
    gap: 12,
    paddingVertical: 24,
  },
  name: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 22,
    color: Colors.gray[900],
  },
})
