export default defineEventHandler(async (event) => {
  const estateId = getRouterParam(event, 'estateId')
  const highlightTypeId = getRouterParam(event, 'highlightTypeId')
  return proxyToLaravel(event, 'DELETE', `/private/v1/admin/estate/${estateId}/highlight/${highlightTypeId}`)
})
