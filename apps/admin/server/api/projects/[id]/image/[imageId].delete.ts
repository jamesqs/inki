export default defineEventHandler(async (event) => {
  const id = getRouterParam(event, 'id')
  const imageId = getRouterParam(event, 'imageId')
  return proxyToLaravel(event, 'DELETE', `/private/v1/admin/project/${id}/image/${imageId}`)
})
