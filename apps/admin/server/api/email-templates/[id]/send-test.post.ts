export default defineEventHandler(async (event) => {
  const id = getRouterParam(event, 'id')
  return proxyToLaravel(event, 'POST', `/private/v1/admin/email-templates/${id}/send-test`)
})
