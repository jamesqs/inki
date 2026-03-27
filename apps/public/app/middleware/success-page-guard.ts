/**
 * Success Page Guard Middleware
 * Prevents direct access to success pages
 * Only allows access when redirected from the application
 */
export default defineNuxtRouteMiddleware((to, from) => {
  // If user is trying to access the success page directly (no referrer from our app)
  // Redirect them to the homepage or dashboard

  // Allow access if:
  // 1. Coming from within the app (from.path exists and is not empty)
  // 2. Coming from the edit page specifically
  if (!from.path || from.path === to.path) {
    // Direct access detected - redirect to dashboard
    return navigateTo('/dashboard/properties')
  }

  // Allow access if coming from edit page
  if (from.path.includes('/dashboard/properties/') && from.path.includes('/edit')) {
    return
  }

  // For any other case, redirect to dashboard
  return navigateTo('/dashboard/properties')
})
