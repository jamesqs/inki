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
    const form = await readMultipartFormData(event)

    if (!form || form.length === 0) {
      throw createError({
        statusCode: 400,
        statusMessage: 'No audio file provided',
      })
    }

    // Find the audio file in the form data
    const audioFile = form.find((field) => field.name === 'audio')

    if (!audioFile || !audioFile.data) {
      throw createError({
        statusCode: 400,
        statusMessage: 'Audio file is required',
      })
    }

    // Create a File object for OpenAI using the Web API File constructor
    const file = new File([audioFile.data], audioFile.filename || 'audio.webm', {
      type: audioFile.type || 'audio/webm',
    })

    // Transcribe using Whisper API
    const transcription = await getOpenAIClient().audio.transcriptions.create({
      file: file,
      model: 'whisper-1',
      language: 'hu', // Hungarian language
    })

    if (!transcription.text) {
      throw createError({
        statusCode: 500,
        statusMessage: 'Failed to transcribe audio',
      })
    }

    return {
      text: transcription.text,
      success: true,
    }
  } catch (error: unknown) {
    if (error && typeof error === 'object' && 'statusCode' in error) {
      throw error
    }

    const message = error instanceof Error ? error.message : String(error)
    console.error('Audio transcription error:', message)
    throw createError({
      statusCode: 500,
      statusMessage: 'Szerverhiba történt. Kérjük próbálja újra később.',
    })
  }
})
