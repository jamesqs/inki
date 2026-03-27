export default defineEventHandler(async (event) => {
  const id = getRouterParam(event, 'estateId')
  return proxyToLaravel(event, 'GET', `/private/v1/admin/estate/${id}`)
})
