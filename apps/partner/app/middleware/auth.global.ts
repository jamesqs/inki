export default defineNuxtRouteMiddleware(async (to) => {
  const auth = useAuthStore()

  // Public routes — no auth needed
  const publicRoutes = ['/login', '/register', '/pending']
  const isPublicRoute = publicRoutes.includes(to.path)

  // Fetch user if we have token but no user loaded yet
  if (auth.token && !auth.user) {
    await auth.fetchUser()
  } else if (auth.token && auth.user) {
    // Refresh user data in background (picks up role changes, etc.)
    auth.fetchUser()
  }

  if (isPublicRoute) {
    if (auth.isAuthenticated) {
      return navigateTo('/')
    }
    return
  }

  if (!auth.isAuthenticated) {
    return navigateTo('/login')
  }
})
