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

  // Strip HTML tags for cleaner AI input
  const plainContent = content
    .replace(/<[^>]*>/g, ' ')
    .replace(/\s+/g, ' ')
    .trim()

  try {
    const systemPrompt = `You are an SEO specialist writing FAQ sections for Hungarian real estate blog posts. Generate 5-8 frequently asked questions and answers based on the blog post content.

Rules:
- Write everything in Hungarian
- Questions should be natural, what a reader would actually search for
- Answers should be concise (2-4 sentences), informative, and based on the blog content
- Include relevant keywords naturally for SEO
- Questions should cover different aspects of the topic
- Format as JSON array with objects containing "question" and "answer" fields

Response format: { "faqs": [{ "question": "...", "answer": "..." }] }`

    const userPrompt = `Generate FAQ section for this Hungarian blog post:

Title: ${title}

Content: ${plainContent.slice(0, 3000)}`

    const completion = await getOpenAIClient().chat.completions.create({
      model: 'gpt-4o-mini',
      messages: [
        { role: 'system', content: systemPrompt },
        { role: 'user', content: userPrompt },
      ],
      temperature: 0.5,
      max_tokens: 2000,
      response_format: { type: 'json_object' },
    })

    const response = completion.choices[0]?.message?.content

    if (!response) {
      throw createError({
        statusCode: 500,
        statusMessage: 'Failed to generate FAQs',
      })
    }

    let cleanedResponse = response.trim()
    const jsonMatch = cleanedResponse.match(/```(?:json)?\s*([\s\S]*?)\s*```/)
    if (jsonMatch) {
      cleanedResponse = jsonMatch[1].trim()
    }

    try {
      const jsonResponse = JSON.parse(cleanedResponse)
      return {
        faqs: jsonResponse.faqs || jsonResponse,
      }
    } catch (parseError) {
      console.error('Failed to parse FAQ response as JSON:', parseError)
      console.error('Response was:', cleanedResponse)

      throw createError({
        statusCode: 500,
        statusMessage: 'Failed to parse AI response',
      })
    }
  } catch (error) {
    console.error('FAQ generation error:', error)
    const err = error as { statusCode?: number; message?: string }

    if (err.statusCode) {
      throw error
    }

    throw createError({
      statusCode: 500,
      statusMessage: err.message || 'Failed to generate FAQs',
    })
  }
})
