// composables/useApi.ts
export const useApi = () => {
  const authStore = useAuthStore()

  const api = $fetch.create({
    baseURL: '/api',
    credentials: 'include',
    headers: {
      Accept: 'application/json',
    },
    onRequest({ options }) {
      const token = authStore.token
      if (token) {
        const cleanToken = token.trim()
        options.headers = {
          ...options.headers,
          Authorization: `Bearer ${cleanToken}`,
        }
      }
    },
  })

  return { api }
}
