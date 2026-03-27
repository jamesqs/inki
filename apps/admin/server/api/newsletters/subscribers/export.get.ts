export default defineEventHandler(async (event) => {
  return proxyToLaravel(event, 'GET', '/private/v1/admin/newsletters/subscribers/export')
})
