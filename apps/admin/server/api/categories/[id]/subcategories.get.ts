export default defineEventHandler(async (event) => {
  const id = getRouterParam(event, 'id')
  return proxyToLaravelPublic(event, 'GET', `/public/v1/category/${id}/subcategories`)
})
