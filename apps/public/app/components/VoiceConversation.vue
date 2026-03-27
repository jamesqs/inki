<template>
  <div class="fixed inset-0 bg-gradient-to-br from-purple-600 via-indigo-600 to-blue-600 overflow-hidden">
    <!-- Mobile App Container -->
    <div class="h-full flex flex-col">
      <!-- Header Bar -->
      <div class="bg-white/10 backdrop-blur-md px-6 py-4 flex items-center justify-between border-b border-white/20">
        <div class="flex items-center space-x-3">
          <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
            <HomeIcon class="w-6 h-6 text-white" />
          </div>
          <div>
            <h3 class="text-white font-bold text-lg">AI Asszisztens</h3>
            <p class="text-white/70 text-xs">Ingatlan értékesítés</p>
          </div>
        </div>
        <div v-if="conversationStarted" class="text-white/90 text-sm font-medium">
          {{ currentQuestionIndex + 1 }} / {{ questions.length }}
        </div>
      </div>

      <!-- Browser Support Check -->
      <div
        v-if="!isSupported"
        class="absolute top-20 left-4 right-4 bg-red-500 text-white rounded-lg p-4 shadow-lg z-50"
      >
        <div class="flex items-center">
          <ExclamationTriangleIcon class="w-5 h-5 mr-2" />
          <span class="text-sm">Böngésző nem támogatott</span>
        </div>
      </div>

      <!-- Main Content Area -->
      <div class="flex-1 flex flex-col items-center justify-center p-6 relative">
        <!-- Circular Progress with Avatar -->
        <div class="relative mb-8">
          <!-- Countdown Circle SVG -->
          <svg v-if="isListening && !isSpeaking" class="w-64 h-64 transform -rotate-90">
            <circle cx="128" cy="128" r="120" stroke="rgba(255,255,255,0.2)" stroke-width="8" fill="none" />
            <circle
              cx="128"
              cy="128"
              r="120"
              :stroke="countdown > 0 ? '#10b981' : 'rgba(255,255,255,0.4)'"
              stroke-width="8"
              fill="none"
              :stroke-dasharray="753.98"
              :stroke-dashoffset="753.98 * (1 - countdownProgress)"
              class="transition-all duration-100"
              stroke-linecap="round"
            />
          </svg>

          <!-- AI Avatar Circle -->
          <div :class="['absolute inset-0 flex items-center justify-center']">
            <div
              :class="[
                'w-48 h-48 rounded-full flex items-center justify-center transition-all duration-500 relative',
                isSpeaking ? 'bg-gradient-to-br from-purple-400 to-pink-400 scale-105' : 'bg-white/20 backdrop-blur-xl',
                isListening ? 'ring-8 ring-green-400/50 animate-pulse' : '',
              ]"
            >
              <SpeakerWaveIcon v-if="isSpeaking" class="w-24 h-24 text-white" />
              <MicrophoneIcon v-else-if="isListening" class="w-24 h-24 text-white" />
              <ChatBubbleLeftRightIcon v-else class="w-24 h-24 text-white" />

              <!-- Countdown Number -->
              <div
                v-if="isListening && countdown > 0 && countdown <= 3"
                class="absolute inset-0 flex items-center justify-center"
              >
                <span class="text-6xl font-bold text-white animate-bounce">{{ countdown }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Question Display -->
        <div class="text-center mb-6 px-4">
          <div v-if="!conversationStarted" class="space-y-4">
            <h2 class="text-white text-2xl font-bold">Készen állsz?</h2>
            <p class="text-white/80 text-lg">Beszélgessünk az ingatlanodról</p>
          </div>

          <div v-else-if="isSpeaking" class="bg-white/10 backdrop-blur-xl rounded-2xl p-6 border border-white/20">
            <p class="text-white text-xl font-medium leading-relaxed">
              {{ currentQuestion }}
            </p>
          </div>

          <div v-else-if="isListening" class="space-y-3">
            <p class="text-white/90 text-lg font-medium">
              {{ interimTranscript || 'Hallgatom...' }}
            </p>
            <p v-if="countdown > 3" class="text-white/60 text-sm">Beszélj bátran...</p>
            <p v-else-if="countdown > 0" class="text-green-300 text-lg font-bold animate-pulse">
              Befejezem {{ countdown }} másodperc múlva...
            </p>
          </div>

          <div v-else-if="processingAnswer" class="space-y-3">
            <div class="flex items-center justify-center space-x-2">
              <div class="w-3 h-3 bg-white rounded-full animate-bounce" style="animation-delay: 0ms" />
              <div class="w-3 h-3 bg-white rounded-full animate-bounce" style="animation-delay: 150ms" />
              <div class="w-3 h-3 bg-white rounded-full animate-bounce" style="animation-delay: 300ms" />
            </div>
            <p class="text-white text-lg">Feldolgozom...</p>
          </div>

          <div
            v-else-if="isFinished"
            class="bg-green-500/20 backdrop-blur-xl rounded-2xl p-6 border border-green-400/30"
          >
            <CheckCircleIcon class="w-16 h-16 text-green-300 mx-auto mb-3" />
            <p class="text-white text-xl font-bold">Kész!</p>
            <p class="text-white/80 mt-2">Az űrlap kitöltve</p>
          </div>
        </div>

        <!-- User Answer Display -->
        <div
          v-if="currentUserAnswer && !isListening"
          class="bg-white/10 backdrop-blur-xl rounded-2xl px-6 py-4 border border-white/20 max-w-md"
        >
          <p class="text-white/70 text-sm mb-1">Te mondtad:</p>
          <p class="text-white text-lg font-medium">"{{ currentUserAnswer }}"</p>
        </div>
      </div>

      <!-- Progress Bar -->
      <div v-if="conversationStarted" class="px-6 py-3 bg-white/5 backdrop-blur-md">
        <div class="w-full bg-white/20 rounded-full h-2">
          <div
            class="bg-gradient-to-r from-green-400 to-blue-400 h-2 rounded-full transition-all duration-500"
            :style="{ width: progressPercentage + '%' }"
          />
        </div>
      </div>

      <!-- Bottom Action Buttons -->
      <div
        class="px-6 py-4 bg-white/5 backdrop-blur-md border-t border-white/10 flex items-center justify-center space-x-3"
      >
        <button
          v-if="!conversationStarted"
          :disabled="!isSupported"
          class="bg-white text-purple-600 hover:bg-gray-100 font-bold px-8 py-4 rounded-2xl shadow-lg transition-colors disabled:opacity-50 inline-flex items-center"
          @click="startConversation"
        >
          <PlayIcon class="h-5 w-5 mr-2" />
          Kezdés
        </button>

        <button
          v-if="conversationStarted && !isFinished"
          :disabled="isSpeaking || isListening"
          class="text-white/80 hover:text-white hover:bg-white/10 px-4 py-2 transition-colors inline-flex items-center disabled:opacity-50"
          @click="skipQuestion"
        >
          <ForwardIcon class="h-5 w-5 mr-2" />
          Kihagyás
        </button>

        <button
          v-if="conversationStarted && !isFinished"
          class="text-red-300 hover:text-red-200 hover:bg-red-500/20 px-4 py-2 transition-colors inline-flex items-center"
          @click="stopConversation"
        >
          <StopIcon class="h-5 w-5 mr-2" />
          Leállítás
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { useApi } from '~/composables/useApi'
import {
  HomeIcon,
  MicrophoneIcon,
  SpeakerWaveIcon,
  ChatBubbleLeftRightIcon,
  ExclamationTriangleIcon,
  CheckCircleIcon,
  PlayIcon,
  ForwardIcon,
  StopIcon,
} from '@heroicons/vue/24/outline'

interface ConversationQuestion {
  id: string
  text: string
  field: string | null
  skipAnswer?: boolean
  trigger?: string
  attributeId?: number
  attributeType?: string
  attributeName?: string
  attribute?: CategoryAttribute
}

interface ConversationHistoryEntry {
  question: string
  answer: string | null
  field: string | null
}

interface CategoryItem {
  id: number
  name: string
  slug: string
}

interface CategoryAttribute {
  id: number
  name: string
  type: string
  options?: Array<string | { label?: string; name?: string }>
}

const emit = defineEmits<{
  (
    e: 'conversationComplete',
    data: {
      raw: Record<string, string>
      formatted: { location: string; type: string; categoryId: number; attributes: Record<string, string> }
      category: CategoryItem | null
      history: ConversationHistoryEntry[]
    }
  ): void
}>()

// API composable
const { fetchCategories, fetchCategoryAttributes } = useApi()

// Browser support
const isSupported = ref(false)
const isSpeaking = ref(false)
const isListening = ref(false)
const processingAnswer = ref(false)
const conversationStarted = ref(false)
const isFinished = ref(false)

// State
const currentQuestionIndex = ref(0)
const currentQuestion = ref('')
const currentUserAnswer = ref('')
const interimTranscript = ref('')
const lastError = ref('')
const statusMessage = ref('Várakozás...')
const conversationHistory = ref<ConversationHistoryEntry[]>([])
const collectedData = ref<Record<string, string>>({})

// Countdown timer
const countdown = ref(0)
const countdownMax = ref(10)
let countdownInterval: ReturnType<typeof setInterval> | null = null
const _silenceTimer = null

// Categories and attributes
const categories = ref<CategoryItem[]>([])
const selectedCategory = ref<CategoryItem | null>(null)
const categoryAttributes = ref<CategoryAttribute[]>([])
const loadingAttributes = ref(false)

// Speech synthesis
let speechSynthesis: SpeechSynthesis | null = null
let speechRecognition: SpeechRecognition | null = null
let currentUtterance: SpeechSynthesisUtterance | null = null
let currentAudio: HTMLAudioElement | null = null

// Base questions that always get asked
const baseQuestions = [
  {
    id: 'greeting',
    text: 'Szia! Segítek eladni az ingatlanodat. Felteszek néhány kérdést az ingatlan kapcsán, amire szeretném, ha válaszolnál.',
    field: null,
    skipAnswer: true,
  },
  {
    id: 'location',
    text: 'Hol található az ingatlan? Mondd el a várost vagy kerületet.',
    field: 'location',
  },
  {
    id: 'type',
    text: 'Milyen típusú ingatlant szeretnél eladni? Lakás, ház, telek, vagy más?',
    field: 'type',
    trigger: 'loadCategoryAttributes', // Special trigger to load attributes
  },
]

// Dynamic questions - will be populated after category selection
const questions = ref<ConversationQuestion[]>([...baseQuestions])

// Progress
const progressPercentage = computed(() => {
  return ((currentQuestionIndex.value + 1) / questions.value.length) * 100
})

// Countdown progress for circular timer
const countdownProgress = computed(() => {
  return countdown.value / countdownMax.value
})

// Initialize speech APIs and load categories
onMounted(async () => {
  // Check for speech synthesis
  if ('speechSynthesis' in window) {
    speechSynthesis = window.speechSynthesis
  }

  // Check for speech recognition
  if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition
    speechRecognition = new SpeechRecognition()
    speechRecognition.lang = 'hu-HU'
    speechRecognition.continuous = false
    speechRecognition.interimResults = true // Enable interim results for live display
    speechRecognition.maxAlternatives = 1

    speechRecognition.onresult = handleSpeechResult
    speechRecognition.onerror = handleSpeechError
    speechRecognition.onend = handleSpeechEnd
    speechRecognition.onstart = () => {
      lastError.value = ''
      interimTranscript.value = ''
    }
  }

  // Request microphone permission upfront
  try {
    await navigator.mediaDevices.getUserMedia({ audio: true })
  } catch {
    statusMessage.value = 'Mikrofon hozzáférés szükséges'
  }

  // Load categories
  try {
    categories.value = await fetchCategories()
  } catch {
    // Failed to load categories
  }

  isSupported.value = !!speechSynthesis && !!speechRecognition
})

onBeforeUnmount(() => {
  stopConversation()
})

// Speech synthesis functions - Using OpenAI TTS for better quality
const speak = async (text: string): Promise<void> => {
  try {
    // Stop any currently playing audio
    if (currentAudio) {
      currentAudio.pause()
      currentAudio = null
    }

    isSpeaking.value = true
    currentQuestion.value = text

    // Call our API to get AI-generated speech
    const response = await $fetch('/api/voice/speak', {
      method: 'POST',
      body: { text },
    })

    if (response.success && response.audio) {
      // Convert base64 to audio and play
      const audioBlob = base64ToBlob(response.audio, 'audio/mpeg')
      const audioUrl = URL.createObjectURL(audioBlob)

      currentAudio = new Audio(audioUrl)

      return new Promise((resolve, reject) => {
        currentAudio.onended = () => {
          isSpeaking.value = false
          URL.revokeObjectURL(audioUrl)
          resolve()
        }

        currentAudio.onerror = (error) => {
          isSpeaking.value = false
          URL.revokeObjectURL(audioUrl)
          reject(error)
        }

        currentAudio.play().catch(reject)
      })
    } else {
      throw new Error('Failed to generate speech')
    }
  } catch {
    isSpeaking.value = false

    // Fallback to browser speech if AI fails
    return speakFallback(text)
  }
}

// Fallback to browser speech synthesis
const speakFallback = (text: string): Promise<void> => {
  return new Promise((resolve, reject) => {
    if (!speechSynthesis) {
      reject(new Error('Speech synthesis not supported'))
      return
    }

    speechSynthesis.cancel()

    currentUtterance = new SpeechSynthesisUtterance(text)
    currentUtterance.lang = 'hu-HU'
    currentUtterance.rate = 0.9
    currentUtterance.pitch = 1

    currentUtterance.onstart = () => {
      isSpeaking.value = true
      currentQuestion.value = text
    }

    currentUtterance.onend = () => {
      isSpeaking.value = false
      resolve()
    }

    currentUtterance.onerror = (error) => {
      isSpeaking.value = false
      reject(error)
    }

    speechSynthesis.speak(currentUtterance)
  })
}

// Helper to convert base64 to blob
const base64ToBlob = (base64: string, mimeType: string): Blob => {
  const byteCharacters = atob(base64)
  const byteNumbers = new Array(byteCharacters.length)

  for (let i = 0; i < byteCharacters.length; i++) {
    byteNumbers[i] = byteCharacters.charCodeAt(i)
  }

  const byteArray = new Uint8Array(byteNumbers)
  return new Blob([byteArray], { type: mimeType })
}

// Speech recognition handlers
const handleSpeechResult = (event: SpeechRecognitionEvent) => {
  // Get all results
  let interimText = ''
  let finalText = ''

  for (let i = 0; i < event.results.length; i++) {
    const result = event.results[i]
    const transcript = result[0].transcript

    if (result.isFinal) {
      finalText += transcript
    } else {
      interimText += transcript
    }
  }

  // Update UI in real-time
  if (interimText) {
    interimTranscript.value = interimText
    // Reset countdown when user is speaking
    resetCountdown()
    startCountdown()
  }

  if (finalText) {
    currentUserAnswer.value = finalText
    interimTranscript.value = ''
  }
}

// Countdown functions
const startCountdown = () => {
  stopCountdown()
  countdown.value = countdownMax.value

  countdownInterval = setInterval(() => {
    countdown.value--

    if (countdown.value <= 0) {
      stopCountdown()
      // Auto-finish when countdown reaches 0
      if (isListening.value && speechRecognition) {
        speechRecognition.stop()
      }
    }
  }, 1000)
}

const stopCountdown = () => {
  if (countdownInterval) {
    clearInterval(countdownInterval)
    countdownInterval = null
  }
}

const resetCountdown = () => {
  countdown.value = countdownMax.value
}

const handleSpeechError = (event: SpeechRecognitionErrorEvent) => {
  lastError.value = `${event.error} - ${new Date().toLocaleTimeString()}`
  isListening.value = false

  if (event.error === 'no-speech') {
    statusMessage.value = 'Nem hallottam semmit, próbáld újra.'
    // Auto-restart listening after no-speech error
    setTimeout(() => {
      if (!currentUserAnswer.value && conversationStarted.value) {
        startListening()
      }
    }, 1500)
  } else if (event.error === 'audio-capture') {
    statusMessage.value = 'Mikrofon hiba. Ellenőrizd a beállításokat.'
  } else if (event.error === 'not-allowed') {
    statusMessage.value = 'Mikrofon hozzáférés megtagadva.'
  } else if (event.error === 'aborted') {
    statusMessage.value = 'Felismerés megszakítva.'
  } else {
    statusMessage.value = 'Nem értettem, próbáld újra.'
  }
}

const handleSpeechEnd = () => {
  isListening.value = false
  stopCountdown() // Stop the countdown timer

  // If we have interim text but no final text, use the interim as final
  if (!currentUserAnswer.value && interimTranscript.value && interimTranscript.value.trim().length > 0) {
    currentUserAnswer.value = interimTranscript.value
    interimTranscript.value = ''
  }

  if (currentUserAnswer.value && currentUserAnswer.value.trim().length > 0) {
    processAnswer()
  } else {
    // Don't auto-retry immediately, give user a chance to speak again
    statusMessage.value = 'Nem hallottam választ. Kattints a "Kihagyás" gombra vagy válaszolj újra.'
  }
}

// Conversation flow
const startConversation = async () => {
  // Force microphone permission request before starting
  try {
    await navigator.mediaDevices.getUserMedia({ audio: true })
  } catch {
    statusMessage.value = 'Kérlek engedélyezd a mikrofon használatát!'
    alert(
      'A hangfelismeréshez engedélyezned kell a mikrofon használatát. Kattints az "Engedélyezés" gombra a böngésző címsorában!'
    )
    return // Don't start conversation without mic permission
  }

  conversationStarted.value = true
  currentQuestionIndex.value = 0
  conversationHistory.value = []
  collectedData.value = {}
  isFinished.value = false

  await askQuestion()
}

const askQuestion = async () => {
  const question = questions.value[currentQuestionIndex.value]

  try {
    // AI speaks the question
    await speak(question.text)

    // If this question needs an answer, start listening
    if (!question.skipAnswer) {
      statusMessage.value = 'Várom a válaszod...'
      await new Promise((resolve) => setTimeout(resolve, 500))
      startListening()
    } else {
      // Auto-advance for greeting/completion
      await new Promise((resolve) => setTimeout(resolve, 1500))
      moveToNextQuestion()
    }
  } catch {
    statusMessage.value = 'Hiba történt'
  }
}

const startListening = () => {
  if (!speechRecognition) {
    return
  }

  // Clear previous answers
  currentUserAnswer.value = ''
  interimTranscript.value = ''
  isListening.value = true

  // Start countdown timer
  startCountdown()

  try {
    speechRecognition.start()
  } catch (error) {
    isListening.value = false
    lastError.value = error.message
    stopCountdown()

    // If already started, stop and restart
    if (error.message && error.message.includes('already started')) {
      speechRecognition.stop()
      setTimeout(() => {
        try {
          speechRecognition.start()
          isListening.value = true
          startCountdown()
        } catch {
          // Failed to restart speech recognition
        }
      }, 100)
    }
  }
}

const processAnswer = async () => {
  const question = questions.value[currentQuestionIndex.value]

  processingAnswer.value = true
  statusMessage.value = 'Feldolgozom a válaszod...'

  // Store the answer
  if (question.field) {
    collectedData.value[question.field] = currentUserAnswer.value
  }

  // Add to history
  conversationHistory.value.push({
    question: question.text,
    answer: currentUserAnswer.value,
    field: question.field,
  })

  // Check if this question has a trigger action
  if (question.trigger === 'loadCategoryAttributes') {
    await handleCategorySelection(currentUserAnswer.value)
  }

  // Reduced processing time for faster flow
  await new Promise((resolve) => setTimeout(resolve, 300))

  processingAnswer.value = false

  // Move to next question
  moveToNextQuestion()
}

// Handle category selection and load dynamic attributes
const handleCategorySelection = async (typeAnswer: string) => {
  // Match the answer to a category
  const lowerAnswer = typeAnswer.toLowerCase()
  const matchedCategory = categories.value.find((cat) => {
    const name = cat.name.toLowerCase()
    return lowerAnswer.includes(name) || lowerAnswer.includes(cat.slug) || name.includes(lowerAnswer)
  })

  if (matchedCategory) {
    selectedCategory.value = matchedCategory
    collectedData.value.categoryId = matchedCategory.id

    // Load attributes for this category
    loadingAttributes.value = true
    try {
      categoryAttributes.value = await fetchCategoryAttributes(matchedCategory.id)

      // Build dynamic questions from attributes
      buildDynamicQuestions()
    } catch {
      // Failed to load attributes
    } finally {
      loadingAttributes.value = false
    }
  }
}

// Build dynamic questions from category attributes
const buildDynamicQuestions = () => {
  const dynamicQuestions = []

  categoryAttributes.value.forEach((attr) => {
    const question = generateQuestionFromAttribute(attr)
    if (question) {
      dynamicQuestions.push(question)
    }
  })

  // Add completion question at the end
  dynamicQuestions.push({
    id: 'completion',
    text: 'Köszönöm! Minden információt megkaptam. Most kitöltöm az űrlapot.',
    field: null,
    skipAnswer: true,
  })

  // Insert dynamic questions after the base questions
  questions.value = [...baseQuestions, ...dynamicQuestions]
}

// Generate a question from an attribute
const generateQuestionFromAttribute = (attr: CategoryAttribute): ConversationQuestion => {
  const questionTemplates = {
    number: `Hány ${attr.name.toLowerCase()}?`,
    text: `Mi a ${attr.name.toLowerCase()}?`,
    select: `Mi a ${attr.name.toLowerCase()}? ${getOptionsText(attr)}`,
    boolean: `Van ${attr.name.toLowerCase()}? Válaszolj igennel vagy nemmel.`,
    textarea: `Mondj néhány szót a ${attr.name.toLowerCase()}-ról.`,
    range: `Mi a ${attr.name.toLowerCase()} tartománya? Minimum és maximum értékek.`,
  }

  const questionText =
    questionTemplates[attr.type as keyof typeof questionTemplates] || `Mi a ${attr.name.toLowerCase()}?`

  return {
    id: `attr_${attr.id}`,
    text: questionText,
    field: `attribute_${attr.id}`,
    attributeId: attr.id,
    attributeType: attr.type,
    attributeName: attr.name,
    attribute: attr,
  }
}

// Get options text for select questions
const getOptionsText = (attr: CategoryAttribute): string => {
  if (!attr.options || !Array.isArray(attr.options)) return ''

  const optionLabels = attr.options
    .slice(0, 3)
    .map((opt) => (typeof opt === 'string' ? opt : opt.label || opt.name))
    .join(', ')

  return `Például: ${optionLabels}${attr.options.length > 3 ? ', vagy más' : ''}.`
}

const moveToNextQuestion = async () => {
  currentUserAnswer.value = ''
  currentQuestionIndex.value++

  if (currentQuestionIndex.value >= questions.value.length) {
    finishConversation()
  } else {
    // Reduced delay for faster flow
    await new Promise((resolve) => setTimeout(resolve, 400))
    await askQuestion()
  }
}

const skipQuestion = () => {
  const question = questions.value[currentQuestionIndex.value]

  // Add to history as skipped
  conversationHistory.value.push({
    question: question.text,
    answer: null,
    field: question.field,
  })

  currentUserAnswer.value = ''
  moveToNextQuestion()
}

const stopConversation = () => {
  if (speechSynthesis) {
    speechSynthesis.cancel()
  }
  if (speechRecognition) {
    speechRecognition.stop()
  }
  if (currentAudio) {
    currentAudio.pause()
    currentAudio = null
  }

  isSpeaking.value = false
  isListening.value = false
  processingAnswer.value = false
  conversationStarted.value = false
  currentQuestion.value = ''
  statusMessage.value = 'Beszélgetés leállítva'
}

const finishConversation = async () => {
  isFinished.value = true
  statusMessage.value = 'Befejezve!'

  // Format the data properly for the form
  const formattedData = {
    location: collectedData.value.location,
    type: collectedData.value.type,
    categoryId: collectedData.value.categoryId,
    attributes: {},
  }

  // Extract attribute values
  Object.keys(collectedData.value).forEach((key) => {
    if (key.startsWith('attribute_')) {
      const attributeId = key.replace('attribute_', '')
      formattedData.attributes[attributeId] = collectedData.value[key]
    }
  })

  // Emit the collected data
  emit('conversationComplete', {
    raw: collectedData.value,
    formatted: formattedData,
    category: selectedCategory.value,
    history: conversationHistory.value,
  })
}
</script>
