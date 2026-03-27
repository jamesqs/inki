import { properties } from '../../data/properties'

export default defineEventHandler(async (event) => {
  await requireAuth(event)

  const body = await readBody(event)

  // Extract search parameters from the request
  const {
    location,
    type,
    sellingType,
    minPrice,
    maxPrice,
    bedrooms,
    bathrooms,
    minArea,
    maxArea,
    features,
    sortBy = 'newest',
    limit = 5,
  } = body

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

  // Filter properties based on parameters
  let filteredProperties = [...allProperties]

  // Type filter
  if (type) {
    filteredProperties = filteredProperties.filter((p) => p.type === type)
  }

  // Selling type filter
  if (sellingType) {
    filteredProperties = filteredProperties.filter((p) => p.sellingType === sellingType)
  }

  // Location filter
  if (location) {
    const locationSearch = location.toLowerCase()
    filteredProperties = filteredProperties.filter((p) => p.location.toLowerCase().includes(locationSearch))
  }

  // Price range filter
  if (minPrice) {
    filteredProperties = filteredProperties.filter((p) => p.price >= minPrice)
  }

  if (maxPrice) {
    filteredProperties = filteredProperties.filter((p) => p.price <= maxPrice)
  }

  // Bedrooms filter
  if (bedrooms) {
    filteredProperties = filteredProperties.filter((p) => p.bedrooms && p.bedrooms >= bedrooms)
  }

  // Bathrooms filter
  if (bathrooms) {
    filteredProperties = filteredProperties.filter((p) => p.bathrooms && p.bathrooms >= bathrooms)
  }

  // Area filter
  if (minArea) {
    filteredProperties = filteredProperties.filter((p) => p.area >= minArea)
  }

  if (maxArea) {
    filteredProperties = filteredProperties.filter((p) => p.area <= maxArea)
  }

  // Features filter
  if (features && Array.isArray(features) && features.length > 0) {
    filteredProperties = filteredProperties.filter(
      (p) => p.features && features.every((feature) => p.features.includes(feature))
    )
  }

  // Sorting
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
      filteredProperties.sort((a, b) => new Date(b.createdAt) - new Date(a.createdAt))
      break
  }

  // Limit results (max 20 to avoid overwhelming response)
  const maxLimit = Math.min(limit, 20)
  const resultProperties = filteredProperties.slice(0, maxLimit)

  // Format response for ElevenLabs - create a natural language summary
  let responseText = ''

  if (resultProperties.length === 0) {
    responseText =
      'Sajnos nem találtam ingatlant a megadott kritériumok alapján. Próbáld meg módosítani a keresési feltételeket!'
  } else {
    const total = filteredProperties.length
    const showing = resultProperties.length

    responseText = `Összesen ${total} ingatlant találtam`
    if (total > showing) {
      responseText += `, ebből most ${showing} darabot mutatok:`
    } else {
      responseText += ':\n\n'
    }

    resultProperties.forEach((prop, index) => {
      const priceFormatted = new Intl.NumberFormat('hu-HU').format(prop.price)
      const sellingTypeText = prop.sellingType === 'sale' ? 'Eladó' : 'Kiadó'
      const typeText =
        {
          apartment: 'lakás',
          house: 'ház',
          land: 'telek',
          office: 'iroda',
          commercial: 'üzlethelyiség',
        }[prop.type] || prop.type

      responseText += `\n${index + 1}. ${sellingTypeText} ${typeText} ${prop.location}-ban/ben.`
      responseText += ` ${prop.area} négyzetméter, ${priceFormatted} forint.`

      if (prop.bedrooms) {
        responseText += ` ${prop.bedrooms} hálószoba`
      }
      if (prop.bathrooms) {
        responseText += `, ${prop.bathrooms} fürdőszoba.`
      }

      if (prop.description) {
        // Take first sentence of description
        const firstSentence = prop.description.split('.')[0]
        if (firstSentence.length < 100) {
          responseText += ` ${firstSentence}.`
        }
      }

      responseText += '\n'
    })

    if (total > showing) {
      responseText += `\nTovábbi ${total - showing} ingatlan is elérhető. Szeretnéd szűkíteni vagy módosítani a keresést?`
    }
  }

  // Return response in ElevenLabs format
  // ElevenLabs expects just a string response that will be spoken by the AI
  return responseText
})
