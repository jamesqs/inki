import { Platform } from 'react-native'
import * as Notifications from 'expo-notifications'
import * as Device from 'expo-device'
import Constants from 'expo-constants'
import { router } from 'expo-router'
import apiClient from '@/lib/api/client'
import { Endpoints } from '@/constants/api'
import { Colors } from '@/constants/colors'

// Configure how notifications are handled when the app is in the foreground
Notifications.setNotificationHandler({
  handleNotification: async () => ({
    shouldShowAlert: true,
    shouldPlaySound: true,
    shouldSetBadge: true,
    shouldShowBanner: true,
    shouldShowList: true,
  }),
})

/**
 * Request notification permissions and return the Expo push token.
 * Returns null if permissions are denied or the device is not physical.
 */
export async function registerForPushNotifications(): Promise<string | null> {
  if (!Device.isDevice) {
    console.warn('Push notifications require a physical device')
    return null
  }

  // Check existing permissions
  const { status: existingStatus } = await Notifications.getPermissionsAsync()
  let finalStatus = existingStatus

  // Request permissions if not already granted
  if (existingStatus !== 'granted') {
    const { status } = await Notifications.requestPermissionsAsync()
    finalStatus = status
  }

  if (finalStatus !== 'granted') {
    console.warn('Push notification permission denied')
    return null
  }

  // Android-specific notification channel
  if (Platform.OS === 'android') {
    await Notifications.setNotificationChannelAsync('default', {
      name: 'default',
      importance: Notifications.AndroidImportance.MAX,
      vibrationPattern: [0, 250, 250, 250],
      lightColor: Colors.primary.DEFAULT,
    })
  }

  try {
    const projectId = Constants.expoConfig?.extra?.eas?.projectId
    const tokenData = await Notifications.getExpoPushTokenAsync({
      projectId,
    })
    return tokenData.data
  } catch (error) {
    console.error('Failed to get push token:', error)

    // Fallback to device push token
    try {
      const deviceToken = await Notifications.getDevicePushTokenAsync()
      return deviceToken.data as string
    } catch (deviceError) {
      console.error('Failed to get device push token:', deviceError)
      return null
    }
  }
}

/**
 * Register the device push token with the backend.
 */
export async function registerDeviceTokenWithBackend(token: string): Promise<void> {
  try {
    await apiClient.post(Endpoints.userDeviceToken, {
      token,
      platform: Platform.OS,
      device_name: Device.deviceName ?? `${Device.brand} ${Device.modelName}`,
    })
  } catch (error) {
    console.error('Failed to register device token with backend:', error)
  }
}

/**
 * Full push notification setup: request permissions, get token, register with backend.
 * Call this after the user is authenticated.
 */
export async function setupPushNotifications(): Promise<void> {
  const token = await registerForPushNotifications()
  if (token) {
    await registerDeviceTokenWithBackend(token)
  }
}

/**
 * Handle notification tap: navigate to the relevant screen based on notification data.
 */
export function handleNotificationResponse(response: Notifications.NotificationResponse): void {
  const data = response.notification.request.content.data

  if (!data?.type) return

  switch (data.type) {
    case 'estate':
      if (data.estateId) {
        router.push(`/(tabs)/search/property/${data.estateId}`)
      }
      break

    case 'message':
      if (data.conversationId) {
        router.push(`/(tabs)/profile/messages/${data.conversationId}`)
      } else {
        router.push('/(tabs)/profile/messages')
      }
      break

    case 'saved_search':
      router.push('/(tabs)/profile/saved-searches')
      break

    case 'favorite':
      router.push('/(tabs)/favorites')
      break

    case 'blog':
      if (data.slug) {
        router.push(`/blog/${data.slug}`)
      }
      break

    default:
      // Open home screen for unknown notification types
      router.push('/(tabs)')
      break
  }
}

/**
 * Schedule a local notification (e.g., for saved search alerts).
 */
export async function scheduleLocalNotification(options: {
  title: string
  body: string
  data?: Record<string, unknown>
  triggerSeconds?: number
}): Promise<string> {
  const { title, body, data, triggerSeconds } = options

  const trigger = triggerSeconds
    ? { type: 'timeInterval' as const, seconds: triggerSeconds }
    : null

  const id = await Notifications.scheduleNotificationAsync({
    content: {
      title,
      body,
      data: data ?? {},
      sound: 'default',
    },
    trigger,
  })

  return id
}

/**
 * Cancel all scheduled local notifications.
 */
export async function cancelAllScheduledNotifications(): Promise<void> {
  await Notifications.cancelAllScheduledNotificationsAsync()
}

/**
 * Get the current badge count.
 */
export async function getBadgeCount(): Promise<number> {
  return Notifications.getBadgeCountAsync()
}

/**
 * Set the app badge count.
 */
export async function setBadgeCount(count: number): Promise<void> {
  await Notifications.setBadgeCountAsync(count)
}
