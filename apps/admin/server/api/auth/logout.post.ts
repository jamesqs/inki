export default defineEventHandler(async (event) => {
  return proxyToLaravel(event, 'POST', '/logout')
})
