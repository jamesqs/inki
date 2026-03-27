export default defineEventHandler(async (event) => {
  return proxyToLaravel(event, 'POST', '/private/v1/admin/estate/featured/order')
})
