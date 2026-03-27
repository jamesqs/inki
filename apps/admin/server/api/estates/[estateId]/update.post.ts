export default defineEventHandler(async (event) => {
  const estateId = getRouterParam(event, 'estateId')
  return proxyFormDataToLaravel(event, 'POST', `/private/v1/admin/estate/${estateId}/update`)
})
