<script setup lang="ts">
const { api } = useApi()

interface Document {
  id: number
  name: string
  original_name: string
  path: string
  mime_type: string
  size: number
  category: string
  description: string | null
  created_at: string
  uploader?: { id: number; first_name: string; last_name: string }
}

interface PaginatedResponse {
  data: Document[]
  current_page: number
  last_page: number
  total: number
}

const documents = ref<Document[]>([])
const loading = ref(true)
const page = ref(1)
const lastPage = ref(1)
const total = ref(0)

const categoryFilter = ref('')
const search = ref('')
const searchTimeout = ref<ReturnType<typeof setTimeout>>()

// Upload state
const uploading = ref(false)
const fileInput = ref<HTMLInputElement>()
const showUploadForm = ref(false)
const uploadForm = ref({
  name: '',
  category: 'other',
  description: '',
})

// Edit state
const editingDoc = ref<Document | null>(null)
const editForm = ref({
  name: '',
  category: '',
  description: '',
})

const categories = [
  { value: '', label: 'Összes' },
  { value: 'contract', label: 'Szerződés' },
  { value: 'sale', label: 'Adásvételi' },
  { value: 'template', label: 'Sablon' },
  { value: 'other', label: 'Egyéb' },
]

const categoryLabels: Record<string, string> = {
  contract: 'Szerződés',
  sale: 'Adásvételi',
  template: 'Sablon',
  other: 'Egyéb',
}

const categoryColors: Record<string, string> = {
  contract: 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
  sale: 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
  template: 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400',
  other: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
}

async function loadDocuments() {
  loading.value = true
  try {
    const params: Record<string, string | number> = { page: page.value }
    if (categoryFilter.value) params.category = categoryFilter.value
    if (search.value) params.search = search.value

    const res = await api<PaginatedResponse>('/private/v1/partner/documents', {
      params,
    })
    documents.value = res.data
    lastPage.value = res.last_page
    total.value = res.total
  }
  catch (e) {
    console.error('Failed to load documents', e)
  }
  finally {
    loading.value = false
  }
}

function onSearch() {
  clearTimeout(searchTimeout.value)
  searchTimeout.value = setTimeout(() => {
    page.value = 1
    loadDocuments()
  }, 300)
}

function onCategoryChange() {
  page.value = 1
  loadDocuments()
}

function openUpload() {
  showUploadForm.value = true
  uploadForm.value = { name: '', category: 'other', description: '' }
}

async function uploadFile() {
  const file = fileInput.value?.files?.[0]
  if (!file) return

  uploading.value = true
  try {
    const formData = new FormData()
    formData.append('file', file)
    if (uploadForm.value.name) formData.append('name', uploadForm.value.name)
    formData.append('category', uploadForm.value.category)
    if (uploadForm.value.description) formData.append('description', uploadForm.value.description)

    const doc = await api<Document>('/private/v1/partner/documents', {
      method: 'POST',
      body: formData,
    })
    documents.value.unshift(doc)
    total.value++
    showUploadForm.value = false
    if (fileInput.value) fileInput.value.value = ''
  }
  catch (e) {
    console.error('Upload failed', e)
  }
  finally {
    uploading.value = false
  }
}

function startEdit(doc: Document) {
  editingDoc.value = doc
  editForm.value = {
    name: doc.name,
    category: doc.category,
    description: doc.description || '',
  }
}

async function saveEdit() {
  if (!editingDoc.value) return
  try {
    const updated = await api<Document>(`/private/v1/partner/documents/${editingDoc.value.id}`, {
      method: 'PUT',
      body: editForm.value,
    })
    const idx = documents.value.findIndex(d => d.id === editingDoc.value!.id)
    if (idx !== -1) documents.value[idx] = updated
    editingDoc.value = null
  }
  catch (e) {
    console.error('Update failed', e)
  }
}

async function deleteDoc(doc: Document) {
  if (!confirm(`Biztosan törlöd: "${doc.name}"?`)) return
  try {
    await api(`/private/v1/partner/documents/${doc.id}`, { method: 'DELETE' })
    documents.value = documents.value.filter(d => d.id !== doc.id)
    total.value--
  }
  catch (e) {
    console.error('Delete failed', e)
  }
}

async function downloadDoc(doc: Document) {
  try {
    const blob = await api<Blob>(`/private/v1/partner/documents/${doc.id}/download`, {
      responseType: 'blob',
    })
    const url = URL.createObjectURL(blob)
    const a = document.createElement('a')
    a.href = url
    a.download = doc.original_name
    a.click()
    URL.revokeObjectURL(url)
  }
  catch (e) {
    console.error('Download failed', e)
  }
}

function formatSize(bytes: number): string {
  if (bytes < 1024) return bytes + ' B'
  if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB'
  return (bytes / (1024 * 1024)).toFixed(1) + ' MB'
}

function formatDate(dateStr: string): string {
  return new Date(dateStr).toLocaleDateString('hu-HU', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  })
}

function fileIcon(mimeType: string): string {
  if (mimeType.includes('pdf')) return 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z'
  if (mimeType.includes('image')) return 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'
  if (mimeType.includes('word') || mimeType.includes('document')) return 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'
  if (mimeType.includes('sheet') || mimeType.includes('excel')) return 'M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z'
  return 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z'
}

onMounted(() => {
  loadDocuments()
})
</script>

<template>
  <div>
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Dokumentumok</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Szerződéssablonok, adásvételi minták és egyéb dokumentumok</p>
      </div>
      <button
        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
        @click="openUpload"
      >
        Feltöltés
      </button>
    </div>

    <!-- Filters -->
    <div class="mb-4 flex flex-col gap-3 sm:flex-row">
      <div class="flex gap-2">
        <button
          v-for="cat in categories"
          :key="cat.value"
          class="rounded-lg px-3 py-1.5 text-sm font-medium transition-colors"
          :class="categoryFilter === cat.value
            ? 'bg-blue-600 text-white'
            : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'"
          @click="categoryFilter = cat.value; onCategoryChange()"
        >
          {{ cat.label }}
        </button>
      </div>
      <div class="flex-1">
        <input
          v-model="search"
          type="text"
          placeholder="Keresés..."
          class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white sm:max-w-xs"
          @input="onSearch"
        >
      </div>
    </div>

    <!-- Upload Form Modal -->
    <Teleport to="body">
      <div v-if="showUploadForm" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @click.self="showUploadForm = false">
        <div class="mx-4 w-full max-w-md rounded-xl bg-white p-6 shadow-xl dark:bg-gray-800">
          <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Dokumentum feltöltése</h3>

          <div class="space-y-4">
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Fájl *</label>
              <input
                ref="fileInput"
                type="file"
                class="w-full text-sm text-gray-500 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100 dark:text-gray-400 dark:file:bg-blue-900/30 dark:file:text-blue-400"
              >
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Név (opcionális)</label>
              <input
                v-model="uploadForm.name"
                type="text"
                placeholder="Ha üres, a fájlnév lesz"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              >
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Kategória</label>
              <select
                v-model="uploadForm.category"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              >
                <option value="contract">Szerződés</option>
                <option value="sale">Adásvételi</option>
                <option value="template">Sablon</option>
                <option value="other">Egyéb</option>
              </select>
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Leírás (opcionális)</label>
              <textarea
                v-model="uploadForm.description"
                rows="2"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              />
            </div>
          </div>

          <div class="mt-6 flex justify-end gap-3">
            <button
              class="rounded-lg px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
              @click="showUploadForm = false"
            >
              Mégse
            </button>
            <button
              class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
              :disabled="uploading"
              @click="uploadFile"
            >
              {{ uploading ? 'Feltöltés...' : 'Feltöltés' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Edit Modal -->
    <Teleport to="body">
      <div v-if="editingDoc" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @click.self="editingDoc = null">
        <div class="mx-4 w-full max-w-md rounded-xl bg-white p-6 shadow-xl dark:bg-gray-800">
          <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Dokumentum szerkesztése</h3>

          <div class="space-y-4">
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Név</label>
              <input
                v-model="editForm.name"
                type="text"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              >
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Kategória</label>
              <select
                v-model="editForm.category"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              >
                <option value="contract">Szerződés</option>
                <option value="sale">Adásvételi</option>
                <option value="template">Sablon</option>
                <option value="other">Egyéb</option>
              </select>
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Leírás</label>
              <textarea
                v-model="editForm.description"
                rows="2"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              />
            </div>
          </div>

          <div class="mt-6 flex justify-end gap-3">
            <button
              class="rounded-lg px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
              @click="editingDoc = null"
            >
              Mégse
            </button>
            <button
              class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
              @click="saveEdit"
            >
              Mentés
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Loading -->
    <div v-if="loading" class="py-12 text-center text-gray-500 dark:text-gray-400">
      Betöltés...
    </div>

    <!-- Empty state -->
    <div v-else-if="!documents.length" class="rounded-xl border border-gray-200 bg-white py-16 text-center dark:border-gray-700 dark:bg-gray-800">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
      </svg>
      <p class="mt-4 text-gray-500 dark:text-gray-400">Még nincsenek dokumentumok</p>
      <button
        class="mt-4 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
        @click="openUpload"
      >
        Első dokumentum feltöltése
      </button>
    </div>

    <!-- Document list -->
    <div v-else class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
      <div class="divide-y divide-gray-200 dark:divide-gray-700">
        <div
          v-for="doc in documents"
          :key="doc.id"
          class="flex items-center gap-4 px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/50"
        >
          <!-- File icon -->
          <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-700">
            <svg class="h-5 w-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="fileIcon(doc.mime_type)" />
            </svg>
          </div>

          <!-- Info -->
          <div class="min-w-0 flex-1">
            <div class="flex items-center gap-2">
              <p class="truncate text-sm font-medium text-gray-900 dark:text-white">{{ doc.name }}</p>
              <span
                class="shrink-0 rounded-full px-2 py-0.5 text-xs font-medium"
                :class="categoryColors[doc.category] || categoryColors.other"
              >
                {{ categoryLabels[doc.category] || doc.category }}
              </span>
            </div>
            <div class="mt-0.5 flex items-center gap-3 text-xs text-gray-500 dark:text-gray-400">
              <span>{{ formatSize(doc.size) }}</span>
              <span>{{ formatDate(doc.created_at) }}</span>
              <span v-if="doc.uploader">{{ doc.uploader.last_name }} {{ doc.uploader.first_name }}</span>
            </div>
            <p v-if="doc.description" class="mt-0.5 truncate text-xs text-gray-400 dark:text-gray-500">{{ doc.description }}</p>
          </div>

          <!-- Actions -->
          <div class="flex shrink-0 items-center gap-1">
            <button
              class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-blue-600 dark:hover:bg-gray-600 dark:hover:text-blue-400"
              title="Letöltés"
              @click="downloadDoc(doc)"
            >
              <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
              </svg>
            </button>
            <button
              class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-600 dark:hover:text-gray-300"
              title="Szerkesztés"
              @click="startEdit(doc)"
            >
              <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </button>
            <button
              class="rounded-lg p-2 text-gray-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-900/20 dark:hover:text-red-400"
              title="Törlés"
              @click="deleteDoc(doc)"
            >
              <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="lastPage > 1" class="flex items-center justify-between border-t border-gray-200 px-4 py-3 dark:border-gray-700">
        <span class="text-sm text-gray-500 dark:text-gray-400">{{ total }} dokumentum</span>
        <div class="flex gap-2">
          <button
            class="rounded-lg px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:opacity-50 dark:text-gray-300 dark:hover:bg-gray-700"
            :disabled="page <= 1"
            @click="page--; loadDocuments()"
          >
            Előző
          </button>
          <span class="px-2 py-1 text-sm text-gray-500 dark:text-gray-400">{{ page }} / {{ lastPage }}</span>
          <button
            class="rounded-lg px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:opacity-50 dark:text-gray-300 dark:hover:bg-gray-700"
            :disabled="page >= lastPage"
            @click="page++; loadDocuments()"
          >
            Következő
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
