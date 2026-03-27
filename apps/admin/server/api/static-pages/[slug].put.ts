export default defineEventHandler(async (event) => {
  const slug = getRouterParam(event, 'slug')
  return proxyToLaravel(event, 'PUT', `/private/v1/admin/static-pages/${slug}`)
})
