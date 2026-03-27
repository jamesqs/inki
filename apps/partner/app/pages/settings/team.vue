<script setup lang="ts">
const auth = useAuthStore()
const { api } = useApi()
const { showToast } = useToast()
const config = useRuntimeConfig()
const storageBaseUrl = config.public.storageBaseUrl as string

interface Member {
  id: number
  first_name: string
  last_name: string
  email: string
  phone: string | null
  role: string
  created_at: string
  profile_picture_id: number | null
  profile_picture: { id: number; url: string } | null
}

interface PendingInvitation {
  id: number
  email: string
  invited_by: string | null
  expires_at: string
  created_at: string
}

const members = ref<Member[]>([])
const pendingInvitations = ref<PendingInvitation[]>([])
const loading = ref(true)
const inviteEmail = ref('')
const inviting = ref(false)
const showInviteModal = ref(false)
const removingId = ref<number | null>(null)

function profilePicUrl(member: Member): string | null {
  if (!member.profile_picture?.url) return null
  const url = member.profile_picture.url
  return url.startsWith('http') ? url : storageBaseUrl + url
}

function initials(member: Member): string {
  return `${member.last_name?.[0] || ''}${member.first_name?.[0] || ''}`
}

function formatDate(dateStr: string): string {
  return new Date(dateStr).toLocaleDateString('hu-HU', { year: 'numeric', month: 'short', day: 'numeric' })
}

async function fetchMembers() {
  loading.value = true
  try {
    const [membersRes, invitationsRes] = await Promise.all([
      api<{ data: Member[] }>('/private/v1/partner/company/members'),
      auth.isOwner
        ? api<PendingInvitation[]>('/private/v1/partner/company/invitations')
        : Promise.resolve([]),
    ])
    members.value = membersRes.data
    pendingInvitations.value = invitationsRes as PendingInvitation[]
  } catch {
    showToast('Nem sikerült betölteni a csapattagokat.', 'error')
  } finally {
    loading.value = false
  }
}

async function inviteMember() {
  if (!inviteEmail.value.trim()) return

  inviting.value = true
  try {
    const res = await api<{ success: boolean; message: string }>('/private/v1/partner/company/invite', {
      method: 'POST',
      body: { email: inviteEmail.value.trim() },
    })
    showToast(res.message, 'success')
    inviteEmail.value = ''
    showInviteModal.value = false
    await fetchMembers()
  } catch (err: unknown) {
    const e = err as { data?: { message?: string } }
    showToast(e?.data?.message || 'Hiba történt a meghívás során.', 'error')
  } finally {
    inviting.value = false
  }
}

async function cancelInvitation(inv: PendingInvitation) {
  if (!confirm(`Biztosan visszavonod a meghívót (${inv.email})?`)) return
  try {
    await api(`/private/v1/partner/company/invitations/${inv.id}`, { method: 'DELETE' })
    pendingInvitations.value = pendingInvitations.value.filter(i => i.id !== inv.id)
    showToast('Meghívó visszavonva.', 'success')
  } catch {
    showToast('Hiba történt.', 'error')
  }
}

async function removeMember(member: Member) {
  if (!confirm(`Biztosan eltávolítod ${member.last_name} ${member.first_name} felhasználót az irodából?`)) return

  removingId.value = member.id
  try {
    await api(`/private/v1/partner/company/members/${member.id}`, { method: 'DELETE' })
    showToast('Felhasználó eltávolítva.', 'success')
    members.value = members.value.filter(m => m.id !== member.id)
  } catch (err: unknown) {
    const e = err as { data?: { message?: string } }
    showToast(e?.data?.message || 'Hiba történt az eltávolítás során.', 'error')
  } finally {
    removingId.value = null
  }
}

onMounted(fetchMembers)
</script>

<template>
  <div>
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Csapat</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Irodai munkatársak kezelése</p>
      </div>
      <button
        v-if="auth.isOwner"
        class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-emerald-700"
        @click="showInviteModal = true"
      >
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
        </svg>
        Referens hozzáadása
      </button>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="mt-8 flex items-center justify-center py-20">
      <svg class="h-8 w-8 animate-spin text-emerald-600" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
      </svg>
    </div>

    <!-- Members list -->
    <div v-else class="mt-6 space-y-3">
      <div
        v-for="member in members"
        :key="member.id"
        class="flex items-center justify-between rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800"
      >
        <div class="flex items-center gap-4">
          <img
            v-if="profilePicUrl(member)"
            :src="profilePicUrl(member)!"
            :alt="`${member.last_name} ${member.first_name}`"
            class="h-11 w-11 shrink-0 rounded-full object-cover"
          >
          <div
            v-else
            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700 dark:bg-emerald-900 dark:text-emerald-300"
          >
            {{ initials(member) }}
          </div>
          <div>
            <div class="flex items-center gap-2">
              <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ member.last_name }} {{ member.first_name }}</p>
              <span
                v-if="member.id === auth.user?.id"
                class="rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-700 dark:bg-blue-900 dark:text-blue-300"
              >
                Te
              </span>
            </div>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ member.email }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500">Csatlakozott: {{ formatDate(member.created_at) }}</p>
          </div>
        </div>

        <button
          v-if="auth.isOwner && member.id !== auth.user?.id"
          :disabled="removingId === member.id"
          class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm text-gray-600 hover:border-red-300 hover:bg-red-50 hover:text-red-600 disabled:opacity-50 dark:border-gray-600 dark:text-gray-400 dark:hover:border-red-700 dark:hover:bg-red-900/30 dark:hover:text-red-400"
          @click="removeMember(member)"
        >
          <svg v-if="removingId === member.id" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
          </svg>
          <span v-else>Eltávolítás</span>
        </button>
      </div>

      <div
        v-if="!members.length"
        class="rounded-xl border border-gray-200 bg-white p-8 text-center text-sm text-gray-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400"
      >
        Még nincsenek csapattagok.
      </div>
    </div>

    <!-- Pending invitations -->
    <div v-if="auth.isOwner && pendingInvitations.length" class="mt-6">
      <h2 class="mb-3 text-sm font-semibold text-gray-900 dark:text-gray-100">Függőben lévő meghívók</h2>
      <div class="space-y-2">
        <div
          v-for="inv in pendingInvitations"
          :key="inv.id"
          class="flex items-center justify-between rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 dark:border-amber-800 dark:bg-amber-900/20"
        >
          <div class="flex items-center gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-amber-100 dark:bg-amber-900/40">
              <svg class="h-4 w-4 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
            </div>
            <div>
              <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ inv.email }}</p>
              <p class="text-xs text-gray-500 dark:text-gray-400">
                Lejár: {{ formatDate(inv.expires_at) }}
              </p>
            </div>
          </div>
          <button
            class="rounded-lg border border-gray-300 px-3 py-1 text-xs text-gray-600 hover:border-red-300 hover:bg-red-50 hover:text-red-600 dark:border-gray-600 dark:text-gray-400 dark:hover:border-red-700 dark:hover:bg-red-900/30 dark:hover:text-red-400"
            @click="cancelInvitation(inv)"
          >
            Visszavonás
          </button>
        </div>
      </div>
    </div>

    <!-- Invite Modal -->
    <Teleport to="body">
      <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div
          v-if="showInviteModal"
          class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
          @click.self="showInviteModal = false"
        >
          <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl dark:border-gray-700 dark:bg-gray-800">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Referens hozzáadása</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
              Add meg az email címet. Ha már van Inki fiókja, azonnal hozzáadjuk. Ha nincs, meghívót küldünk.
            </p>

            <form class="mt-5" @submit.prevent="inviteMember">
              <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Email cím</label>
              <input
                v-model="inviteEmail"
                type="email"
                required
                placeholder="referens@email.hu"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 dark:placeholder-gray-400"
              >

              <div class="mt-5 flex justify-end gap-3">
                <button
                  type="button"
                  class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                  @click="showInviteModal = false"
                >
                  Mégse
                </button>
                <button
                  type="submit"
                  :disabled="inviting"
                  class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700 disabled:opacity-50"
                >
                  <svg v-if="inviting" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                  </svg>
                  Hozzáadás
                </button>
              </div>
            </form>
          </div>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>
