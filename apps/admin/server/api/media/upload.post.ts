export default defineEventHandler(async (event) => {
  return proxyFormDataToLaravel(event, 'POST', '/private/v1/admin/media/upload')
})
