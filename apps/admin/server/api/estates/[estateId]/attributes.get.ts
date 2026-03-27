export default defineEventHandler(async (event) => {
  const estateId = getRouterParam(event, 'estateId')
  return proxyToLaravel(event, 'GET', `/private/v1/admin/estate/${estateId}/attributes`)
})
