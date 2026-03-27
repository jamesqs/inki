export default defineEventHandler(async (event) => {
  const estateId = getRouterParam(event, 'estateId')
  return proxyToLaravel(event, 'DELETE', `/private/v1/admin/estate/${estateId}/force`)
})
