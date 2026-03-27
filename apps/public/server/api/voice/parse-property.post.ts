export default defineEventHandler(async (event) => {
  await requireAuth(event)

  try {
    const { transcript, language: _language = 'hu' } = await readBody(event)

    if (!transcript || typeof transcript !== 'string') {
      throw createError({
        statusCode: 400,
        statusMessage: 'Transcript is required',
      })
    }

    // Enhanced parsing for Hungarian property descriptions
    const propertyDetails = parseHungarianPropertyDescription(transcript)

    return {
      success: true,
      propertyDetails,
      originalTranscript: transcript,
    }
  } catch (error: unknown) {
    const message = error instanceof Error ? error.message : String(error)
    console.error('Property parse error:', message)
    throw createError({
      statusCode: 500,
      statusMessage: 'Szerverhiba történt. Kérjük próbálja újra később.',
    })
  }
})

interface PropertyDetails {
  location?: string
  type?: string
  price?: number
  size?: number
  rooms?: number
  bathrooms?: number
  garage: boolean
  garden: boolean
  balcony: boolean
  elevator: boolean
  airConditioning: boolean
  furnished: boolean
  basement: boolean
  heating: boolean
  alarm: boolean
  renovated: boolean
  features?: string[]
  description?: string
}

function parseHungarianPropertyDescription(text: string): PropertyDetails {
  const details: PropertyDetails = {
    garage: false,
    garden: false,
    balcony: false,
    elevator: false,
    airConditioning: false,
    furnished: false,
    basement: false,
    heating: false,
    alarm: false,
    renovated: false,
  }
  const normalizedText = text.toLowerCase().trim()

  // Location extraction (Hungarian cities and Budapest districts)
  const locationPatterns = [
    // Budapest districts
    /budapest(?:\s*(?:i{1,3}v?\.?|v{1,3}i{0,3}\.?|\d{1,2}\.?)\s*kerület)/gi,
    /(?:i{1,3}v?\.?|v{1,3}i{0,3}\.?|\d{1,2}\.?)\s*kerület/gi,
    // Major Hungarian cities
    /(pécs|szeged|debrecen|miskolc|győr|kecskemét|nyíregyháza|szombathely|érd|dunaújváros|sopron|tatabánya|kaposvár|békéscsaba|zalaegerszeg|szolnok|veszprém|eger|nagykanizsa|hódmezővásárhely|szekszárd)/gi,
    // Generic patterns
    /(\w+(?:város|háza|szentmiklós|újváros|bánya|hegyszentgyörgy))/gi,
    /(\w+)\s*(?:város|község|település)/gi,
  ]

  locationPatterns.forEach((pattern) => {
    const matches = normalizedText.match(pattern)
    if (matches && !details.location) {
      details.location = matches[0].trim()
    }
  })

  // Property type extraction
  const typeMapping = [
    { patterns: [/lakás[st]?/gi, /panel[^a-z]/gi, /garzon/gi], type: 'apartment' },
    { patterns: [/ház[at]?/gi, /családi\s+ház/gi, /villa/gi, /ikerház/gi], type: 'house' },
    { patterns: [/telek/gi, /építési\s+telek/gi, /föld/gi], type: 'land' },
    { patterns: [/iroda/gi, /üzlet/gi, /kereskedelmi/gi], type: 'office' },
    { patterns: [/garázs/gi, /parkoló/gi], type: 'garage' },
  ]

  typeMapping.forEach(({ patterns, type }) => {
    if (!details.type && patterns.some((pattern) => pattern.test(normalizedText))) {
      details.type = type
    }
  })

  // Price extraction - more specific patterns to avoid confusion with size
  const pricePatterns = [
    // Millions - only match explicit millió
    /(\d+(?:[.,]\d+)?)\s*(?:millió|million)\s*(?:forint|ft)?/gi,
    // Thousands with explicit mention
    /(\d+(?:[.,]\d+)?)\s*(?:ezer)\s*(?:forint|ft)/gi,
    // Direct numbers with currency
    /(\d{1,3}(?:[,.\s]\d{3})+)\s*(?:forint|ft)/gi,
    // Euro
    /(\d+(?:[.,]\d+)?)\s*(?:ezer|millió)?\s*(?:euro|eur)/gi,
  ]

  pricePatterns.forEach((pattern) => {
    if (!details.price) {
      const match = normalizedText.match(pattern)
      if (match) {
        let price = parseFloat(match[1].replace(/[,\s]/g, '.'))

        if (match[0].includes('millió') || match[0].includes('million')) {
          price *= 1000000
        } else if (match[0].includes('ezer')) {
          price *= 1000
        } else if (match[0].includes('euro') || match[0].includes('eur')) {
          price *= 400 // Rough HUF conversion
        }

        details.price = Math.round(price)
      }
    }
  })

  // Size extraction
  const sizePatterns = [/(\d+(?:[.,]\d+)?)\s*(?:négyzetméter|nm|m2|m²|m²-es|méteres?)/gi, /(\d+)\s*(?:méteres)/gi]

  sizePatterns.forEach((pattern) => {
    if (!details.size) {
      const match = normalizedText.match(pattern)
      if (match) {
        details.size = parseInt(match[1].replace(',', '.'))
      }
    }
  })

  // Room count extraction
  const roomPatterns = [
    /(\d+)\s*(?:szobás|szoba|room)/gi,
    /(\d+)\s*(?:\+\s*\d+)?\s*(?:fél)?szobás/gi,
    /(\d+)\s*hálószoba/gi,
  ]

  roomPatterns.forEach((pattern) => {
    if (!details.rooms) {
      const match = normalizedText.match(pattern)
      if (match) {
        details.rooms = parseInt(match[1])
      }
    }
  })

  // Bathroom extraction
  const bathroomPatterns = [/(\d+)\s*(?:fürdőszoba|fürdő|bathroom)/gi, /(\d+)\s*(?:wc)/gi]

  bathroomPatterns.forEach((pattern) => {
    if (!details.bathrooms) {
      const match = normalizedText.match(pattern)
      if (match) {
        details.bathrooms = parseInt(match[1])
      }
    }
  })

  // Boolean features - improved Hungarian detection
  details.garage = /garázs|garage|parkoló|autóbeálló/gi.test(normalizedText)
  details.garden = /kert|garden|udvar/gi.test(normalizedText)
  details.balcony = /erkély|balcon|terasz|kicsi\s*terasz|kis\s*erkély/gi.test(normalizedText)
  details.elevator = /lift|elevator|személyfelvonó/gi.test(normalizedText)
  details.airConditioning =
    /klíma|légkondicionáló|légkondi|air.?condition|készülék.*légkondicionáló|légkondicionáló.*készülék/gi.test(
      normalizedText
    )
  details.furnished = /bútorozott|furnished|berendezett/gi.test(normalizedText)
  details.basement = /pince|pincehelyiség|alagsor/gi.test(normalizedText)
  details.heating = /fűtés|fűtéses|fűtéssel|távfűtés|távfűtéses|távfűtéssel|gázfűtés|elektromos.fűtés/gi.test(
    normalizedText
  )
  details.alarm = /riasztó|riasztóval|biztonsági.rendszer|jelzőrendszer|riasztó.*van/gi.test(normalizedText)
  details.renovated = /felújított|renovált|újítva|korszerűsített|felújított\s*állapot/gi.test(normalizedText)

  // Extract features
  const features = []
  if (details.garage) features.push('garage')
  if (details.garden) features.push('garden')
  if (details.balcony) features.push('balcony')
  if (details.elevator) features.push('elevator')
  if (details.airConditioning) features.push('air_conditioning')
  if (details.furnished) features.push('furnished')
  if (details.basement) features.push('basement')
  if (details.heating) features.push('heating')
  if (details.alarm) features.push('alarm')
  if (details.renovated) features.push('renovated')

  // Additional features from text
  const featurePatterns = [
    { pattern: /újépítésű|új építésű|new/gi, feature: 'new_construction' },
    { pattern: /panoráma|kilátás|view/gi, feature: 'nice_view' },
    { pattern: /csendes|quiet/gi, feature: 'quiet' },
    { pattern: /központ|center|belváros/gi, feature: 'city_center' },
    { pattern: /felújított|renovated|renovált/gi, feature: 'renovated' },
    { pattern: /szigetelt|insulated/gi, feature: 'insulated' },
  ]

  featurePatterns.forEach(({ pattern, feature }) => {
    if (pattern.test(normalizedText)) {
      features.push(feature)
    }
  })

  if (features.length > 0) {
    details.features = features
  }

  // Clean up the description
  details.description = text.trim()

  return details
}
