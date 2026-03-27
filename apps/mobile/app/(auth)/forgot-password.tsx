import { useState } from 'react'
import { View, Text, ScrollView, StyleSheet } from 'react-native'
import { useTranslation } from 'react-i18next'
import { Ionicons } from '@expo/vector-icons'
import { Colors } from '@/constants/colors'
import apiClient from '@/lib/api/client'
import { Endpoints } from '@/constants/api'
import Button from '@/components/ui/Button'
import Input from '@/components/ui/Input'

export default function ForgotPasswordScreen() {
  const { t } = useTranslation()

  const [email, setEmail] = useState('')
  const [loading, setLoading] = useState(false)
  const [error, setError] = useState<string | null>(null)
  const [success, setSuccess] = useState(false)

  const handleSubmit = async () => {
    setError(null)
    setLoading(true)

    try {
      await apiClient.post(Endpoints.forgotPassword, { email })
      setSuccess(true)
    } catch (err: any) {
      setError(err.response?.data?.message || 'Hiba tortent')
    } finally {
      setLoading(false)
    }
  }

  if (success) {
    return (
      <View style={[styles.container, styles.center]}>
        <Ionicons name="mail-outline" size={64} color={Colors.primary.DEFAULT} />
        <Text style={styles.title}>E-mail elkuldve!</Text>
        <Text style={styles.subtitle}>
          Ellenorizd az e-mail fiokod es kovetd a levelben talalhato utasitasokat a jelszavad
          visszaallitasahoz.
        </Text>
      </View>
    )
  }

  return (
    <ScrollView
      contentContainerStyle={styles.container}
      keyboardShouldPersistTaps="handled"
    >
      <View style={styles.header}>
        <Text style={styles.title}>Elfelejtett jelszo</Text>
        <Text style={styles.subtitle}>
          Add meg az e-mail cimedet es kuldunk egy linket a jelszavad visszaallitasahoz.
        </Text>
      </View>

      {error && (
        <View style={styles.errorBox}>
          <Ionicons name="alert-circle" size={20} color={Colors.error} />
          <Text style={styles.errorText}>{error}</Text>
        </View>
      )}

      <View style={styles.form}>
        <Input
          label={t('auth.email')}
          placeholder="pelda@email.hu"
          value={email}
          onChangeText={setEmail}
          keyboardType="email-address"
          autoCapitalize="none"
          autoComplete="email"
        />

        <Button
          title="Link kuldese"
          onPress={handleSubmit}
          loading={loading}
          fullWidth
          size="lg"
        />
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
  center: {
    alignItems: 'center',
    justifyContent: 'center',
    gap: 16,
  },
  header: {
    marginBottom: 32,
  },
  title: {
    fontFamily: 'Outfit_700Bold',
    fontSize: 28,
    color: Colors.gray[900],
    marginBottom: 8,
    textAlign: 'center',
  },
  subtitle: {
    fontFamily: 'Outfit_400Regular',
    fontSize: 16,
    color: Colors.gray[500],
    textAlign: 'center',
    lineHeight: 24,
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
})
