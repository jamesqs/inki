import { useState } from 'react'
import { View, Text, ScrollView, StyleSheet, Pressable } from 'react-native'
import { router } from 'expo-router'
import { useTranslation } from 'react-i18next'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import { useAuthStore } from '@/stores/auth'
import Button from '@/components/ui/Button'
import Input from '@/components/ui/Input'

export default function RegisterScreen() {
  const { t } = useTranslation()
  const register = useAuthStore((s) => s.register)

  const [name, setName] = useState('')
  const [email, setEmail] = useState('')
  const [phone, setPhone] = useState('')
  const [password, setPassword] = useState('')
  const [passwordConfirm, setPasswordConfirm] = useState('')
  const [loading, setLoading] = useState(false)
  const [error, setError] = useState<string | null>(null)
  const [fieldErrors, setFieldErrors] = useState<Record<string, string[]>>({})

  const handleRegister = async () => {
    setError(null)
    setFieldErrors({})
    setLoading(true)

    const result = await register({
      name,
      email,
      password,
      password_confirmation: passwordConfirm,
      phone: phone || undefined,
    })

    setLoading(false)

    if (result.success) {
      router.replace('/(tabs)')
    } else {
      setError(result.error || null)
      if (result.errors) setFieldErrors(result.errors)
    }
  }

  return (
    <ScrollView
      contentContainerStyle={styles.container}
      keyboardShouldPersistTaps="handled"
    >
      <View style={styles.header}>
        <Text style={styles.title}>{t('auth.register')}</Text>
        <Text style={styles.subtitle}>Hozd letre Inki fiokod</Text>
      </View>

      {error && (
        <View style={styles.errorBox}>
          <Ionicons name="alert-circle" size={20} color={Colors.error} />
          <Text style={styles.errorText}>{error}</Text>
        </View>
      )}

      <View style={styles.form}>
        <Input
          label={t('auth.name')}
          placeholder="Kovacs Janos"
          value={name}
          onChangeText={setName}
          autoComplete="name"
          error={fieldErrors.name?.[0]}
          required
        />

        <Input
          label={t('auth.email')}
          placeholder="pelda@email.hu"
          value={email}
          onChangeText={setEmail}
          keyboardType="email-address"
          autoCapitalize="none"
          autoComplete="email"
          error={fieldErrors.email?.[0]}
          required
        />

        <Input
          label={t('auth.phone')}
          placeholder="+36 30 123 4567"
          value={phone}
          onChangeText={setPhone}
          keyboardType="phone-pad"
          autoComplete="tel"
          error={fieldErrors.phone?.[0]}
        />

        <Input
          label={t('auth.password')}
          placeholder="Minimum 8 karakter"
          value={password}
          onChangeText={setPassword}
          secureTextEntry
          autoComplete="new-password"
          error={fieldErrors.password?.[0]}
          required
        />

        <Input
          label={t('auth.passwordConfirm')}
          placeholder="Jelszo megegyszer"
          value={passwordConfirm}
          onChangeText={setPasswordConfirm}
          secureTextEntry
          error={fieldErrors.password_confirmation?.[0]}
          required
        />

        <Button
          title={t('auth.register')}
          onPress={handleRegister}
          loading={loading}
          fullWidth
          size="lg"
        />
      </View>

      <View style={styles.divider}>
        <View style={styles.dividerLine} />
        <Text style={styles.dividerText}>{t('auth.registerWith')}</Text>
        <View style={styles.dividerLine} />
      </View>

      <View style={styles.social}>
        <Button
          title="Google"
          onPress={() => {/* TODO: Google OAuth */}}
          variant="outline"
          fullWidth
        />
        <Button
          title="Facebook"
          onPress={() => {/* TODO: Facebook OAuth */}}
          variant="outline"
          fullWidth
        />
      </View>

      <View style={styles.footer}>
        <Text style={styles.footerText}>{t('auth.hasAccount')} </Text>
        <Pressable onPress={() => router.push('/(auth)/login')}>
          <Text style={styles.footerLink}>{t('auth.login')}</Text>
        </Pressable>
      </View>
    </ScrollView>
  )
}

const styles = StyleSheet.create({
  container: {
    flexGrow: 1,
    padding: 24,
    backgroundColor: Colors.white,
  },
  header: {
    marginBottom: 32,
  },
  title: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 28,
    color: Colors.gray[900],
    marginBottom: 8,
  },
  subtitle: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 16,
    color: Colors.gray[500],
  },
  errorBox: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    backgroundColor: '#FEE2E2',
    padding: 12,
    borderRadius: 12,
    marginBottom: 16,
  },
  errorText: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.error,
    flex: 1,
  },
  form: {
    gap: 16,
  },
  divider: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    marginVertical: 24,
  },
  dividerLine: {
    flex: 1,
    height: 1,
    backgroundColor: Colors.gray[200],
  },
  dividerText: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.gray[500],
  },
  social: {
    gap: 12,
  },
  footer: {
    flexDirection: 'row',
    justifyContent: 'center',
    marginTop: 24,
    paddingBottom: 24,
  },
  footerText: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 14,
    color: Colors.gray[600],
  },
  footerLink: {
    fontFamily: 'Outfit_600SemiBold',
    fontSize: 14,
    color: Colors.primary.DEFAULT,
  },
})
