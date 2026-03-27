export default defineEventHandler(async (event) => {
  const estateId = getRouterParam(event, 'estateId')
  return proxyToLaravel(event, 'POST', `/private/v1/admin/estate/${estateId}/admin-review/return-to-draft`)
})
