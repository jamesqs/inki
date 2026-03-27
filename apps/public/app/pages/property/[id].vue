<script setup>
// Redirect /property/[id] to /ingatlan/[slug or id]
// This provides backward compatibility for old URLs
const route = useRoute()
const propertyId = route.params.id
const { fetchProperty } = useApi()

// Try to fetch the property to get its slug
let redirectPath = `/ingatlan/${propertyId}` // Default fallback to ID

try {
  const property = await fetchProperty(propertyId)
  if (property?.slug) {
    redirectPath = `/ingatlan/${property.slug}`
  }
} catch {
  // If property not found, still redirect to ingatlan page which will show 404
}

await navigateTo(redirectPath, { redirectCode: 301 })
</script>

<template>
  <div />
</template>
