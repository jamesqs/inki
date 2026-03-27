<template>
  <div class="fixed inset-0 bg-gradient-to-br from-purple-600 via-indigo-600 to-blue-600 overflow-hidden">
    <!-- Mobile App Container -->
    <div class="h-full flex flex-col">
      <!-- Header Bar -->
      <div class="bg-white/10 backdrop-blur-md px-6 py-4 flex items-center justify-between border-b border-white/20">
        <div class="flex items-center space-x-3">
          <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
            <MagnifyingGlassIcon class="w-6 h-6 text-white" />
          </div>
          <div>
            <h3 class="text-white font-bold text-lg">Ingatlan Kereső AI</h3>
            <p class="text-white/70 text-xs">Beszélgess az asszisztenssel</p>
          </div>
        </div>
        <button v-if="isConnected" class="text-white/80 hover:text-white transition-colors" @click="disconnect">
          <XMarkIcon class="w-6 h-6" />
        </button>
      </div>

      <!-- Main Content Area -->
      <div class="flex-1 flex flex-col items-center justify-center p-6 relative overflow-y-auto">
        <!-- Connection Status -->
        <div v-if="!isConnected && !isConnecting" class="text-center space-y-6">
          <div class="w-48 h-48 mx-auto rounded-full bg-white/20 backdrop-blur-xl flex items-center justify-center">
            <MicrophoneIcon class="w-24 h-24 text-white" />
          </div>
          <div>
            <h2 class="text-white text-2xl font-bold mb-2">Készen állsz?</h2>
            <p class="text-white/80 text-lg mb-6">Beszélj az AI asszisztenssel ingatlanokról</p>
            <button
              :disabled="!canConnect"
              class="bg-white text-purple-600 hover:bg-gray-100 font-bold px-8 py-4 rounded-2xl shadow-lg transition-colors disabled:opacity-50 inline-flex items-center"
              @click="connect"
            >
              <PlayIcon class="h-5 w-5 mr-2" />
              Kezdés
            </button>
          </div>
        </div>

        <!-- Connecting State -->
        <div v-else-if="isConnecting" class="text-center space-y-4">
          <div
            class="w-48 h-48 mx-auto rounded-full bg-white/20 backdrop-blur-xl flex items-center justify-center animate-pulse"
          >
            <ArrowPathIcon class="w-24 h-24 text-white animate-spin" />
          </div>
          <p class="text-white text-xl">Csatlakozás...</p>
        </div>

        <!-- Connected State -->
        <div v-else-if="isConnected" class="w-full max-w-2xl space-y-6">
          <!-- AI Avatar with Status -->
          <div class="flex items-center justify-center">
            <div
              :class="[
                'w-48 h-48 rounded-full flex items-center justify-center transition-all duration-500 relative',
                isSpeaking ? 'bg-gradient-to-br from-purple-400 to-pink-400 scale-105' : 'bg-white/20 backdrop-blur-xl',
                isAgentSpeaking ? 'ring-8 ring-purple-400/50 animate-pulse' : '',
                isUserSpeaking ? 'ring-8 ring-green-400/50 animate-pulse' : '',
              ]"
            >
              <SpeakerWaveIcon v-if="isAgentSpeaking" class="w-24 h-24 text-white" />
              <MicrophoneIcon v-else-if="isUserSpeaking" class="w-24 h-24 text-white" />
              <ChatBubbleLeftRightIcon v-else class="w-24 h-24 text-white" />
            </div>
          </div>

          <!-- Status Message -->
          <div class="text-center">
            <p class="text-white text-lg font-medium">
              {{ statusMessage }}
            </p>
          </div>

          <!-- Conversation Transcript -->
          <div v-if="transcript.length > 0" class="space-y-3 max-h-64 overflow-y-auto">
            <div
              v-for="(message, index) in transcript"
              :key="index"
              :class="[
                'p-4 rounded-2xl',
                message.role === 'user'
                  ? 'bg-green-500/20 border border-green-400/30 ml-8'
                  : 'bg-white/10 border border-white/20 mr-8',
              ]"
            >
              <p class="text-white/70 text-xs mb-1">{{ message.role === 'user' ? 'Te' : 'AI' }}</p>
              <p class="text-white">{{ message.text }}</p>
            </div>
          </div>

          <!-- Property Results -->
          <div
            v-if="searchResults && searchResults.properties && searchResults.properties.length > 0"
            class="space-y-3"
          >
            <h3 class="text-white font-bold text-xl">Találatok:</h3>
            <div class="grid gap-3">
              <div
                v-for="property in searchResults.properties"
                :key="property.id"
                class="bg-white/10 backdrop-blur-xl rounded-xl p-4 border border-white/20 hover:bg-white/20 transition-colors cursor-pointer"
                @click="openProperty(property)"
              >
                <div class="flex gap-3">
                  <img
                    v-if="property.image"
                    :src="property.image"
                    :alt="property.title"
                    class="w-20 h-20 rounded-lg object-cover"
                  />
                  <div class="flex-1">
                    <h4 class="text-white font-semibold text-sm mb-1">{{ property.title }}</h4>
                    <p class="text-white/70 text-xs mb-1">{{ property.location }}</p>
                    <div class="flex items-center justify-between">
                      <span class="text-white font-bold">{{ formatPrice(property.price) }} Ft</span>
                      <span class="text-white/60 text-xs">{{ property.area }} m²</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Error Message -->
        <div v-if="error" class="absolute top-4 left-4 right-4 bg-red-500/90 text-white rounded-lg p-4 shadow-lg">
          <div class="flex items-center">
            <ExclamationTriangleIcon class="w-5 h-5 mr-2" />
            <span class="text-sm">{{ error }}</span>
          </div>
        </div>
      </div>

      <!-- Bottom Controls -->
      <div
        v-if="isConnected"
        class="px-6 py-4 bg-white/5 backdrop-blur-md border-t border-white/10 flex items-center justify-center space-x-3"
      >
        <button
          :class="[
            'px-4 py-2 rounded-xl transition-colors',
            isMuted ? 'bg-red-500/20 text-red-300' : 'text-white/80 hover:bg-white/10',
          ]"
          @click="toggleMute"
        >
          <MicrophoneIcon v-if="!isMuted" class="h-5 w-5" />
          <span v-else class="text-sm">Némítva</span>
        </button>

        <button
          class="text-red-300 hover:text-red-200 hover:bg-red-500/20 px-4 py-2 rounded-xl transition-colors inline-flex items-center"
          @click="disconnect"
        >
          <StopIcon class="h-5 w-5 mr-2" />
          Leállítás
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onBeforeUnmount } from 'vue'
import { Conversation } from '@elevenlabs/client'
import {
  MagnifyingGlassIcon,
  MicrophoneIcon,
  SpeakerWaveIcon,
  ChatBubbleLeftRightIcon,
  ExclamationTriangleIcon,
  PlayIcon,
  StopIcon,
  XMarkIcon,
  ArrowPathIcon,
} from '@heroicons/vue/24/outline'

const config = useRuntimeConfig()

// State
const conversation = ref<Conversation | null>(null)
const isConnected = ref(false)
const isConnecting = ref(false)
const isMuted = ref(false)
const isAgentSpeaking = ref(false)
const isUserSpeaking = ref(false)
const error = ref('')
const statusMessage = ref('Kattints a "Kezdés" gombra')
const transcript = ref<Array<{ role: string; text: string }>>([])
interface SearchResultProperty {
  id: number
  slug?: string
  title: string
  location: string
  price: number
  area: number
  image?: string
}

interface SearchResults {
  properties: SearchResultProperty[]
}

const searchResults = ref<SearchResults | null>(null)

const isSpeaking = computed(() => isAgentSpeaking.value || isUserSpeaking.value)
const canConnect = computed(() => !!config.public.elevenLabsApiKey)

// ElevenLabs Agent ID - store in your .env as NUXT_PUBLIC_ELEVENLABS_AGENT_ID
const agentId = config.public.elevenLabsAgentId || 'your-agent-id-here'

// Connect to ElevenLabs Conversational AI
const connect = async () => {
  try {
    isConnecting.value = true
    error.value = ''

    // Request microphone permission
    await navigator.mediaDevices.getUserMedia({ audio: true })

    // Create conversation instance
    conversation.value = await Conversation.startSession({
      agentId: agentId,
      // Override the tool with our custom endpoint
      onConnect: () => {
        isConnected.value = true
        isConnecting.value = false
        statusMessage.value = 'Csatlakozva - Beszélj bátran!'
      },
      onDisconnect: () => {
        isConnected.value = false
        statusMessage.value = 'Kapcsolat bontva'
      },
      onMessage: (message) => {
        handleMessage(message)
      },
      onError: (error) => {
        handleError(error)
      },
    })

    // Set up event listeners
    if (conversation.value) {
      // User speaking detection
      conversation.value.on('user_speaking_started', () => {
        isUserSpeaking.value = true
        statusMessage.value = 'Hallgatlak...'
      })

      conversation.value.on('user_speaking_ended', () => {
        isUserSpeaking.value = false
        statusMessage.value = 'Feldolgozom...'
      })

      // Agent speaking detection
      conversation.value.on('agent_speaking_started', () => {
        isAgentSpeaking.value = true
        statusMessage.value = 'AI beszél...'
      })

      conversation.value.on('agent_speaking_ended', () => {
        isAgentSpeaking.value = false
        statusMessage.value = 'Várom a válaszod...'
      })

      // Tool call handling - intercept property search
      conversation.value.on('tool_call', async (toolCall) => {
        if (toolCall.tool_name === 'search_properties') {
          // Call our backend to perform the search
          try {
            const result = await $fetch('/api/voice/elevenlabs-search-properties', {
              method: 'POST',
              body: toolCall.parameters,
            })

            if (result.success) {
              searchResults.value = result.data

              // Return the natural language response to ElevenLabs
              return {
                output: result.response,
                success: true,
              }
            }
          } catch {
            return {
              output: 'Sajnos hiba történt a keresés során. Kérlek próbáld újra!',
              success: false,
            }
          }
        }
      })
    }
  } catch (err: unknown) {
    error.value = err instanceof Error ? err.message : 'Nem sikerült csatlakozni'
    isConnecting.value = false
  }
}

// Disconnect from conversation
const disconnect = async () => {
  if (conversation.value) {
    await conversation.value.endSession()
    conversation.value = null
  }
  isConnected.value = false
  isConnecting.value = false
  transcript.value = []
  searchResults.value = null
  statusMessage.value = 'Kapcsolat bontva'
}

// Toggle mute
const toggleMute = () => {
  if (conversation.value) {
    isMuted.value = !isMuted.value
    conversation.value.setMuted(isMuted.value)
  }
}

// Handle messages
const handleMessage = (message: { type: string; role: string; text: string }) => {
  if (message.type === 'transcript') {
    transcript.value.push({
      role: message.role,
      text: message.text,
    })
  }
}

// Handle errors
const handleError = (err: unknown) => {
  error.value = err instanceof Error ? err.message : 'Hiba történt'
  setTimeout(() => {
    error.value = ''
  }, 5000)
}

// Open property detail page
const openProperty = (property: SearchResultProperty) => {
  // Navigate to property detail page
  navigateTo(`/ingatlan/${property.slug}`)
}

// Format price
const formatPrice = (price: number) => {
  return new Intl.NumberFormat('hu-HU').format(price)
}

// Cleanup on unmount
onBeforeUnmount(() => {
  disconnect()
})
</script>
