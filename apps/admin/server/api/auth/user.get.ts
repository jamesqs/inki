export default defineEventHandler(async (event) => {
  return proxyToLaravel(event, 'GET', '/user')
})
