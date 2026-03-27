export default defineEventHandler(async (event) => {
  await requireAuth(event)

  const body = await readBody(event)

  const {
    listingType,
    propertyType,
    // subcategory - reserved for future use
    location,
    address,
    price,
  } = body

  if (!listingType || !propertyType) {
    throw createError({
      statusCode: 400,
      statusMessage: 'Hiányzó kötelező mezők',
    })
  }

  // OpenAI API key from environment
  const openaiApiKey = process.env.OPENAI_API_KEY

  if (!openaiApiKey) {
    return {
      success: false,
      error: 'API key not configured',
    }
  }

  try {
    // Készítjük el a prompt-ot magyar nyelven
    const listingTypeText = listingType === 'sale' ? 'eladó' : 'kiadó'
    const propertyTypeText = propertyType === 'house' ? 'ház' : 'lakás'
    const priceText = listingType === 'sale' ? `${price} millió forint` : `${price} ezer forint/hó`

    const prompt = `Készíts egy rövid, figyelemfelkeltő magyar címet egy ${listingTypeText} ${propertyTypeText} hirdetéshez.

Részletek:
- Típus: ${listingTypeText} ${propertyTypeText}
- Helyszín: ${location}, ${address}
- Ár: ${priceText}

A címnek:
- Maximum 60 karakter hosszúnak kell lennie
- Vonzónak és professzionálisnak kell lennie
- Tartalmaznia kell a legfontosabb információkat (típus, helyszín)
- NE tartalmazzon emoji-kat
- NE használj idézőjeleket

Csak a címet add vissza, semmi mást!`

    // OpenAI API hívás
    const response = await fetch('https://api.openai.com/v1/chat/completions', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Authorization: `Bearer ${openaiApiKey}`,
      },
      body: JSON.stringify({
        model: 'gpt-4o-mini',
        messages: [
          {
            role: 'system',
            content:
              'Te egy magyar ingatlan hirdetési szövegíró vagy. Rövid, figyelemfelkeltő címeket készítesz ingatlan hirdetésekhez.',
          },
          {
            role: 'user',
            content: prompt,
          },
        ],
        temperature: 0.7,
        max_tokens: 100,
      }),
    })

    if (!response.ok) {
      return {
        success: false,
        error: 'Failed to generate title',
      }
    }

    const data: {
      choices: Array<{ message: { content: string } }>
    } = await response.json()
    const generatedTitle = data.choices[0]?.message?.content?.trim()

    return {
      success: true,
      title: generatedTitle,
    }
  } catch {
    return {
      success: false,
      error: 'Failed to generate title',
    }
  }
})
