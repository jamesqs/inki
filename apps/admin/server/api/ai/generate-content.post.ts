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
  const body = await readBody(event)
  const { prompt, mode } = body

  if (!prompt) {
    throw createError({
      statusCode: 400,
      statusMessage: 'Prompt is required',
    })
  }

  try {
    let systemPrompt = ''
    const userPrompt = prompt

    switch (mode) {
      case 'full':
        systemPrompt = `You are a professional blog writer. Create a complete blog post with:
1. An engaging title
2. A compelling excerpt (2-3 sentences)
3. Well-structured, informative content with clear sections

Format your response as JSON with: title, excerpt, content`
        break

      case 'outline':
        systemPrompt = `You are a content strategist. Create a detailed blog post outline with:
1. Main sections/headings
2. Key points under each section
3. Suggested content flow

Format your response as JSON with: outline (as formatted text)`
        break

      case 'summary':
        systemPrompt = `You are a content marketer. Create:
1. An SEO-optimized title
2. A compelling excerpt/meta description

Format your response as JSON with: title, excerpt`
        break

      case 'ideas':
        systemPrompt = `You are a creative content consultant. Generate:
1. 5-7 content ideas related to the topic
2. Different angles to approach the subject
3. Interesting hooks or questions

Format your response as JSON with: ideas (as formatted text)`
        break

      default:
        systemPrompt = `You are a professional blog writer. Create a complete blog post based on the user's request.
Format your response as JSON with: title, excerpt, content`
    }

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
      max_tokens: 2000,
    })

    const response = completion.choices[0]?.message?.content

    if (!response) {
      return createError({
        statusCode: 500,
        statusMessage: 'Failed to generate content',
      })
    }

    // Helper function to format nested content
    const formatNestedContent = (content: unknown): string => {
      if (typeof content === 'string') return content

      if (typeof content === 'object' && content !== null) {
        let formatted = ''

        for (const [key, value] of Object.entries(content)) {
          if (typeof value === 'object' && value !== null) {
            const section = value as { header?: string; title?: string; text?: string }

            // Add header if exists
            if (section.header) {
              formatted += `\n## ${section.header}\n\n`
            } else if (section.title) {
              formatted += `\n## ${section.title}\n\n`
            }

            // Add text content
            if (section.text) {
              formatted += `${section.text}\n\n`
            }
          } else if (typeof value === 'string' && key !== 'title' && key !== 'excerpt') {
            formatted += `${value}\n\n`
          }
        }

        return formatted.trim()
      }

      return String(content)
    }

    try {
      // Try to parse as JSON first
      const jsonResponse = JSON.parse(response)

      // Format the content if it's nested
      if (jsonResponse.content && typeof jsonResponse.content === 'object') {
        jsonResponse.content = formatNestedContent(jsonResponse.content)
      }

      return jsonResponse
    } catch {
      // If not valid JSON, return as plain content
      return {
        content: response,
        title: mode === 'summary' ? response : undefined,
        excerpt: mode === 'summary' ? response : undefined,
        outline: mode === 'outline' ? response : undefined,
        ideas: mode === 'ideas' ? response : undefined,
      }
    }
  } catch (error) {
    console.error('AI generation error:', error)
    const err = error as { statusCode?: number; message?: string }

    if (err.statusCode) {
      throw error
    }

    throw createError({
      statusCode: 500,
      statusMessage: err.message || 'Failed to generate content',
    })
  }
})
