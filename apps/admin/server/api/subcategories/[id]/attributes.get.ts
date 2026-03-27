export default defineEventHandler(async (event) => {
  const id = getRouterParam(event, 'id')
  return proxyToLaravelPublic(event, 'GET', `/public/v1/subcategory/${id}/attributes`)
})
