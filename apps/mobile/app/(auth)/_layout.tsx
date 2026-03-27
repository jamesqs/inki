import { Stack } from 'expo-router'
import { Colors } from '@/constants/colors'

export default function AuthLayout() {
  return (
    <Stack
      screenOptions={{
        headerStyle: { backgroundColor: Colors.white },
        headerTintColor: Colors.gray[800],
        headerTitleStyle: { fontFamily: 'Outfit_600SemiBold' },
        headerShadowVisible: false,
      }}
    >
      <Stack.Screen name="login" options={{ title: 'Bejelentkezes' }} />
      <Stack.Screen name="register" options={{ title: 'Regisztracio' }} />
      <Stack.Screen name="forgot-password" options={{ title: 'Elfelejtett jelszo' }} />
    </Stack>
  )
}
