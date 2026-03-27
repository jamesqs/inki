import { useEffect, useRef } from 'react'
import { Stack } from 'expo-router'
import { StatusBar } from 'expo-status-bar'
import * as SplashScreen from 'expo-splash-screen'
import * as Notifications from 'expo-notifications'
import {
  useFonts,
  Outfit_400Regular,
  Outfit_500Medium,
  Outfit_600SemiBold,
  Outfit_700Bold,
} from '@expo-google-fonts/outfit'
import { Urbanist_400Regular, Urbanist_600SemiBold } from '@expo-google-fonts/urbanist'
import { QueryClient, QueryClientProvider } from '@tanstack/react-query'
import { GestureHandlerRootView } from 'react-native-gesture-handler'
import { useAuthStore } from '@/stores/auth'
import { setupPushNotifications, handleNotificationResponse } from '@/lib/notifications'
import '@/lib/i18n'

SplashScreen.preventAutoHideAsync()

const queryClient = new QueryClient({
  defaultOptions: {
    queries: {
      retry: 2,
      staleTime: 1000 * 60 * 5, // 5 min
    },
  },
})

export default function RootLayout() {
  const [fontsLoaded] = useFonts({
    Outfit_400Regular,
    Outfit_500Medium,
    Outfit_600SemiBold,
    Outfit_700Bold,
    Urbanist_400Regular,
    Urbanist_600SemiBold,
  })

  const isAuthenticated = useAuthStore((state) => state.isAuthenticated)
  const notificationResponseListener = useRef<Notifications.EventSubscription | null>(null)

  useEffect(() => {
    if (fontsLoaded) {
      SplashScreen.hideAsync()
    }
  }, [fontsLoaded])

  // Set up push notifications when authenticated
  useEffect(() => {
    if (!isAuthenticated) return

    setupPushNotifications()
  }, [isAuthenticated])

  // Handle notification taps (deep linking)
  useEffect(() => {
    // Handle notification tap when app is opened from a notification
    Notifications.getLastNotificationResponseAsync().then((response) => {
      if (response) {
        handleNotificationResponse(response)
      }
    })

    // Listen for notification taps while app is running
    notificationResponseListener.current =
      Notifications.addNotificationResponseReceivedListener(handleNotificationResponse)

    return () => {
      if (notificationResponseListener.current) {
        Notifications.removeNotificationSubscription(notificationResponseListener.current)
      }
    }
  }, [])

  if (!fontsLoaded) return null

  return (
    <GestureHandlerRootView style={{ flex: 1 }}>
      <QueryClientProvider client={queryClient}>
        <Stack screenOptions={{ headerShown: false }}>
          <Stack.Screen name="(tabs)" />
          <Stack.Screen name="(auth)" options={{ presentation: 'modal' }} />
          <Stack.Screen name="blog" />
          <Stack.Screen name="seller" />
        </Stack>
        <StatusBar style="dark" />
      </QueryClientProvider>
    </GestureHandlerRootView>
  )
}
