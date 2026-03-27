import { createHash } from 'crypto'
import { readFile, writeFile, mkdir } from 'fs/promises'
import { join } from 'path'
import { existsSync } from 'fs'

export default defineEventHandler(async (event) => {
  await requireAuth(event)

  try {
    // Read and parse request body
    let body
    try {
      body = await readBody(event)
    } catch {
      throw createError({
        statusCode: 400,
        message: 'Invalid request body',
      })
    }

    const { text } = body || {}

    if (!text || typeof text !== 'string') {
      throw createError({
        statusCode: 400,
        message: 'Text is required',
      })
    }

    // Nova voice (clear, natural female voice)
    const voice = 'nova'

    // Generate cache hash from text + voice
    const cacheHash = createHash('md5').update(`${text}-${voice}`).digest('hex')
    const cacheDir = join(process.cwd(), 'cache', 'tts')
    const cacheFile = join(cacheDir, `${cacheHash}.mp3`)

    // Check if cached version exists
    if (existsSync(cacheFile)) {
      const cachedAudio = await readFile(cacheFile)
      const base64Audio = cachedAudio.toString('base64')

      return {
        success: true,
        audio: base64Audio,
        mimeType: 'audio/mpeg',
        cached: true,
      }
    }

    // OpenAI API key
    const openaiApiKey = process.env.OPENAI_API_KEY

    if (!openaiApiKey) {
      throw createError({
        statusCode: 500,
        message: 'OpenAI API key not configured',
      })
    }

    // Call OpenAI TTS API
    const response = await fetch('https://api.openai.com/v1/audio/speech', {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${openaiApiKey}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        model: 'tts-1',
        voice: voice,
        input: text,
        speed: 1.0,
      }),
    })

    if (!response.ok) {
      const errorText = await response.text()
      console.error('OpenAI TTS API error:', errorText)
      throw createError({
        statusCode: 500,
        message: 'Szerverhiba történt. Kérjük próbálja újra később.',
      })
    }

    // Read audio data
    const audioBuffer = Buffer.from(await response.arrayBuffer())

    // Save to cache
    try {
      await mkdir(cacheDir, { recursive: true })
      await writeFile(cacheFile, audioBuffer)
    } catch {
      // Continue even if caching fails
    }

    // Return audio as base64
    const base64Audio = audioBuffer.toString('base64')

    return {
      success: true,
      audio: base64Audio,
      mimeType: 'audio/mpeg',
      cached: false,
    }
  } catch (error: unknown) {
    const message = error instanceof Error ? error.message : 'Failed to generate speech'
    console.error('TTS generate error:', message)
    throw createError({
      statusCode: 500,
      message: 'Szerverhiba történt. Kérjük próbálja újra később.',
    })
  }
})
