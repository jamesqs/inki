export default defineEventHandler(async (event) => {
  const id = getRouterParam(event, 'id')
  return proxyToLaravel(event, 'DELETE', `/private/v1/admin/newsletter-automations/${id}`)
})
