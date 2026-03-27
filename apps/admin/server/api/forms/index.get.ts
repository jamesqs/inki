export default defineEventHandler(async (event) => {
  return proxyToLaravel(event, 'GET', '/api/v1/forms')
})
