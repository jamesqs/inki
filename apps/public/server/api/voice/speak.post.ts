export default defineEventHandler(async (event) => {
  await requireAuth(event)

  const { text } = await readBody(event)

  if (!text) {
    throw createError({
      statusCode: 400,
      message: 'Text is required',
    })
  }

  const config = useRuntimeConfig()
  const openaiKey = config.public.openAIKey || process.env.OPENAI_API_KEY

  if (!openaiKey) {
    throw createError({
      statusCode: 500,
      message: 'OpenAI API key not configured',
    })
  }

  try {
    // Call OpenAI TTS API
    const response = await fetch('https://api.openai.com/v1/audio/speech', {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${openaiKey}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        model: 'tts-1',
        voice: 'nova', // nova, alloy, echo, fable, onyx, shimmer
        input: text,
        speed: 1.0,
      }),
    })

    if (!response.ok) {
      console.error('OpenAI TTS error:', response.statusText)
      throw new Error('TTS generation failed')
    }

    // Get the audio buffer
    const audioBuffer = await response.arrayBuffer()

    // Return the audio as base64
    const base64Audio = Buffer.from(audioBuffer).toString('base64')

    return {
      success: true,
      audio: base64Audio,
      format: 'mp3',
    }
  } catch {
    throw createError({
      statusCode: 500,
      message: 'Failed to generate speech',
    })
  }
})
