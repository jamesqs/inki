export default defineEventHandler(async (event) => {
  const id = getRouterParam(event, 'id')
  const estateId = getRouterParam(event, 'estateId')
  return proxyToLaravel(event, 'DELETE', `/private/v1/admin/project/${id}/estate/${estateId}`)
})
