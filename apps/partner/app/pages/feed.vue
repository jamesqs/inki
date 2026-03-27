<script setup lang="ts">
interface FeedUser {
  id: number
  first_name: string
  last_name: string
  profile_picture?: { url: string } | null
}

interface FeedComment {
  id: number
  user_id: number
  body: string
  created_at: string
  user: FeedUser
}

interface FeedItem {
  id: number
  user_id: number
  type: string
  body: string | null
  estate_id: number | null
  metadata: Record<string, any> | null
  created_at: string
  user: FeedUser
  estate?: { id: number; name: string; slug: string; thumbnail?: string | null } | null
  comments: FeedComment[]
}

const { api } = useApi()
const auth = useAuthStore()
const config = useRuntimeConfig()
const storageBaseUrl = config.public.storageBaseUrl as string

const items = ref<FeedItem[]>([])
const loading = ref(true)
const page = ref(1)
const lastPage = ref(1)
const loadingMore = ref(false)

// New post
const newPostBody = ref('')
const posting = ref(false)
const selectedImages = ref<File[]>([])
const imagePreviews = ref<string[]>([])
const imageInput = ref<HTMLInputElement | null>(null)

function onImagesSelected(event: Event) {
  const files = Array.from((event.target as HTMLInputElement).files || [])
  const remaining = 4 - selectedImages.value.length
  const toAdd = files.slice(0, remaining)
  selectedImages.value.push(...toAdd)
  for (const file of toAdd) {
    imagePreviews.value.push(URL.createObjectURL(file))
  }
  if (imageInput.value) imageInput.value.value = ''
}

function removeImage(index: number) {
  URL.revokeObjectURL(imagePreviews.value[index])
  selectedImages.value.splice(index, 1)
  imagePreviews.value.splice(index, 1)
}

function openImagePicker() {
  imageInput.value?.click()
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

async function openEstateDetail(estateId: number) {
  showEstateDetail.value = true
  loadingEstateDetail.value = true
  try {
    const res = await api<EstateDetail>(`/private/v1/partner/estate/${estateId}`)
    estateDetail.value = res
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

// Estate picker
interface PickerEstate {
  id: number
  name: string
  slug: string
  price: number
  currency: string
  status: string
  photos: { url: string }[]
  location?: { name: string }
}
const showEstatePicker = ref(false)
const estateSearch = ref('')
const estateResults = ref<PickerEstate[]>([])
const loadingEstates = ref(false)
const selectedEstate = ref<PickerEstate | null>(null)
let estateSearchTimeout: ReturnType<typeof setTimeout>

function openEstatePicker() {
  showEstatePicker.value = true
  estateSearch.value = ''
  searchEstates()
}

function searchEstates() {
  clearTimeout(estateSearchTimeout)
  estateSearchTimeout = setTimeout(async () => {
    loadingEstates.value = true
    try {
      const res = await api<{ data: PickerEstate[] }>('/private/v1/partner/estate', {
        query: { search: estateSearch.value, per_page: 10 },
      })
      estateResults.value = res.data
    } catch (e) {
      console.error('Estate search failed:', e)
    } finally {
      loadingEstates.value = false
    }
  }, 300)
}

function pickEstate(estate: PickerEstate) {
  selectedEstate.value = estate
  showEstatePicker.value = false
}

function removeSelectedEstate() {
  selectedEstate.value = null
}

function estatePhotoUrl(estate: PickerEstate): string {
  if (!estate.photos?.length) return ''
  const url = estate.photos[0].url
  if (url.startsWith('http')) return url
  return storageBaseUrl + url
}

function formatPickerPrice(price: number, currency: string): string {
  if (currency === 'EUR') {
    return new Intl.NumberFormat('hu-HU', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 }).format(price)
  }
  return new Intl.NumberFormat('hu-HU', { maximumFractionDigits: 0 }).format(price) + ' Ft'
}

// Comments
const commentTexts = ref<Record<number, string>>({})
const commentingId = ref<number | null>(null)
const expandedComments = ref<Set<number>>(new Set())

// Menu
const openMenuId = ref<number | null>(null)

async function loadFeed(append = false) {
  if (append) loadingMore.value = true
  else loading.value = true

  try {
    const res = await api<{ data: FeedItem[]; last_page: number }>('/private/v1/partner/feed', {
      query: { page: page.value },
    })
    if (append) {
      items.value.push(...res.data)
    } else {
      items.value = res.data
    }
    lastPage.value = res.last_page
  } catch (e) {
    console.error('Feed load failed:', e)
  } finally {
    loading.value = false
    loadingMore.value = false
  }
}

async function createPost() {
  const hasContent = newPostBody.value.trim() || selectedImages.value.length || selectedEstate.value
  if (!hasContent || posting.value) return
  posting.value = true
  try {
    const formData = new FormData()
    if (newPostBody.value.trim()) formData.append('body', newPostBody.value)
    if (selectedEstate.value) formData.append('estate_id', String(selectedEstate.value.id))
    for (const file of selectedImages.value) {
      formData.append('images[]', file)
    }

    const item = await api<FeedItem>('/private/v1/partner/feed', {
      method: 'POST',
      body: formData,
    })
    item.comments = item.comments || []
    items.value.unshift(item)
    newPostBody.value = ''
    imagePreviews.value.forEach(url => URL.revokeObjectURL(url))
    selectedImages.value = []
    imagePreviews.value = []
    selectedEstate.value = null
  } catch (e) {
    console.error('Post failed:', e)
  } finally {
    posting.value = false
  }
}

async function deletePost(id: number) {
  if (!confirm('Biztosan törlöd a posztot?')) return
  await api(`/private/v1/partner/feed/${id}`, { method: 'DELETE' })
  items.value = items.value.filter(i => i.id !== id)
  openMenuId.value = null
}

async function addComment(itemId: number) {
  const body = commentTexts.value[itemId]?.trim()
  if (!body) return
  commentingId.value = itemId
  try {
    const comment = await api<FeedComment>(`/private/v1/partner/feed/${itemId}/comment`, {
      method: 'POST',
      body: { body },
    })
    const item = items.value.find(i => i.id === itemId)
    if (item) item.comments.push(comment)
    commentTexts.value[itemId] = ''
    expandedComments.value.add(itemId)
  } catch (e) {
    console.error('Comment failed:', e)
  } finally {
    commentingId.value = null
  }
}

async function deleteComment(commentId: number, itemId: number) {
  await api(`/private/v1/partner/feed/comment/${commentId}`, { method: 'DELETE' })
  const item = items.value.find(i => i.id === itemId)
  if (item) item.comments = item.comments.filter(c => c.id !== commentId)
}

function loadMore() {
  if (page.value >= lastPage.value) return
  page.value++
  loadFeed(true)
}

function toggleComments(itemId: number) {
  if (expandedComments.value.has(itemId)) {
    expandedComments.value.delete(itemId)
  } else {
    expandedComments.value.add(itemId)
  }
}

function toggleMenu(itemId: number) {
  openMenuId.value = openMenuId.value === itemId ? null : itemId
}

function thumbnailUrl(url: string): string {
  if (url.startsWith('http')) return url
  return storageBaseUrl + url
}

function feedImageUrl(url: string): string {
  if (url.startsWith('http')) return url
  return storageBaseUrl + url
}

function postImages(item: FeedItem): { url: string; name: string }[] {
  return item.metadata?.images || []
}

function userAvatar(user: FeedUser): string {
  return user.profile_picture?.url || ''
}

function userInitials(user: FeedUser): string {
  return (user.last_name?.[0] || '') + (user.first_name?.[0] || '')
}

function userName(user: FeedUser): string {
  return `${user.last_name} ${user.first_name}`
}

function timeAgo(dateStr: string): string {
  const diff = Date.now() - new Date(dateStr).getTime()
  const mins = Math.floor(diff / 60000)
  if (mins < 1) return 'most'
  if (mins < 60) return `${mins} perce`
  const hours = Math.floor(mins / 60)
  if (hours < 24) return `${hours} órája`
  const days = Math.floor(hours / 24)
  if (days < 30) return `${days} napja`
  return new Date(dateStr).toLocaleDateString('hu-HU')
}

function formatDate(dateStr: string): string {
  return new Date(dateStr).toLocaleDateString('hu-HU', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

const eventLabels: Record<string, string> = {
  estate_created: 'új hirdetést hozott létre',
  estate_updated: 'hirdetést módosított',
  estate_deleted: 'hirdetést törölt',
  estate_submitted: 'hirdetést küldött be elbírálásra',
  estate_approved: 'hirdetése jóváhagyásra került',
  estate_rejected: 'hirdetése elutasításra került',
  estate_photos_added: 'képeket töltött fel',
  boost_started: 'kiemelést indított',
  boost_ended: 'kiemelése lejárt',
  member_joined: 'csatlakozott az irodához',
}

const eventIcons: Record<string, string> = {
  estate_created: 'M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z',
  estate_updated: 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
  estate_deleted: 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
  estate_submitted: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
  estate_approved: 'M5 13l4 4L19 7',
  estate_rejected: 'M6 18L18 6M6 6l12 12',
  estate_photos_added: 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
  boost_started: 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6',
  boost_ended: 'M13 17h8m0 0V9m0 8l-8-8-4 4-6-6',
  member_joined: 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z',
}

const eventColors: Record<string, string> = {
  estate_created: 'bg-blue-100 text-blue-600 dark:bg-blue-900/50 dark:text-blue-400',
  estate_updated: 'bg-indigo-100 text-indigo-600 dark:bg-indigo-900/50 dark:text-indigo-400',
  estate_deleted: 'bg-red-100 text-red-600 dark:bg-red-900/50 dark:text-red-400',
  estate_submitted: 'bg-amber-100 text-amber-600 dark:bg-amber-900/50 dark:text-amber-400',
  estate_approved: 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/50 dark:text-emerald-400',
  estate_rejected: 'bg-red-100 text-red-600 dark:bg-red-900/50 dark:text-red-400',
  estate_photos_added: 'bg-cyan-100 text-cyan-600 dark:bg-cyan-900/50 dark:text-cyan-400',
  boost_started: 'bg-violet-100 text-violet-600 dark:bg-violet-900/50 dark:text-violet-400',
  boost_ended: 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400',
  member_joined: 'bg-teal-100 text-teal-600 dark:bg-teal-900/50 dark:text-teal-400',
}

function eventLabel(type: string): string {
  return eventLabels[type] || type
}

// Sidebar: recent activity (non-post events)
const recentEvents = computed(() => {
  return items.value.filter(i => i.type !== 'post').slice(0, 8)
})

// Sidebar: team members who posted
const activeMembers = computed(() => {
  const seen = new Set<number>()
  const members: FeedUser[] = []
  for (const item of items.value) {
    if (!seen.has(item.user.id)) {
      seen.add(item.user.id)
      members.push(item.user)
    }
  }
  return members.slice(0, 6)
})

// User mention (@) in feed post
interface CompanyMember {
  id: number
  first_name: string
  last_name: string
  email: string
  profile_picture_id: number | null
  profile_picture: { id: number; url: string } | null
}
const companyMembers = ref<CompanyMember[]>([])
const showUserMention = ref(false)
const userMentionSearch = ref('')
const postTextarea = ref<HTMLTextAreaElement | null>(null)

async function loadCompanyMembers() {
  try {
    const res = await api<{ data: CompanyMember[] }>('/private/v1/partner/company/members')
    companyMembers.value = res.data
  } catch { /* silent */ }
}

const filteredMembers = computed(() => {
  const q = userMentionSearch.value.toLowerCase()
  return companyMembers.value.filter(m =>
    m.id !== auth.user?.id &&
    (`${m.last_name} ${m.first_name}`.toLowerCase().includes(q) || m.email.toLowerCase().includes(q)),
  ).slice(0, 6)
})

function onPostInput(event: Event) {
  const textarea = event.target as HTMLTextAreaElement
  const val = textarea.value
  const cursorPos = textarea.selectionStart || 0
  const textBeforeCursor = val.substring(0, cursorPos)
  const atIndex = textBeforeCursor.lastIndexOf('@')

  if (atIndex >= 0 && (atIndex === 0 || textBeforeCursor[atIndex - 1] === ' ' || textBeforeCursor[atIndex - 1] === '\n')) {
    const query = textBeforeCursor.substring(atIndex + 1)
    if (!query.includes(' ') || query.length <= 20) {
      showUserMention.value = true
      userMentionSearch.value = query
      return
    }
  }
  showUserMention.value = false
}

function pickUserMention(member: CompanyMember) {
  const textarea = postTextarea.value
  if (!textarea) return

  const val = newPostBody.value
  const cursorPos = textarea.selectionStart || val.length
  const textBeforeCursor = val.substring(0, cursorPos)
  const atIndex = textBeforeCursor.lastIndexOf('@')

  if (atIndex >= 0) {
    const before = val.substring(0, atIndex)
    const after = val.substring(cursorPos)
    const name = `${member.last_name} ${member.first_name}`
    newPostBody.value = `${before}@[${name}](user:${member.id}) ${after}`
  }

  showUserMention.value = false
  nextTick(() => textarea.focus())
}

function onPostKeydown(event: KeyboardEvent) {
  if (event.key === 'Escape' && showUserMention.value) {
    showUserMention.value = false
    event.preventDefault()
  }
}

// Parse post body with user mentions
function parsePostBody(body: string): { type: 'text' | 'user'; text: string; userId?: number }[] {
  const parts: { type: 'text' | 'user'; text: string; userId?: number }[] = []
  const regex = /@\[([^\]]+)\]\(user:(\d+)\)/g
  let lastIndex = 0
  let match: RegExpExecArray | null

  while ((match = regex.exec(body)) !== null) {
    if (match.index > lastIndex) {
      parts.push({ type: 'text', text: body.substring(lastIndex, match.index) })
    }
    parts.push({ type: 'user', text: match[1]!, userId: parseInt(match[2]!) })
    lastIndex = regex.lastIndex
  }

  if (lastIndex < body.length) {
    parts.push({ type: 'text', text: body.substring(lastIndex) })
  }

  return parts.length ? parts : [{ type: 'text', text: body }]
}

onMounted(() => {
  loadFeed()
  loadCompanyMembers()
})
</script>

<template>
  <div class="mx-auto flex max-w-6xl gap-6">
    <!-- Main feed column -->
    <div class="min-w-0 flex-1">
      <!-- Post Something -->
      <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="border-b border-gray-100 px-5 py-3 dark:border-gray-700">
          <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Új bejegyzés</h2>
        </div>
        <div class="p-5">
          <div class="flex gap-3">
            <img
              v-if="auth.user?.profile_picture?.url"
              :src="auth.user.profile_picture.url"
              :alt="auth.user?.name"
              class="h-10 w-10 shrink-0 rounded-full object-cover"
            >
            <div
              v-else-if="auth.user"
              class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-sm font-bold text-white"
            >
              {{ auth.initials }}
            </div>
            <div class="relative min-w-0 flex-1">
              <textarea
                ref="postTextarea"
                v-model="newPostBody"
                rows="3"
                placeholder="Mi jár a fejedben?... (@ = felhasználó jelölés)"
                class="w-full resize-none rounded-xl border-0 bg-gray-50 px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:bg-gray-100 focus:ring-0 focus:outline-none dark:bg-gray-700/50 dark:text-gray-100 dark:placeholder:text-gray-500 dark:focus:bg-gray-700"
                @keydown.ctrl.enter="createPost"
                @keydown.meta.enter="createPost"
                @input="onPostInput"
                @keydown="onPostKeydown"
              />
              <!-- User mention dropdown -->
              <div
                v-if="showUserMention && filteredMembers.length"
                class="absolute left-0 right-0 top-full z-20 mt-1 max-h-48 overflow-y-auto rounded-xl border border-gray-200 bg-white shadow-lg dark:border-gray-600 dark:bg-gray-700"
              >
                <button
                  v-for="member in filteredMembers"
                  :key="member.id"
                  class="flex w-full items-center gap-3 px-3 py-2 text-left hover:bg-gray-50 dark:hover:bg-gray-600"
                  @mousedown.prevent="pickUserMention(member)"
                >
                  <img
                    v-if="member.profile_picture?.url"
                    :src="member.profile_picture.url.startsWith('http') ? member.profile_picture.url : storageBaseUrl + member.profile_picture.url"
                    class="h-7 w-7 rounded-full object-cover"
                  >
                  <div v-else class="flex h-7 w-7 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700 dark:bg-blue-900 dark:text-blue-300">
                    {{ (member.last_name?.[0] || '') + (member.first_name?.[0] || '') }}
                  </div>
                  <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ member.last_name }} {{ member.first_name }}</p>
                    <p class="text-xs text-gray-400">{{ member.email }}</p>
                  </div>
                </button>
              </div>
            </div>
          </div>

          <!-- Selected estate preview -->
          <div v-if="selectedEstate" class="mx-1 mt-3 flex items-center gap-3 rounded-xl border border-blue-200 bg-blue-50 p-2.5 dark:border-blue-800 dark:bg-blue-900/20">
            <div class="h-12 w-16 shrink-0 overflow-hidden rounded-lg bg-gray-200 dark:bg-gray-600">
              <img
                v-if="estatePhotoUrl(selectedEstate)"
                :src="estatePhotoUrl(selectedEstate)"
                :alt="selectedEstate.name"
                class="h-full w-full object-cover"
              >
              <svg v-else class="mx-auto mt-2 h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
              </svg>
            </div>
            <div class="min-w-0 flex-1">
              <p class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">{{ selectedEstate.name }}</p>
              <p class="text-xs text-gray-500 dark:text-gray-400">
                {{ formatPickerPrice(selectedEstate.price, selectedEstate.currency) }}
                <span v-if="selectedEstate.location"> · {{ selectedEstate.location.name }}</span>
              </p>
            </div>
            <button
              class="shrink-0 rounded-lg p-1 text-gray-400 transition hover:bg-gray-200 hover:text-gray-600 dark:hover:bg-gray-600"
              @click="removeSelectedEstate"
            >
              <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
          </div>

          <!-- Image previews -->
          <div v-if="imagePreviews.length" class="mt-3 flex flex-wrap gap-2 px-1">
            <div
              v-for="(preview, idx) in imagePreviews"
              :key="idx"
              class="group relative h-20 w-20 overflow-hidden rounded-lg"
            >
              <img :src="preview" class="h-full w-full object-cover" />
              <button
                class="absolute right-1 top-1 flex h-5 w-5 items-center justify-center rounded-full bg-black/60 text-white opacity-0 transition group-hover:opacity-100"
                @click="removeImage(idx)"
              >
                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg>
              </button>
            </div>
          </div>

          <input
            ref="imageInput"
            type="file"
            accept="image/*"
            multiple
            class="hidden"
            @change="onImagesSelected"
          >

          <div class="mt-3 flex items-center justify-between border-t border-gray-100 pt-3 dark:border-gray-700">
            <div class="flex items-center gap-2">
              <button
                v-if="selectedImages.length < 4"
                type="button"
                class="flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-sm font-medium text-gray-500 transition hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300"
                @click="openImagePicker"
              >
                <svg class="h-5 w-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Kép
              </button>
              <button
                v-if="!selectedEstate"
                type="button"
                class="flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-sm font-medium text-gray-500 transition hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300"
                @click="openEstatePicker"
              >
                <svg class="h-5 w-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                Hirdetés
              </button>
              <span v-if="selectedImages.length" class="text-xs text-gray-400">{{ selectedImages.length }}/4</span>
            </div>
            <button
              :disabled="posting || (!newPostBody.trim() && !selectedImages.length && !selectedEstate)"
              class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 disabled:opacity-40"
              @click="createPost"
            >
              <svg v-if="posting" class="mr-1.5 inline h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
              </svg>
              {{ posting ? 'Küldés...' : 'Közzététel' }}
            </button>
          </div>
        </div>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="mt-8 flex items-center justify-center gap-2 text-sm text-gray-400">
        <svg class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
        </svg>
        Betöltés...
      </div>

      <!-- Feed items -->
      <div v-else class="mt-5 space-y-5">
        <div v-if="!items.length" class="rounded-2xl border border-gray-200 bg-white p-12 text-center dark:border-gray-700 dark:bg-gray-800">
          <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
          </svg>
          <p class="mt-3 text-sm font-medium text-gray-500 dark:text-gray-400">Még nincs tartalom a hírfolyamban</p>
          <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Írj egy posztot, vagy várj az iroda eseményeire!</p>
        </div>

        <!-- Event items (compact inline) -->
        <div
          v-for="item in items"
          :key="item.id"
        >
          <div
            v-if="item.type !== 'post'"
            class="flex items-center gap-3 px-4 py-2"
          >
            <div
              class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full"
              :class="eventColors[item.type] || 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400'"
            >
              <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="eventIcons[item.type] || 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'" />
              </svg>
            </div>
            <div class="min-w-0 flex-1">
              <p class="text-sm text-gray-700 dark:text-gray-300">
                <span class="font-semibold text-gray-900 dark:text-gray-100">{{ userName(item.user) }}</span>
                {{ eventLabel(item.type) }}
                <button
                  v-if="item.estate"
                  class="font-medium text-blue-600 hover:underline dark:text-blue-400"
                  @click="openEstateDetail(item.estate.id)"
                >
                  {{ item.estate.name }}
                </button>
              </p>
              <div class="mt-0.5 flex items-center gap-2">
                <span class="text-xs text-gray-400">{{ timeAgo(item.created_at) }}</span>
                <span
                  v-if="item.type === 'boost_started' && item.metadata?.daily_bid"
                  class="inline-flex items-center gap-1 rounded-full bg-violet-100 px-2 py-0.5 text-[11px] font-medium text-violet-700 dark:bg-violet-900/40 dark:text-violet-300"
                >
                  {{ item.metadata.daily_bid }} kredit/nap
                </span>
              </div>
            </div>
          </div>

          <!-- Post card (full) -->
          <div
            v-else
            class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
          >
          <!-- Post header -->
          <div class="flex items-center gap-3 px-5 pt-5">
            <img
              v-if="userAvatar(item.user)"
              :src="userAvatar(item.user)"
              :alt="userName(item.user)"
              class="h-11 w-11 rounded-full object-cover ring-2 ring-white dark:ring-gray-800"
            >
            <div
              v-else
              class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-sm font-bold text-white ring-2 ring-white dark:ring-gray-800"
            >
              {{ userInitials(item.user) }}
            </div>
            <div class="min-w-0 flex-1">
              <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                {{ userName(item.user) }}
              </p>
              <p class="text-xs text-gray-400">{{ formatDate(item.created_at) }}</p>
            </div>
            <!-- Menu -->
            <div v-if="item.user_id === auth.user?.id" class="relative">
              <button
                class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300"
                @click="toggleMenu(item.id)"
              >
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                  <circle cx="12" cy="6" r="1.5" />
                  <circle cx="12" cy="12" r="1.5" />
                  <circle cx="12" cy="18" r="1.5" />
                </svg>
              </button>
              <div
                v-if="openMenuId === item.id"
                class="absolute right-0 z-10 mt-1 w-36 rounded-xl border border-gray-200 bg-white py-1 shadow-lg dark:border-gray-600 dark:bg-gray-700"
              >
                <button
                  class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/30"
                  @click="deletePost(item.id)"
                >
                  <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                  Törlés
                </button>
              </div>
            </div>
          </div>

          <!-- Post body -->
          <div class="px-5 pt-3 pb-1">
            <p v-if="item.body" class="whitespace-pre-line text-sm leading-relaxed text-gray-700 dark:text-gray-300">
              <template v-for="(part, pi) in parsePostBody(item.body)" :key="pi">
                <span
                  v-if="part.type === 'user'"
                  class="inline rounded bg-blue-100 px-1 font-semibold text-blue-700 dark:bg-blue-900/40 dark:text-blue-300"
                >@{{ part.text }}</span>
                <template v-else>{{ part.text }}</template>
              </template>
            </p>

            <!-- Estate card -->
            <button
              v-if="item.estate"
              type="button"
              class="mt-3 flex w-full items-center gap-4 rounded-xl border border-gray-100 bg-gray-50 p-3 text-left transition hover:border-blue-200 hover:bg-blue-50/50 dark:border-gray-600 dark:bg-gray-700/50 dark:hover:border-blue-700 dark:hover:bg-blue-900/20"
              @click="openEstateDetail(item.estate.id)"
            >
              <div class="h-14 w-20 shrink-0 overflow-hidden rounded-lg bg-gray-200 dark:bg-gray-600">
                <img
                  v-if="item.estate.thumbnail"
                  :src="thumbnailUrl(item.estate.thumbnail)"
                  :alt="item.estate.name"
                  class="h-full w-full object-cover"
                >
                <svg v-else class="mx-auto mt-3 h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
              </div>
              <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">{{ item.estate.name }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Ingatlan megtekintése</p>
              </div>
              <svg class="h-5 w-5 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </button>
          </div>

          <!-- Post images -->
          <div v-if="postImages(item).length" class="px-2 pb-1">
            <!-- 1 image -->
            <div v-if="postImages(item).length === 1" class="overflow-hidden rounded-xl">
              <img
                :src="feedImageUrl(postImages(item)[0].url)"
                :alt="postImages(item)[0].name"
                class="max-h-[500px] w-full cursor-pointer object-cover transition hover:scale-[1.02]"
              >
            </div>

            <!-- 2 images -->
            <div v-else-if="postImages(item).length === 2" class="grid h-72 grid-cols-2 gap-1 overflow-hidden rounded-xl">
              <img
                v-for="(img, imgIdx) in postImages(item)"
                :key="imgIdx"
                :src="feedImageUrl(img.url)"
                :alt="img.name"
                class="h-full w-full cursor-pointer object-cover transition hover:scale-[1.02]"
              >
            </div>

            <!-- 3 images: 1 big left + 2 stacked right -->
            <div v-else-if="postImages(item).length === 3" class="grid h-80 grid-cols-2 grid-rows-2 gap-1 overflow-hidden rounded-xl">
              <img
                :src="feedImageUrl(postImages(item)[0].url)"
                :alt="postImages(item)[0].name"
                class="row-span-2 h-full w-full cursor-pointer object-cover transition hover:scale-[1.02]"
              >
              <img
                :src="feedImageUrl(postImages(item)[1].url)"
                :alt="postImages(item)[1].name"
                class="h-full w-full cursor-pointer object-cover transition hover:scale-[1.02]"
              >
              <img
                :src="feedImageUrl(postImages(item)[2].url)"
                :alt="postImages(item)[2].name"
                class="h-full w-full cursor-pointer object-cover transition hover:scale-[1.02]"
              >
            </div>

            <!-- 4 images: 2x2 grid -->
            <div v-else class="grid h-80 grid-cols-2 grid-rows-2 gap-1 overflow-hidden rounded-xl">
              <img
                v-for="(img, imgIdx) in postImages(item).slice(0, 4)"
                :key="imgIdx"
                :src="feedImageUrl(img.url)"
                :alt="img.name"
                class="h-full w-full cursor-pointer object-cover transition hover:scale-[1.02]"
              >
            </div>
          </div>

          <!-- Engagement bar -->
          <div class="mx-5 mt-3 flex items-center justify-between border-t border-gray-100 py-2 dark:border-gray-700">
            <button
              class="flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-medium transition"
              :class="expandedComments.has(item.id) ? 'text-blue-600 bg-blue-50 dark:text-blue-400 dark:bg-blue-900/30' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300'"
              @click="toggleComments(item.id)"
            >
              <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
              </svg>
              {{ item.comments.length }} hozzászólás
            </button>
            <span class="text-xs text-gray-400">{{ timeAgo(item.created_at) }}</span>
          </div>

          <!-- Comments section (expandable) -->
          <div
            v-if="expandedComments.has(item.id) || item.comments.length === 0"
            class="border-t border-gray-100 bg-gray-50/50 px-5 py-4 dark:border-gray-700 dark:bg-gray-800/50"
          >
            <!-- Existing comments -->
            <div v-if="item.comments.length" class="mb-4 space-y-3">
              <div v-for="comment in item.comments" :key="comment.id" class="flex gap-3">
                <img
                  v-if="userAvatar(comment.user)"
                  :src="userAvatar(comment.user)"
                  :alt="userName(comment.user)"
                  class="h-8 w-8 shrink-0 rounded-full object-cover"
                >
                <div
                  v-else
                  class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-200 text-[11px] font-bold text-gray-600 dark:bg-gray-600 dark:text-gray-300"
                >
                  {{ userInitials(comment.user) }}
                </div>
                <div class="min-w-0 flex-1">
                  <div class="rounded-xl bg-white px-3.5 py-2.5 shadow-sm dark:bg-gray-700">
                    <p class="text-xs font-semibold text-gray-900 dark:text-gray-100">{{ userName(comment.user) }}</p>
                    <p class="mt-0.5 text-sm text-gray-700 dark:text-gray-300">{{ comment.body }}</p>
                  </div>
                  <div class="mt-1 flex items-center gap-3 px-1">
                    <span class="text-[11px] text-gray-400">{{ timeAgo(comment.created_at) }}</span>
                    <button
                      v-if="comment.user_id === auth.user?.id"
                      class="text-[11px] text-gray-400 transition hover:text-red-500"
                      @click="deleteComment(comment.id, item.id)"
                    >
                      Törlés
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Write comment -->
            <div class="flex gap-3">
              <img
                v-if="auth.user?.profile_picture?.url"
                :src="auth.user.profile_picture.url"
                :alt="auth.user?.name"
                class="h-8 w-8 shrink-0 rounded-full object-cover"
              >
              <div
                v-else-if="auth.user"
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-200 text-[11px] font-bold text-gray-600 dark:bg-gray-600 dark:text-gray-300"
              >
                {{ auth.initials }}
              </div>
              <div class="relative min-w-0 flex-1">
                <input
                  v-model="commentTexts[item.id]"
                  type="text"
                  placeholder="Írj hozzászólást..."
                  class="w-full rounded-full border border-gray-200 bg-white py-2.5 pl-4 pr-12 text-sm text-gray-900 placeholder:text-gray-400 focus:border-blue-400 focus:ring-1 focus:ring-blue-400 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 dark:placeholder:text-gray-500"
                  @keydown.enter="addComment(item.id)"
                >
                <button
                  :disabled="commentingId === item.id || !commentTexts[item.id]?.trim()"
                  class="absolute right-2 top-1/2 -translate-y-1/2 rounded-full p-1.5 text-blue-500 transition hover:bg-blue-50 disabled:opacity-30 dark:hover:bg-blue-900/30"
                  @click="addComment(item.id)"
                >
                  <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z" />
                  </svg>
                </button>
              </div>
            </div>
          </div>
          </div><!-- /post card -->
        </div><!-- /item wrapper -->

        <!-- Load more -->
        <div v-if="page < lastPage" class="text-center">
          <button
            :disabled="loadingMore"
            class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-8 py-2.5 text-sm font-medium text-gray-600 shadow-sm transition hover:bg-gray-50 disabled:opacity-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            @click="loadMore"
          >
            <svg v-if="loadingMore" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
            </svg>
            {{ loadingMore ? 'Betöltés...' : 'Korábbi bejegyzések' }}
          </button>
        </div>
      </div>
    </div>

    <!-- Right sidebar -->
    <div class="hidden w-80 shrink-0 lg:block">
      <div class="sticky top-20 space-y-5">
        <!-- Recent activity -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
          <div class="flex items-center justify-between border-b border-gray-100 px-5 py-3 dark:border-gray-700">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Legutóbbi események</h3>
          </div>
          <div v-if="recentEvents.length" class="divide-y divide-gray-50 dark:divide-gray-700/50">
            <div
              v-for="event in recentEvents"
              :key="'event-' + event.id"
              class="flex items-start gap-3 px-5 py-3"
            >
              <div
                class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full"
                :class="eventColors[event.type] || 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400'"
              >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="eventIcons[event.type] || 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'" />
                </svg>
              </div>
              <div class="min-w-0 flex-1">
                <p class="text-xs text-gray-700 dark:text-gray-300">
                  <span class="font-semibold">{{ userName(event.user) }}</span>
                  {{ eventLabel(event.type) }}
                </p>
                <p class="mt-0.5 text-[11px] text-gray-400">{{ timeAgo(event.created_at) }}</p>
              </div>
            </div>
          </div>
          <div v-else class="px-5 py-6 text-center text-xs text-gray-400">
            Még nincsenek események.
          </div>
        </div>

        <!-- Active members -->
        <div v-if="activeMembers.length" class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
          <div class="border-b border-gray-100 px-5 py-3 dark:border-gray-700">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Csapattagok</h3>
          </div>
          <div class="p-4">
            <div class="space-y-3">
              <div
                v-for="member in activeMembers"
                :key="'member-' + member.id"
                class="flex items-center gap-3"
              >
                <img
                  v-if="userAvatar(member)"
                  :src="userAvatar(member)"
                  :alt="userName(member)"
                  class="h-9 w-9 rounded-full object-cover"
                >
                <div
                  v-else
                  class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-xs font-bold text-white"
                >
                  {{ userInitials(member) }}
                </div>
                <span class="truncate text-sm font-medium text-gray-900 dark:text-gray-100">{{ userName(member) }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Quick stats -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
          <div class="grid grid-cols-2 gap-4 text-center">
            <div>
              <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ items.length }}</p>
              <p class="text-xs text-gray-500 dark:text-gray-400">Bejegyzés</p>
            </div>
            <div>
              <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ items.reduce((sum, i) => sum + i.comments.length, 0) }}</p>
              <p class="text-xs text-gray-500 dark:text-gray-400">Hozzászólás</p>
            </div>
          </div>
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
        <!-- Loading -->
        <div v-if="loadingEstateDetail" class="flex items-center justify-center py-20">
          <svg class="h-8 w-8 animate-spin text-blue-500" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
          </svg>
        </div>

        <template v-else-if="estateDetail">
          <!-- Header -->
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
              <button
                class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700"
                @click="closeEstateDetail"
              >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Photos -->
          <div v-if="estateDetail.photos?.length" class="border-b border-gray-100 dark:border-gray-700">
            <div class="flex gap-1 overflow-x-auto p-2">
              <div
                v-for="photo in estateDetail.photos"
                :key="photo.id"
                class="h-44 w-60 shrink-0 overflow-hidden rounded-lg"
              >
                <img
                  :src="estateDetailPhotoUrl(photo.url)"
                  :alt="photo.name"
                  class="h-full w-full object-cover"
                >
              </div>
            </div>
          </div>

          <!-- Info -->
          <div class="p-6">
            <!-- Price + Status -->
            <div class="flex items-center justify-between">
              <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                {{ formatEstatePrice(estateDetail.price, estateDetail.currency) }}
              </p>
              <span
                class="rounded-full px-3 py-1 text-xs font-semibold"
                :class="{
                  'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300': estateDetail.status === 'draft',
                  'bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-300': estateDetail.status === 'pending_review',
                  'bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-300': estateDetail.status === 'approved',
                  'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300': estateDetail.status === 'rejected',
                }"
              >
                {{ estateDetail.status === 'draft' ? 'Piszkozat' : estateDetail.status === 'pending_review' ? 'Elbírálás alatt' : estateDetail.status === 'approved' ? 'Aktív' : estateDetail.status === 'rejected' ? 'Elutasított' : estateDetail.status }}
              </span>
            </div>

            <!-- Details grid -->
            <div class="mt-4 grid grid-cols-2 gap-3 text-sm sm:grid-cols-3">
              <div class="rounded-lg bg-gray-50 px-3 py-2 dark:bg-gray-700/50">
                <span class="text-xs text-gray-500 dark:text-gray-400">Típus</span>
                <p class="font-medium text-gray-900 dark:text-gray-100">{{ estateDetail.listing_type === 'sale' ? 'Eladó' : 'Kiadó' }}</p>
              </div>
              <div v-if="estateDetail.category" class="rounded-lg bg-gray-50 px-3 py-2 dark:bg-gray-700/50">
                <span class="text-xs text-gray-500 dark:text-gray-400">Kategória</span>
                <p class="font-medium text-gray-900 dark:text-gray-100">{{ estateDetail.category.name }}</p>
              </div>
              <div class="rounded-lg bg-gray-50 px-3 py-2 dark:bg-gray-700/50">
                <span class="text-xs text-gray-500 dark:text-gray-400">Megtekintés</span>
                <p class="font-medium text-gray-900 dark:text-gray-100">{{ estateDetail.views ?? 0 }}</p>
              </div>
              <div v-if="estateDetail.address_data?.street" class="col-span-2 rounded-lg bg-gray-50 px-3 py-2 dark:bg-gray-700/50 sm:col-span-3">
                <span class="text-xs text-gray-500 dark:text-gray-400">Cím</span>
                <p class="font-medium text-gray-900 dark:text-gray-100">
                  {{ estateDetail.address_data.zip }} {{ estateDetail.location?.name }}, {{ estateDetail.address_data.street }} {{ estateDetail.address_data.house_number || '' }}
                </p>
              </div>
              <div v-if="estateDetail.user" class="col-span-2 rounded-lg bg-gray-50 px-3 py-2 dark:bg-gray-700/50 sm:col-span-3">
                <span class="text-xs text-gray-500 dark:text-gray-400">Referens</span>
                <p class="font-medium text-gray-900 dark:text-gray-100">{{ estateDetail.user.last_name }} {{ estateDetail.user.first_name }}</p>
              </div>
            </div>

            <!-- Description -->
            <div v-if="estateDetail.description" class="mt-4">
              <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Leírás</p>
              <p class="mt-1 line-clamp-4 whitespace-pre-line text-sm text-gray-700 dark:text-gray-300">{{ estateDetail.description }}</p>
            </div>
          </div>
        </template>
      </div>
    </div>
  </Teleport>

  <!-- Estate picker modal -->
  <Teleport to="body">
    <div
      v-if="showEstatePicker"
      class="fixed inset-0 z-50 flex items-start justify-center pt-20"
    >
      <div class="fixed inset-0 bg-black/50" @click="showEstatePicker = false" />
      <div class="relative z-10 w-full max-w-lg rounded-2xl border border-gray-200 bg-white shadow-2xl dark:border-gray-700 dark:bg-gray-800">
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4 dark:border-gray-700">
          <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Hirdetés kiválasztása</h3>
          <button
            class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700"
            @click="showEstatePicker = false"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Search -->
        <div class="border-b border-gray-100 px-5 py-3 dark:border-gray-700">
          <div class="relative">
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input
              v-model="estateSearch"
              type="text"
              placeholder="Keresés név alapján..."
              class="w-full rounded-lg border border-gray-200 py-2 pl-10 pr-4 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100"
              @input="searchEstates"
            >
          </div>
        </div>

        <!-- Results -->
        <div class="max-h-80 overflow-y-auto">
          <div v-if="loadingEstates" class="flex items-center justify-center py-8">
            <svg class="h-6 w-6 animate-spin text-blue-500" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
            </svg>
          </div>
          <div v-else-if="!estateResults.length" class="py-8 text-center text-sm text-gray-400">
            Nincs találat.
          </div>
          <button
            v-for="estate in estateResults"
            :key="estate.id"
            class="flex w-full items-center gap-3 border-b border-gray-50 px-5 py-3 text-left transition hover:bg-blue-50 dark:border-gray-700/50 dark:hover:bg-blue-900/20"
            @click="pickEstate(estate)"
          >
            <div class="h-12 w-16 shrink-0 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-700">
              <img
                v-if="estatePhotoUrl(estate)"
                :src="estatePhotoUrl(estate)"
                :alt="estate.name"
                class="h-full w-full object-cover"
              >
              <svg v-else class="mx-auto mt-2 h-8 w-8 text-gray-300 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
              </svg>
            </div>
            <div class="min-w-0 flex-1">
              <p class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">{{ estate.name }}</p>
              <p class="text-xs text-gray-500 dark:text-gray-400">
                {{ formatPickerPrice(estate.price, estate.currency) }}
                <span v-if="estate.location"> · {{ estate.location.name }}</span>
              </p>
            </div>
            <svg class="h-4 w-4 shrink-0 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>
