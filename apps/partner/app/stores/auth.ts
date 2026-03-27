import { defineStore } from 'pinia'

interface User {
  id: number
  name: string
  first_name: string
  last_name: string
  email: string
  phone: string | null
  show_phone: boolean
  role: 'user' | 'company-user' | 'admin'
  company_id: number | null
  company?: { id: number; name: string } | null
  partner_role?: 'owner' | 'agent'
  credit_balance?: number
  profile_picture?: { id: number; url: string } | null
}

export const useAuthStore = defineStore('auth', () => {
  const config = useRuntimeConfig()
  const apiUrl = config.public.apiUrl
  const router = useRouter()

  // Load token + user immediately at store creation
  let initialToken: string | null = null
  let initialUser: User | null = null

  if (import.meta.client) {
    initialToken = localStorage.getItem('partner_token') || null
    try {
      const stored = localStorage.getItem('partner_user')
      if (stored) initialUser = JSON.parse(stored)
    } catch {
      // corrupt data, ignore
    }
  }

  const user = ref<User | null>(initialUser)
  const token = ref<string | null>(initialToken)
  const loading = ref(false)
  const error = ref<string | null>(null)

  const isAuthenticated = computed(() => !!token.value && !!user.value)
  const isOwner = computed(() => user.value?.partner_role === 'owner')
  const isAgent = computed(() => user.value?.partner_role === 'agent')
  const companyId = computed(() => user.value?.company_id)
  const companyName = computed(() => user.value?.company?.name || '')
  const initials = computed(() => {
    if (!user.value) return ''
    return `${user.value.last_name?.[0] || ''}${user.value.first_name?.[0] || ''}`
  })

  function loadFromStorage() {
    if (import.meta.client) {
      const stored = localStorage.getItem('partner_token')
      token.value = stored && stored.length > 0 ? stored : null
    }
  }

  async function login(email: string, password: string, cfTurnstileToken?: string) {
    error.value = null
    loading.value = true

    try {
      const response = await $fetch<{ token: string; user: User }>(`${apiUrl}/login`, {
        method: 'POST',
        body: { email, password, cf_turnstile_token: cfTurnstileToken },
      })

      token.value = response.token
      user.value = response.user

      if (import.meta.client) {
        localStorage.setItem('partner_token', response.token)
        localStorage.setItem('partner_user', JSON.stringify(response.user))
      }

      await router.push('/')
    } catch (err: unknown) {
      const e = err as { data?: { message?: string } }
      error.value = e?.data?.message || 'Sikertelen bejelentkezés'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function fetchUser() {
    if (!token.value) return

    try {
      const response = await $fetch<User>(`${apiUrl}/user`, {
        headers: { Authorization: `Bearer ${token.value}` },
      })
      user.value = response
      if (import.meta.client) {
        localStorage.setItem('partner_user', JSON.stringify(response))
      }
    } catch (err: unknown) {
      const status = (err as { status?: number })?.status
        || (err as { response?: { status?: number } })?.response?.status

      if (status === 401) {
        // Token is actually invalid — clear everything
        token.value = null
        user.value = null
        if (import.meta.client) {
          localStorage.removeItem('partner_token')
          localStorage.removeItem('partner_user')
        }
      }
      // Network errors, timeouts, etc. — keep token + cached user intact
    }
  }

  function updateUser(data: Partial<User>) {
    if (user.value) {
      Object.assign(user.value, data)
    }
  }

  async function logout() {
    if (token.value) {
      try {
        await $fetch(`${apiUrl}/logout`, {
          method: 'POST',
          headers: { Authorization: `Bearer ${token.value}` },
        })
      } catch {
        // ignore logout errors
      }
    }

    token.value = null
    user.value = null

    if (import.meta.client) {
      localStorage.removeItem('partner_token')
    }

    await router.push('/login')
  }

  return {
    user,
    token,
    loading,
    error,
    isAuthenticated,
    isOwner,
    isAgent,
    companyId,
    companyName,
    initials,
    loadFromStorage,
    login,
    fetchUser,
    updateUser,
    logout,
  }
})
