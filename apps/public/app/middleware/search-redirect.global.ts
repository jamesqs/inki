/**
 * Global middleware to redirect old property search URLs to new semantic format
 *
 * Old format: /property/search?sellingType=sell&category=lakas&location=pecs
 * New format: /ingatlanok/elado/pecs/lakas
 */
export default defineNuxtRouteMiddleware((to, _from) => {
  // Redirect old /property/search URLs
  if (to.path === '/property/search') {
    const segments = ['ingatlanok']
    const query: Record<string, string> = {}

    // Map listing type
    const sellingType = to.query.sellingType as string
    if (sellingType === 'sell') {
      segments.push('elado')
    } else if (sellingType === 'rent') {
      segments.push('kiado')
    } else {
      segments.push('osszes')
    }

    // Add location if present
    const location = to.query.location as string
    if (location) {
      segments.push(location)
    }

    // Add category if present
    const category = (to.query.category as string) || (to.query.type as string)
    if (category) {
      if (!location) {
        segments.push('osszes-helyszin')
      }
      segments.push(category)
    }

    // Preserve other query params
    if (to.query.price_min) query.price_min = to.query.price_min as string
    if (to.query.price_max) query.price_max = to.query.price_max as string
    if (to.query.area_min) query.area_min = to.query.area_min as string
    if (to.query.area_max) query.area_max = to.query.area_max as string
    if (to.query.bedrooms) query.bedrooms = to.query.bedrooms as string
    if (to.query.bathrooms) query.bathrooms = to.query.bathrooms as string
    if (to.query.rooms) query.rooms = to.query.rooms as string
    if (to.query.page) query.page = to.query.page as string

    return navigateTo(
      {
        path: '/' + segments.join('/'),
        query: Object.keys(query).length > 0 ? query : undefined,
      },
      { redirectCode: 301 }
    )
  }

  // Redirect old /sell and /rent shorthand URLs
  if (to.path === '/sell') {
    return navigateTo('/ingatlanok/elado', { redirectCode: 301 })
  }

  if (to.path === '/rent') {
    return navigateTo('/ingatlanok/kiado', { redirectCode: 301 })
  }

  // Redirect old catch-all format: /sell/lakas or /rent/iroda
  const sellRentMatch = to.path.match(/^\/(sell|rent)(\/(.+))?$/)
  if (sellRentMatch) {
    const listingType = sellRentMatch[1] === 'sell' ? 'elado' : 'kiado'
    const restOfPath = sellRentMatch[3] || ''

    return navigateTo(
      {
        path: `/ingatlanok/${listingType}${restOfPath ? '/' + restOfPath : ''}`,
        query: to.query,
      },
      { redirectCode: 301 }
    )
  }
})
