/**
 * Guest Middleware
 * Prevents authenticated users from accessing guest-only pages (login, register)
 *
 * Usage: Add to page with definePageMeta({ middleware: 'guest' })
 */
export default defineNuxtRouteMiddleware((_to, _from) => {
  const { isAuthenticated } = useAuth()
  const route = useRoute()

  // If user is already authenticated, redirect away from guest pages
  if (isAuthenticated.value) {
    // Check if there's a redirect query parameter — only allow relative paths
    const redirectTo = route.query.redirect as string
    const safeRedirect =
      redirectTo && redirectTo.startsWith('/') && !redirectTo.startsWith('//') ? redirectTo : '/dashboard'

    return navigateTo(safeRedirect)
  }
})
