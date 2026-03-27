export default defineEventHandler(async (event) => {
  return proxyToLaravel(event, 'POST', '/api/v1/forms')
})
