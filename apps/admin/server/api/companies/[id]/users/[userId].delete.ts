export default defineEventHandler(async (event) => {
  const id = getRouterParam(event, 'id')
  const userId = getRouterParam(event, 'userId')
  return proxyToLaravel(event, 'DELETE', `/private/v1/admin/company/${id}/users/${userId}`)
})
