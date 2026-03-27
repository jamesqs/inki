export default defineEventHandler(async (event) => {
  const estateId = getRouterParam(event, 'estateId')
  return proxyToLaravel(event, 'PUT', `/private/v1/admin/estate/${estateId}/attributes`)
})
