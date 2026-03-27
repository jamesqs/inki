// stores/auth.ts (simplified version)
import { defineStore } from 'pinia'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: null,
    isLoggedIn: false,
  }),

  actions: {
    async login(credentials) {
      try {
        const response = await $fetch('/api/auth/login', {
          method: 'POST',
          body: credentials,
        })

        this.token = response.token?.trim()
        this.user = response.user
        this.isLoggedIn = true

        // Save token to localStorage for persistence
        localStorage.setItem('token', response.token?.trim())

        return { success: true }
      } catch (error) {
        console.error('Login failed:', error)
        return { success: false, error }
      }
    },

    async logout() {
      try {
        if (this.token) {
          await $fetch('/api/auth/logout', {
            method: 'POST',
            headers: {
              Authorization: `Bearer ${this.token.trim()}`,
            },
          })
        }
      } catch (error) {
        console.error('Logout error:', error)
      } finally {
        this.user = null
        this.token = null
        this.isLoggedIn = false
        localStorage.removeItem('token')
      }
    },

    async checkAuth() {
      const savedToken = localStorage.getItem('token')?.trim()

      if (savedToken) {
        try {
          const user = await $fetch('/api/auth/user', {
            headers: {
              Authorization: `Bearer ${savedToken}`,
            },
          })

          this.token = savedToken
          this.user = user
          this.isLoggedIn = true
          return true
        } catch {
          this.token = null
          this.user = null
          this.isLoggedIn = false
          localStorage.removeItem('token')
          return false
        }
      }
      return false
    },
  },
})
