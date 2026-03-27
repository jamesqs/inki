export default defineEventHandler(async (event) => {
  const slug = getRouterParam(event, 'slug')
  return proxyToLaravel(event, 'GET', `/private/v1/admin/estate/by-highlight/${slug}`)
})
