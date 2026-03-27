export default defineEventHandler(async (event) => {
  const id = getRouterParam(event, 'id')
  return proxyToLaravel(event, 'PUT', `/private/v1/admin/subcategory/${id}/attributes`)
})
