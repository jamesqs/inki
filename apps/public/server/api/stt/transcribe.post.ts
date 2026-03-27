import { writeFile, unlink } from 'fs/promises'
import { createReadStream } from 'fs'
import { join } from 'path'
import { randomUUID } from 'crypto'
import OpenAI from 'openai'

export default defineEventHandler(async (event) => {
  await requireAuth(event)

  try {
    // Parse multipart form data
    const form = await readMultipartFormData(event)

    if (!form || form.length === 0) {
      throw createError({
        statusCode: 400,
        message: 'No audio file provided',
      })
    }

    // Find audio file in form data
    const audioFile = form.find((field) => field.name === 'audio')

    if (!audioFile || !audioFile.data) {
      throw createError({
        statusCode: 400,
        message: 'Audio file not found in form data',
      })
    }

    // Determine file extension from filename or type
    let extension = 'webm'

    if (audioFile.filename) {
      if (audioFile.filename.includes('.mp4') || audioFile.filename.includes('.m4a')) {
        extension = 'mp4'
      } else if (audioFile.filename.includes('.webm')) {
        extension = 'webm'
      } else if (audioFile.filename.includes('.wav')) {
        extension = 'wav'
      }
    } else if (audioFile.type) {
      if (audioFile.type.includes('mp4') || audioFile.type.includes('m4a')) {
        extension = 'mp4'
      } else if (audioFile.type.includes('wav')) {
        extension = 'wav'
      }
    }

    // Save temp file
    const tempFileName = `${randomUUID()}.${extension}`
    const tempFilePath = join('/tmp', tempFileName)

    await writeFile(tempFilePath, audioFile.data)

    // OpenAI API key
    const openaiApiKey = process.env.OPENAI_API_KEY

    if (!openaiApiKey) {
      throw createError({
        statusCode: 500,
        message: 'OpenAI API key not configured',
      })
    }

    // Initialize OpenAI client
    const openai = new OpenAI({
      apiKey: openaiApiKey,
    })

    // Call OpenAI Whisper API using official SDK
    // Rövid prompt csak kulcsszavakkal a jobb felismeréshez
    const transcription = await openai.audio.transcriptions.create({
      file: createReadStream(tempFilePath),
      model: 'whisper-1',
      language: 'hu',
      response_format: 'verbose_json',
      prompt: 'Ingatlan, ház, lakás, eladó, kiadó, irányítószám, cím, ár, millió forint',
    })

    // Clean up temp file
    await unlink(tempFilePath).catch(() => {
      // Failed to delete temp file, non-critical
    })

    return {
      success: true,
      text: transcription.text,
    }
  } catch (error: unknown) {
    const message = error instanceof Error ? error.message : 'Failed to transcribe audio'
    console.error('STT transcribe error:', message)
    throw createError({
      statusCode: 500,
      message: 'Szerverhiba történt. Kérjük próbálja újra később.',
    })
  }
})
