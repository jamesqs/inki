export default defineEventHandler(async (event) => {
  return proxyToLaravelPublic(event, 'GET', '/public/v1/subcategory')
})
