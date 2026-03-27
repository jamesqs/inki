import { useState } from 'react'
import { View, Text, ScrollView, Pressable, StyleSheet, Alert } from 'react-native'
import { router } from 'expo-router'
import { useSafeAreaInsets } from 'react-native-safe-area-context'
import { useTranslation } from 'react-i18next'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import { useAuthStore } from '@/stores/auth'
import apiClient from '@/lib/api/client'
import { Endpoints } from '@/constants/api'
import Input from '@/components/ui/Input'
import Button from '@/components/ui/Button'
import Avatar from '@/components/ui/Avatar'
import i18n from '@/lib/i18n'

export default function SettingsScreen() {
  const { t } = useTranslation()
  const insets = useSafeAreaInsets()
  const user = useAuthStore((s) => s.user)
  const fetchUser = useAuthStore((s) => s.fetchUser)

  const [name, setName] = useState(user?.name || '')
  const [phone, setPhone] = useState(user?.phone || '')
  const [saving, setSaving] = useState(false)

  const handleSave = async () => {
    setSaving(true)
    try {
      await apiClient.put(Endpoints.userProfile, {
        name,
        first_name: name.split(' ')[0],
        last_name: name.split(' ').slice(1).join(' ') || name,
        phone: phone || undefined,
      })
      await fetchUser()
      Alert.alert('Sikeres', 'Profil frissitve!')
    } catch {
      Alert.alert('Hiba', 'Nem sikerult menteni')
    } finally {
      setSaving(false)
    }
  }

  const toggleLanguage = () => {
    const newLang = i18n.language === 'hu' ? 'en' : 'hu'
    i18n.changeLanguage(newLang)
  }

  return (
    <ScrollView
      style={[styles.container, { paddingTop: insets.top }]}
      contentContainerStyle={styles.content}
      keyboardShouldPersistTaps="handled"
    >
      {/* Header */}
      <View style={styles.header}>
        <Pressable onPress={() => router.back()} style={styles.backButton}>
          <Ionicons name="arrow-back" size={24} color={Colors.gray[800]} />
        </Pressable>
        <Text style={styles.title}>{t('profile.settings')}</Text>
      </View>

      {/* Avatar */}
      <View style={styles.avatarSection}>
        <Avatar
          uri={user?.profile_picture?.url}
          name={user?.name || user?.email}
          size={80}
        />
        <Text style={styles.changePhotoText}>Foto modositasa</Text>
      </View>

      {/* Form */}
      <View style={styles.form}>
        <Input
          label={t('auth.name')}
          value={name}
          onChangeText={setName}
          autoComplete="name"
        />
        <Input
          label={t('auth.email')}
          value={user?.email || ''}
          editable={false}
          helper="Az e-mail cim nem modosithato"
        />
        <Input
          label={t('auth.phone')}
          value={phone}
          onChangeText={setPhone}
          keyboardType="phone-pad"
          autoComplete="tel"
        />

        <Button
          title={t('common.save')}
          onPress={handleSave}
          loading={saving}
          fullWidth
          size="lg"
        />
      </View>

      {/* Language */}
      <Pressable style={styles.settingRow} onPress={toggleLanguage}>
        <View style={styles.settingLeft}>
          <Ionicons name="language-outline" size={22} color={Colors.primary.DEFAULT} />
          <Text style={styles.settingLabel}>{t('profile.language')}</Text>
        </View>
        <Text style={styles.settingValue}>{i18n.language === 'hu' ? 'Magyar' : 'English'}</Text>
      </Pressable>
    </ScrollView>
  )
}

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: Colors.white,
  },
  content: {
    paddingBottom: 40,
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
  avatarSection: {
    alignItems: 'center',
    gap: 8,
    paddingVertical: 24,
  },
  changePhotoText: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 14,
    color: Colors.primary.DEFAULT,
  },
  form: {
    paddingHorizontal: 16,
    gap: 16,
  },
  settingRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingHorizontal: 16,
    paddingVertical: 16,
    marginTop: 24,
    borderTopWidth: 1,
    borderTopColor: Colors.gray[100],
  },
  settingLeft: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
  },
  settingLabel: {
    fontFamily: 'Outfit_500Medium',
    fontSize: 16,
    color: Colors.gray[800],
  },
  settingValue: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.gray[500],
  },
})
