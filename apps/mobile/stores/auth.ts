import { create } from 'zustand'
import { persist, createJSONStorage } from 'zustand/middleware'
import { zustandStorage } from '@/lib/storage'
import apiClient from '@/lib/api/client'
import { Endpoints } from '@/constants/api'

export interface User {
  id: number
  first_name?: string
  last_name?: string
  name?: string
  email: string
  phone?: string
  email_verified_at: string | null
  role?: string
  profile_picture?: { id: number; url: string; name?: string } | null
  created_at: string
  updated_at: string
}

interface AuthResult {
  success: boolean
  user?: User
  token?: string
  error?: string
  errors?: Record<string, string[]>
}

interface AuthState {
  token: string | null
  user: User | null
  isAuthenticated: boolean

  login: (email: string, password: string) => Promise<AuthResult>
  register: (data: {
    name: string
    email: string
    password: string
    password_confirmation?: string
    phone?: string
  }) => Promise<AuthResult>
  logout: () => Promise<void>
  fetchUser: () => Promise<User | null>
  setAuth: (token: string, user: User) => void
  clearAuth: () => void
}

export const useAuthStore = create<AuthState>()(
  persist(
    (set, get) => ({
      token: null,
      user: null,
      isAuthenticated: false,

      login: async (email, password) => {
        try {
          const { data } = await apiClient.post(Endpoints.login, { email, password })
          const token = data.token
          const user = data.user
          set({ token, user, isAuthenticated: true })
          return { success: true, user, token }
        } catch (error: any) {
          const message = error.response?.data?.message || 'Bejelentkezesi hiba'
          const errors = error.response?.data?.errors
          return { success: false, error: message, errors }
        }
      },

      register: async (userData) => {
        try {
          const body = {
            name: userData.name,
            first_name: userData.name.split(' ')[0],
            last_name: userData.name.split(' ').slice(1).join(' ') || userData.name,
            email: userData.email,
            password: userData.password,
            password_confirmation: userData.password_confirmation || userData.password,
            phone: userData.phone,
          }
          const { data } = await apiClient.post(Endpoints.register, body)
          const token = data.token
          const user = data.user
          set({ token, user, isAuthenticated: true })
          return { success: true, user, token }
        } catch (error: any) {
          const message = error.response?.data?.message || 'Regisztracios hiba'
          const errors = error.response?.data?.errors
          return { success: false, error: message, errors }
        }
      },

      logout: async () => {
        try {
          if (get().token) {
            await apiClient.post(Endpoints.logout).catch(() => {})
          }
        } finally {
          set({ token: null, user: null, isAuthenticated: false })
        }
      },

      fetchUser: async () => {
        if (!get().token) return null
        try {
          const { data } = await apiClient.get(Endpoints.user)
          const user = data
          set({ user, isAuthenticated: true })
          return user
        } catch {
          set({ token: null, user: null, isAuthenticated: false })
          return null
        }
      },

      setAuth: (token, user) => {
        set({ token, user, isAuthenticated: true })
      },

      clearAuth: () => {
        set({ token: null, user: null, isAuthenticated: false })
      },
    }),
    {
      name: 'auth-storage',
      storage: createJSONStorage(() => zustandStorage),
      partialize: (state) => ({
        token: state.token,
        user: state.user,
        isAuthenticated: state.isAuthenticated,
      }),
    }
  )
)
