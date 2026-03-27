export default defineEventHandler(async (event) => {
  const key = getRouterParam(event, 'key')
  return proxyToLaravel(event, 'POST', `/private/v1/admin/feature-flags/${key}/toggle`)
})
