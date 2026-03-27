interface FormField {
  id: string | number
  name: string
  type?: string
}

export default defineEventHandler(async (event) => {
  await requireAuth(event)

  try {
    const { transcript, categoryAttributes, categoryName } = await readBody(event)

    if (!transcript || !categoryAttributes) {
      throw createError({
        statusCode: 400,
        statusMessage: 'Transcript and categoryAttributes are required',
      })
    }

    // Use AI to intelligently map Hungarian voice to form fields
    const aiMappedAttributes = await mapVoiceToFormWithAI(transcript, categoryAttributes, categoryName)

    return {
      success: true,
      mappedAttributes: aiMappedAttributes,
      originalTranscript: transcript,
      categoryName,
    }
  } catch (error: unknown) {
    const message = error instanceof Error ? error.message : String(error)
    console.error('AI voice mapping error:', message)
    throw createError({
      statusCode: 500,
      statusMessage: 'Szerverhiba történt. Kérjük próbálja újra később.',
    })
  }
})

async function mapVoiceToFormWithAI(transcript: string, formFields: FormField[], _categoryName: string) {
  // Note: systemPrompt and userPrompt are prepared for future AI API integration
  // Currently using intelligentMappingLogic as a local fallback

  try {
    // Use a simple AI-like logic for now (can be replaced with real AI service)
    const mappedFields = await intelligentMappingLogic(transcript, formFields)

    return mappedFields
  } catch {
    // Fallback to intelligent local processing
    return fallbackIntelligentMapping(transcript, formFields)
  }
}

async function intelligentMappingLogic(transcript: string, formFields: FormField[]) {
  const result: Record<string | number, string | number | boolean> = {}
  const lowerTranscript = transcript.toLowerCase()

  // Create field name to ID mapping for easier lookup
  const fieldNameMap = new Map()
  formFields.forEach((field) => {
    fieldNameMap.set(field.name.toLowerCase(), field)
    // Add common alternative names
    if (field.name.includes('Alapterület')) fieldNameMap.set('méret', field)
    if (field.name.includes('Szobák')) fieldNameMap.set('szoba', field)
    if (field.name.includes('Emelet')) fieldNameMap.set('szint', field)
    if (field.name.includes('Lift')) fieldNameMap.set('felvonó', field)
  })

  // Intelligent extraction patterns
  const extractionRules: Array<{
    pattern: RegExp
    fieldNames: string[]
    extractor: (match: RegExpMatchArray) => string | number | boolean
  }> = [
    // Size patterns
    {
      pattern: /(\d+(?:[.,]\d+)?)\s*(?:m²|négyzetméter|nm)/gi,
      fieldNames: ['alapterület', 'méret', 'terület'],
      extractor: (match: RegExpMatchArray) => parseInt(match[1]),
    },

    // Room patterns
    {
      pattern: /(?:másfél|1[.,]5)\s*szob/gi,
      fieldNames: ['szobák száma', 'szoba', 'szobák'],
      extractor: () => 1.5,
    },
    {
      pattern: /(\d+)\s*szob/gi,
      fieldNames: ['szobák száma', 'szoba', 'szobák'],
      extractor: (match: RegExpMatchArray) => parseInt(match[1]),
    },

    // Floor patterns
    {
      pattern: /(első|másod|harmad|negyed|ötöd|hatod|heted|nyolcad|kilenced|tized)ik?\s*emelet/gi,
      fieldNames: ['emelet', 'szint'],
      extractor: (match: RegExpMatchArray) => {
        const ordinals: Record<string, number> = {
          első: 1,
          másod: 2,
          harmad: 3,
          negyed: 4,
          ötöd: 5,
          hatod: 6,
          heted: 7,
          nyolcad: 8,
          kilenced: 9,
          tized: 10,
        }
        return ordinals[match[1]] || 1
      },
    },
    {
      pattern: /(\d+)\.?\s*emelet/gi,
      fieldNames: ['emelet', 'szint'],
      extractor: (match: RegExpMatchArray) => parseInt(match[1]),
    },

    // Boolean features
    {
      pattern: /lift/gi,
      fieldNames: ['lift'],
      extractor: () => true,
    },
    {
      pattern: /riasztó/gi,
      fieldNames: ['riasztó', 'biztonsági rendszer', 'alarm'],
      extractor: () => true,
    },
    {
      pattern: /erkély|terasz/gi,
      fieldNames: ['erkély', 'terasz', 'balcony'],
      extractor: () => true,
    },
    {
      pattern: /klíma|légkondicionáló/gi,
      fieldNames: ['légkondicionáló', 'klíma', 'klimatizált'],
      extractor: () => true,
    },

    // Heating
    {
      pattern: /távfűtés|távfűtéses/gi,
      fieldNames: ['fűtés', 'fűtés típusa', 'heating'],
      extractor: () => 'távfűtés',
    },
    {
      pattern: /gázfűtés/gi,
      fieldNames: ['fűtés', 'fűtés típusa', 'heating'],
      extractor: () => 'gázfűtés',
    },

    // Condition
    {
      pattern: /felújított/gi,
      fieldNames: ['állapot', 'condition', 'state'],
      extractor: () => 'felújított',
    },
  ]

  // Apply extraction rules
  extractionRules.forEach((rule) => {
    const matches = [...lowerTranscript.matchAll(rule.pattern)]
    if (matches.length > 0) {
      // Find matching form field
      for (const fieldName of rule.fieldNames) {
        const field = findFieldByName(formFields, fieldName)
        if (field && !result[field.id]) {
          const value = rule.extractor(matches[0])
          result[field.id] = value
          break
        }
      }
    }
  })

  return result
}

function findFieldByName(formFields: FormField[], searchName: string): FormField | null {
  const lowerSearch = searchName.toLowerCase()

  // Exact match first
  let field = formFields.find((f) => f.name.toLowerCase() === lowerSearch)
  if (field) return field

  // Partial match
  field = formFields.find((f) => f.name.toLowerCase().includes(lowerSearch))
  if (field) return field

  // Reverse partial match
  field = formFields.find((f) => lowerSearch.includes(f.name.toLowerCase()))
  if (field) return field

  return null
}

function fallbackIntelligentMapping(transcript: string, formFields: FormField[]) {
  // Simple fallback - extract basic information
  const result: Record<string | number, string | number | boolean> = {}

  // Extract size
  const sizeMatch = transcript.match(/(\d+)\s*(?:m²|négyzetméter|nm)/i)
  if (sizeMatch) {
    const sizeField = formFields.find((f) => f.name.toLowerCase().includes('alapterület'))
    if (sizeField) {
      result[sizeField.id] = parseInt(sizeMatch[1])
    }
  }

  // Extract rooms
  const roomsMatch = transcript.match(/(?:másfél|1[.,]5)\s*szob/i) || transcript.match(/(\d+)\s*szob/i)
  if (roomsMatch) {
    const roomsField = formFields.find((f) => f.name.toLowerCase().includes('szoba'))
    if (roomsField) {
      result[roomsField.id] = roomsMatch[0].includes('másfél') ? 1.5 : parseInt(roomsMatch[1] || roomsMatch[0])
    }
  }

  return result
}
