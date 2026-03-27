/**
 * Contact Information Sanitizer API
 *
 * Uses AI to detect and remove contact information from property descriptions
 * including phone numbers, emails, websites, and social media handles.
 */
export default defineEventHandler(async (event) => {
  await requireAuth(event)

  try {
    const body = await readBody(event)
    const { text } = body

    if (!text || typeof text !== 'string') {
      throw createError({
        statusCode: 400,
        statusMessage: 'Text is required',
      })
    }

    // Reject excessively long texts
    if (text.length > 50000) {
      throw createError({
        statusCode: 400,
        statusMessage: 'A szöveg túl hosszú',
      })
    }

    // Skip very short texts
    if (text.trim().length < 10) {
      return {
        success: true,
        hadContactInfo: false,
        removedItems: [],
        cleanedText: text,
        originalText: text,
      }
    }

    const config = useRuntimeConfig()
    const openaiApiKey = config.openaiApiKey

    if (!openaiApiKey) {
      throw createError({
        statusCode: 500,
        statusMessage: 'OpenAI API key not configured',
      })
    }

    const systemPrompt = `Te egy magyar ingatlan hirdetési platform tartalommoderátora vagy.
A feladatod, hogy megtaláld és eltávolítsd az összes kapcsolattartási információt a hirdetés szövegéből.

KERESENDŐ ELEMEK:
- Telefonszámok (bármilyen formátumban: +36, 06, 30, 20, 70, kötőjellel, szóközzel, zárójelben stb.)
- Email címek
- Weboldal URL-ek (http, https, www)
- Közösségi média profilok/linkek (Facebook, Instagram, stb.)
- Messenger, WhatsApp, Viber azonosítók
- Bármilyen más közvetlen elérhetőség

SZABÁLYOK:
1. Ha találsz ilyen elemet, távolítsd el úgy, hogy a mondat értelmes maradjon
2. Ha egy egész mondat csak elérhetőségről szól, töröld az egész mondatot
3. Ne változtass a szöveg többi részén
4. Őrizd meg az eredeti formázást (sortörések, bekezdések)
5. Ha nem találsz semmi eltávolítandót, add vissza az eredeti szöveget változatlanul

VÁLASZ FORMÁTUM (szigorúan JSON):
{
  "had_contact_info": true/false,
  "removed_items": ["eltávolított elem 1", "eltávolított elem 2"],
  "cleaned_text": "a megtisztított szöveg"
}

FONTOS: Csak érvényes JSON-t adj vissza, semmi mást!`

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
            content: systemPrompt,
          },
          {
            role: 'user',
            content: `Ellenőrizd és tisztítsd meg az alábbi hirdetés szöveget:\n\n${text}`,
          },
        ],
        temperature: 0.1, // Low temperature for consistent, deterministic results
        max_tokens: 4000,
        response_format: { type: 'json_object' },
      }),
    })

    if (!response.ok) {
      const errorData: { error?: { message?: string } } = await response.json().catch(() => ({}))
      console.error('OpenAI API error:', errorData.error?.message || response.statusText)
      throw createError({
        statusCode: 500,
        statusMessage: 'Szerverhiba történt. Kérjük próbálja újra később.',
      })
    }

    const data: {
      choices?: Array<{ message?: { content?: string } }>
    } = await response.json()
    const content = data.choices?.[0]?.message?.content

    if (!content) {
      throw createError({
        statusCode: 500,
        statusMessage: 'No response from AI',
      })
    }

    // Parse the JSON response
    let result: { had_contact_info?: boolean; removed_items?: string[]; cleaned_text?: string }
    try {
      result = JSON.parse(content)
    } catch {
      // If parsing fails, return original text unchanged
      return {
        success: true,
        hadContactInfo: false,
        removedItems: [],
        cleanedText: text,
        originalText: text,
      }
    }

    return {
      success: true,
      hadContactInfo: result.had_contact_info || false,
      removedItems: result.removed_items || [],
      cleanedText: result.cleaned_text || text,
      originalText: text,
    }
  } catch (error: unknown) {
    if (error && typeof error === 'object' && 'statusCode' in error) {
      throw error
    }

    const message = error instanceof Error ? error.message : String(error)
    console.error('Content sanitize error:', message)
    throw createError({
      statusCode: 500,
      statusMessage: 'Szerverhiba történt. Kérjük próbálja újra később.',
    })
  }
})
