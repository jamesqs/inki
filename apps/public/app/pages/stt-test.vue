<template>
  <div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-4xl mx-auto">
      <h1 class="text-3xl font-bold mb-8">STT Comparison: Whisper vs Deepgram</h1>

      <!-- Recording Controls -->
      <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Rögzítés</h2>

        <div class="flex gap-4 items-center">
          <button
            v-if="!isRecording"
            class="px-6 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 font-semibold"
            @click="startRecording"
          >
            🎤 Rögzítés indítása
          </button>

          <button
            v-else
            class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 font-semibold"
            @click="stopRecording"
          >
            ⏹️ Rögzítés leállítása
          </button>

          <div v-if="isRecording" class="flex items-center gap-2 text-red-500">
            <div class="w-3 h-3 bg-red-500 rounded-full animate-pulse" />
            <span>Rögzítés folyamatban...</span>
          </div>

          <div v-if="recordingDuration > 0" class="text-gray-600">{{ recordingDuration.toFixed(1) }}s</div>
        </div>

        <p class="text-sm text-gray-500 mt-4">
          Mondj valamit magyarul (pl. "Eladni szeretném a családi házat", "hét hat kettő hét", stb.)
        </p>
      </div>

      <!-- Processing Status -->
      <div v-if="isProcessing" class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-8">
        <div class="flex items-center gap-3">
          <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-500" />
          <span class="text-blue-700">Feldolgozás folyamatban...</span>
        </div>
      </div>

      <!-- Results Comparison -->
      <div v-if="results.whisper || results.deepgram" class="grid md:grid-cols-2 gap-6">
        <!-- Whisper Results -->
        <div class="bg-white rounded-lg shadow-lg p-6">
          <div class="flex items-center gap-2 mb-4">
            <h3 class="text-xl font-semibold">Whisper API</h3>
            <span v-if="results.whisper" class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">
              {{ results.whisperTime }}ms
            </span>
          </div>

          <div v-if="results.whisper" class="space-y-3">
            <div class="bg-gray-50 p-4 rounded-lg">
              <p class="text-sm text-gray-500 mb-1">Transcription:</p>
              <p class="text-lg font-medium">{{ results.whisper }}</p>
            </div>
          </div>

          <div v-else-if="errors.whisper" class="bg-red-50 border border-red-200 p-4 rounded-lg">
            <p class="text-red-600 text-sm">{{ errors.whisper }}</p>
          </div>

          <div v-else class="text-gray-400 text-center py-8">Várakozás eredményre...</div>
        </div>

        <!-- Deepgram Results -->
        <div class="bg-white rounded-lg shadow-lg p-6">
          <div class="flex items-center gap-2 mb-4">
            <h3 class="text-xl font-semibold">Deepgram</h3>
            <span v-if="results.deepgram" class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">
              {{ results.deepgramTime }}ms
            </span>
          </div>

          <div v-if="results.deepgram" class="space-y-3">
            <div class="bg-gray-50 p-4 rounded-lg">
              <p class="text-sm text-gray-500 mb-1">Transcription:</p>
              <p class="text-lg font-medium">{{ results.deepgram }}</p>
            </div>

            <div v-if="results.confidence" class="flex items-center gap-2">
              <span class="text-sm text-gray-500">Confidence:</span>
              <div class="flex-1 bg-gray-200 rounded-full h-2">
                <div
                  class="bg-green-500 h-2 rounded-full transition-all"
                  :style="{ width: `${results.confidence * 100}%` }"
                />
              </div>
              <span class="text-sm font-medium">{{ (results.confidence * 100).toFixed(1) }}%</span>
            </div>
          </div>

          <div v-else-if="errors.deepgram" class="bg-red-50 border border-red-200 p-4 rounded-lg">
            <p class="text-red-600 text-sm">{{ errors.deepgram }}</p>
          </div>

          <div v-else class="text-gray-400 text-center py-8">Várakozás eredményre...</div>
        </div>
      </div>

      <!-- History -->
      <div v-if="history.length > 0" class="mt-8 bg-white rounded-lg shadow-lg p-6">
        <h3 class="text-xl font-semibold mb-4">Korábbi tesztek</h3>
        <div class="space-y-2">
          <div v-for="(item, index) in history" :key="index" class="border-l-4 border-gray-300 pl-4 py-2">
            <div class="grid md:grid-cols-2 gap-4 text-sm">
              <div>
                <span class="text-gray-500">Whisper:</span>
                <span class="ml-2">{{ item.whisper || 'N/A' }}</span>
              </div>
              <div>
                <span class="text-gray-500">Deepgram:</span>
                <span class="ml-2">{{ item.deepgram || 'N/A' }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

// Recording state
const isRecording = ref(false)
const isProcessing = ref(false)
const recordingDuration = ref(0)

// Web Audio API
let audioContext: AudioContext | null = null
let mediaStreamSource: MediaStreamAudioSourceNode | null = null
let processorNode: ScriptProcessorNode | null = null
let recordedBuffers: Float32Array[] = []
let recordingSampleRate = 0
let currentStream: MediaStream | null = null
let recordingStartTime = 0
let durationInterval: ReturnType<typeof setInterval> | null = null

// Results
const results = ref<{
  whisper: string | null
  deepgram: string | null
  confidence: number | null
  whisperTime: number | null
  deepgramTime: number | null
}>({
  whisper: null,
  deepgram: null,
  confidence: null,
  whisperTime: null,
  deepgramTime: null,
})

const errors = ref<{
  whisper: string | null
  deepgram: string | null
}>({
  whisper: null,
  deepgram: null,
})

const history = ref<Array<{ whisper: string | null; deepgram: string | null }>>([])

// Start recording
const startRecording = async () => {
  try {
    recordedBuffers = []
    isRecording.value = true
    recordingDuration.value = 0
    results.value = {
      whisper: null,
      deepgram: null,
      confidence: null,
      whisperTime: null,
      deepgramTime: null,
    }
    errors.value = {
      whisper: null,
      deepgram: null,
    }

    const stream = await navigator.mediaDevices.getUserMedia({
      audio: {
        echoCancellation: true,
        noiseSuppression: true,
        autoGainControl: true,
        channelCount: 1,
        sampleRate: 48000,
      },
    })

    currentStream = stream

    // Set up Web Audio API
    audioContext = new (
      window.AudioContext || (window as unknown as Record<string, typeof AudioContext>).webkitAudioContext
    )()
    recordingSampleRate = audioContext.sampleRate

    mediaStreamSource = audioContext.createMediaStreamSource(stream)
    processorNode = audioContext.createScriptProcessor(4096, 1, 1)

    processorNode.onaudioprocess = (e) => {
      if (!isRecording.value) return
      const inputData = e.inputBuffer.getChannelData(0)
      const buffer = new Float32Array(inputData.length)
      buffer.set(inputData)
      recordedBuffers.push(buffer)
    }

    mediaStreamSource.connect(processorNode)
    processorNode.connect(audioContext.destination)

    // Update duration
    recordingStartTime = Date.now()
    durationInterval = setInterval(() => {
      if (isRecording.value) {
        recordingDuration.value = (Date.now() - recordingStartTime) / 1000
      }
    }, 100)
  } catch {
    isRecording.value = false
  }
}

// Stop recording and process
const stopRecording = async () => {
  if (!isRecording.value) return

  isRecording.value = false
  clearInterval(durationInterval)

  // Cleanup Web Audio API
  if (processorNode) {
    processorNode.disconnect()
    processorNode = null
  }

  if (mediaStreamSource) {
    mediaStreamSource.disconnect()
    mediaStreamSource = null
  }

  if (audioContext) {
    await audioContext.close()
    audioContext = null
  }

  if (currentStream) {
    currentStream.getTracks().forEach((track) => track.stop())
    currentStream = null
  }

  if (recordedBuffers.length === 0) {
    return
  }

  // Convert to WAV
  const audioBlob = bufferToWav(recordedBuffers, recordingSampleRate)

  // Process with both APIs in parallel
  isProcessing.value = true

  await Promise.all([processWhisper(audioBlob), processDeepgram(audioBlob)])

  isProcessing.value = false

  // Add to history
  history.value.unshift({
    whisper: results.value.whisper,
    deepgram: results.value.deepgram,
  })
}

// Process with Whisper
const processWhisper = async (audioBlob: Blob) => {
  const startTime = Date.now()

  try {
    const formData = new FormData()
    formData.append('audio', audioBlob, 'recording.wav')

    const response = await fetch('/api/stt/transcribe', {
      method: 'POST',
      body: formData,
    })

    const result = await response.json()

    if (result.success && result.text) {
      results.value.whisper = result.text
      results.value.whisperTime = Date.now() - startTime
    } else {
      throw new Error(result.message || 'Unknown error')
    }
  } catch (error: unknown) {
    errors.value.whisper = error instanceof Error ? error.message : 'Unknown error'
  }
}

// Process with Deepgram
const processDeepgram = async (audioBlob: Blob) => {
  const startTime = Date.now()

  try {
    const formData = new FormData()
    formData.append('audio', audioBlob, 'recording.wav')

    const response = await fetch('/api/stt/transcribe-deepgram', {
      method: 'POST',
      body: formData,
    })

    const result = await response.json()

    if (result.success && result.text) {
      results.value.deepgram = result.text
      results.value.deepgramTime = Date.now() - startTime
      results.value.confidence = result.confidence
    } else {
      throw new Error(result.message || 'Unknown error')
    }
  } catch (error: unknown) {
    errors.value.deepgram = error instanceof Error ? error.message : 'Unknown error'
  }
}

// Convert Float32Array buffers to WAV blob
const bufferToWav = (buffers: Float32Array[], sampleRate: number): Blob => {
  const totalLength = buffers.reduce((acc, buffer) => acc + buffer.length, 0)
  const merged = new Float32Array(totalLength)
  let offset = 0
  for (const buffer of buffers) {
    merged.set(buffer, offset)
    offset += buffer.length
  }

  const int16Data = new Int16Array(merged.length)
  for (let i = 0; i < merged.length; i++) {
    const sample = Math.max(-1, Math.min(1, merged[i]))
    int16Data[i] = sample < 0 ? sample * 0x8000 : sample * 0x7fff
  }

  const wavBuffer = new ArrayBuffer(44 + int16Data.length * 2)
  const view = new DataView(wavBuffer)

  const writeString = (offset: number, string: string) => {
    for (let i = 0; i < string.length; i++) {
      view.setUint8(offset + i, string.charCodeAt(i))
    }
  }

  writeString(0, 'RIFF')
  view.setUint32(4, 36 + int16Data.length * 2, true)
  writeString(8, 'WAVE')
  writeString(12, 'fmt ')
  view.setUint32(16, 16, true)
  view.setUint16(20, 1, true)
  view.setUint16(22, 1, true)
  view.setUint32(24, sampleRate, true)
  view.setUint32(28, sampleRate * 2, true)
  view.setUint16(32, 2, true)
  view.setUint16(34, 16, true)
  writeString(36, 'data')
  view.setUint32(40, int16Data.length * 2, true)

  const dataView = new Int16Array(wavBuffer, 44)
  dataView.set(int16Data)

  return new Blob([wavBuffer], { type: 'audio/wav' })
}
</script>
