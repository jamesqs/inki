export const useApi = () => {
  const config = useRuntimeConfig()
  const auth = useAuthStore()

  const api = $fetch.create({
    baseURL: config.public.apiUrl as string,
    headers: {
      Accept: 'application/json',
    },
    onRequest({ options }) {
      const token = auth.token
      if (token) {
        options.headers = {
          ...options.headers,
          Authorization: `Bearer ${token.trim()}`,
        }
      }
    },
  })

  return { api }
}
