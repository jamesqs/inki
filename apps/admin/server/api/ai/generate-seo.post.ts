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
  const { title, content } = body

  if (!title || !content) {
    throw createError({
      statusCode: 400,
      statusMessage: 'Title and content are required',
    })
  }

  try {
    const systemPrompt = `You are an SEO specialist. Create optimized SEO metadata for the given blog post:

1. Meta Title: Create an SEO-optimized title (max 60 characters) that includes primary keywords and is compelling for search results
2. Meta Description: Write a compelling meta description (max 155 characters) that summarizes the content and encourages clicks

Focus on:
- Including relevant keywords naturally
- Making them compelling for human readers
- Following SEO best practices
- Staying within character limits

Format your response as JSON with: meta_title, meta_description`

    const userPrompt = `Create SEO metadata for this blog post:

Title: ${title}

Content: ${content.substring(0, 1000)}...` // Limit content to avoid token limits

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
      temperature: 0.3,
      max_tokens: 500,
    })

    const response = completion.choices[0]?.message?.content

    if (!response) {
      return createError({
        statusCode: 500,
        statusMessage: 'Failed to generate SEO metadata',
      })
    }

    // Remove markdown code fences if present (```json ... ``` or ``` ... ```)
    let cleanedResponse = response.trim()
    const jsonMatch = cleanedResponse.match(/```(?:json)?\s*([\s\S]*?)\s*```/)
    if (jsonMatch) {
      cleanedResponse = jsonMatch[1].trim()
    }

    try {
      // Try to parse as JSON
      const jsonResponse = JSON.parse(cleanedResponse)
      return {
        meta_title: jsonResponse.meta_title || title,
        meta_description: jsonResponse.meta_description || '',
      }
    } catch (parseError) {
      console.error('Failed to parse SEO response as JSON:', parseError)
      console.error('Response was:', cleanedResponse)

      return createError({
        statusCode: 500,
        statusMessage: 'Failed to parse AI response',
      })
    }
  } catch (error) {
    console.error('SEO generation error:', error)
    const err = error as { statusCode?: number; message?: string }

    if (err.statusCode) {
      throw error
    }

    throw createError({
      statusCode: 500,
      statusMessage: err.message || 'Failed to generate SEO metadata',
    })
  }
})
