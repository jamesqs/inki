<template>
  <template v-if="isEnabled('internal_messaging')">
    <div class="h-[calc(100vh-10rem)] flex gap-4">
      <!-- Conversation List - Left Side -->
      <div
        :class="[
          'flex flex-col bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden',
          'w-full lg:w-80 xl:w-96 flex-shrink-0',
          selectedConversation ? 'hidden lg:flex' : 'flex',
        ]"
      >
        <!-- Search Header -->
        <div class="p-4 border-b border-gray-100">
          <div class="relative">
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Keresés az üzenetekben..."
              class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all"
            />
            <MagnifyingGlassIcon class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" />
          </div>
        </div>

        <!-- Conversation List -->
        <div class="flex-1 overflow-y-auto">
          <!-- Loading State -->
          <div v-if="loading" class="flex justify-center items-center py-12">
            <svg
              class="animate-spin h-8 w-8 text-primary"
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
            >
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
              />
            </svg>
          </div>

          <!-- Error State -->
          <div v-else-if="error" class="text-center py-8 px-4">
            <p class="text-red-600 text-sm mb-3">{{ error }}</p>
            <button class="text-sm text-primary hover:text-primary/80 font-medium" @click="fetchConversations">
              Újrapróbálás
            </button>
          </div>

          <!-- Empty State -->
          <div v-else-if="filteredConversations.length === 0" class="text-center py-12 px-4">
            <ChatBubbleLeftRightIcon class="w-12 h-12 mx-auto mb-3 text-gray-300" />
            <p class="text-gray-500 text-sm">Nincsenek üzenetek</p>
          </div>

          <!-- Conversations -->
          <div v-else class="divide-y divide-gray-100">
            <div
              v-for="conversation in filteredConversations"
              :key="conversation.id"
              :class="[
                'p-4 cursor-pointer transition-all hover:bg-gray-50',
                selectedConversation?.id === conversation.id ? 'bg-primary/5 border-l-2 border-l-primary' : '',
              ]"
              @click="selectConversation(conversation)"
            >
              <div class="flex items-start gap-3">
                <!-- Avatar -->
                <div class="relative flex-shrink-0">
                  <div
                    class="w-10 h-10 rounded-full overflow-hidden bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white font-semibold text-sm"
                  >
                    <img
                      v-if="conversation.user.profile_picture?.url"
                      :src="conversation.user.profile_picture.url"
                      :alt="conversation.user.name"
                      class="w-full h-full object-cover"
                    />
                    <span v-else>{{ conversation.user.name.charAt(0).toUpperCase() }}</span>
                  </div>
                  <div
                    v-if="conversation.user.online"
                    class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 border-2 border-white rounded-full"
                  />
                </div>

                <!-- Conversation Info -->
                <div class="flex-1 min-w-0">
                  <div class="flex justify-between items-start mb-0.5">
                    <h3 class="font-semibold text-gray-900 text-sm truncate">{{ conversation.user.name }}</h3>
                    <span class="text-xs text-gray-400 flex-shrink-0 ml-2">{{
                      formatTime(conversation.lastMessage.timestamp)
                    }}</span>
                  </div>
                  <p class="text-xs text-gray-500 mb-1 truncate">{{ conversation.property.name }}</p>
                  <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-600 truncate flex-1">
                      {{ conversation.lastMessage.text }}
                    </p>
                    <span
                      v-if="conversation.unreadCount > 0"
                      class="ml-2 bg-primary text-white text-xs font-bold rounded-full min-w-[20px] h-5 flex items-center justify-center px-1.5 flex-shrink-0"
                    >
                      {{ conversation.unreadCount }}
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Chat View - Right Side -->
      <div
        :class="[
          'flex-1 flex flex-col bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden',
          !selectedConversation ? 'hidden lg:flex' : 'flex',
        ]"
      >
        <div v-if="selectedConversation" class="flex flex-col h-full">
          <!-- Chat Header -->
          <div class="p-4 border-b border-gray-100 bg-white">
            <div class="flex items-center gap-3">
              <!-- Back Button (Mobile Only) -->
              <button
                class="lg:hidden w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 transition-colors flex-shrink-0"
                @click="selectedConversation = null"
              >
                <ChevronLeftIcon class="w-5 h-5 text-gray-600" />
              </button>

              <div
                class="w-10 h-10 rounded-full overflow-hidden bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white font-semibold text-sm flex-shrink-0"
              >
                <img
                  v-if="selectedConversation.user.profile_picture?.url"
                  :src="selectedConversation.user.profile_picture.url"
                  :alt="selectedConversation.user.name"
                  class="w-full h-full object-cover"
                />
                <span v-else>{{ selectedConversation.user.name.charAt(0).toUpperCase() }}</span>
              </div>
              <div class="flex-1 min-w-0">
                <h2 class="font-semibold text-gray-900">{{ selectedConversation.user.name }}</h2>
                <div class="flex items-center gap-2 flex-wrap">
                  <p class="text-xs text-gray-500">{{ selectedConversation.property.name }}</p>
                  <a
                    v-if="selectedConversation.user.phone"
                    :href="`tel:${selectedConversation.user.phone}`"
                    class="inline-flex items-center gap-1 text-xs text-primary hover:text-primary/80 font-medium"
                  >
                    <PhoneIcon class="w-3 h-3" />
                    {{ selectedConversation.user.phone }}
                  </a>
                </div>
              </div>

              <!-- Property Link -->
              <NuxtLink
                v-if="selectedConversation.property.id"
                :to="`/ingatlan/${selectedConversation.property.id}`"
                class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-primary bg-primary/10 rounded-lg hover:bg-primary/20 transition-colors"
              >
                <ArrowTopRightOnSquareIcon class="w-3.5 h-3.5" />
                Ingatlan
              </NuxtLink>
            </div>
          </div>

          <!-- Messages -->
          <div ref="messagesContainer" class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50">
            <!-- Loading State -->
            <div v-if="loadingMessages" class="flex justify-center items-center py-8">
              <svg
                class="animate-spin h-6 w-6 text-primary"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
              >
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path
                  class="opacity-75"
                  fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                />
              </svg>
            </div>

            <!-- Messages -->
            <template v-else>
              <div
                v-for="message in selectedConversation.messages"
                :key="message.id"
                :class="['flex', message.sender === 'me' ? 'justify-end' : 'justify-start']"
              >
                <div :class="['max-w-[75%] flex flex-col', message.sender === 'me' ? 'items-end' : 'items-start']">
                  <div
                    :class="[
                      'px-4 py-2.5 rounded-2xl text-sm',
                      message.sender === 'me'
                        ? 'bg-primary text-white rounded-br-md'
                        : 'bg-white text-gray-900 border border-gray-200 rounded-bl-md',
                    ]"
                  >
                    <p class="leading-relaxed">{{ message.text }}</p>
                  </div>
                  <span class="text-xs text-gray-400 mt-1 px-1">
                    {{ formatMessageTime(message.timestamp) }}
                  </span>
                </div>
              </div>
            </template>
          </div>

          <!-- Message Input -->
          <div class="p-4 border-t border-gray-100 bg-white">
            <div ref="turnstileContainer" class="hidden" />
            <form class="flex gap-2" @submit.prevent="sendMessage">
              <input
                v-model="newMessage"
                type="text"
                placeholder="Írj üzenetet..."
                class="flex-1 px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all"
              />
              <button
                type="submit"
                :disabled="!newMessage.trim()"
                class="px-4 py-2.5 bg-primary text-white rounded-lg hover:bg-primary/90 disabled:opacity-50 disabled:cursor-not-allowed transition-all flex items-center gap-2 font-medium text-sm"
              >
                <PaperAirplaneIcon class="w-4 h-4" />
                <span class="hidden sm:inline">Küldés</span>
              </button>
            </form>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else class="flex-1 flex items-center justify-center">
          <div class="text-center px-4">
            <ChatBubbleLeftRightIcon class="w-16 h-16 mx-auto mb-4 text-gray-200" />
            <p class="text-lg font-semibold text-gray-900 mb-1">Válassz egy beszélgetést</p>
            <p class="text-sm text-gray-500">Válaszolj az érdeklődőknek az ingatlanjaidról</p>
          </div>
        </div>
      </div>
    </div>
  </template>
  <div v-else class="text-center py-20 text-gray-500">Ez a funkció jelenleg nem elérhető.</div>
</template>

<script setup lang="ts">
import {
  MagnifyingGlassIcon,
  PaperAirplaneIcon,
  ChatBubbleLeftRightIcon,
  ChevronLeftIcon,
  ArrowTopRightOnSquareIcon,
  PhoneIcon,
} from '@heroicons/vue/24/outline'

definePageMeta({
  layout: 'dashboard',
  middleware: 'auth',
})

const { user } = useAuth()
const { isEnabled } = useFeatureFlags()

// Turnstile bot protection (invisible mode for chat UI)
const {
  token: turnstileToken,
  render: renderTurnstile,
  reset: resetTurnstile,
} = useTurnstile('send-message', { size: 'invisible' })
const turnstileContainer = ref<HTMLElement | null>(null)

onMounted(() => {
  nextTick(() => {
    if (turnstileContainer.value) {
      renderTurnstile(turnstileContainer.value)
    }
  })
})

// Refs
const messagesContainer = ref<HTMLDivElement>()

// Types
interface ConversationUser {
  name: string
  email: string
  phone: string | null
  online: boolean
  profile_picture: { url: string } | null
}

interface ConversationProperty {
  id: number
  name: string
  image: string
  price: string
  location: string
  listingType: string
}

interface ConversationMessage {
  id: number
  sender: 'me' | 'them'
  text: string
  timestamp: Date
  isRead: boolean
}

interface Conversation {
  id: string
  estateId: number
  otherUserId: number
  user: ConversationUser
  property: ConversationProperty
  lastMessage: { text: string; timestamp: Date }
  unreadCount: number
  messages: ConversationMessage[]
}

interface ApiConversation {
  estate_id: number
  other_user: {
    id: number
    name: string
    phone?: string
    profile_picture?: { url: string } | null
  }
  estate: {
    id: number
    name: string
    photo?: { url: string }
    formatted_price?: string
    location?: { name: string }
    listing_type?: string
  }
  latest_message: {
    message: string
    created_at: string
  }
  unread_count: number
}

interface ApiMessage {
  id: number
  sender: { id: number }
  message: string
  created_at: string
  is_read: boolean
}

// State
const conversations = ref<Conversation[]>([])
const loading = ref(true)
const error = ref('')

// Fetch conversations from API
const fetchConversations = async () => {
  loading.value = true
  error.value = ''

  try {
    const response = await $fetch('/api/messages/conversations')

    if (response.success && response.data) {
      conversations.value = response.data.map((conv: ApiConversation) => {
        const firstPhoto = conv.estate?.photo?.url || ''
        const formattedPrice = conv.estate?.formatted_price || ''
        const locationName = conv.estate?.location?.name || ''
        const listingType = conv.estate?.listing_type === 'sale' ? 'Eladó' : 'Kiadó'

        return {
          id: `${conv.estate_id}-${conv.other_user.id}`,
          estateId: conv.estate_id,
          otherUserId: conv.other_user.id,
          user: {
            name: conv.other_user.name,
            email: '',
            phone: conv.other_user.phone || null,
            online: false,
            profile_picture: conv.other_user.profile_picture || null,
          },
          property: {
            id: conv.estate.id,
            name: conv.estate.name,
            image: firstPhoto,
            price: formattedPrice,
            location: locationName,
            listingType: listingType,
          },
          lastMessage: {
            text: conv.latest_message.message,
            timestamp: new Date(conv.latest_message.created_at),
          },
          unreadCount: conv.unread_count,
          messages: [],
        }
      })
    }
  } catch (_err: unknown) {
    error.value = 'Nem sikerült betölteni a beszélgetéseket'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchConversations()
})

const selectedConversation = ref<Conversation | null>(null)
const searchQuery = ref('')
const newMessage = ref('')
const loadingMessages = ref(false)

const filteredConversations = computed(() => {
  if (!searchQuery.value) return conversations.value

  const query = searchQuery.value.toLowerCase()
  return conversations.value.filter(
    (conv) =>
      conv.user.name.toLowerCase().includes(query) ||
      conv.property.name.toLowerCase().includes(query) ||
      conv.lastMessage.text.toLowerCase().includes(query)
  )
})

const scrollToBottom = () => {
  nextTick(() => {
    if (messagesContainer.value) {
      messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight
    }
  })
}

const selectConversation = async (conversation: Conversation) => {
  selectedConversation.value = conversation
  conversation.unreadCount = 0

  if (!conversation.messages || conversation.messages.length === 0) {
    await loadMessages(conversation)
  } else {
    scrollToBottom()
  }
}

const loadMessages = async (conversation: Conversation) => {
  loadingMessages.value = true

  try {
    const response = await $fetch(`/api/messages/estate/${conversation.estateId}/user/${conversation.otherUserId}`)

    if (response.data) {
      conversation.messages = response.data.map((msg: ApiMessage) => ({
        id: msg.id,
        sender: msg.sender.id === user.value?.id ? 'me' : 'them',
        text: msg.message,
        timestamp: new Date(msg.created_at),
        isRead: msg.is_read,
      }))

      scrollToBottom()
    }
  } catch {
    // Failed to load messages
  } finally {
    loadingMessages.value = false
  }
}

const sendMessage = async () => {
  if (!newMessage.value.trim() || !selectedConversation.value) return

  try {
    const response = await $fetch('/api/messages/send', {
      method: 'POST',
      body: {
        estate_id: selectedConversation.value.estateId,
        receiver_id: selectedConversation.value.otherUserId,
        message: newMessage.value,
        cf_turnstile_token: turnstileToken.value || undefined,
      },
    })

    if (response.success && response.data) {
      const message = {
        id: response.data.id,
        sender: 'me',
        text: newMessage.value,
        timestamp: new Date(response.data.created_at),
        isRead: false,
      }

      selectedConversation.value.messages.push(message)
      selectedConversation.value.lastMessage = {
        text: newMessage.value,
        timestamp: new Date(),
      }

      newMessage.value = ''
      resetTurnstile()
      scrollToBottom()
    }
  } catch {
    resetTurnstile()
  }
}

const formatTime = (date: Date) => {
  const now = new Date()
  const diff = now.getTime() - date.getTime()

  if (diff < 60000) return 'most'
  if (diff < 3600000) return `${Math.floor(diff / 60000)} perce`
  if (diff < 86400000) return `${Math.floor(diff / 3600000)} órája`
  if (diff < 604800000) return `${Math.floor(diff / 86400000)} napja`

  return date.toLocaleDateString('hu-HU', { month: 'short', day: 'numeric' })
}

const formatMessageTime = (date: Date) => {
  return date.toLocaleTimeString('hu-HU', { hour: '2-digit', minute: '2-digit' })
}
</script>
