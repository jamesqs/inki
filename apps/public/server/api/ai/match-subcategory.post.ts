export default defineEventHandler(async (event) => {
  await requireAuth(event)

  const body = await readBody(event)

  const { userText, subcategories } = body

  // OpenAI API key from environment
  const openaiApiKey = process.env.OPENAI_API_KEY

  if (!openaiApiKey) {
    return {
      success: false,
      error: 'API key not configured',
    }
  }

  if (!userText || !subcategories || !Array.isArray(subcategories) || subcategories.length === 0) {
    return {
      success: false,
      error: 'Invalid request - userText and subcategories required',
    }
  }

  try {
    // Készítjük el az alkategóriák listáját ID-val és névvel
    const subcategoryList = subcategories.map((sub) => `ID: ${sub.id}, Név: ${sub.name}`).join('\n')

    const prompt = `A felhasználó a következőt mondta: "${userText}"

Elérhető alkategóriák:
${subcategoryList}

A feladatod, hogy kiválaszd a leginkább illeszkedő alkategória ID-ját a felhasználó szövege alapján.

FONTOS SZABÁLYOK:
- A felhasználó szövege lehet pontatlan, lehet szóközzel elválasztva (pl. "iker ház" vs "ikerház")
- Intelligensen felismered a hasonló szavakat (pl. "iker ház" = "ikerház", "csaldai ház" = "családi ház")
- Ha bizonytalan vagy, válaszd a legvalószínűbbet
- CSAK az ID számot add vissza, semmi mást!
- Ha egyáltalán nem illeszkedik egyik sem, válaszd a "0"-t

Válasz (csak az ID számot):`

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
              'Te egy intelligens magyar nyelvű ingatlan alkategória felismerő vagy. Pontosan felismered a felhasználó szándékát még pontatlan szöveg esetén is.',
          },
          {
            role: 'user',
            content: prompt,
          },
        ],
        temperature: 0.1, // Alacsony temperature a konzisztens válaszokért
        max_tokens: 10,
      }),
    })

    if (!response.ok) {
      return {
        success: false,
        error: 'Failed to match subcategory',
      }
    }

    const data: {
      choices: Array<{ message: { content: string } }>
    } = await response.json()
    const matchedIdText = data.choices[0]?.message?.content?.trim()
    const matchedId = parseInt(matchedIdText || '0', 10)

    // Ellenőrizzük, hogy valid ID-t kaptunk-e
    const matchedSubcategory = subcategories.find((sub) => sub.id === matchedId)

    if (matchedSubcategory) {
      return {
        success: true,
        subcategoryId: matchedId,
        subcategoryName: matchedSubcategory.name,
      }
    } else {
      return {
        success: false,
        error: 'No matching subcategory found',
      }
    }
  } catch {
    return {
      success: false,
      error: 'Failed to match subcategory',
    }
  }
})
