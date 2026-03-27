import axios from 'axios'
import { API_BASE_URL } from '@/constants/api'
import { storage } from '@/lib/storage'

const apiClient = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
  timeout: 15000,
})

// Attach auth token to every request
apiClient.interceptors.request.use((config) => {
  const token = storage.getString('auth_token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

// Handle 401 responses globally
apiClient.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      storage.delete('auth_token')
      storage.delete('auth_user')
      // Navigation to login is handled by the auth state listener in the root layout
    }
    return Promise.reject(error)
  }
)

export default apiClient

// Helper to normalize API responses (sometimes wrapped in { data: ... })
export function normalizeResponse<T>(response: T | { data: T }): T {
  if (response && typeof response === 'object' && 'data' in response) {
    return (response as { data: T }).data
  }
  return response as T
}
