import { View, Text, FlatList, Pressable, StyleSheet } from 'react-native'
import { router } from 'expo-router'
import { useSafeAreaInsets } from 'react-native-safe-area-context'
import { useTranslation } from 'react-i18next'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import { useConversations } from '@/hooks/api/useMessages'
import Avatar from '@/components/ui/Avatar'
import LoadingSpinner from '@/components/common/LoadingSpinner'
import EmptyState from '@/components/common/EmptyState'

export default function MessagesScreen() {
  const { t } = useTranslation()
  const insets = useSafeAreaInsets()
  const { data: conversations, isLoading } = useConversations()

  return (
    <View style={[styles.container, { paddingTop: insets.top }]}>
      <View style={styles.header}>
        <Pressable onPress={() => router.back()} style={styles.backButton}>
          <Ionicons name="arrow-back" size={24} color={Colors.gray[800]} />
        </Pressable>
        <Text style={styles.title}>{t('messages.title')}</Text>
      </View>

      {isLoading ? (
        <LoadingSpinner fullScreen />
      ) : !conversations || conversations.length === 0 ? (
        <EmptyState
          icon="chatbubbles-outline"
          title={t('messages.empty')}
        />
      ) : (
        <FlatList
          data={conversations}
          keyExtractor={(item: any) => String(item.id || `${item.estate_id}-${item.user_id}`)}
          renderItem={({ item }: { item: any }) => (
            <Pressable
              style={styles.conversationItem}
              onPress={() => router.push(`/(tabs)/profile/messages/${item.estate_id || item.id}`)}
            >
              <Avatar
                uri={item.other_user?.profile_picture?.url}
                name={item.other_user?.name}
                size={48}
              />
              <View style={styles.conversationInfo}>
                <Text style={styles.conversationName} numberOfLines={1}>
                  {item.other_user?.name || 'Felhasznalo'}
                </Text>
                <Text style={styles.conversationPreview} numberOfLines={1}>
                  {item.last_message?.message || ''}
                </Text>
              </View>
              {item.unread_count > 0 && (
                <View style={styles.unreadBadge}>
                  <Text style={styles.unreadText}>{item.unread_count}</Text>
                </View>
              )}
            </Pressable>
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
  conversationItem: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    paddingHorizontal: 16,
    paddingVertical: 14,
    borderBottomWidth: 1,
    borderBottomColor: Colors.gray[100],
  },
  conversationInfo: {
    flex: 1,
    gap: 2,
  },
  conversationName: {
    fontFamily: 'Outfit_600SemiBold',
    fontSize: 16,
    color: Colors.gray[900],
  },
  conversationPreview: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.gray[500],
  },
  unreadBadge: {
    minWidth: 24,
    height: 24,
    borderRadius: 12,
    backgroundColor: Colors.primary.DEFAULT,
    alignItems: 'center',
    justifyContent: 'center',
    paddingHorizontal: 8,
  },
  unreadText: {
    fontFamily: 'Outfit_600SemiBold',
    fontSize: 12,
    color: Colors.white,
  },
})
