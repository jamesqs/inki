// middleware/auth.global.ts
export default defineNuxtRouteMiddleware(async (to, from) => {
  const authStore = useAuthStore()

  // Skip middleware on server when navigating to protected routes if token exists
  // This prevents unnecessary redirects during hydration
  if (import.meta.server) {
    // On server side, we can't access localStorage, so we check for a token cookie
    // or we can just let the client-side handling take care of auth
    return
  }

  // Client-side handling
  const isLoggedIn = await authStore.checkAuth()

  if (to.path === '/login') {
    // If user is logged in and explicitly navigating to login, redirect to home
    // Don't redirect on page refresh (when from is undefined/empty)
    if (isLoggedIn && from && from.path) {
      return navigateTo('/')
    }
  } else {
    // Protected route - redirect to login if not authenticated
    if (!isLoggedIn) {
      return navigateTo('/login')
    }
  }
})
