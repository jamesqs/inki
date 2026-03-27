export default defineEventHandler(async (event) => {
  const id = getRouterParam(event, 'id')
  const estateId = getRouterParam(event, 'estateId')
  return proxyToLaravel(event, 'PUT', `/private/v1/admin/project/${id}/estate/${estateId}`)
})
