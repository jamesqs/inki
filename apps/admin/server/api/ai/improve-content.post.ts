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
  const { content, title } = body

  if (!content) {
    throw createError({
      statusCode: 400,
      statusMessage: 'Content is required',
    })
  }

  try {
    const systemPrompt = `You are a professional editor and content improvement specialist. Your task is to improve the given blog post content by:

1. Enhancing readability and flow
2. Improving sentence structure and clarity
3. Adding engaging transitions
4. Ensuring consistent tone and style
5. Making the content more compelling and informative
6. Fixing any grammar or spelling issues
7. Adding relevant subheadings if needed

Keep the same general structure and main points, but make it more polished and engaging. Return only the improved content without any additional commentary.`

    const userPrompt = `Please improve this blog post content:

Title: ${title || 'Untitled'}

Content:
${content}`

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
      temperature: 0.5,
      max_tokens: 2500,
    })

    const improvedContent = completion.choices[0]?.message?.content

    if (!improvedContent) {
      return createError({
        statusCode: 500,
        statusMessage: 'Failed to improve content',
      })
    }

    return {
      content: improvedContent.trim(),
    }
  } catch (error) {
    console.error('Content improvement error:', error)
    const err = error as { statusCode?: number; message?: string }

    if (err.statusCode) {
      throw error
    }

    throw createError({
      statusCode: 500,
      statusMessage: err.message || 'Failed to improve content',
    })
  }
})
