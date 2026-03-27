import { View, Text, Pressable, StyleSheet, ScrollView } from 'react-native'
import { router } from 'expo-router'
import { useSafeAreaInsets } from 'react-native-safe-area-context'
import { useTranslation } from 'react-i18next'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import { useAuthStore } from '@/stores/auth'
import Avatar from '@/components/ui/Avatar'
import Button from '@/components/ui/Button'
import Card from '@/components/ui/Card'

const menuItems = [
  { key: 'properties', icon: 'business-outline', route: '/(tabs)/profile/properties' },
  { key: 'messages', icon: 'chatbubbles-outline', route: '/(tabs)/profile/messages' },
  { key: 'savedSearches', icon: 'bookmark-outline', route: '/(tabs)/profile/saved-searches' },
  { key: 'settings', icon: 'settings-outline', route: '/(tabs)/profile/settings' },
] as const

export default function ProfileScreen() {
  const { t } = useTranslation()
  const insets = useSafeAreaInsets()
  const user = useAuthStore((s) => s.user)
  const isAuthenticated = useAuthStore((s) => s.isAuthenticated)
  const logout = useAuthStore((s) => s.logout)

  if (!isAuthenticated) {
    return (
      <View style={[styles.container, styles.center, { paddingTop: insets.top }]}>
        <Ionicons name="person-outline" size={64} color={Colors.gray[300]} />
        <Text style={styles.guestTitle}>{t('profile.title')}</Text>
        <Text style={styles.guestText}>Jelentkezz be a profilod megtekintéséhez</Text>
        <Button
          title={t('auth.login')}
          onPress={() => router.push('/(auth)/login')}
          size="lg"
        />
        <Button
          title={t('auth.register')}
          onPress={() => router.push('/(auth)/register')}
          variant="outline"
          size="lg"
        />
      </View>
    )
  }

  return (
    <ScrollView
      style={[styles.container, { paddingTop: insets.top }]}
      contentContainerStyle={styles.content}
    >
      {/* Profile Card */}
      <Card style={styles.profileCard}>
        <Avatar
          uri={user?.profile_picture?.url}
          name={user?.name || user?.email}
          size={64}
        />
        <View style={styles.profileInfo}>
          <Text style={styles.userName}>{user?.name || 'Felhasznalo'}</Text>
          <Text style={styles.userEmail}>{user?.email}</Text>
        </View>
      </Card>

      {/* Menu Items */}
      <View style={styles.menu}>
        {menuItems.map((item) => (
          <Pressable
            key={item.key}
            style={styles.menuItem}
            onPress={() => router.push(item.route as any)}
          >
            <View style={styles.menuItemLeft}>
              <View style={styles.menuIconContainer}>
                <Ionicons
                  name={item.icon as any}
                  size={22}
                  color={Colors.primary.DEFAULT}
                />
              </View>
              <Text style={styles.menuItemText}>
                {t(`profile.${item.key}`)}
              </Text>
            </View>
            <Ionicons name="chevron-forward" size={20} color={Colors.gray[400]} />
          </Pressable>
        ))}
      </View>

      {/* Logout */}
      <Button
        title={t('auth.logout')}
        onPress={async () => {
          await logout()
          router.replace('/(tabs)')
        }}
        variant="error"
        fullWidth
        style={styles.logoutButton}
      />
    </ScrollView>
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
    gap: 16,
    padding: 32,
  },
  content: {
    padding: 16,
    gap: 20,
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
  profileCard: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 16,
  },
  profileInfo: {
    flex: 1,
  },
  userName: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 20,
    color: Colors.gray[900],
  },
  userEmail: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.gray[500],
  },
  menu: {
    gap: 4,
  },
  menuItem: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingVertical: 14,
    paddingHorizontal: 4,
    borderBottomWidth: 1,
    borderBottomColor: Colors.gray[100],
  },
  menuItemLeft: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 14,
  },
  menuIconContainer: {
    width: 40,
    height: 40,
    borderRadius: 10,
    backgroundColor: Colors.primary[50],
    alignItems: 'center',
    justifyContent: 'center',
  },
  menuItemText: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 16,
    color: Colors.gray[800],
  },
  logoutButton: {
    marginTop: 12,
  },
})
