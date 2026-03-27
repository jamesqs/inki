/**
 * Authentication Composable
 * Handles user authentication with Laravel API
 */

interface FetchErrorData {
  message?: string
  errors?: Record<string, string[]>
}

interface ProfilePicture {
  id: number
  url: string
  name: string
}

interface User {
  id: number
  first_name?: string
  last_name?: string
  name?: string // For backward compatibility
  email: string
  phone?: string
  email_verified_at: string | null
  role?: string // admin, user, company-user
  profile_picture?: ProfilePicture | null
  created_at: string
  updated_at: string
}

interface AuthResponse {
  token: string
  token_type: string
  user: User
}

interface _ApiError {
  message: string
  errors?: Record<string, string[]>
}

export const useAuth = () => {
  const config = useRuntimeConfig()
  const apiBase = config.public.apiUrl
  const isSecure = import.meta.prod || (import.meta.client && window.location.protocol === 'https:')

  // Authentication state stored in cookies and global state
  const token = useCookie('auth_token', {
    default: () => null,
    maxAge: 60 * 60 * 24 * 7, // 7 days
    sameSite: 'lax',
    secure: isSecure,
  })

  // Store user in cookie instead of localStorage for SSR compatibility
  const userCookie = useCookie<User | null>('auth_user', {
    default: () => null,
    maxAge: 60 * 60 * 24 * 7, // 7 days
    sameSite: 'lax',
    secure: isSecure,
  })

  // Use useState synced with cookie
  const user = useState<User | null>('auth_user', () => userCookie.value)

  const isAuthenticated = computed(() => !!token.value && !!user.value)

  /**
   * Register a new user
   */
  const register = async (userData: {
    name: string
    email: string
    password: string
    password_confirmation?: string
    phone?: string
    cf_turnstile_token?: string
  }) => {
    try {
      // Add password_confirmation if not provided
      if (!userData.password_confirmation) {
        userData.password_confirmation = userData.password
      }

      // Split name into first_name and last_name
      const nameParts = userData.name.trim().split(' ')
      const firstName = nameParts[0] || ''
      const lastName = nameParts.slice(1).join(' ') || ''

      const response = await $fetch<AuthResponse>(`${apiBase}/register`, {
        method: 'POST',
        body: {
          name: userData.name, // Full name
          first_name: firstName,
          last_name: lastName,
          email: userData.email,
          password: userData.password,
          password_confirmation: userData.password_confirmation,
          cf_turnstile_token: userData.cf_turnstile_token,
        },
      })

      // Store token and user data
      token.value = response.token
      userCookie.value = response.user
      user.value = response.user

      return {
        success: true,
        user: response.user,
        token: response.token,
      }
    } catch (error: unknown) {
      const fetchError = error as { data?: FetchErrorData; message?: string }

      // Handle validation errors from Laravel
      if (fetchError.data?.errors) {
        return {
          success: false,
          error: fetchError.data.message || 'Registration failed',
          errors: fetchError.data.errors,
        }
      }

      return {
        success: false,
        error:
          fetchError.data?.message ||
          (error instanceof Error ? error.message : 'Registration failed. Please try again.'),
      }
    }
  }

  /**
   * Login user
   */
  const login = async (credentials: { email: string; password: string; cf_turnstile_token?: string }) => {
    try {
      const response = await $fetch<AuthResponse>(`${apiBase}/login`, {
        method: 'POST',
        body: credentials,
      })

      // Store token and user data
      token.value = response.token
      userCookie.value = response.user
      user.value = response.user

      return {
        success: true,
        user: response.user,
        token: response.token,
      }
    } catch (error: unknown) {
      const fetchError = error as { data?: FetchErrorData; message?: string }

      // Handle validation errors
      if (fetchError.data?.errors) {
        return {
          success: false,
          error: fetchError.data.message || 'Login failed',
          errors: fetchError.data.errors,
        }
      }

      return {
        success: false,
        error:
          fetchError.data?.message ||
          (error instanceof Error ? error.message : 'Invalid credentials. Please try again.'),
      }
    }
  }

  /**
   * Logout user
   */
  const logout = async () => {
    try {
      // Call logout endpoint if token exists
      if (token.value) {
        await $fetch(`${apiBase}/logout`, {
          method: 'POST',
          headers: {
            Authorization: `Bearer ${token.value}`,
          },
        }).catch(() => {
          // Ignore errors on logout endpoint
        })
      }
    } finally {
      // Clear local state regardless of API call result
      token.value = null
      userCookie.value = null
      user.value = null

      // Redirect to login
      navigateTo('/login')
    }
  }

  /**
   * Get current user from API (refresh user data)
   */
  const fetchUser = async () => {
    if (!token.value) {
      return null
    }

    try {
      // The /user endpoint returns the user directly, not wrapped in {user: ...}
      const response = await $fetch<User>(`${apiBase}/user`, {
        headers: {
          Authorization: `Bearer ${token.value}`,
        },
      })

      userCookie.value = response
      user.value = response

      return response
    } catch (_error) {
      // Token might be invalid, logout
      await logout()
      return null
    }
  }

  /**
   * Refresh user data (alias for fetchUser for clarity)
   */
  const refreshUser = async () => {
    return await fetchUser()
  }

  /**
   * Initialize auth state (useful for app initialization)
   */
  const initializeAuth = async () => {
    if (token.value && !user.value) {
      await fetchUser()
    }
  }

  return {
    user: readonly(user),
    isAuthenticated: readonly(isAuthenticated),
    token: readonly(token),
    register,
    login,
    logout,
    fetchUser,
    refreshUser,
    initializeAuth,
  }
}
