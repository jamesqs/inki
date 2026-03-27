export default defineEventHandler(async (event) => {
  const id = getRouterParam(event, 'id')
  return proxyFormDataToLaravel(event, 'POST', `/private/v1/admin/project/${id}/image`)
})
