import type { RouterConfig } from '@nuxt/schema'

// https://router.vuejs.org/api/interfaces/routeroptions.html
export default <RouterConfig>{
  scrollBehavior(to, from, savedPosition) {
    // If the user used the browser's back/forward buttons, restore position
    if (savedPosition) {
      return savedPosition
    }

    // If navigating to the same route (e.g., pagination), scroll to top smoothly
    if (to.path === from.path) {
      return { top: 0, behavior: 'smooth' }
    }

    // For navigation to different pages, wait for page transition to complete
    // This prevents the jarring "scroll to top then load" flash
    return new Promise((resolve) => {
      setTimeout(() => {
        resolve({ top: 0, behavior: 'auto' })
      }, 100)
    })
  },
}
