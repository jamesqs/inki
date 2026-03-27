import { createClient } from '@deepgram/sdk'
import { readMultipartFormData } from 'h3'
import { writeFile, unlink, readFile } from 'fs/promises'
import { join } from 'path'
import { randomUUID } from 'crypto'

export default defineEventHandler(async (event) => {
  await requireAuth(event)

  try {
    // Parse multipart form data
    const formData = await readMultipartFormData(event)

    if (!formData || formData.length === 0) {
      return {
        success: false,
        message: 'No audio file provided',
      }
    }

    // Find the audio file in form data
    const audioFile = formData.find((item) => item.name === 'audio')

    if (!audioFile || !audioFile.data) {
      return {
        success: false,
        message: 'Audio file not found in request',
      }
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

    // Deepgram API key
    const deepgramApiKey = '1704dacfc68a09f0e46b86dd4a4518cf98f69fbf'

    if (!deepgramApiKey) {
      throw new Error('Deepgram API key not configured')
    }

    // Initialize Deepgram client
    const deepgram = createClient(deepgramApiKey)

    // Read the audio file
    const audioBuffer = await readFile(tempFilePath)

    // Call Deepgram API
    // Hungarian language support with enhanced model
    const { result, error } = await deepgram.listen.prerecorded.transcribeFile(audioBuffer, {
      model: 'nova-2', // Latest and most accurate model
      language: 'hu', // Hungarian language
      smart_format: true, // Automatic formatting (punctuation, etc.)
      punctuate: true,
      diarize: false, // We only have one speaker
      utterances: false,
      keywords: [
        'eladni:3',
        'kiadni:3',
        'lakás:3',
        'ház:3',
        'családi ház:3',
        'ikerház:3',
        'sorház:3',
        'tégla lakás:3',
        'panel lakás:3',
        'irányítószám:3',
        'millió forint:3',
        'ezer forint:3',
      ].join(','),
    })

    // Clean up temp file
    await unlink(tempFilePath)

    if (error) {
      console.error('Deepgram API error:', error.message)
      return {
        success: false,
        message: 'Szerverhiba történt. Kérjük próbálja újra később.',
      }
    }

    const transcript = result?.results?.channels?.[0]?.alternatives?.[0]?.transcript || ''

    return {
      success: true,
      text: transcript,
      confidence: result?.results?.channels?.[0]?.alternatives?.[0]?.confidence || 0,
      metadata: {
        duration: result?.metadata?.duration,
        model: 'nova-2',
      },
    }
  } catch (error: unknown) {
    const message = error instanceof Error ? error.message : 'Unknown error occurred'
    console.error('Deepgram transcribe error:', message)
    return {
      success: false,
      message: 'Szerverhiba történt. Kérjük próbálja újra később.',
      error: true,
    }
  }
})
