/**
 * Auth Middleware
 * Protects routes that require authentication
 *
 * Usage: Add to page with definePageMeta({ middleware: 'auth' })
 */
export default defineNuxtRouteMiddleware((to, _from) => {
  const { isAuthenticated, token } = useAuth()

  // Check if user is authenticated
  if (!isAuthenticated.value || !token.value) {
    // Store the intended destination
    const redirectPath = to.fullPath

    // Redirect to login with return URL
    return navigateTo({
      path: '/login',
      query: {
        redirect: redirectPath !== '/login' ? redirectPath : undefined,
      },
    })
  }
})
