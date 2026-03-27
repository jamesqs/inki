<script setup lang="ts">
const { api } = useApi()
const auth = useAuthStore()

// Tab state
const activeTab = ref<'inquiries' | 'chat'>('inquiries')

// ==================
// INQUIRIES (estate messages)
// ==================
interface InquiryConversation {
  estate_id: number
  estate: {
    id: number
    name: string
    slug: string
    price: number
    currency: string
    formatted_price: string
    photo: { url: string } | null
    location: { name: string } | null
  }
  other_user: {
    id: number
    name: string
    phone: string | null
    profile_picture: { url: string } | null
  }
  latest_message: {
    id: number
    message: string
    created_at: string
    is_from_me: boolean
  }
  unread_count: number
}

interface InquiryMessage {
  id: number
  estate_id: number
  message: string
  read_at: string | null
  created_at: string
  is_read: boolean
  sender: { id: number; first_name: string; last_name: string; profile_picture?: { url: string } }
  receiver: { id: number; first_name: string; last_name: string }
}

const inquiryConversations = ref<InquiryConversation[]>([])
const inquiryLoading = ref(true)
const selectedInquiry = ref<InquiryConversation | null>(null)
const inquiryMessages = ref<InquiryMessage[]>([])
const inquiryMessagesLoading = ref(false)
const inquiryReply = ref('')
const inquirySending = ref(false)

async function loadInquiryConversations() {
  inquiryLoading.value = true
  try {
    const res = await api<{ data: InquiryConversation[] }>('/private/v1/partner/messages/conversations')
    inquiryConversations.value = res.data
  } catch (e) {
    console.error('Failed to load inquiry conversations', e)
  } finally {
    inquiryLoading.value = false
  }
}

async function openInquiry(conv: InquiryConversation) {
  selectedInquiry.value = conv
  inquiryMessagesLoading.value = true
  try {
    const res = await api<{ data: InquiryMessage[] }>(`/private/v1/partner/messages/estate/${conv.estate_id}/user/${conv.other_user.id}`)
    inquiryMessages.value = res.data
    conv.unread_count = 0
    scrollToBottom('inquiry-messages')
  } catch (e) {
    console.error('Failed to load inquiry messages', e)
  } finally {
    inquiryMessagesLoading.value = false
  }
}

async function sendInquiryReply() {
  if (!inquiryReply.value.trim() || !selectedInquiry.value || inquirySending.value) return
  inquirySending.value = true
  try {
    const res = await api<{ data: InquiryMessage }>('/private/v1/partner/messages/send', {
      method: 'POST',
      body: {
        estate_id: selectedInquiry.value.estate_id,
        receiver_id: selectedInquiry.value.other_user.id,
        message: inquiryReply.value,
      },
    })
    inquiryMessages.value.push(res.data)
    inquiryReply.value = ''
    scrollToBottom('inquiry-messages')
  } catch (e) {
    console.error('Failed to send reply', e)
  } finally {
    inquirySending.value = false
  }
}

// ==================
// CHAT (internal company messaging)
// ==================
interface ChatConversation {
  id: number
  is_group: boolean
  name: string | null
  last_message: string | null
  last_message_at: string | null
  unread_count: number
  participants: {
    id: number
    first_name: string
    last_name: string
    profile_picture: string | null
  }[]
}

interface ChatMessage {
  id: number
  conversation_id: number
  sender_id: number
  body: string
  created_at: string
  sender: {
    id: number
    first_name: string
    last_name: string
    profile_picture?: { url: string }
  }
}

interface TeamMember {
  id: number
  first_name: string
  last_name: string
  profile_picture: string | null
}

const chatConversations = ref<ChatConversation[]>([])
const chatLoading = ref(true)
const selectedChat = ref<ChatConversation | null>(null)
const chatMessages = ref<ChatMessage[]>([])
const chatMessagesLoading = ref(false)
const chatReply = ref('')
const chatSending = ref(false)
const showNewChat = ref(false)
const teamMembers = ref<TeamMember[]>([])

// Estate mention (@)
interface MentionEstate {
  id: number
  name: string
  slug: string
  price: number
  currency: string
  status: string
  photos: { url: string }[]
  location?: { name: string }
}
const showMentionPicker = ref(false)
const mentionSearch = ref('')
const mentionResults = ref<MentionEstate[]>([])
const mentionLoading = ref(false)
const chatInputRef = ref<HTMLInputElement | null>(null)
let mentionSearchTimeout: ReturnType<typeof setTimeout>

function onChatInput(event: Event) {
  const input = event.target as HTMLInputElement
  const val = input.value
  const cursorPos = input.selectionStart || 0

  // Find @ before cursor
  const textBeforeCursor = val.substring(0, cursorPos)
  const atIndex = textBeforeCursor.lastIndexOf('@')

  if (atIndex >= 0 && (atIndex === 0 || textBeforeCursor[atIndex - 1] === ' ')) {
    const query = textBeforeCursor.substring(atIndex + 1)
    if (!query.includes(' ') || query.length <= 30) {
      showMentionPicker.value = true
      mentionSearch.value = query
      searchMentionEstates(query)
      return
    }
  }
  showMentionPicker.value = false
}

function searchMentionEstates(query: string) {
  clearTimeout(mentionSearchTimeout)
  mentionSearchTimeout = setTimeout(async () => {
    mentionLoading.value = true
    try {
      const res = await api<{ data: MentionEstate[] }>('/private/v1/partner/estate', {
        query: { search: query, per_page: 8 },
      })
      mentionResults.value = res.data
    } catch (e) {
      console.error('Estate mention search failed:', e)
    } finally {
      mentionLoading.value = false
    }
  }, 200)
}

function pickMentionEstate(estate: MentionEstate) {
  const input = chatInputRef.value
  if (!input) return

  const val = chatReply.value
  const cursorPos = input.selectionStart || val.length
  const textBeforeCursor = val.substring(0, cursorPos)
  const atIndex = textBeforeCursor.lastIndexOf('@')

  if (atIndex >= 0) {
    const before = val.substring(0, atIndex)
    const after = val.substring(cursorPos)
    chatReply.value = `${before}@[${estate.name}](estate:${estate.id})${after}`
  }

  showMentionPicker.value = false
  nextTick(() => input.focus())
}

function onChatInputKeydown(event: KeyboardEvent) {
  if (event.key === 'Escape' && showMentionPicker.value) {
    showMentionPicker.value = false
    event.preventDefault()
  }
}

// Estate detail modal
interface EstateDetail {
  id: number
  name: string
  slug: string
  description: string
  price: number
  currency: string
  listing_type: string
  status: string
  views: number
  photos: { id: string; url: string; name: string; order: number }[]
  address_data?: { zip?: string; street?: string; house_number?: string } | null
  created_at: string
  category?: { id: number; name: string }
  subcategory?: { id: number; name: string }
  location?: { id: number; name: string }
  user?: { id: number; first_name: string; last_name: string }
}
const showEstateDetail = ref(false)
const estateDetail = ref<EstateDetail | null>(null)
const loadingEstateDetail = ref(false)

const config = useRuntimeConfig()
const storageBaseUrl = config.public.storageBaseUrl as string

async function openEstateDetail(estateId: number) {
  showEstateDetail.value = true
  loadingEstateDetail.value = true
  try {
    estateDetail.value = await api<EstateDetail>(`/private/v1/partner/estate/${estateId}`)
  } catch (e) {
    console.error('Estate load failed:', e)
  } finally {
    loadingEstateDetail.value = false
  }
}

function closeEstateDetail() {
  showEstateDetail.value = false
  estateDetail.value = null
}

function estateDetailPhotoUrl(url: string): string {
  if (url.startsWith('http')) return url
  return storageBaseUrl + url
}

function formatEstatePrice(price: number, currency: string): string {
  if (currency === 'EUR') {
    return new Intl.NumberFormat('hu-HU', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 }).format(price)
  }
  return new Intl.NumberFormat('hu-HU', { maximumFractionDigits: 0 }).format(price) + ' Ft'
}

// Strip mention markup for previews
function stripMentions(text: string): string {
  return text.replace(/@\[([^\]]+)\]\(estate:\d+\)/g, '$1')
}

// Parse message body with estate mentions
function parseMessageBody(body: string): { type: 'text' | 'estate'; text: string; estateId?: number }[] {
  const parts: { type: 'text' | 'estate'; text: string; estateId?: number }[] = []
  const regex = /@\[([^\]]+)\]\(estate:(\d+)\)/g
  let lastIndex = 0
  let match: RegExpExecArray | null

  while ((match = regex.exec(body)) !== null) {
    if (match.index > lastIndex) {
      parts.push({ type: 'text', text: body.substring(lastIndex, match.index) })
    }
    parts.push({ type: 'estate', text: match[1]!, estateId: parseInt(match[2]!) })
    lastIndex = regex.lastIndex
  }

  if (lastIndex < body.length) {
    parts.push({ type: 'text', text: body.substring(lastIndex) })
  }

  return parts.length ? parts : [{ type: 'text', text: body }]
}

// Polling
let chatPollInterval: ReturnType<typeof setInterval> | null = null

async function loadChatConversations() {
  chatLoading.value = true
  try {
    chatConversations.value = await api<ChatConversation[]>('/private/v1/partner/chat/conversations')
  } catch (e) {
    console.error('Failed to load chat conversations', e)
  } finally {
    chatLoading.value = false
  }
}

async function openChat(conv: ChatConversation) {
  selectedChat.value = conv
  chatMessagesLoading.value = true
  try {
    const res = await api<{ data: ChatMessage[] }>(`/private/v1/partner/chat/conversations/${conv.id}/messages`)
    chatMessages.value = res.data
    conv.unread_count = 0
    scrollToBottom('chat-messages')
  } catch (e) {
    console.error('Failed to load chat messages', e)
  } finally {
    chatMessagesLoading.value = false
  }
}

async function sendChatMessage() {
  if (!chatReply.value.trim() || chatSending.value || !selectedChat.value) return
  chatSending.value = true
  try {
    const body: Record<string, unknown> = { body: chatReply.value }
    if (selectedChat.value.id === 0) {
      body.user_id = selectedChat.value.participants[0]?.id
    } else {
      body.conversation_id = selectedChat.value.id
    }

    const res = await api<{ message: ChatMessage; conversation_id: number }>('/private/v1/partner/chat/send', {
      method: 'POST',
      body,
    })

    chatMessages.value.push(res.message)
    chatReply.value = ''

    if (selectedChat.value.id === 0) {
      selectedChat.value.id = res.conversation_id
      await loadChatConversations()
    } else {
      const conv = chatConversations.value.find(c => c.id === res.conversation_id)
      if (conv) {
        conv.last_message = stripMentions(res.message.body).substring(0, 100)
        conv.last_message_at = res.message.created_at
      }
    }

    scrollToBottom('chat-messages')
  } catch (e) {
    console.error('Failed to send chat message', e)
  } finally {
    chatSending.value = false
  }
}

async function startNewChat(member: TeamMember) {
  showNewChat.value = false

  // Check if conversation already exists
  const existing = chatConversations.value.find(c =>
    !c.is_group && c.participants.some(p => p.id === member.id),
  )
  if (existing) {
    await openChat(existing)
    return
  }

  // Prepare new conversation (id=0 means not yet created)
  selectedChat.value = {
    id: 0,
    is_group: false,
    name: null,
    last_message: null,
    last_message_at: null,
    unread_count: 0,
    participants: [member],
  }
  chatMessages.value = []
}

async function loadTeamMembers() {
  try {
    teamMembers.value = await api<TeamMember[]>('/private/v1/partner/chat/members')
  } catch (e) {
    console.error(e)
  }
}

async function pollChatMessages() {
  if (!selectedChat.value || selectedChat.value.id === 0) return
  try {
    const res = await api<{ data: ChatMessage[] }>(`/private/v1/partner/chat/conversations/${selectedChat.value.id}/messages`)
    if (res.data.length > chatMessages.value.length) {
      chatMessages.value = res.data
      scrollToBottom('chat-messages')
    }
  } catch { /* silent */ }
}

// ==================
// SHARED
// ==================
function scrollToBottom(containerId: string) {
  nextTick(() => {
    const el = document.getElementById(containerId)
    if (el) el.scrollTop = el.scrollHeight
  })
}

function formatTime(dateStr: string): string {
  const d = new Date(dateStr)
  const now = new Date()
  const diff = now.getTime() - d.getTime()

  if (diff < 60000) return 'most'
  if (diff < 3600000) return Math.floor(diff / 60000) + ' perce'
  if (diff < 86400000) return Math.floor(diff / 3600000) + ' órája'

  const isToday = d.toDateString() === now.toDateString()
  if (isToday) return d.toLocaleTimeString('hu-HU', { hour: '2-digit', minute: '2-digit' })

  return d.toLocaleDateString('hu-HU', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' })
}

function formatMessageTime(dateStr: string): string {
  return new Date(dateStr).toLocaleTimeString('hu-HU', { hour: '2-digit', minute: '2-digit' })
}

function formatMessageDate(dateStr: string): string {
  const d = new Date(dateStr)
  const now = new Date()
  if (d.toDateString() === now.toDateString()) return 'Ma'
  const yesterday = new Date(now)
  yesterday.setDate(yesterday.getDate() - 1)
  if (d.toDateString() === yesterday.toDateString()) return 'Tegnap'
  return d.toLocaleDateString('hu-HU', { year: 'numeric', month: 'long', day: 'numeric' })
}

function shouldShowDateSeparator(messages: { created_at: string }[], index: number): boolean {
  if (index === 0) return true
  const prev = new Date(messages[index - 1]!.created_at).toDateString()
  const curr = new Date(messages[index]!.created_at).toDateString()
  return prev !== curr
}

onMounted(async () => {
  await Promise.all([
    loadInquiryConversations(),
    loadChatConversations(),
    loadTeamMembers(),
  ])

  chatPollInterval = setInterval(pollChatMessages, 5000)
})

onUnmounted(() => {
  if (chatPollInterval) clearInterval(chatPollInterval)
})
</script>

<template>
  <div class="flex h-[calc(100vh-7rem)] flex-col">
    <!-- Header + Tabs -->
    <div class="mb-4">
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Üzenetek</h1>
    </div>

    <div class="mb-4 flex gap-1 rounded-lg bg-gray-100 p-1 dark:bg-gray-800">
      <button
        class="flex-1 rounded-md px-4 py-2 text-sm font-medium transition-colors"
        :class="activeTab === 'inquiries'
          ? 'bg-white text-gray-900 shadow dark:bg-gray-700 dark:text-white'
          : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white'"
        @click="activeTab = 'inquiries'"
      >
        Érdeklődések
        <span
          v-if="inquiryConversations.some(c => c.unread_count > 0)"
          class="ml-1.5 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1.5 text-xs text-white"
        >
          {{ inquiryConversations.reduce((sum, c) => sum + c.unread_count, 0) }}
        </span>
      </button>
      <button
        class="flex-1 rounded-md px-4 py-2 text-sm font-medium transition-colors"
        :class="activeTab === 'chat'
          ? 'bg-white text-gray-900 shadow dark:bg-gray-700 dark:text-white'
          : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white'"
        @click="activeTab = 'chat'"
      >
        Csapat chat
        <span
          v-if="chatConversations.some(c => c.unread_count > 0)"
          class="ml-1.5 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-blue-500 px-1.5 text-xs text-white"
        >
          {{ chatConversations.reduce((sum, c) => sum + c.unread_count, 0) }}
        </span>
      </button>
    </div>

    <!-- ==================== -->
    <!-- INQUIRIES TAB -->
    <!-- ==================== -->
    <div v-if="activeTab === 'inquiries'" class="flex min-h-0 flex-1 overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
      <!-- Conversation list -->
      <div class="w-80 shrink-0 overflow-y-auto border-r border-gray-200 dark:border-gray-700" :class="{ 'hidden md:block': selectedInquiry }">
        <div v-if="inquiryLoading" class="p-6 text-center text-sm text-gray-400">Betöltés...</div>
        <div v-else-if="!inquiryConversations.length" class="p-6 text-center text-sm text-gray-400">Nincsenek érdeklődések</div>
        <div v-else>
          <button
            v-for="conv in inquiryConversations"
            :key="conv.estate_id + '-' + conv.other_user.id"
            class="flex w-full items-start gap-3 border-b border-gray-100 px-4 py-3 text-left transition hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700/50"
            :class="{ 'bg-blue-50 dark:bg-blue-900/20': selectedInquiry?.estate_id === conv.estate_id && selectedInquiry?.other_user.id === conv.other_user.id }"
            @click="openInquiry(conv)"
          >
            <img
              v-if="conv.other_user.profile_picture?.url"
              :src="conv.other_user.profile_picture.url"
              class="mt-0.5 h-10 w-10 shrink-0 rounded-full object-cover"
            >
            <div v-else class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gray-200 text-sm font-bold text-gray-600 dark:bg-gray-600 dark:text-gray-300">
              {{ conv.other_user.name.charAt(0) }}
            </div>

            <div class="min-w-0 flex-1">
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ conv.other_user.name }}</span>
                <span class="shrink-0 text-[10px] text-gray-400">{{ formatTime(conv.latest_message.created_at) }}</span>
              </div>
              <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ conv.estate.name }}</p>
              <p class="mt-0.5 truncate text-xs text-gray-400">
                <span v-if="conv.latest_message.is_from_me" class="text-gray-400">Te: </span>
                {{ conv.latest_message.message }}
              </p>
            </div>

            <span
              v-if="conv.unread_count > 0"
              class="mt-2 flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full bg-red-500 px-1.5 text-xs font-bold text-white"
            >
              {{ conv.unread_count }}
            </span>
          </button>
        </div>
      </div>

      <!-- Message area -->
      <div class="flex min-w-0 flex-1 flex-col" :class="{ 'hidden md:flex': !selectedInquiry }">
        <template v-if="selectedInquiry">
          <!-- Header -->
          <div class="flex items-center gap-3 border-b border-gray-200 px-4 py-3 dark:border-gray-700">
            <button class="rounded p-1 hover:bg-gray-100 dark:hover:bg-gray-700 md:hidden" @click="selectedInquiry = null">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            </button>
            <div class="min-w-0 flex-1">
              <p class="text-sm font-medium text-gray-900 dark:text-white">{{ selectedInquiry.other_user.name }}</p>
              <p class="truncate text-xs text-gray-500 dark:text-gray-400">
                {{ selectedInquiry.estate.name }} — {{ selectedInquiry.estate.formatted_price }}
                <span v-if="selectedInquiry.estate.location"> — {{ selectedInquiry.estate.location.name }}</span>
              </p>
            </div>
            <a
              v-if="selectedInquiry.other_user.phone"
              :href="'tel:' + selectedInquiry.other_user.phone"
              class="shrink-0 rounded-lg bg-green-100 px-3 py-1 text-xs font-medium text-green-700 hover:bg-green-200 dark:bg-green-900/30 dark:text-green-400"
            >
              {{ selectedInquiry.other_user.phone }}
            </a>
            <NuxtLink
              :to="`/estates/${selectedInquiry.estate.id}`"
              class="shrink-0 rounded-lg bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
            >
              Ingatlan
            </NuxtLink>
          </div>

          <!-- Messages -->
          <div id="inquiry-messages" class="flex-1 space-y-1 overflow-y-auto px-4 py-4">
            <div v-if="inquiryMessagesLoading" class="py-8 text-center text-sm text-gray-400">Betöltés...</div>
            <template v-else>
              <template v-for="(msg, i) in inquiryMessages" :key="msg.id">
                <div v-if="shouldShowDateSeparator(inquiryMessages, i)" class="py-2 text-center text-xs text-gray-400">
                  {{ formatMessageDate(msg.created_at) }}
                </div>
                <div class="flex" :class="msg.sender.id === auth.user?.id ? 'justify-end' : 'justify-start'">
                  <div
                    class="max-w-[75%] rounded-2xl px-4 py-2"
                    :class="msg.sender.id === auth.user?.id
                      ? 'rounded-br-md bg-blue-600 text-white'
                      : 'rounded-bl-md bg-gray-100 text-gray-900 dark:bg-gray-700 dark:text-white'"
                  >
                    <p class="whitespace-pre-wrap text-sm">{{ msg.message }}</p>
                    <p class="mt-0.5 text-[10px] opacity-60">{{ formatMessageTime(msg.created_at) }}</p>
                  </div>
                </div>
              </template>
            </template>
          </div>

          <!-- Reply input -->
          <div class="border-t border-gray-200 px-4 py-3 dark:border-gray-700">
            <form class="flex gap-2" @submit.prevent="sendInquiryReply">
              <input
                v-model="inquiryReply"
                type="text"
                placeholder="Válasz írása..."
                class="flex-1 rounded-full border border-gray-300 bg-gray-50 px-4 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                :disabled="inquirySending"
              >
              <button
                type="submit"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50"
                :disabled="!inquiryReply.trim() || inquirySending"
              >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
              </button>
            </form>
          </div>
        </template>

        <div v-else class="flex flex-1 items-center justify-center text-gray-400">
          <div class="text-center">
            <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
            </svg>
            <p class="mt-2 text-sm">Válassz egy beszélgetést</p>
          </div>
        </div>
      </div>
    </div>

    <!-- ==================== -->
    <!-- CHAT TAB -->
    <!-- ==================== -->
    <div v-if="activeTab === 'chat'" class="flex min-h-0 flex-1 overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
      <!-- Conversation list -->
      <div class="w-80 shrink-0 overflow-y-auto border-r border-gray-200 dark:border-gray-700" :class="{ 'hidden md:block': selectedChat }">
        <div class="border-b border-gray-200 p-3 dark:border-gray-700">
          <button
            class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
            @click="showNewChat = true"
          >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Új beszélgetés
          </button>
        </div>

        <div v-if="chatLoading" class="p-6 text-center text-sm text-gray-400">Betöltés...</div>
        <div v-else-if="!chatConversations.length" class="p-6 text-center text-sm text-gray-400">
          Még nincsenek beszélgetések
        </div>
        <div v-else>
          <button
            v-for="conv in chatConversations"
            :key="conv.id"
            class="flex w-full items-center gap-3 border-b border-gray-100 px-4 py-3 text-left transition hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700/50"
            :class="{ 'bg-blue-50 dark:bg-blue-900/20': selectedChat?.id === conv.id }"
            @click="openChat(conv)"
          >
            <div v-if="conv.participants[0]?.profile_picture" class="shrink-0">
              <img :src="conv.participants[0].profile_picture" class="h-10 w-10 rounded-full object-cover">
            </div>
            <div v-else class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700 dark:bg-blue-900 dark:text-blue-300">
              {{ conv.participants[0] ? conv.participants[0].last_name.charAt(0) + conv.participants[0].first_name.charAt(0) : '?' }}
            </div>

            <div class="min-w-0 flex-1">
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-900 dark:text-white">
                  {{ conv.is_group ? conv.name : conv.participants.map(p => `${p.last_name} ${p.first_name}`).join(', ') }}
                </span>
                <span v-if="conv.last_message_at" class="shrink-0 text-[10px] text-gray-400">{{ formatTime(conv.last_message_at) }}</span>
              </div>
              <p v-if="conv.last_message" class="mt-0.5 truncate text-xs text-gray-400">{{ stripMentions(conv.last_message) }}</p>
            </div>

            <span
              v-if="conv.unread_count > 0"
              class="flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full bg-blue-500 px-1.5 text-xs font-bold text-white"
            >
              {{ conv.unread_count }}
            </span>
          </button>
        </div>
      </div>

      <!-- Chat message area -->
      <div class="flex min-w-0 flex-1 flex-col" :class="{ 'hidden md:flex': !selectedChat }">
        <template v-if="selectedChat">
          <!-- Header -->
          <div class="flex items-center gap-3 border-b border-gray-200 px-4 py-3 dark:border-gray-700">
            <button class="rounded p-1 hover:bg-gray-100 dark:hover:bg-gray-700 md:hidden" @click="selectedChat = null">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            </button>
            <div v-if="selectedChat.participants[0]?.profile_picture" class="shrink-0">
              <img :src="selectedChat.participants[0].profile_picture" class="h-8 w-8 rounded-full object-cover">
            </div>
            <div v-else class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700 dark:bg-blue-900 dark:text-blue-300">
              {{ selectedChat.participants[0] ? selectedChat.participants[0].last_name.charAt(0) + selectedChat.participants[0].first_name.charAt(0) : '?' }}
            </div>
            <p class="text-sm font-medium text-gray-900 dark:text-white">
              {{ selectedChat.is_group ? selectedChat.name : selectedChat.participants.map(p => `${p.last_name} ${p.first_name}`).join(', ') }}
            </p>
          </div>

          <!-- Messages -->
          <div id="chat-messages" class="flex-1 space-y-1 overflow-y-auto px-4 py-4">
            <div v-if="chatMessagesLoading" class="py-8 text-center text-sm text-gray-400">Betöltés...</div>
            <template v-else>
              <div v-if="!chatMessages.length" class="py-8 text-center text-sm text-gray-400">
                Kezdj el beszélgetni!
              </div>
              <template v-for="(msg, i) in chatMessages" :key="msg.id">
                <div v-if="shouldShowDateSeparator(chatMessages, i)" class="py-2 text-center text-xs text-gray-400">
                  {{ formatMessageDate(msg.created_at) }}
                </div>
                <div class="flex" :class="msg.sender_id === auth.user?.id ? 'justify-end' : 'justify-start'">
                  <div class="flex max-w-[75%] gap-2" :class="msg.sender_id === auth.user?.id ? 'flex-row-reverse' : ''">
                    <div v-if="msg.sender_id !== auth.user?.id" class="mt-auto shrink-0">
                      <img v-if="msg.sender?.profile_picture?.url" :src="msg.sender.profile_picture.url" class="h-6 w-6 rounded-full object-cover">
                      <div v-else class="flex h-6 w-6 items-center justify-center rounded-full bg-gray-200 text-[10px] font-bold text-gray-600 dark:bg-gray-600 dark:text-gray-300">
                        {{ msg.sender.last_name.charAt(0) }}
                      </div>
                    </div>
                    <div
                      class="rounded-2xl px-4 py-2"
                      :class="msg.sender_id === auth.user?.id
                        ? 'rounded-br-md bg-blue-600 text-white'
                        : 'rounded-bl-md bg-gray-100 text-gray-900 dark:bg-gray-700 dark:text-white'"
                    >
                      <p class="whitespace-pre-wrap text-sm">
                        <template v-for="(part, pi) in parseMessageBody(msg.body)" :key="pi">
                          <button
                            v-if="part.type === 'estate'"
                            class="inline font-medium underline decoration-dotted"
                            :class="msg.sender_id === auth.user?.id ? 'text-blue-200 hover:text-white' : 'text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300'"
                            @click="openEstateDetail(part.estateId!)"
                          >{{ part.text }}</button>
                          <template v-else>{{ part.text }}</template>
                        </template>
                      </p>
                      <p class="mt-0.5 text-[10px] opacity-60">{{ formatMessageTime(msg.created_at) }}</p>
                    </div>
                  </div>
                </div>
              </template>
            </template>
          </div>

          <!-- Input -->
          <div class="relative border-t border-gray-200 px-4 py-3 dark:border-gray-700">
            <!-- Estate mention picker -->
            <div
              v-if="showMentionPicker"
              class="absolute bottom-full left-4 right-4 mb-1 max-h-64 overflow-y-auto rounded-xl border border-gray-200 bg-white shadow-lg dark:border-gray-600 dark:bg-gray-700"
            >
              <div class="border-b border-gray-100 px-3 py-2 dark:border-gray-600">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Ingatlan hivatkozás</p>
              </div>
              <div v-if="mentionLoading" class="px-3 py-4 text-center text-xs text-gray-400">Keresés...</div>
              <div v-else-if="!mentionResults.length" class="px-3 py-4 text-center text-xs text-gray-400">Nincs találat</div>
              <button
                v-for="estate in mentionResults"
                :key="estate.id"
                class="flex w-full items-center gap-3 px-3 py-2 text-left hover:bg-gray-50 dark:hover:bg-gray-600"
                @click="pickMentionEstate(estate)"
              >
                <div class="h-8 w-10 shrink-0 overflow-hidden rounded bg-gray-200 dark:bg-gray-500">
                  <img
                    v-if="estate.photos?.length"
                    :src="estate.photos[0]!.url.startsWith('http') ? estate.photos[0]!.url : storageBaseUrl + estate.photos[0]!.url"
                    class="h-full w-full object-cover"
                  >
                </div>
                <div class="min-w-0 flex-1">
                  <p class="truncate text-sm font-medium text-gray-900 dark:text-white">{{ estate.name }}</p>
                  <p class="text-xs text-gray-500 dark:text-gray-400">
                    {{ estate.location?.name }}
                  </p>
                </div>
              </button>
            </div>

            <form class="flex gap-2" @submit.prevent="sendChatMessage">
              <input
                ref="chatInputRef"
                v-model="chatReply"
                type="text"
                placeholder="Üzenet írása... (@ = ingatlan hivatkozás)"
                class="flex-1 rounded-full border border-gray-300 bg-gray-50 px-4 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                :disabled="chatSending"
                @input="onChatInput"
                @keydown="onChatInputKeydown"
              >
              <button
                type="submit"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50"
                :disabled="!chatReply.trim() || chatSending"
              >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
              </button>
            </form>
          </div>
        </template>

        <div v-else class="flex flex-1 items-center justify-center text-gray-400">
          <div class="text-center">
            <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
            </svg>
            <p class="mt-2 text-sm">Válassz egy beszélgetést vagy indíts újat</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Estate detail modal -->
    <Teleport to="body">
      <div
        v-if="showEstateDetail"
        class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto pt-10 pb-10"
      >
        <div class="fixed inset-0 bg-black/50" @click="closeEstateDetail" />
        <div class="relative z-10 w-full max-w-2xl rounded-2xl border border-gray-200 bg-white shadow-2xl dark:border-gray-700 dark:bg-gray-800">
          <div v-if="loadingEstateDetail" class="flex items-center justify-center py-20">
            <svg class="h-8 w-8 animate-spin text-blue-500" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
            </svg>
          </div>
          <template v-else-if="estateDetail">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-700">
              <div class="min-w-0 flex-1">
                <h3 class="truncate text-lg font-semibold text-gray-900 dark:text-gray-100">{{ estateDetail.name }}</h3>
                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                  <span v-if="estateDetail.location">{{ estateDetail.location.name }}</span>
                  <span v-if="estateDetail.category"> · {{ estateDetail.category.name }}</span>
                </p>
              </div>
              <div class="flex items-center gap-2">
                <NuxtLink
                  :to="`/estates/${estateDetail.id}`"
                  class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700"
                  @click="closeEstateDetail"
                >
                  Megnyitás
                </NuxtLink>
                <button class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700" @click="closeEstateDetail">
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
              </div>
            </div>
            <div v-if="estateDetail.photos?.length" class="flex gap-1 overflow-x-auto p-4">
              <img
                v-for="photo in estateDetail.photos.slice(0, 5)"
                :key="photo.id"
                :src="estateDetailPhotoUrl(photo.url)"
                class="h-40 w-auto shrink-0 rounded-lg object-cover"
              >
            </div>
            <div class="grid grid-cols-3 gap-4 border-t border-gray-100 px-6 py-4 dark:border-gray-700">
              <div>
                <p class="text-xs text-gray-500">Ár</p>
                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ formatEstatePrice(estateDetail.price, estateDetail.currency) }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Státusz</p>
                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ estateDetail.status }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Megtekintések</p>
                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ estateDetail.views }}</p>
              </div>
            </div>
          </template>
        </div>
      </div>
    </Teleport>

    <!-- New chat modal -->
    <Teleport to="body">
      <div v-if="showNewChat" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @click.self="showNewChat = false">
        <div class="mx-4 w-full max-w-sm rounded-xl bg-white p-6 shadow-xl dark:bg-gray-800">
          <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Új beszélgetés</h3>
          <div v-if="!teamMembers.length" class="py-4 text-center text-sm text-gray-400">Nincs elérhető csapattag</div>
          <div v-else class="max-h-64 space-y-1 overflow-y-auto">
            <button
              v-for="member in teamMembers"
              :key="member.id"
              class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left hover:bg-gray-50 dark:hover:bg-gray-700"
              @click="startNewChat(member)"
            >
              <img v-if="member.profile_picture" :src="member.profile_picture" class="h-8 w-8 rounded-full object-cover">
              <div v-else class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700 dark:bg-blue-900 dark:text-blue-300">
                {{ member.last_name.charAt(0) }}{{ member.first_name.charAt(0) }}
              </div>
              <span class="text-sm font-medium text-gray-900 dark:text-white">{{ member.last_name }} {{ member.first_name }}</span>
            </button>
          </div>
          <button
            class="mt-4 w-full rounded-lg px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="showNewChat = false"
          >
            Mégse
          </button>
        </div>
      </div>
    </Teleport>
  </div>
</template>
