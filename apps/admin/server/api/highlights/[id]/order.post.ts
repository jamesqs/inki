export default defineEventHandler(async (event) => {
  const id = getRouterParam(event, 'id')
  return proxyToLaravel(event, 'POST', `/private/v1/admin/estate/highlight/${id}/order`)
})
