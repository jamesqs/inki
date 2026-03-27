<template>
  <!-- Start Button (when not in chat) -->
  <div
    v-if="!showModal"
    class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4"
  >
    <div class="text-center">
      <h1 class="text-4xl font-bold text-gray-900 mb-8">AI Voice Assistant</h1>

      <button
        class="bg-primary hover:bg-blue-600 text-white font-bold py-4 px-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105"
        @click="startChat"
      >
        🎤 Start
      </button>
    </div>
  </div>

  <!-- Full Screen Chat Interface -->
  <div v-if="showModal" class="fixed inset-0 bg-black/30 backdrop-blur-sm z-50 flex flex-col">
    <!-- Close button (top right) -->
    <button
      class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 backdrop-blur-sm flex items-center justify-center text-white transition-colors z-10"
      @click="closeModal"
    >
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>

    <!-- Chat Messages Area -->
    <div class="flex-1 overflow-y-auto px-4 pt-20 pb-6 space-y-4">
      <div
        v-for="(message, index) in messages"
        :key="index"
        :class="['flex', message.role === 'assistant' ? 'justify-start' : 'justify-end']"
      >
        <div
          :class="[
            'max-w-[85%] md:max-w-[70%] rounded-2xl px-5 py-3 shadow-sm',
            message.role === 'assistant' ? 'bg-white text-gray-900' : 'bg-blue-600 text-white',
          ]"
        >
          <p class="text-base">{{ message.content }}</p>
        </div>
      </div>

      <!-- Speaking Indicator -->
      <div v-if="isSpeaking" class="flex justify-start">
        <div class="bg-white rounded-2xl px-5 py-4 shadow-sm flex items-center gap-3">
          <div class="flex gap-1">
            <div class="w-2 h-2 bg-blue-600 rounded-full animate-bounce" style="animation-delay: 0ms" />
            <div class="w-2 h-2 bg-blue-600 rounded-full animate-bounce" style="animation-delay: 150ms" />
            <div class="w-2 h-2 bg-blue-600 rounded-full animate-bounce" style="animation-delay: 300ms" />
          </div>
          <span class="text-sm text-gray-600">Beszélek...</span>
        </div>
      </div>
    </div>

    <!-- Bottom Control Area -->
    <div class="px-6 py-8">
      <!-- Status Message -->
      <div v-if="status" class="text-center mb-4">
        <div class="flex items-center justify-center gap-3">
          <div v-if="isListening && !useWhisper" class="relative">
            <div class="w-3 h-3 bg-red-500 rounded-full animate-pulse" />
            <div class="absolute inset-0 w-3 h-3 bg-red-400 rounded-full animate-ping opacity-75" />
          </div>
          <span class="text-sm text-gray-600 font-medium">{{ status }}</span>
        </div>
      </div>

      <!-- Large Red Microphone Button (centered) -->
      <div v-if="useWhisper && !isSpeaking && !isProcessing" class="flex flex-col items-center gap-4">
        <button
          :class="[
            'relative w-24 h-24 rounded-full font-bold text-white transition-all duration-200 select-none touch-none flex items-center justify-center',
            isListening ? 'bg-red-600 scale-110 shadow-2xl' : 'bg-red-500 hover:bg-red-600 shadow-xl',
          ]"
          @touchstart.prevent="startWhisperRecording"
          @touchend.prevent="stopWhisperRecording"
          @touchcancel.prevent="stopWhisperRecording"
        >
          <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20">
            <path
              fill-rule="evenodd"
              d="M7 4a3 3 0 016 0v4a3 3 0 11-6 0V4zm4 10.93A7.001 7.001 0 0017 8a1 1 0 10-2 0A5 5 0 015 8a1 1 0 00-2 0 7.001 7.001 0 006 6.93V17H6a1 1 0 100 2h8a1 1 0 100-2h-3v-2.07z"
              clip-rule="evenodd"
            />
          </svg>

          <!-- Recording animation -->
          <div v-if="isListening" class="absolute inset-0 rounded-full bg-red-400 animate-ping opacity-75" />
        </button>
        <p class="text-sm text-gray-600 font-medium">
          {{ isListening ? '🎤 Rögzítés...' : 'Nyomd meg és tartsd a beszéd alatt' }}
        </p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

// State
const showModal = ref(false)
const messages = ref<Array<{ role: 'user' | 'assistant'; content: string }>>([])
const isSpeaking = ref(false)
const isListening = ref(false)
const status = ref('')

// Conversation state
const conversationState = ref<{
  listingType?: 'sale' | 'rent'
  propertyType?: 'house' | 'apartment'
  subcategory?: number
  zipCode?: string
  location?: { id: number; name: string; slug: string } | null
  address?: string
  price?: number
  generatedTitle?: string
}>({})

// Subcategories data
interface SubcategoryItem {
  id: number
  name: string
  slug: string
}

const _subcategories = ref<SubcategoryItem[]>([])
const houseSubcategories = ref<SubcategoryItem[]>([])
const apartmentSubcategories = ref<SubcategoryItem[]>([])

// Magyar számok szövegből számjegyekké konvertálása
const parseHungarianNumber = (text: string): string | null => {
  const lowerText = text.toLowerCase()

  // Szám szótár
  const numbers: { [key: string]: number } = {
    nulla: 0,
    egy: 1,
    kettő: 2,
    kettó: 2,
    ketto: 2,
    köttő: 2,
    kötto: 2,
    három: 3,
    négy: 4,
    negy: 4,
    öt: 5,
    ot: 5,
    hat: 6,
    hát: 6,
    hét: 7,
    het: 7,
    hit: 7,
    nyolc: 8,
    kilenc: 9,
    tíz: 10,
    tiz: 10,
    tizenegy: 11,
    tizenkettő: 12,
    tizenketto: 12,
    tizenhárom: 13,
    tizenharom: 13,
    tizennégy: 14,
    tizennegy: 14,
    tizenöt: 15,
    tizenot: 15,
    tizenhat: 16,
    tizenhét: 17,
    tizenhet: 17,
    tizennyolc: 18,
    tizenkilenc: 19,
    húsz: 20,
    husz: 20,
    huszonegy: 21,
    huszonkettő: 22,
    huszonketto: 22,
    huszonhárom: 23,
    huszonharom: 23,
    huszonnégy: 24,
    huszonnegy: 24,
    huszonöt: 25,
    huszonot: 25,
    huszonhat: 26,
    huszonhét: 27,
    huszonhet: 27,
    huszonnyolc: 28,
    huszonkilenc: 29,
    harminc: 30,
    negyven: 40,
    ötven: 50,
    otven: 50,
    hatvan: 60,
    hetven: 70,
    nyolcvan: 80,
    kilencven: 90,
    száz: 100,
    szaz: 100,
    ezer: 1000,
  }

  // Összetett számok kezelése (pl. "hetven kilenc" -> 79)
  // Szavakra bontás
  const words = lowerText
    .split(/\s+/)
    .map((w) => w.trim())
    .filter((w) => w.length > 0)

  if (words.length >= 2) {
    // Először nézzük meg hogy van-e 4 db 1-jegyű szám (irányítószám eset)
    const digitWords: number[] = []

    for (const word of words) {
      const cleanWord = word.replace(/[.,!?;:]/g, '')
      const num = numbers[cleanWord]
      if (num !== undefined) {
        digitWords.push(num)
      }
    }

    // Ha van pontosan 4 db 1-jegyű szám (0-9), akkor irányítószám -> konkatenálás
    if (digitWords.length === 4 && digitWords.every((n) => n >= 0 && n <= 9)) {
      const zipCode = digitWords.join('')
      return zipCode
    }

    // Különben próbáljuk meg összetett számként értelmezni (összeadás)
    // pl. "hetven kilenc" = 70 + 9 = 79
    const total = digitWords.reduce((sum, n) => sum + n, 0)

    if (total > 0) {
      return total.toString()
    }
  }

  // Próbáljuk egy szóként
  const singleWord = lowerText.replace(/\s+/g, '').replace(/[.,!?;:]/g, '')
  if (numbers[singleWord] !== undefined) {
    return numbers[singleWord].toString()
  }

  // Próbáljuk meg direkt konvertálni ha már számjegyek vannak
  // Kezeljük a kötőjeles formátumot is (pl. "56-27")
  let digitOnly = text.replace(/\D/g, '')
  if (digitOnly.length === 4) {
    return digitOnly
  }

  // Kötőjeles formátum kezelése (pl. "5-6-2-7" vagy "56-27")
  const withDashes = text.match(/[\d-]+/g)
  if (withDashes && withDashes.length > 0) {
    digitOnly = withDashes.join('').replace(/-/g, '')
    if (digitOnly.length === 4) {
      return digitOnly
    }
  }

  // SPECIÁLIS: Irányítószám - vesszővel elválasztott számok (pl. "hét, hat, kettő, hét")
  // Próbáljuk meg szavanként konvertálni
  const zipWords = text
    .toLowerCase()
    .split(/[\s,]+/)
    .filter((w) => w.length > 0)
  const convertedDigits: string[] = []

  for (let word of zipWords) {
    // Távolítsuk el az írásjeleket (pont, vessző, kérdőjel, stb.)
    word = word.replace(/[.,!?;:]/g, '')

    // Megnézzük hogy a szó egy szám-e
    if (/^\d$/.test(word)) {
      convertedDigits.push(word)
    } else if (numbers[word] && numbers[word].length === 1) {
      // Csak egy számjegyű számokat (0-9) fogadunk el irányítószámnál
      convertedDigits.push(numbers[word])
    }

    // Ha már 4 számjegyünk van, kész vagyunk
    if (convertedDigits.length === 4) {
      break
    }
  }

  if (convertedDigits.length === 4) {
    return convertedDigits.join('')
  }

  // Keressük a számokat a szövegben
  let result = ''
  let tempText = lowerText

  // Speciális eset: "hétezerhatszázhuszonhét" formátum
  for (const [word, digit] of Object.entries(numbers)) {
    if (tempText.includes(word)) {
      tempText = tempText.replace(word, digit + ' ')
    }
  }

  // Kigyűjtjük a számjegyeket
  const digits = tempText.match(/\d+/g)
  if (digits) {
    // Összefűzzük a számjegyeket
    result = digits.join('')

    // Ha túl hosszú, próbáljuk intelligensen kezelni
    if (result.length > 4) {
      // pl. "7 100 6 100 27" -> "7627"
      // vagy "7 1000 6 100 27" -> "7627"
      const parts = digits.map((d) => parseInt(d))
      let finalNumber = 0
      for (let i = 0; i < parts.length; i++) {
        if (parts[i] === 1000) {
          finalNumber = finalNumber * 1000 + (parts[i - 1] || 0) * 1000
        } else if (parts[i] === 100) {
          finalNumber += (parts[i - 1] || 0) * 100
        } else if (parts[i] < 100) {
          finalNumber += parts[i]
        }
      }
      result = finalNumber.toString()
    }

    if (result.length === 4) {
      return result
    }
  }

  return null
}

// Load subcategories on mount
onMounted(async () => {
  try {
    const config = useRuntimeConfig()

    // Fetch house subcategories (category_id = 19)
    const houseResponse = await $fetch<SubcategoryItem[] | { data: SubcategoryItem[] }>(
      `${config.public.apiUrl}/public/v1/category/19/subcategories`
    )
    houseSubcategories.value = Array.isArray(houseResponse) ? houseResponse : houseResponse?.data || []

    // Fetch apartment subcategories (category_id = 18)
    const apartmentResponse = await $fetch<SubcategoryItem[] | { data: SubcategoryItem[] }>(
      `${config.public.apiUrl}/public/v1/category/18/subcategories`
    )
    apartmentSubcategories.value = Array.isArray(apartmentResponse) ? apartmentResponse : apartmentResponse?.data || []
  } catch {
    // Failed to load subcategories
  }
})

// Kulcsszó ellenőrzés
const checkForKeyword = (text: string): boolean => {
  const lowerText = text.toLowerCase()

  // Első kérdés kulcsszavai: eladni vagy kiadni
  if (!conversationState.value.listingType) {
    return (
      lowerText.includes('elad') ||
      lowerText.includes('kiad') ||
      lowerText.includes('bérel') ||
      lowerText.includes('bérbe')
    )
  }

  // Második kérdés kulcsszavai: ház vagy lakás
  if (!conversationState.value.propertyType) {
    return (
      lowerText.includes('ház') ||
      lowerText.includes('haz') ||
      lowerText.includes('lakás') ||
      lowerText.includes('lakas') ||
      lowerText.includes('családi') ||
      lowerText.includes('iker') ||
      lowerText.includes('sor') ||
      lowerText.includes('tégla') ||
      lowerText.includes('panel')
    )
  }

  // Harmadik kérdés kulcsszavai: alkategória nevek
  if (!conversationState.value.subcategory) {
    const currentSubcategories =
      conversationState.value.propertyType === 'house' ? houseSubcategories.value : apartmentSubcategories.value

    // Ellenőrizzük hogy tömb-e és szerepel-e bármelyik alkategória neve
    if (Array.isArray(currentSubcategories) && currentSubcategories.length > 0) {
      return currentSubcategories.some((sub) => lowerText.includes(sub.name.toLowerCase()))
    }
  }

  // Negyedik kérdés kulcsszavai: irányítószám (4 számjegy)
  if (!conversationState.value.zipCode) {
    const zipCode = parseHungarianNumber(text)
    return zipCode !== null && zipCode.length === 4
  }

  // Ötödik kérdés kulcsszavai: cím (utca, házszám)
  if (!conversationState.value.address) {
    // Várunk egy teljesebb címre - legalább 10 karakter (pl. "Fő utca 12")
    // És tartalmaz számot (házszám)
    const hasNumber = /\d+/.test(text)
    return text.trim().length >= 10 && hasNumber
  }

  // Hatodik kérdés kulcsszavai: ár (számok ÉS millió/ezer ÉS elég hosszú)
  if (!conversationState.value.price) {
    // Várjuk meg amíg kimondja a "millió" vagy "ezer" szót is
    // És várjunk legalább 12 karaktert (pl. "79 millió" = 9 kar, "79 millió 500" = 13 kar)
    const hasNumber = /\d+/.test(text)
    const hasCurrency =
      lowerText.includes('millió') ||
      lowerText.includes('millio') ||
      lowerText.includes('ezer') ||
      lowerText.includes('forint')
    return hasNumber && hasCurrency && text.trim().length >= 12
  }

  return false
}

// iOS Safari audio unlock - create and prepare global audio element
const unlockAudio = () => {
  if (!useWhisper.value || audioUnlocked) return

  try {
    // Create global audio element
    if (!globalAudioElement) {
      globalAudioElement = new Audio()
      globalAudioElement.setAttribute('playsinline', 'true')
      globalAudioElement.setAttribute('webkit-playsinline', 'true')

      // Disable Media Session API
      if ('mediaSession' in navigator) {
        try {
          const mediaSession = navigator.mediaSession
          mediaSession.metadata = null
          mediaSession.setActionHandler('play', null)
          mediaSession.setActionHandler('pause', null)
        } catch {
          // Ignore
        }
      }
    }

    // Play a tiny silent sound to unlock audio
    // This MUST be called from user gesture context
    const silentAudio = 'data:audio/wav;base64,UklGRigAAABXQVZFZm10IBIAAAABAAEARKwAAIhYAQACABAAAABkYXRhAgAAAAEA'
    globalAudioElement.src = silentAudio
    const playPromise = globalAudioElement.play()

    if (playPromise !== undefined) {
      playPromise
        .then(() => {
          audioUnlocked = true
          globalAudioElement!.pause()
          globalAudioElement!.currentTime = 0
        })
        .catch(() => {
          // Failed to unlock audio
        })
    }
  } catch {
    // Error unlocking audio
  }
}

// TTS (Text-to-Speech) - Piper TTS (lokális, neural)
const speak = async (text: string): Promise<void> => {
  try {
    isSpeaking.value = true

    // Call our Nuxt server API
    const response = await $fetch('/api/tts/generate', {
      method: 'POST',
      body: { text },
    })

    if (!response.success || !response.audio) {
      throw new Error('Failed to generate speech')
    }

    // Convert base64 to audio blob
    const audioData = atob(response.audio)
    const audioArray = new Uint8Array(audioData.length)
    for (let i = 0; i < audioData.length; i++) {
      audioArray[i] = audioData.charCodeAt(i)
    }
    const audioBlob = new Blob([audioArray], { type: response.mimeType })

    // Create audio URL
    const audioUrl = URL.createObjectURL(audioBlob)

    // Use global audio element for iOS Safari (already unlocked)
    // or create new one for desktop
    const audio = useWhisper.value && globalAudioElement ? globalAudioElement : new Audio(audioUrl)

    // Set source for global element
    if (useWhisper.value && globalAudioElement) {
      // FONTOS: Reset audio elem állapotát mielőtt új audio-t töltünk be
      audio.pause()
      audio.currentTime = 0
      audio.src = audioUrl
      audio.load() // Explicit load to reset the element state
    } else {
      // iOS mobilon szükséges attribútumok (new Audio esetén)
      audio.setAttribute('playsinline', 'true')
      audio.setAttribute('webkit-playsinline', 'true')

      // Disable Media Session API (iOS lockscreen media controls)
      if ('mediaSession' in navigator) {
        try {
          const mediaSession = navigator.mediaSession
          mediaSession.metadata = null
          mediaSession.setActionHandler('play', null)
          mediaSession.setActionHandler('pause', null)
        } catch {
          // Ignore if not supported
        }
      }
    }

    // Wait for audio to finish - iOS Safari compatible
    await new Promise<void>((resolve, reject) => {
      let resolved = false
      let checkInterval: ReturnType<typeof setInterval> | null = null

      // Event handler references so we can remove them
      const onEnded = () => {
        cleanup()
        resolve()
      }

      const onError = (error: Event | string) => {
        cleanup()
        reject(error)
      }

      const onLoadedMetadata = () => {
        // Clear any existing interval
        if (checkInterval) {
          clearInterval(checkInterval)
          checkInterval = null
        }

        checkInterval = setInterval(() => {
          // Only check if audio is actually playing (not paused)
          // This prevents false positives from previous playback states
          if (!audio.paused && (audio.ended || (audio.duration > 0 && audio.currentTime >= audio.duration - 0.1))) {
            cleanup()
            resolve()
          }
        }, 100)
      }

      const cleanup = () => {
        if (resolved) return
        resolved = true

        // Remove event listeners to prevent duplicates
        audio.removeEventListener('ended', onEnded)
        audio.removeEventListener('error', onError)
        audio.removeEventListener('loadedmetadata', onLoadedMetadata)

        // Clear interval
        if (checkInterval) {
          clearInterval(checkInterval)
          checkInterval = null
        }

        // Revoke object URL
        URL.revokeObjectURL(audioUrl)
      }

      // Add event listeners
      audio.addEventListener('ended', onEnded)
      audio.addEventListener('error', onError)
      audio.addEventListener('loadedmetadata', onLoadedMetadata)

      // Play audio - handle promise rejection
      const playPromise = audio.play()
      if (playPromise !== undefined) {
        playPromise.catch((error) => {
          cleanup()
          reject(error)
        })
      }
    })

    isSpeaking.value = false
  } catch (error) {
    isSpeaking.value = false
    throw error
  }
}

// Chat indítása
const startChat = async () => {
  showModal.value = true
  messages.value = []
  status.value = 'Mikrofon engedély...'

  // iOS Safari - unlock audio immediately from user gesture
  unlockAudio()

  // Várunk egy kicsit hogy a modal megjelenjen
  await new Promise((resolve) => setTimeout(resolve, 300))

  // Kérjük el a mikrofon engedélyt ELŐRE
  try {
    await navigator.mediaDevices.getUserMedia({ audio: true })
  } catch {
    status.value = 'Mikrofon engedély megtagadva!'
    return
  }

  status.value = 'Kapcsolódás...'

  // Assistant üzenet hozzáadása
  const assistantMessage =
    'Szia James, segítek neked kitölteni az ingatlan űrlapot! Először szeretném tudni, hogy eladni vagy kiadni szeretnéd az ingatlanodat?'
  messages.value.push({
    role: 'assistant',
    content: assistantMessage,
  })

  status.value = 'Felolvasás...'

  try {
    // Hang felolvasása
    await speak(assistantMessage)

    // iOS Safari - push-to-talk, várunk a gombnyomásra
    if (useWhisper.value) {
      status.value = 'Nyomd meg a gombot a válaszhoz'
    } else {
      // Desktop/Android - automatikus mikrofon indítás
      status.value = 'Hallgatlak...'
      await new Promise((resolve) => setTimeout(resolve, 500))
      await startListening()
    }
  } catch {
    status.value = 'Hiba történt a felolvasás során'
  }
}

// STT - Web Speech API (instant recognition)
let isProcessing = false
let recognition: SpeechRecognition | null = null
let shouldBeListening = false // Flag hogy folyamatosan fusson-e
const useWhisper = ref(false) // iOS Safari használ Whisper API-t
let currentStream: MediaStream | null = null // A stream külön tárolása

// iOS Safari audio unlock - globális audio elem újrafelhasználásra
let globalAudioElement: HTMLAudioElement | null = null
let audioUnlocked = false

// Detektáljuk hogy iOS Safari-e
if (typeof window !== 'undefined') {
  const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent)
  const isSafari = /Safari/.test(navigator.userAgent) && !/Chrome/.test(navigator.userAgent)

  if (isIOS && isSafari) {
    useWhisper.value = true
  }
}

// Initialize Web Speech API (csak ha nem iOS Safari)
if (typeof window !== 'undefined' && !useWhisper.value) {
  const SpeechRecognition =
    window.SpeechRecognition ||
    (window as unknown as Record<string, typeof window.SpeechRecognition>).webkitSpeechRecognition
  if (SpeechRecognition) {
    recognition = new SpeechRecognition()
    recognition.lang = 'hu-HU'
    recognition.continuous = true
    recognition.interimResults = true

    recognition.onresult = async (event: SpeechRecognitionEvent) => {
      // Ignoráljuk ha épp beszél az AI
      if (isSpeaking.value) {
        return
      }

      if (isProcessing) {
        return
      }

      const transcript = Array.from(event.results)
        .map((result: SpeechRecognitionResult) => result[0].transcript)
        .join('')

      // Ellenőrizzük, hogy van-e kulcsszó a szövegben
      if (checkForKeyword(transcript)) {
        // User üzenet hozzáadása
        messages.value.push({
          role: 'user',
          content: transcript,
        })

        // Feldolgozzuk a választ - try-finally hogy biztosan false legyen
        isProcessing = true
        try {
          await processUserResponse(transcript)
        } finally {
          isProcessing = false
        }
      }
    }

    recognition.onerror = (event: SpeechRecognitionErrorEvent) => {
      // Ne álljunk le no-speech error miatt
      if (event.error === 'no-speech') {
        return
      }

      // Más error esetén is próbáljuk újraindítani
    }

    recognition.onend = () => {
      // MINDIG újraindítjuk ha a shouldBeListening flag be van állítva
      if (shouldBeListening && showModal.value) {
        isListening.value = false // Rövid időre false
        setTimeout(() => {
          try {
            recognition.start()
            isListening.value = true
          } catch (_e: unknown) {
            // Próbáljuk újra egy kicsit később
            setTimeout(() => {
              if (shouldBeListening && showModal.value) {
                try {
                  recognition!.start()
                  isListening.value = true
                } catch {
                  // Second restart attempt failed
                }
              }
            }, 500)
          }
        }, 100)
      } else {
        isListening.value = false
      }
    }
  }
}

const startListening = async () => {
  // iOS Safari - Whisper API módszer (de push-to-talk módban már nem kell ez)
  if (useWhisper.value) {
    return
  }

  // Desktop/Android - Web Speech API
  if (!recognition) {
    status.value = 'Beszédfelismerés nem támogatott'
    return
  }

  // Ha már fut, ne indítsuk újra
  if (shouldBeListening && isListening.value) {
    return
  }

  try {
    // Beállítjuk a flag-et hogy folyamatosan fusson
    shouldBeListening = true

    // Várunk egy kicsit hogy a recognition biztosan leállt
    await new Promise((resolve) => setTimeout(resolve, 200))

    isListening.value = true
    status.value = 'Hallgatlak...'

    recognition.start()
  } catch (error: unknown) {
    const errMsg = error instanceof Error ? error.message : String(error)
    isListening.value = false
    shouldBeListening = false
    status.value = 'Hiba: ' + errMsg

    // Ha "already started" error, az oké - már fut
    if (errMsg.includes('already')) {
      shouldBeListening = true
      isListening.value = true
      status.value = 'Hallgatlak...'
    }
  }
}

// iOS Safari audio recording using Web Audio API (more reliable than MediaRecorder)
let audioContext: AudioContext | null = null
let mediaStreamSource: MediaStreamAudioSourceNode | null = null
let processorNode: ScriptProcessorNode | null = null
let recordedBuffers: Float32Array[] = []
let recordingSampleRate = 0

// Push-to-talk: Start recording (iOS Safari)
const startWhisperRecording = async () => {
  if (isListening.value || isProcessing || isSpeaking.value) {
    status.value = isSpeaking.value ? 'Várj, beszélek...' : 'Feldolgozás folyamatban...'
    return
  }

  try {
    // iOS Safari - unlock audio from this user gesture (if not already unlocked)
    unlockAudio()

    // Reset recorded buffers
    recordedBuffers = []

    // Azonnal jelezzük hogy recording van folyamatban
    isListening.value = true
    status.value = 'Engedély kérése...'

    // iOS Safari-nak explicit audio constraints kellenek!
    const stream = await navigator.mediaDevices.getUserMedia({
      audio: {
        echoCancellation: true,
        noiseSuppression: true,
        autoGainControl: true,
        channelCount: 1,
        sampleRate: 44100,
      },
    })

    const audioTrack = stream.getAudioTracks()[0]
    if (audioTrack) {
      // Audio track is available
    }

    // Ellenőrizzük hogy közben nem lett-e leállítva
    if (!isListening.value) {
      stream.getTracks().forEach((track) => track.stop())
      currentStream = null
      return
    }

    currentStream = stream
    status.value = 'Beszélj...'

    // Use Web Audio API instead of MediaRecorder for iOS Safari
    // This is more reliable and actually captures audio data

    audioContext = new (
      window.AudioContext || (window as unknown as Record<string, typeof AudioContext>).webkitAudioContext
    )()
    recordingSampleRate = audioContext.sampleRate

    mediaStreamSource = audioContext.createMediaStreamSource(stream)

    // Use ScriptProcessorNode to capture audio data
    // bufferSize: 4096 samples = good balance between latency and processing
    processorNode = audioContext.createScriptProcessor(4096, 1, 1)

    processorNode.onaudioprocess = (e) => {
      if (!isListening.value) return

      // Get audio data from input
      const inputData = e.inputBuffer.getChannelData(0)

      // Copy the data (important: don't store reference!)
      const buffer = new Float32Array(inputData.length)
      buffer.set(inputData)
      recordedBuffers.push(buffer)
    }

    // Connect: source -> processor -> destination
    mediaStreamSource.connect(processorNode)
    processorNode.connect(audioContext.destination)
  } catch {
    isListening.value = false
    status.value = 'Hiba történt - próbáld újra'

    if (currentStream) {
      currentStream.getTracks().forEach((track) => track.stop())
      currentStream = null
    }
  }
}

// Convert Float32Array audio buffers to WAV blob
const bufferToWav = (buffers: Float32Array[], sampleRate: number): Blob => {
  // Calculate total length
  const totalLength = buffers.reduce((acc, buffer) => acc + buffer.length, 0)

  // Merge all buffers into one
  const merged = new Float32Array(totalLength)
  let offset = 0
  for (const buffer of buffers) {
    merged.set(buffer, offset)
    offset += buffer.length
  }

  // Convert Float32 [-1, 1] to Int16 [-32768, 32767]
  const int16Data = new Int16Array(merged.length)
  for (let i = 0; i < merged.length; i++) {
    const sample = Math.max(-1, Math.min(1, merged[i]))
    int16Data[i] = sample < 0 ? sample * 0x8000 : sample * 0x7fff
  }

  // Create WAV file
  const wavBuffer = new ArrayBuffer(44 + int16Data.length * 2)
  const view = new DataView(wavBuffer)

  // WAV header
  const writeString = (offset: number, string: string) => {
    for (let i = 0; i < string.length; i++) {
      view.setUint8(offset + i, string.charCodeAt(i))
    }
  }

  writeString(0, 'RIFF')
  view.setUint32(4, 36 + int16Data.length * 2, true)
  writeString(8, 'WAVE')
  writeString(12, 'fmt ')
  view.setUint32(16, 16, true) // PCM format
  view.setUint16(20, 1, true) // Audio format (1 = PCM)
  view.setUint16(22, 1, true) // Number of channels (1 = mono)
  view.setUint32(24, sampleRate, true) // Sample rate
  view.setUint32(28, sampleRate * 2, true) // Byte rate
  view.setUint16(32, 2, true) // Block align
  view.setUint16(34, 16, true) // Bits per sample
  writeString(36, 'data')
  view.setUint32(40, int16Data.length * 2, true)

  // Copy audio data
  const dataView = new Int16Array(wavBuffer, 44)
  dataView.set(int16Data)

  return new Blob([wavBuffer], { type: 'audio/wav' })
}

// Push-to-talk: Stop recording and process
const stopWhisperRecording = async () => {
  if (!isListening.value) {
    return
  }

  // Stop listening immediately
  isListening.value = false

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

  // Stop media stream
  if (currentStream) {
    currentStream.getTracks().forEach((track) => track.stop())
    currentStream = null
  }

  if (recordedBuffers.length === 0) {
    status.value = 'Nem sikerült rögzíteni - próbáld újra'
    return
  }

  // Convert buffers to WAV
  const audioBlob = bufferToWav(recordedBuffers, recordingSampleRate)

  // Whisper API hívás
  status.value = 'Feldolgozás...'
  isProcessing = true

  try {
    const formData = new FormData()
    formData.append('audio', audioBlob, 'recording.wav')

    const response = await fetch('/api/stt/transcribe', {
      method: 'POST',
      body: formData,
    })

    if (!response.ok) {
      throw new Error(`Transcription failed: ${response.status}`)
    }

    const result = await response.json()

    if (result.success && result.text) {
      // User üzenet hozzáadása
      messages.value.push({
        role: 'user',
        content: result.text,
      })

      // Feldolgozzuk a választ
      await processUserResponse(result.text)
    } else {
      status.value = 'Nem sikerült felismerni, próbáld újra'
    }
  } catch {
    status.value = 'Hiba történt, próbáld újra'
  } finally {
    isProcessing = false
  }
}

const stopListening = () => {
  // Whisper mód - leállítjuk a Web Audio API recording-ot
  if (useWhisper.value) {
    // Just call the dedicated stop function which handles Web Audio API cleanup
    stopWhisperRecording()
    return
  }

  // Web Speech API mód
  if (!recognition) {
    return
  }

  // Flag leállítása - ezzel megakadályozzuk az automatikus újraindítást
  shouldBeListening = false

  if (!isListening.value) {
    return
  }

  try {
    recognition.stop()
  } catch {
    // Failed to stop recognition
  }

  // Mindig false-ra állítjuk
  isListening.value = false
}

// Send current progress to parent window (for progressive form filling)
const sendProgressToParent = () => {
  const isEmbedded = typeof window !== 'undefined' && window.location.search.includes('embedded=true')

  if (!isEmbedded || window.parent === window) {
    return
  }

  const resultData = {
    listingType: conversationState.value.listingType,
    propertyType: conversationState.value.propertyType,
    subcategory: conversationState.value.subcategory,
    zipCode: conversationState.value.zipCode,
    location: conversationState.value.location,
    address: conversationState.value.address,
    price: conversationState.value.price,
    generatedTitle: conversationState.value.generatedTitle,
    timestamp: Date.now(),
    isPartial: true, // Flag to indicate this is a partial update
  }

  window.parent.postMessage(
    {
      type: 'ai-chat-progress',
      result: resultData,
    },
    window.location.origin
  )
}

// Felhasználó válaszának feldolgozása
const processUserResponse = async (userText: string) => {
  const lowerText = userText.toLowerCase()
  let response = ''

  // 1. Első kérdés: eladni vagy kiadni?
  if (!conversationState.value.listingType) {
    if (lowerText.includes('elad') || lowerText.includes('eladó') || lowerText.includes('eladás')) {
      conversationState.value.listingType = 'sale'
      sendProgressToParent() // Send progress to parent form
      response =
        'Rendben, eladásra szeretnéd hirdetni az ingatlanodat. Következő kérdés: Milyen típusú ingatlanról van szó? Ház vagy lakás?'
    } else if (
      lowerText.includes('kiad') ||
      lowerText.includes('kiadó') ||
      lowerText.includes('bérel') ||
      lowerText.includes('bérbe')
    ) {
      conversationState.value.listingType = 'rent'
      sendProgressToParent() // Send progress to parent form
      response =
        'Értem, kiadásra szeretnéd hirdetni az ingatlanodat. Következő kérdés: Milyen típusú ingatlanról van szó? Ház vagy lakás?'
    } else {
      response = 'Elnézést, nem értettem teljesen. Kérlek mondd el újra: eladni vagy kiadni szeretnéd?'
    }
  }
  // 2. Második kérdés: ház vagy lakás?
  else if (!conversationState.value.propertyType) {
    if (
      lowerText.includes('ház') ||
      lowerText.includes('haz') ||
      lowerText.includes('családi') ||
      lowerText.includes('iker') ||
      lowerText.includes('sor')
    ) {
      conversationState.value.propertyType = 'house'
      sendProgressToParent() // Send progress to parent form

      // Dinamikus alkategória felsorolás
      if (Array.isArray(houseSubcategories.value) && houseSubcategories.value.length > 0) {
        const subcategoryList = houseSubcategories.value.map((sub) => sub.name).join(', ')
        const lastCommaIndex = subcategoryList.lastIndexOf(',')
        const formattedList =
          lastCommaIndex !== -1
            ? subcategoryList.substring(0, lastCommaIndex) + ' vagy' + subcategoryList.substring(lastCommaIndex + 1)
            : subcategoryList

        response = `Remek, házról van szó! Milyen típusú házról van szó? ${formattedList}?`
      } else {
        response = 'Remek, házról van szó! Köszönöm az információkat!'
      }
    } else if (
      lowerText.includes('lakás') ||
      lowerText.includes('lakas') ||
      lowerText.includes('tégla') ||
      lowerText.includes('panel')
    ) {
      conversationState.value.propertyType = 'apartment'
      sendProgressToParent() // Send progress to parent form

      // Dinamikus alkategória felsorolás
      if (Array.isArray(apartmentSubcategories.value) && apartmentSubcategories.value.length > 0) {
        const subcategoryList = apartmentSubcategories.value.map((sub) => sub.name).join(', ')
        const lastCommaIndex = subcategoryList.lastIndexOf(',')
        const formattedList =
          lastCommaIndex !== -1
            ? subcategoryList.substring(0, lastCommaIndex) + ' vagy' + subcategoryList.substring(lastCommaIndex + 1)
            : subcategoryList

        response = `Értem, lakásról van szó! Milyen típusú lakásról van szó? ${formattedList}?`
      } else {
        response = 'Értem, lakásról van szó! Köszönöm az információkat!'
      }
    } else {
      response = 'Elnézést, nem értettem. Kérlek mondd el újra: ház vagy lakás?'
    }
  }
  // 3. Harmadik kérdés: alkategória
  else if (!conversationState.value.subcategory) {
    const currentSubcategories =
      conversationState.value.propertyType === 'house' ? houseSubcategories.value : apartmentSubcategories.value

    // Ellenőrizzük hogy tömb-e
    if (Array.isArray(currentSubcategories) && currentSubcategories.length > 0) {
      // Keresés az alkategóriák között
      const matchedSubcategory = currentSubcategories.find((sub) => lowerText.includes(sub.name.toLowerCase()))

      if (matchedSubcategory) {
        conversationState.value.subcategory = matchedSubcategory.id
        sendProgressToParent() // Send progress to parent form
        response = `Rendben, ${matchedSubcategory.name}! Következő kérdés: Hol található az ingatlan? Mi a pontos irányítószáma?`
      } else {
        // Ha nem találtunk egyezést, felsoroljuk újra az opciókat
        const subcategoryList = currentSubcategories.map((sub) => sub.name).join(', ')
        const lastCommaIndex = subcategoryList.lastIndexOf(',')
        const formattedList =
          lastCommaIndex !== -1
            ? subcategoryList.substring(0, lastCommaIndex) + ' vagy' + subcategoryList.substring(lastCommaIndex + 1)
            : subcategoryList

        response = `Elnézést, nem értettem. Kérlek válassz a következők közül: ${formattedList}?`
      }
    } else {
      // Ha nincs alkategória, folytassuk
      response = 'Köszönöm az információkat!'
    }
  }
  // 4. Negyedik kérdés: irányítószám
  else if (!conversationState.value.zipCode) {
    const zipCode = parseHungarianNumber(userText)

    if (zipCode && zipCode.length === 4) {
      conversationState.value.zipCode = zipCode

      // Fetch location by zip code from API
      try {
        const config = useRuntimeConfig()
        const url = `${config.public.apiUrl}/public/v1/location/search-by-zip?zip=${zipCode}`
        const locationResponse = await $fetch<{ success: boolean; data?: { id: number; name: string; slug: string } }>(
          url
        )

        if (locationResponse.success && locationResponse.data) {
          conversationState.value.location = locationResponse.data
          sendProgressToParent() // Send progress to parent form
          response = `Köszönöm, az irányítószám alapján a város ${locationResponse.data.name}. Mi a pontos cím? Utca és házszám.`
        } else {
          // Location not found, ask again
          conversationState.value.zipCode = undefined
          response =
            'Elnézést, ezt az irányítószámot nem találom az adatbázisban. Kérlek mondd el újra a négy számjegyű irányítószámot!'
        }
      } catch {
        // On error, ask again
        conversationState.value.zipCode = undefined
        response =
          'Elnézést, nem sikerült megtalálnom az irányítószámot. Kérlek mondd el újra a négy számjegyű irányítószámot!'
      }
    } else {
      response = 'Elnézést, nem értettem az irányítószámot. Kérlek mondd el újra a négy számjegyú irányítószámot!'
    }
  }
  // 5. Ötödik kérdés: pontos cím (utca, házszám)
  else if (!conversationState.value.address) {
    conversationState.value.address = userText
    sendProgressToParent() // Send progress to parent form

    // Következő kérdés: ár (eladás vagy kiadás alapján)
    if (conversationState.value.listingType === 'sale') {
      response =
        'Rendben, rögzítettem a címet. Mennyiért szeretnéd eladni az ingatlanodat? Kérem mondd meg az árat millió forintban.'
    } else {
      response =
        'Rendben, rögzítettem a címet. Mennyiért szeretnéd kiadni az ingatlanodat? Kérem mondd meg a havi bérleti díjat ezer forintban.'
    }
  }
  // 6. Hatodik kérdés: ár
  else if (!conversationState.value.price) {
    const priceText = userText.toLowerCase()

    // Először próbáljuk meg magyar számként értelmezni (pl. "hetven kilenc")
    let basePrice = 0
    let finalPrice = 0

    // Ellenőrizzük hogy van-e "millió" vagy "ezer" a szövegben
    const hasMillion = priceText.includes('millió') || priceText.includes('millio')
    const hasThousand = priceText.includes('ezer')

    // Távolítsuk el a "millió" és "ezer" szavakat hogy csak a számot kapjuk
    const cleanText = priceText.replace(/millió|millio|ezer/g, '').trim()

    // Próbáljuk meg magyar számként parseolni (pl. "hetven kilenc" -> "79")
    const parsedNumber = parseHungarianNumber(cleanText)

    if (parsedNumber) {
      basePrice = parseInt(parsedNumber)
    } else {
      // Ha nem sikerült magyar számként, akkor regex-szel próbáljuk
      const numbers = priceText.match(/\d+/g)
      if (numbers && numbers.length > 0) {
        basePrice = Math.max(...numbers.map((n) => parseInt(n)))
      }
    }

    if (basePrice > 0) {
      // Ha van "millió", akkor millióban értjük (pl. "hetven kilenc millió" = 79,000,000)
      if (hasMillion) {
        finalPrice = basePrice * 1000000
      }
      // Ha van "ezer", akkor ezerben értjük (pl. "háromszázötven ezer" = 350,000)
      else if (hasThousand) {
        finalPrice = basePrice * 1000
      }
      // Ha nincs sem millió sem ezer, akkor az eredeti szám
      else {
        finalPrice = basePrice
      }

      conversationState.value.price = finalPrice
      sendProgressToParent() // Send progress to parent form

      // Formázott ár visszaigazolása - majd következik a cím generálás
      if (conversationState.value.listingType === 'sale') {
        response = `Rendben, az ingatlan ára ${basePrice} millió forint.`
      } else {
        response = `Rendben, a havi bérleti díj ${basePrice} ezer forint.`
      }

      // Generáljuk a címet ChatGPT-vel
      try {
        const titleResponse = await $fetch<{ success: boolean; title?: string }>('/api/ai/generate-title', {
          method: 'POST',
          body: {
            listingType: conversationState.value.listingType,
            propertyType: conversationState.value.propertyType,
            subcategory: conversationState.value.subcategory,
            location: conversationState.value.location?.name,
            address: conversationState.value.address,
            price: conversationState.value.price,
          },
        })

        if (titleResponse.success && titleResponse.title) {
          conversationState.value.generatedTitle = titleResponse.title
          sendProgressToParent() // Send final complete data to parent form
          response += ` Kész! A javasolt cím: ${titleResponse.title}. Köszönöm, minden adatot rögzítettem!`
        } else {
          response += ' Köszönöm, minden adatot rögzítettem!'
        }
      } catch {
        response += ' Köszönöm, minden adatot rögzítettem!'
      }
    } else {
      response = 'Elnézést, nem értettem az árat. Kérlek mondd el újra!'
    }
  }
  // További kérdések később...
  else {
    response = 'Köszönöm, minden szükséges adatot megadtál!'
  }

  // Assistant válasz hozzáadása
  messages.value.push({
    role: 'assistant',
    content: response,
  })

  status.value = 'Felolvasás...'

  // Hang felolvasása
  try {
    await speak(response)

    // Ha még vannak kérdések
    if (
      !conversationState.value.listingType ||
      !conversationState.value.propertyType ||
      !conversationState.value.subcategory ||
      !conversationState.value.zipCode ||
      !conversationState.value.address ||
      !conversationState.value.price
    ) {
      // iOS Safari - push-to-talk, várunk a gombnyomásra
      if (useWhisper.value) {
        // FONTOS: isProcessing = false ELŐTT hogy a gomb megjelenjen!
        isProcessing = false

        // Várunk egy kicsit hogy a user biztos hallja a kérdést
        await new Promise((resolve) => setTimeout(resolve, 500))
        status.value = 'Nyomd meg a gombot a válaszhoz'
      } else {
        // Desktop/Android - a mikrofon folyamatosan fut
        status.value = 'Hallgatlak...'
      }
    } else {
      // Beszélgetés vége - leállítjuk a mikrofont
      isProcessing = false
      stopListening()
      status.value = 'Kész!'

      const resultData = {
        listingType: conversationState.value.listingType,
        propertyType: conversationState.value.propertyType,
        subcategory: conversationState.value.subcategory,
        zipCode: conversationState.value.zipCode,
        location: conversationState.value.location,
        address: conversationState.value.address,
        price: conversationState.value.price,
        generatedTitle: conversationState.value.generatedTitle,
        timestamp: Date.now(),
      }

      // Check if we're in embedded mode (iframe)
      const isEmbedded = typeof window !== 'undefined' && window.location.search.includes('embedded=true')

      if (isEmbedded && window.parent !== window) {
        // Send message to parent window
        window.parent.postMessage(
          {
            type: 'ai-chat-complete',
            result: resultData,
          },
          window.location.origin
        )

        await new Promise((resolve) => setTimeout(resolve, 2000))
        // Don't close, parent will handle it
      } else {
        // Save to localStorage for sell page to pick up (backwards compatibility)
        if (typeof window !== 'undefined') {
          localStorage.setItem('ai-chat-result', JSON.stringify(resultData))
        }

        await new Promise((resolve) => setTimeout(resolve, 2000))

        // Check if we came from sell page
        const referrer = document.referrer
        if (referrer && referrer.includes('/property/sell')) {
          // Navigate back to sell page
          window.location.href = '/property/sell'
        } else {
          closeModal()
        }
      }
    }
  } catch {
    status.value = 'Hiba történt'
    isProcessing = false
  }
}

// Modal bezárása
const closeModal = () => {
  // Leállítjuk a felismerést ha folyamatban van
  stopListening()

  isSpeaking.value = false
  isProcessing = false
  showModal.value = false
  messages.value = []
  status.value = ''
  conversationState.value = {} // Reset conversation state
}
</script>
