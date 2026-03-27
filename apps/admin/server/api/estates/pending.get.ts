export default defineEventHandler(async (event) => {
  return proxyToLaravel(event, 'GET', '/admin/v1/estate/pending')
})
