export default defineEventHandler(async (event) => {
  try {
    const body = await readBody(event)
    const { suggestionType, type, title, description, price, location, attributes } = body

    if (!suggestionType || (suggestionType !== 'title' && suggestionType !== 'description')) {
      throw createError({
        statusCode: 400,
        statusMessage: 'Valid suggestionType is required (title or description)',
      })
    }

    const config = useRuntimeConfig()
    const openaiApiKey = config.openaiApiKey || config.public.openaiApiKey

    if (!openaiApiKey) {
      throw createError({
        statusCode: 500,
        statusMessage: 'OpenAI API key not configured',
      })
    }

    let prompt = ''

    if (suggestionType === 'title') {
      // Generate title suggestions
      prompt = buildTitlePrompt({ type, location, price, attributes })
    } else {
      // Generate description suggestions
      prompt = buildDescriptionPrompt({ type, title, description, price, location, attributes })
    }

    // Call OpenAI API
    const response = await fetch('https://api.openai.com/v1/chat/completions', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Authorization: `Bearer ${openaiApiKey}`,
      },
      body: JSON.stringify({
        model: 'gpt-4',
        messages: [
          {
            role: 'system',
            content: 'Te egy magyar ingatlanpiaci szakértő vagy, aki vonzó és professzionális hirdetéseket ír.',
          },
          {
            role: 'user',
            content: prompt,
          },
        ],
        temperature: 0.8,
        max_tokens: suggestionType === 'title' ? 300 : 1500,
      }),
    })

    if (!response.ok) {
      const errorData: { error?: { message?: string } } = await response.json().catch(() => ({}))
      throw createError({
        statusCode: response.status,
        statusMessage: `OpenAI API error: ${errorData.error?.message || response.statusText}`,
      })
    }

    const data: {
      choices?: Array<{ message?: { content?: string } }>
    } = await response.json()
    const suggestion = data.choices?.[0]?.message?.content || ''

    if (!suggestion) {
      throw createError({
        statusCode: 500,
        statusMessage: 'No suggestion generated',
      })
    }

    return {
      success: true,
      suggestion: suggestion.trim(),
    }
  } catch (error: unknown) {
    if (error && typeof error === 'object' && 'statusCode' in error) {
      throw error
    }

    const message = error instanceof Error ? error.message : String(error)
    throw createError({
      statusCode: 500,
      statusMessage: `Failed to generate suggestion: ${message}`,
    })
  }
})

function buildTitlePrompt({
  type,
  location,
  price,
  attributes,
}: {
  type?: string
  location?: string
  price?: number
  attributes?: { rooms?: number; bathrooms?: number; area?: number }
}): string {
  const parts: string[] = []

  // Property type
  const typeLabels: Record<string, string> = {
    apartment: 'lakás',
    house: 'ház',
    land: 'telek',
    office: 'iroda',
    garage: 'garázs',
  }

  const typeLabel = typeLabels[type] || type || 'ingatlan'

  // Build context
  parts.push(`Ingatlan típusa: ${typeLabel}`)

  if (location) {
    parts.push(`Helyszín: ${location}`)
  }

  if (price) {
    const priceFormatted = new Intl.NumberFormat('hu-HU').format(price)
    parts.push(`Ár: ${priceFormatted} Ft`)
  }

  if (attributes) {
    const attrParts: string[] = []
    if (attributes.rooms) attrParts.push(`${attributes.rooms} szoba`)
    if (attributes.bathrooms) attrParts.push(`${attributes.bathrooms} fürdőszoba`)
    if (attributes.area) attrParts.push(`${attributes.area} m²`)
    if (attrParts.length > 0) {
      parts.push(`Jellemzők: ${attrParts.join(', ')}`)
    }
  }

  const context = parts.join('\n')

  return `Készíts 4 rövid, vonzó és professzionális hirdetési címet magyar nyelven az alábbi ingatlanhoz.

${context}

Követelmények:
- Minden cím legyen rövid (maximum 60 karakter)
- Legyen egyedi és figyelemfelkeltő
- Kerüld a közhelyeket
- Használj konkrét jellemzőket
- Magyar nyelvtani szabályok szerint

Formátum: Minden címet új sorba írj, sorszám nélkül.`
}

function buildDescriptionPrompt({
  type,
  title,
  description,
  price,
  location,
  attributes,
  currency,
  listing_type,
  address,
  category_name,
}: {
  type?: string
  title?: string
  description?: string
  price?: number
  location?: string
  attributes?: Record<string, unknown>
  currency?: string
  listing_type?: string
  address?: string
  category_name?: string
}): string {
  const parts: string[] = []

  // Property type
  const typeLabels: Record<string, string> = {
    apartment: 'lakás',
    house: 'ház',
    land: 'telek',
    office: 'iroda',
    garage: 'garázs',
  }

  const listingTypeLabels: Record<string, string> = {
    sale: 'eladó',
    rent: 'kiadó',
  }

  const typeLabel = category_name || typeLabels[type] || type || 'ingatlan'
  const listingTypeLabel = listingTypeLabels[listing_type] || listing_type || ''

  parts.push(`Ingatlan típusa: ${typeLabel} (${listingTypeLabel})`)

  if (title) {
    parts.push(`Cím: ${title}`)
  }

  if (location) {
    parts.push(`Helyszín: ${location}`)
  }

  if (address) {
    parts.push(`Cím: ${address}`)
  }

  if (price) {
    const priceFormatted = new Intl.NumberFormat('hu-HU').format(price)
    const currencySymbol = currency === 'EUR' ? '€' : 'Ft'
    parts.push(`Ár: ${priceFormatted} ${currencySymbol}`)
  }

  // Process ALL attributes comprehensively
  if (attributes && typeof attributes === 'object') {
    parts.push('\nINGATLAN JELLEMZŐK (használd ezeket a leírásban):')

    // Iterate through all attributes and list them
    const attributesList: string[] = []
    for (const [key, value] of Object.entries(attributes)) {
      if (value !== null && value !== undefined && value !== '') {
        // Format the attribute nicely
        let formattedValue: unknown = value

        // Handle boolean values
        if (typeof value === 'boolean') {
          formattedValue = value ? 'igen' : 'nem'
        }

        // Format the key to be more readable
        const formattedKey = key
          .replace(/_/g, ' ')
          .replace(/([A-Z])/g, ' $1')
          .trim()

        attributesList.push(`- ${formattedKey}: ${formattedValue}`)
      }
    }

    if (attributesList.length > 0) {
      parts.push(attributesList.join('\n'))
    }
  }

  if (description) {
    parts.push(`\nJelenleg megadott leírás (használd referenciaként, de ne másold):\n${description}`)
  }

  const context = parts.join('\n')

  return `Készíts 2 különböző, részletes és professzionális hirdetési leírást magyar nyelven az alábbi ingatlanhoz.

${context}

FONTOS KÖVETELMÉNYEK:
- Minden leírás legyen 200-300 szó hosszú
- KÖTELEZŐ: Használd fel MINDEN megadott jellemzőt a leírásban!
- Említsd meg konkrétan a szobák számát, alapterületet, emeletet, állapotot stb.
- Ha van parkoló, erkély, terasz, kert, lift, klíma - MINDENKÉPPEN írd bele!
- Ha van fűtés típus megadva, említsd meg
- Ha van kilátás, tájolás megadva, használd fel
- Legyen vonzó, de professzionális és tényszerű
- Hangsúlyozd az ingatlan előnyeit és egyedi jellemzőit
- Írd le a környéket, elhelyezkedést (${location})
- ${listing_type === 'rent' ? 'Kiadó ingatlanról van szó, hangsúlyozd a bérlésre alkalmas tulajdonságokat' : 'Eladó ingatlanról van szó, hangsúlyozd a vásárlásra érdemes tulajdonságokat'}
- Említsd meg a közeli szolgáltatásokat, tömegközlekedést (általános budapesti/magyar kontextusban)
- Kerüld a túlzó marketingbeszédet
- Magyar nyelvtani szabályok szerint
- Ne használj túl sok felkiáltójelet (maximum 1-2)
- Strukturáld a leírást: első rész az ingatlanról, második a környékről, harmadik összegzés

PÉLDA STRUKTÚRA:
[Bekezdés 1: Az ingatlan bemutatása - típus, méret, állapot, főbb jellemzők]
[Bekezdés 2: Részletes jellemzők - szobák, felszereltség, kényelem]
[Bekezdés 3: Elhelyezkedés, környék, közlekedés]
[Bekezdés 4: Összegzés, kinek ajánljuk]

Formátum:
OPTION 1:
[első leírás szövege]

OPTION 2:
[második leírás szövege]`
}
