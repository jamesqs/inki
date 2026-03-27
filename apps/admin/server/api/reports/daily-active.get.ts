export default defineEventHandler(async (event) => {
  return proxyToLaravel(event, 'GET', '/private/v1/admin/reports/daily-active')
})
