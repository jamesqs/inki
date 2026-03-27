export default defineEventHandler(async (event) => {
  const id = getRouterParam(event, 'id')
  return proxyToLaravel(event, 'GET', `/private/v1/admin/newsletters/${id}/statistics`)
})
