import { properties } from '../../data/properties'

export default defineEventHandler(async (event) => {
  const query = getQuery(event)

  // Add agent info to all properties
  const agents = [
    {
      name: 'Kovács Anna',
      avatar: 'https://images.unsplash.com/photo-1494790108755-2616b612b898?w=150',
      phone: '+36 30 123 4567',
      email: 'anna@inki.hu',
    },
    {
      name: 'Nagy Péter',
      avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150',
      phone: '+36 30 234 5678',
      email: 'peter@inki.hu',
    },
    {
      name: 'Szabó Mária',
      avatar: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=150',
      phone: '+36 30 345 6789',
      email: 'maria@inki.hu',
    },
  ]

  const allProperties = properties.map((property, index) => ({
    ...property,
    agent: agents[index % agents.length],
    status: 'available',
    createdAt: new Date(property.createdAt),
  }))

  // Filter properties based on query parameters
  let filteredProperties = [...allProperties]

  // Type filter
  if (query.type && query.type !== '') {
    filteredProperties = filteredProperties.filter((p) => p.type === query.type)
  }

  // Selling type filter
  if (query.sellingType && query.sellingType !== '') {
    filteredProperties = filteredProperties.filter((p) => p.sellingType === query.sellingType)
  }

  // Location filter
  if (query.location && query.location !== '') {
    const locationSearch = String(query.location).toLowerCase()
    filteredProperties = filteredProperties.filter((p) => p.location.toLowerCase().includes(locationSearch))
  }

  // Price range filter
  if (query.minPrice && query.minPrice !== '') {
    const minPrice = parseInt(String(query.minPrice))
    filteredProperties = filteredProperties.filter((p) => p.price >= minPrice)
  }

  if (query.maxPrice && query.maxPrice !== '') {
    const maxPrice = parseInt(String(query.maxPrice))
    filteredProperties = filteredProperties.filter((p) => p.price <= maxPrice)
  }

  // Bedrooms filter
  if (query.bedrooms && query.bedrooms !== '') {
    const minBedrooms = parseInt(String(query.bedrooms))
    filteredProperties = filteredProperties.filter((p) => p.bedrooms && p.bedrooms >= minBedrooms)
  }

  // Bathrooms filter
  if (query.bathrooms && query.bathrooms !== '') {
    const minBathrooms = parseInt(String(query.bathrooms))
    filteredProperties = filteredProperties.filter((p) => p.bathrooms && p.bathrooms >= minBathrooms)
  }

  // Area filter
  if (query.minArea && query.minArea !== '') {
    const minArea = parseInt(String(query.minArea))
    filteredProperties = filteredProperties.filter((p) => p.area >= minArea)
  }

  if (query.maxArea && query.maxArea !== '') {
    const maxArea = parseInt(String(query.maxArea))
    filteredProperties = filteredProperties.filter((p) => p.area <= maxArea)
  }

  // Features filter
  if (query.features && query.features !== '') {
    const requiredFeatures = String(query.features).split(',')
    filteredProperties = filteredProperties.filter(
      (p) => p.features && requiredFeatures.every((feature) => p.features.includes(feature))
    )
  }

  // Sorting
  const sortBy = query.sortBy || 'newest'
  switch (sortBy) {
    case 'price-low':
      filteredProperties.sort((a, b) => a.price - b.price)
      break
    case 'price-high':
      filteredProperties.sort((a, b) => b.price - a.price)
      break
    case 'area-large':
      filteredProperties.sort((a, b) => b.area - a.area)
      break
    case 'area-small':
      filteredProperties.sort((a, b) => a.area - b.area)
      break
    case 'newest':
    default:
      filteredProperties.sort((a, b) => new Date(b.createdAt).getTime() - new Date(a.createdAt).getTime())
      break
  }

  // Pagination
  const page = parseInt(String(query.page)) || 1
  const limit = parseInt(String(query.limit)) || 12
  const startIndex = (page - 1) * limit
  const endIndex = startIndex + limit

  const paginatedProperties = filteredProperties.slice(startIndex, endIndex)

  return {
    data: paginatedProperties,
    total: filteredProperties.length,
    page,
    limit,
    totalPages: Math.ceil(filteredProperties.length / limit),
    success: true,
  }
})
