import { View, Text, FlatList, Pressable, StyleSheet, Switch } from 'react-native'
import { router } from 'expo-router'
import { useSafeAreaInsets } from 'react-native-safe-area-context'
import { useTranslation } from 'react-i18next'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import { useSavedSearches, useDeleteSavedSearch, useToggleSavedSearchNotifications } from '@/hooks/api/useSavedSearches'
import Card from '@/components/ui/Card'
import LoadingSpinner from '@/components/common/LoadingSpinner'
import EmptyState from '@/components/common/EmptyState'

export default function SavedSearchesScreen() {
  const { t } = useTranslation()
  const insets = useSafeAreaInsets()
  const { data: searches, isLoading } = useSavedSearches()
  const deleteMutation = useDeleteSavedSearch()
  const toggleNotifMutation = useToggleSavedSearchNotifications()

  return (
    <View style={[styles.container, { paddingTop: insets.top }]}>
      <View style={styles.header}>
        <Pressable onPress={() => router.back()} style={styles.backButton}>
          <Ionicons name="arrow-back" size={24} color={Colors.gray[800]} />
        </Pressable>
        <Text style={styles.title}>{t('profile.savedSearches')}</Text>
      </View>

      {isLoading ? (
        <LoadingSpinner fullScreen />
      ) : !searches || searches.length === 0 ? (
        <EmptyState
          icon="bookmark-outline"
          title="Nincsenek mentett keresesek"
          message="Ments el egy keresest, es ertesitunk ha uj talalat van!"
          actionLabel={t('common.search')}
          onAction={() => router.push('/(tabs)/search')}
        />
      ) : (
        <FlatList
          data={searches}
          keyExtractor={(item: any) => String(item.id)}
          contentContainerStyle={styles.list}
          renderItem={({ item }: { item: any }) => (
            <Card style={styles.searchCard}>
              <View style={styles.searchHeader}>
                <Text style={styles.searchName} numberOfLines={1}>
                  {item.name || 'Mentett kereses'}
                </Text>
                <Pressable onPress={() => deleteMutation.mutate(item.id)}>
                  <Ionicons name="trash-outline" size={18} color={Colors.error} />
                </Pressable>
              </View>

              {item.filters && (
                <Text style={styles.searchFilters} numberOfLines={2}>
                  {Object.entries(item.filters)
                    .filter(([_, v]) => v)
                    .map(([k, v]) => `${k}: ${v}`)
                    .join(', ')}
                </Text>
              )}

              <View style={styles.notifRow}>
                <Text style={styles.notifLabel}>{t('profile.notifications')}</Text>
                <Switch
                  value={item.notifications_enabled ?? false}
                  onValueChange={(enabled) =>
                    toggleNotifMutation.mutate({ id: item.id, enabled })
                  }
                  trackColor={{ true: Colors.primary.DEFAULT, false: Colors.gray[200] }}
                />
              </View>

              <Pressable
                style={styles.runButton}
                onPress={() => {
                  // TODO: Apply filters to search store and navigate
                  router.push('/(tabs)/search')
                }}
              >
                <Ionicons name="search" size={16} color={Colors.primary.DEFAULT} />
                <Text style={styles.runButtonText}>{t('common.search')}</Text>
              </Pressable>
            </Card>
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
    gap: 12,
  },
  searchCard: {
    gap: 10,
  },
  searchHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  searchName: {
    fontFamily: 'Outfit_600SemiBold',
    fontSize: 16,
    color: Colors.gray[900],
    flex: 1,
    marginRight: 8,
  },
  searchFilters: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 13,
    color: Colors.gray[500],
    lineHeight: 18,
  },
  notifRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  notifLabel: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 14,
    color: Colors.gray[700],
  },
  runButton: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 6,
    paddingVertical: 8,
    borderRadius: 8,
    backgroundColor: Colors.primary[50],
  },
  runButtonText: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 14,
    color: Colors.primary.DEFAULT,
  },
})
