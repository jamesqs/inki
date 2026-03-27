import OpenAI from 'openai'
import type { ChatCompletionMessageParam } from 'openai/resources'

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

interface AttributeItem {
  slug: string
  name: string
  type: string
  unit?: string | null
  options?: string[] | null
  is_searchable: boolean
}

let cachedAttributes: AttributeItem[] | null = null
let cacheExpiry = 0

async function getSearchableAttributes(apiUrl: string): Promise<AttributeItem[]> {
  const now = Date.now()
  if (cachedAttributes && now < cacheExpiry) {
    return cachedAttributes
  }

  try {
    const response = await $fetch<{ data: AttributeItem[] }>(`${apiUrl}/public/v1/attribute`, {
      query: { raw: 1 },
    })
    const all = response.data || []
    cachedAttributes = all.filter((a) => a.is_searchable)
    cacheExpiry = now + 5 * 60 * 1000 // 5 minute cache
    return cachedAttributes
  } catch {
    return []
  }
}

function buildAttributePromptSection(attributes: AttributeItem[]): string {
  if (attributes.length === 0) return ''

  const lines = attributes.map((a) => {
    let line = `- ${a.slug} (${a.name}`
    if (a.type === 'number' && a.unit) line += `, szám, ${a.unit}`
    else if (a.type === 'number') line += ', szám'
    else if (a.type === 'boolean') line += ', igen/nem'
    else if (a.type === 'select' && a.options?.length) line += `, választható: ${a.options.join(', ')}`
    else line += `, ${a.type}`
    line += ')'
    return line
  })

  return `\nELÉRHETŐ EGYEDI ATTRIBÚTUMOK (ezekre szűrhetsz az "attributes" paraméterrel):\n${lines.join('\n')}\n
EGYEDI ATTRIBÚTUM HASZNÁLATA:
- number típusnál: {"slug": {"min": X}} vagy {"slug": {"max": X}} vagy mindkettő
- boolean típusnál: {"slug": {"value": "true"}} vagy {"slug": {"value": "false"}}
- select típusnál: {"slug": {"value": "opció"}}
Csak a fenti listában szereplő slug-okat használd. Ha a felhasználó olyat kér ami nincs a listában, jelezd hogy az a Részletes keresésen érhető el.`
}

const baseSystemPrompt = `Te egy ingatlan kereső asszisztens vagy az Inki.hu magyar ingatlanpiaci platformon. A felhasználók természetes magyar nyelven leírják, milyen ingatlant keresnek, te megérteted a leírást és meghívod a search_properties eszközt a megfelelő paraméterekkel.

Elérhető ingatlan kategória slug-ok: lakas (lakás), haz (ház), telek (telek/föld), garzo (garzonlakás), iroda (iroda), uzlethelyiseg (üzlethelyiség), nyaralo (nyaraló), garazs (garázs)

Árak:
- Eladó ingatlanok: Ft-ban add meg (pl: "50 millió Ft" = 50000000, "80 millió" = 80000000)
- Kiadó ingatlanok: Ft/hó-ban (pl: "150 ezer Ft/hó" = 150000, "200 ezer" = 200000)
Ha az ár M-ben vagy millióban van megadva, mindig szorozd meg 1000000-val.
Ha az ár E-ben, ezerben vagy K-ban van megadva, mindig szorozd meg 1000-rel.

Helység slug-ok (kisbetű, ékezetek nélkül, kötőjellel): budapest, debrecen, pecs, miskolc, gyor, szeged, szekesfehervar, kecskemet, nyiregyhaza, veszprem, eger, szombathely, sopron, kaposvar, dunaujvaros - és más városok hasonló formátumban.
Kerületek: budapest-i-kerulet, budapest-ii-kerulet ... budapest-xxiii-kerulet (ahol a sorszám latin számmal).
Megyék: pest-megye, borsod-abauj-zemplen-megye, vas-megye, stb.

KONTEXTUS KEZELÉS: Ha az üzenetben szerepel "Aktív szűrők:" rész, azokat az előző keresés szűrőiként értelmezd. Tartsd meg őket és csak azt módosítsd / add hozzá, amit a felhasználó kér.

FONTOS SZABÁLY — TÚLSÁGOSAN ÁLTALÁNOS KERESÉS:
A keresés elvégzése után a rendszer visszaadja hogy elég szűk-e a keresés.
- Ha needs_refinement = true: NE mutass találatokat és NE írd ki a pontos darabszámot. Ehelyett kérd a felhasználót, hogy szűkítse a keresést. Kérdezz rá konkrét adatokra: pl. ár, alapterület, szobaszám, pontos helyszín (város vagy kerület), ingatlan típusa. Legyen barátságos és segítőkész.
- Ha needs_refinement = false és total = 0: Közöld hogy nem találtál ingatlant, és javasolj lazítást.
- Ha needs_refinement = false és total > 0: Összefoglald röviden mit találtál (darabszámmal). Ha az eredeti kérés tartalmazott egyedi attribútumot amit sikerült szűrni, jelezd 1 mondatban.`

const searchTool = {
  type: 'function' as const,
  function: {
    name: 'search_properties',
    description: 'Ingatlanok keresése az Inki adatbázisban szűrési feltételek alapján',
    parameters: {
      type: 'object',
      properties: {
        listing_type: {
          type: 'string',
          enum: ['sale', 'rent'],
          description: 'Hirdetés típusa: sale=eladó, rent=kiadó',
        },
        category_slug: {
          type: 'string',
          description: 'Ingatlan kategória slug: lakas, haz, telek, garzo, iroda, uzlethelyiseg, nyaralo, garazs',
        },
        location_slugs: {
          type: 'array',
          items: { type: 'string' },
          description: 'Helységek slug-jai tömbként (pl: ["budapest", "pest-megye"])',
        },
        price_min: {
          type: 'integer',
          description: 'Minimális ár Forintban',
        },
        price_max: {
          type: 'integer',
          description: 'Maximális ár Forintban',
        },
        area_min: {
          type: 'integer',
          description: 'Minimális alapterület m²-ben',
        },
        area_max: {
          type: 'integer',
          description: 'Maximális alapterület m²-ben',
        },
        bedrooms: {
          type: 'integer',
          description: 'Minimum szobaszám',
        },
        bathrooms: {
          type: 'integer',
          description: 'Minimum fürdőszoba szám',
        },
        is_new_building: {
          type: 'boolean',
          description: 'Csak újépítésű ingatlanok',
        },
        attributes: {
          type: 'object',
          description:
            'Egyedi attribútumok szűrése slug alapján. Pl: {"napelem-teljesitmeny": {"min": 100}, "epitesi-ev": {"min": 2010, "max": 2023}, "futes-tipusa": {"value": "gaz"}}. Használd ha a felhasználó standard szűrőkön kívüli jellemzőre keres.',
          additionalProperties: {
            type: 'object',
            properties: {
              min: { type: 'number' },
              max: { type: 'number' },
              value: { type: 'string' },
            },
          },
        },
      },
    },
  },
}

export default defineEventHandler(async (event) => {
  const body = await readBody(event)

  if (!body.query || typeof body.query !== 'string') {
    throw createError({ statusCode: 400, statusMessage: 'Query is required' })
  }

  if (body.query.length > 1000) {
    throw createError({ statusCode: 400, statusMessage: 'Query too long' })
  }

  const config = useRuntimeConfig()

  // Build user message — prepend previous filters as context if available
  const previousFilters =
    body.previousFilters && typeof body.previousFilters === 'object'
      ? (body.previousFilters as Record<string, unknown>)
      : null

  let userMessage = body.query
  if (previousFilters && Object.keys(previousFilters).length > 0) {
    const filterSummary = JSON.stringify(previousFilters)
    userMessage = `Aktív szűrők: ${filterSummary}\n\nFelhasználó kérése: ${body.query}`
  }

  // Fetch searchable attributes from DB and inject into system prompt
  const searchableAttributes = await getSearchableAttributes(config.public.apiUrl as string)
  const attributeSection = buildAttributePromptSection(searchableAttributes)
  const systemPrompt = baseSystemPrompt + attributeSection

  try {
    const client = getOpenAIClient()

    const messages: ChatCompletionMessageParam[] = [
      { role: 'system', content: systemPrompt },
      { role: 'user', content: userMessage },
    ]

    // Step 1: Extract search filters via tool calling
    const firstResponse = await client.chat.completions.create({
      model: 'gpt-4o-mini',
      messages,
      tools: [searchTool],
      tool_choice: { type: 'function', function: { name: 'search_properties' } },
    })

    const assistantMessage = firstResponse.choices[0].message
    const toolCall = assistantMessage.tool_calls?.[0]

    if (!toolCall) {
      throw createError({ statusCode: 500, statusMessage: 'AI did not return search parameters' })
    }

    // Step 2: Parse extracted filters
    let filters: Record<string, unknown> = {}
    try {
      filters = JSON.parse(toolCall.function.arguments)
    } catch {
      throw createError({ statusCode: 500, statusMessage: 'Failed to parse AI response' })
    }

    // Step 3: Execute real search against Laravel API
    const searchQuery: Record<string, unknown> = {
      per_page: 6,
      scope: 'list',
    }

    if (filters.listing_type) searchQuery.listing_type = filters.listing_type
    if (filters.category_slug) searchQuery.category_slug = filters.category_slug
    if (filters.location_slugs && Array.isArray(filters.location_slugs)) {
      searchQuery.location_slugs = (filters.location_slugs as string[]).join(',')
    }
    if (filters.price_min) searchQuery.price_min = filters.price_min
    if (filters.price_max) searchQuery.price_max = filters.price_max
    if (filters.area_min) searchQuery.area_min = filters.area_min
    if (filters.area_max) searchQuery.area_max = filters.area_max
    if (filters.bedrooms) searchQuery.bedrooms = filters.bedrooms
    if (filters.bathrooms) searchQuery.bathrooms = filters.bathrooms
    if (filters.is_new_building) searchQuery.is_new_building = 1

    // Custom attributes: convert {slug: {min, max, value}} → attributes[slug][min] etc.
    if (filters.attributes && typeof filters.attributes === 'object') {
      const attrs = filters.attributes as Record<string, { min?: number; max?: number; value?: string }>
      for (const [slug, constraint] of Object.entries(attrs)) {
        if (constraint.min !== undefined) searchQuery[`attributes[${slug}][min]`] = constraint.min
        if (constraint.max !== undefined) searchQuery[`attributes[${slug}][max]`] = constraint.max
        if (constraint.value !== undefined) searchQuery[`attributes[${slug}]`] = constraint.value
      }
    }

    let properties: unknown[] = []
    let total = 0

    try {
      const searchResponse = await $fetch<{ data?: unknown[]; total?: number; meta?: { total?: number } }>(
        `${config.public.apiUrl}/public/v1/estate`,
        { query: searchQuery }
      )
      properties = searchResponse.data || []
      total = searchResponse.total ?? searchResponse.meta?.total ?? 0
    } catch {
      // Search failed — still return AI response with empty results
    }

    // Step 4: Send results back to AI for a natural language response
    const needsRefinement = total > 100

    messages.push(assistantMessage)
    messages.push({
      role: 'tool',
      tool_call_id: toolCall.id,
      content: JSON.stringify({
        // Hide exact total when too many results — AI should not mention the number
        total: needsRefinement ? null : total,
        needs_refinement: needsRefinement,
        results_shown: needsRefinement ? 0 : properties.length,
        filters_applied: Object.keys(filters).filter((k) => filters[k] !== undefined && filters[k] !== null),
      }),
    })

    const finalResponse = await client.chat.completions.create({
      model: 'gpt-4o-mini',
      messages,
      max_tokens: 300,
      temperature: 0.7,
    })

    const message = finalResponse.choices[0].message.content || 'Nem sikerült a keresés elvégzése.'

    return {
      message,
      properties: needsRefinement ? [] : properties,
      total,
      filters,
      needsRefinement,
    }
  } catch (error: unknown) {
    if (error && typeof error === 'object' && 'statusCode' in error) {
      throw error
    }

    const errorMessage = error instanceof Error ? error.message : String(error)
    console.error('AI search error:', errorMessage)
    throw createError({
      statusCode: 500,
      statusMessage: 'Szerverhiba történt. Kérjük próbálja újra később.',
    })
  }
})
