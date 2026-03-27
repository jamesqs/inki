import OpenAI from 'openai'

let openai: OpenAI | null = null

function getOpenAIClient() {
  if (!process.env.OPENAI_API_KEY) {
    throw createError({
      statusCode: 500,
      statusMessage: 'OpenAI API key not configured',
    })
  }

  if (!openai) {
    openai = new OpenAI({
      apiKey: process.env.OPENAI_API_KEY,
    })
  }

  return openai
}

export default defineEventHandler(async (event) => {
  await requireAuth(event)

  try {
    const body = await readBody(event)
    const { transcription, propertyType, propertyName, location, price, attributes } = body

    if (!transcription) {
      throw createError({
        statusCode: 400,
        statusMessage: 'Transcription text is required',
      })
    }

    if (typeof transcription !== 'string' || transcription.length > 10000) {
      throw createError({
        statusCode: 400,
        statusMessage: 'Érvénytelen bemenet',
      })
    }

    const systemPrompt = `Te egy professzionális ingatlan értékesítési szakértő vagy. A feladatod, hogy a felhasználó által elmondott információk és az ingatlan adatai alapján egy vonzó, profi és részletes ingatlan leírást készíts magyar nyelven.

A leírásnak tartalmaznia kell:
1. Egy figyelemfelkeltő bevezető mondatot
2. Az ingatlan főbb jellemzőit (méret, elhelyezkedés, állapot, szobák, egyéb tulajdonságok)
3. A különleges tulajdonságokat és előnyöket
4. Az ingatlan környezetét és infrastruktúráját
5. Befejező mondatot, amely cselekvésre ösztönöz

A leírás legyen:
- Profi és eladásra orientált
- Pontosan 150-250 szó hosszú
- Jól strukturált bekezdésekre osztva
- Pozitív hangvételű, de reális
- SEO-barát (természetesen épüljenek be a kulcsszavak)

‼️ KRITIKUS SZABÁLYOK - KÖTELEZŐ BETARTANI ‼️

TILOS - NE TEDD SOHA:
1. TILOS kitalálni, megváltoztatni vagy hozzáadni olyan adatot, amely NINCS megadva az adatokban!
2. TILOS a számokat megváltoztatni! Ha "Alapterület: 36" → CSAK 36 nm! NE 40, NE 65, NE más!
3. TILOS a szobaszámot megváltoztatni! Ha "Szobák száma: 1" → CSAK 1 szoba! NE 2, NE 1+1, NE más!
4. Ha egy tulajdonság NINCS az adatok között, akkor NE találd ki!

KÖTELEZŐ - TEDD MEG:
1. AKTÍVAN használd fel az "Ingatlan tulajdonságok" szekcióban található ÖSSZES adatot!
2. Még akkor is építsd be őket, ha a tulajdonos NEM mondta el szóban!
3. FONTOS tulajdonságok amiket mindig építs be (ha meg vannak adva):
   - Alapterület/négyzetméter
   - Szobák száma
   - Fürdők száma
   - Fűtés típusa
   - Állapot
   - Emelet (ha lakás)
   - Építés éve
   - Kilátás, tájolás
   - Parkolás
   - Lift, erkély, terasz, kert
4. Építsd be őket HARMONIKUSAN és TERMÉSZETESEN a leírásba
5. Ne felsorolás szerűen, hanem szép folyó szövegként
6. Kombináld a bemondott történeteket a PONTOS műszaki adatokkal

PÉLDA HELYES HASZNÁLATRA:
Adatok: Alapterület: 36, Szobák: 1, Fűtés: Gázkonvektor
Bemondott: "Szép napfényes lakás"
Helyes leírás: "Ez a 36 négyzetméteres, napfényes garzonlakás gázkonvektoros fűtéssel rendelkezik..."

PÉLDA HELYTELEN HASZNÁLATRA:
❌ "Ez a 50 négyzetméteres, 2 szobás lakás..." (ha az adat 36 nm és 1 szoba!)
❌ Kitalált adatok beépítése`

    let userPrompt = `Az alábbiakban a tulajdonos által elmondott információk találhatók az ingatlanról:

${transcription}

---

Az ingatlan adatai:`

    if (propertyName) {
      userPrompt += `\nNév: ${propertyName}`
    }

    if (propertyType) {
      userPrompt += `\nTípus: ${propertyType}`
    }

    if (location) {
      userPrompt += `\nHelyszín: ${location}`
    }

    if (price) {
      userPrompt += `\nÁr: ${new Intl.NumberFormat('hu-HU').format(price)} Ft`
    }

    // Before using attributes, validate them
    const safeAttributes: Record<string, unknown> = {}
    if (attributes && typeof attributes === 'object') {
      const entries = Object.entries(attributes).slice(0, 30)
      for (const [key, value] of entries) {
        if (typeof key === 'string' && key.length < 100 && String(value).length < 500) {
          safeAttributes[key] = value
        }
      }
    }

    if (Object.keys(safeAttributes).length > 0) {
      userPrompt += `\n\nIngatlan tulajdonságok:`
      Object.entries(safeAttributes).forEach(([key, value]) => {
        userPrompt += `\n- ${key}: ${value}`
      })
    }

    userPrompt += `\n\nKérlek, készíts ebből egy professzionális, átfogó ingatlan leírást, amely minden fenti információt harmonikusan és természetesen beépít!`

    const completion = await getOpenAIClient().chat.completions.create({
      model: 'gpt-4o-mini',
      messages: [
        {
          role: 'system',
          content: systemPrompt,
        },
        {
          role: 'user',
          content: userPrompt,
        },
      ],
      temperature: 0.7,
      max_tokens: 800,
    })

    const description = completion.choices[0]?.message?.content

    if (!description) {
      throw createError({
        statusCode: 500,
        statusMessage: 'Failed to generate property description',
      })
    }

    return {
      description: description.trim(),
      success: true,
    }
  } catch (error: unknown) {
    if (error && typeof error === 'object' && 'statusCode' in error) {
      throw error
    }

    const message = error instanceof Error ? error.message : String(error)
    console.error('Property description generation error:', message)
    throw createError({
      statusCode: 500,
      statusMessage: 'Szerverhiba történt. Kérjük próbálja újra később.',
    })
  }
})
